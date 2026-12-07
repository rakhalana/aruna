<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\AlternatifLegalitas;
use App\Models\PeriodeAlternatif;
use App\Models\PeriodeKurasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Table;
use PhpOffice\PhpSpreadsheet\Worksheet\Table\TableStyle;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Class ProdukExcelService
 * Menangani logika export template Excel dan import data Produk & Legalitas.
 */
class ProdukExcelService
{
    /**
     * Mempersiapkan spreadsheet untuk diunduh sebagai template import.
     */
    public function generateTemplate()
    {
        $spreadsheet = new Spreadsheet();
        
        // Mempersiapkan Sheet 1: Detail Produk
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Detail Produk');
        $sheet1->setCellValue('A1', 'Nama Produk');
        $sheet1->setCellValue('B1', 'Nama Brand UMKM');
        $sheet1->setCellValue('C1', 'Nama Pemilik');
        $sheet1->setCellValue('D1', 'Deskripsi Produk');
        $sheet1->setCellValue('E1', 'Foto Produk');
        
        $sheet1->getStyle('A1:E1')->getFont()->setBold(true);
        foreach(range('A','D') as $columnID) {
            $sheet1->getColumnDimension($columnID)->setAutoSize(true);
        }
        $sheet1->getColumnDimension('E')->setWidth(20);

        // Memformat Sheet 1 sebagai tabel bergaya Medium9 agar terlihat rapi dan premium
        $table1 = new Table('A1:E101', 'TableDetailProduk');
        $tableStyle1 = new TableStyle();
        $tableStyle1->setTheme(TableStyle::TABLE_STYLE_MEDIUM9);
        $tableStyle1->setShowRowStripes(true);
        $table1->setStyle($tableStyle1);
        $sheet1->addTable($table1);

        // Mempersiapkan Sheet 2: Legalitas
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Legalitas');
        $sheet2->setCellValue('A1', 'Nama Produk');
        $sheet2->setCellValue('B1', 'Nama Brand UMKM');
        $sheet2->setCellValue('C1', 'NIB (Ya/Tidak)');
        $sheet2->setCellValue('D1', 'No NIB');
        $sheet2->setCellValue('E1', 'BPOM (Ya/Tidak)');
        $sheet2->setCellValue('F1', 'No BPOM');
        $sheet2->setCellValue('G1', 'SP-PIRT (Ya/Tidak)');
        $sheet2->setCellValue('H1', 'No SP-PIRT (15 digit)');
        $sheet2->setCellValue('I1', 'Halal (Ya/Tidak)');
        $sheet2->setCellValue('J1', 'No Halal (17 digit)');
        $sheet2->setCellValue('K1', 'Keterangan');

        // Menuliskan formula untuk menyalin nama produk dan brand dari Sheet 1 secara otomatis
        for ($i = 2; $i <= 101; $i++) {
            $sheet2->setCellValue("A$i", "='Detail Produk'!A$i");
            $sheet2->setCellValue("B$i", "='Detail Produk'!B$i");
        }

        $sheet2->getStyle('A1:K1')->getFont()->setBold(true);
        foreach(range('A','K') as $columnID) {
            $sheet2->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Memformat Sheet 2 sebagai tabel bergaya Medium9
        $table2 = new Table('A1:K101', 'TableLegalitas');
        $tableStyle2 = new TableStyle();
        $tableStyle2->setTheme(TableStyle::TABLE_STYLE_MEDIUM9);
        $tableStyle2->setShowRowStripes(true);
        $table2->setStyle($tableStyle2);
        $sheet2->addTable($table2);

        return $spreadsheet;
    }

    /**
     * Menyimpan spreadsheet ke format Excel (Xlsx) dan mengembalikan file resource/path/response.
     * Dalam kasus ini kita akan menggunakan writer.
     */
    public function getDownloadStream(Spreadsheet $spreadsheet)
    {
        $writer = new Xlsx($spreadsheet);
        return function() use ($writer) {
            $writer->save('php://output');
        };
    }

    /**
     * Memproses file Excel dan mengimpor datanya.
     *
     * @return array{created: int, updated: int, total: int}
     */
    public function importData($filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);

        $sheet1 = $spreadsheet->getSheetByName('Detail Produk');
        if (!$sheet1) {
            throw new \Exception('Sheet "Detail Produk" tidak ditemukan.');
        }

        // Memetakan koordinat gambar pada kolom E di Sheet 1 berdasarkan nomor baris
        $rowImages = [];
        foreach ($sheet1->getDrawingCollection() as $drawing) {
            $coordinate = $drawing->getCoordinates();
            if (preg_match('/^E(\d+)$/', $coordinate, $matches)) {
                $rowImages[(int) $matches[1]] = $drawing;
            }
        }

        $rows1 = $sheet1->toArray();
        array_shift($rows1);

        $disk = Alternatif::mediaDisk();
        $nowTimestamp = time();
        $parsedProducts = [];
        $pendingUploads = [];

        $excelRowIndex = 2;
        foreach ($rows1 as $row) {
            if (empty($row[0]) || empty($row[1])) {
                $excelRowIndex++;
                continue;
            }

            $namaProduk = trim((string) $row[0]);
            $brand = trim((string) $row[1]);
            $key = $this->productKey($namaProduk, $brand);

            $itemData = [
                'nama_produk' => $namaProduk,
                'nama_brand_umkm' => $brand,
                'nama_pemilik' => trim((string) ($row[2] ?? '')),
                'deskripsi_produk' => $row[3] ?? null,
                'foto_produk' => null,
            ];

            if (isset($rowImages[$excelRowIndex])) {
                $extracted = $this->extractDrawingImage($rowImages[$excelRowIndex]);
                if ($extracted !== null) {
                    $path = 'produk/import_' . $nowTimestamp . '_' . Str::uuid()->toString() . '.' . $extracted['extension'];
                    $itemData['foto_produk'] = $path;
                    $pendingUploads[$key] = [
                        'path' => $path,
                        'contents' => $extracted['contents'],
                    ];
                }
            }

            $parsedProducts[$key] = $itemData;
            $excelRowIndex++;
        }

        // Memproses Sheet 2: Legalitas ke dalam peta memori sebelum menyentuh database
        $legalitasByKey = [];
        $sheet2 = $spreadsheet->getSheetByName('Legalitas');
        if ($sheet2) {
            $rows2 = $sheet2->toArray();
            array_shift($rows2);

            foreach ($rows2 as $row) {
                if (empty($row[0]) || empty($row[1])) {
                    continue;
                }

                $hasLegalitasData = false;
                for ($i = 2; $i <= 10; $i++) {
                    if (isset($row[$i]) && trim((string) $row[$i]) !== '') {
                        $hasLegalitasData = true;
                        break;
                    }
                }

                if (!$hasLegalitasData) {
                    continue;
                }

                $key = $this->productKey(trim((string) $row[0]), trim((string) $row[1]));
                $legalitasByKey[$key] = $this->parseLegalitasRow($row);
            }
        }

        // Bebaskan memori objek Spreadsheet sebelum mengunggah media dan menulis ke DB
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet, $sheet1, $sheet2, $rowImages, $rows1, $rows2);

        $uploadsList = array_values($pendingUploads);
        $uploadedPaths = array_column($uploadsList, 'path');

        // Unggah foto produk sebelum membuka transaksi DB agar koneksi DB tidak tertahan lama
        $this->uploadBatch($disk, $uploadsList);

        $now = now();
        $createdCount = 0;
        $updatedCount = 0;
        $oldPhotosToDelete = [];

        DB::beginTransaction();
        try {
            $existingMap = Alternatif::with('legalitas')
                ->get()
                ->keyBy(fn ($item) => $this->productKey(trim((string) $item->nama_produk), trim((string) $item->nama_brand_umkm)));

            $newProductRows = [];
            $newProductKeys = [];
            $syncedLegalitasById = [];

            foreach ($parsedProducts as $key => $item) {
                $existing = $existingMap->get($key);

                if (!$existing) {
                    $hasLegalitas = isset($legalitasByKey[$key]);
                    $newProductRows[] = [
                        'nama_produk' => $item['nama_produk'],
                        'nama_brand_umkm' => $item['nama_brand_umkm'],
                        'nama_pemilik' => $item['nama_pemilik'],
                        'deskripsi_produk' => $item['deskripsi_produk'],
                        'foto_produk' => $item['foto_produk'],
                        'is_aktif' => $hasLegalitas,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $newProductKeys[] = $key;
                    $createdCount++;
                    continue;
                }

                $updateFields = [
                    'nama_pemilik' => $item['nama_pemilik'],
                    'deskripsi_produk' => $item['deskripsi_produk'],
                ];

                if ($item['foto_produk'] !== null) {
                    if ($existing->foto_produk) {
                        $oldPhotosToDelete[] = $existing->foto_produk;
                    }
                    $updateFields['foto_produk'] = $item['foto_produk'];
                }

                if (isset($legalitasByKey[$key])) {
                    $updateFields['is_aktif'] = true;
                    $legalitasData = $legalitasByKey[$key];

                    if ($existing->legalitas) {
                        $existing->legalitas->update($legalitasData);
                    } else {
                        AlternatifLegalitas::create(array_merge(
                            ['id_alternatif' => $existing->id_alternatif],
                            $legalitasData
                        ));
                    }

                    $syncedLegalitasById[$existing->id_alternatif] = (bool) $legalitasData['lolos_filter'];
                } elseif (!$existing->legalitas) {
                    AlternatifLegalitas::create(['id_alternatif' => $existing->id_alternatif]);
                }

                $existing->update($updateFields);
                $updatedCount++;
            }

            // Sisipkan produk baru secara massal lalu ambil ID-nya untuk insert legalitas massal
            if (!empty($newProductRows)) {
                foreach (array_chunk($newProductRows, 200) as $chunk) {
                    DB::table('alternatif')->insert($chunk);
                }

                $insertedNames = array_values(array_unique(array_column($newProductRows, 'nama_produk')));
                $insertedProducts = Alternatif::whereIn('nama_produk', $insertedNames)
                    ->orderBy('id_alternatif', 'desc')
                    ->get();

                $insertedByKey = [];
                foreach ($insertedProducts as $inserted) {
                    $k = $this->productKey(trim((string) $inserted->nama_produk), trim((string) $inserted->nama_brand_umkm));
                    if (!isset($insertedByKey[$k])) {
                        $insertedByKey[$k] = $inserted;
                    }
                }

                $newLegalitasRows = [];
                foreach ($newProductKeys as $key) {
                    $inserted = $insertedByKey[$key] ?? null;
                    if (!$inserted) {
                        continue;
                    }

                    $legalitasData = $legalitasByKey[$key] ?? [
                        'is_nib' => false,
                        'no_nib' => null,
                        'is_bpom' => false,
                        'no_bpom' => null,
                        'is_sp_pirt' => false,
                        'no_sp_pirt' => null,
                        'is_sertifikat_halal' => false,
                        'no_sertifikat_halal' => null,
                        'lolos_filter' => false,
                        'keterangan' => null,
                    ];

                    $newLegalitasRows[] = array_merge($legalitasData, [
                        'id_alternatif' => $inserted->id_alternatif,
                        'updated_at' => $now,
                    ]);
                }

                foreach (array_chunk($newLegalitasRows, 200) as $chunk) {
                    DB::table('alternatif_legalitas')->insert($chunk);
                }
            }

            // Tangani baris Sheet 2 yang produknya sudah ada di DB tetapi tidak tercantum di Sheet 1
            foreach ($legalitasByKey as $key => $legalitasData) {
                if (isset($parsedProducts[$key])) {
                    continue;
                }

                $existing = $existingMap->get($key);
                if (!$existing) {
                    continue;
                }

                if ($existing->legalitas) {
                    $existing->legalitas->update($legalitasData);
                } else {
                    AlternatifLegalitas::create(array_merge(
                        ['id_alternatif' => $existing->id_alternatif],
                        $legalitasData
                    ));
                }

                $existing->update(['is_aktif' => true]);
                $syncedLegalitasById[$existing->id_alternatif] = (bool) $legalitasData['lolos_filter'];
                $updatedCount++;
            }

            // Sinkronkan status kelolosan legalitas pada periode kurasi yang masih berstatus 'belum'
            if (!empty($syncedLegalitasById)) {
                $pendingPeriodeIds = PeriodeKurasi::where('status_kurasi', 'belum')->pluck('id_periode_kurasi');
                if ($pendingPeriodeIds->isNotEmpty()) {
                    $lolosIds = array_keys(array_filter($syncedLegalitasById, fn ($v) => $v === true));
                    $gagalIds = array_keys(array_filter($syncedLegalitasById, fn ($v) => $v === false));

                    if (!empty($lolosIds)) {
                        PeriodeAlternatif::whereIn('id_periode_kurasi', $pendingPeriodeIds)
                            ->whereIn('id_alternatif', $lolosIds)
                            ->update(['status_lolos_legalitas' => true]);
                    }
                    if (!empty($gagalIds)) {
                        PeriodeAlternatif::whereIn('id_periode_kurasi', $pendingPeriodeIds)
                            ->whereIn('id_alternatif', $gagalIds)
                            ->update(['status_lolos_legalitas' => false]);
                    }
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollback();
            $this->deletePhotos($disk, $uploadedPaths);
            throw $e;
        }

        if (!empty($oldPhotosToDelete)) {
            $this->deletePhotos($disk, $oldPhotosToDelete);
        }

        return [
            'created' => $createdCount,
            'updated' => $updatedCount,
            'total' => $createdCount + $updatedCount,
        ];
    }

    private function productKey(string $namaProduk, string $brand): string
    {
        return $namaProduk . "\0" . $brand;
    }

    /**
     * Mengekstrak konten biner dan ekstensi aman dari objek gambar PhpSpreadsheet.
     *
     * @return array{contents: string, extension: string}|null
     */
    private function extractDrawingImage($drawing): ?array
    {
        $imageContents = '';
        $extension = '';

        if ($drawing instanceof MemoryDrawing) {
            ob_start();
            call_user_func($drawing->getRenderingFunction(), $drawing->getImageResource());
            $imageContents = (string) ob_get_clean();
            $extension = 'png';
        } else {
            $zipReader = @fopen($drawing->getPath(), 'r');
            if (!$zipReader) {
                return null;
            }
            while (!feof($zipReader)) {
                $imageContents .= fread($zipReader, 8192);
            }
            fclose($zipReader);
            $extension = (string) $drawing->getExtension();
        }

        if ($imageContents === '') {
            return null;
        }

        $safeExtension = preg_replace('/[^a-z0-9]/', '', strtolower($extension)) ?: 'png';

        return [
            'contents' => $imageContents,
            'extension' => $safeExtension,
        ];
    }

    /**
     * Memetakan baris Sheet 2 (Legalitas) menjadi atribut tabel alternatif_legalitas.
     */
    private function parseLegalitasRow(array $row): array
    {
        $isNib = $this->parseYesFlag($row[2] ?? null);
        $noNib = trim((string) ($row[3] ?? '')) ?: null;

        $isBpom = $this->parseYesFlag($row[4] ?? null);
        $noBpomRaw = trim((string) ($row[5] ?? ''));

        $isPirt = $this->parseYesFlag($row[6] ?? null);
        $noPirtRaw = trim((string) ($row[7] ?? ''));

        $isHalal = $this->parseYesFlag($row[8] ?? null);
        $noHalalRaw = trim((string) ($row[9] ?? ''));

        $keterangan = trim((string) ($row[10] ?? '')) ?: null;

        $noBpom = ($isBpom && $noBpomRaw !== '') ? $noBpomRaw : null;

        if ($isHalal && $noHalalRaw !== '') {
            $cleanHalal = preg_replace('/^ID/i', '', $noHalalRaw);
            $noHalal = 'ID' . $cleanHalal;
        } else {
            $noHalal = $noHalalRaw !== '' ? $noHalalRaw : null;
        }

        if ($isPirt && strlen($noPirtRaw) === 15) {
            $noPirt = substr($noPirtRaw, 0, 13) . '-' . substr($noPirtRaw, 13, 2);
        } elseif ($isPirt && $noPirtRaw !== '') {
            $noPirt = $noPirtRaw;
        } else {
            $noPirt = null;
        }

        return [
            'is_nib' => $isNib,
            'no_nib' => $noNib,
            'is_bpom' => $isBpom,
            'no_bpom' => $noBpom,
            'is_sp_pirt' => $isPirt,
            'no_sp_pirt' => $noPirt,
            'is_sertifikat_halal' => $isHalal,
            'no_sertifikat_halal' => $noHalal,
            'lolos_filter' => $isNib && $isHalal && ($isBpom || $isPirt),
            'keterangan' => $keterangan,
        ];
    }

    private function parseYesFlag($value): bool
    {
        $normalized = strtolower(trim((string) ($value ?? '')));

        return $normalized === 'ya' || $normalized === '1';
    }

    /**
     * Mengunggah daftar gambar secara paralel pada S3/Neon atau sekuensial pada disk lokal.
     */
    private function uploadBatch(string $diskName, array $uploads): void
    {
        if (empty($uploads)) {
            return;
        }

        $storage = Storage::disk($diskName);
        $adapter = method_exists($storage, 'getAdapter') ? $storage->getAdapter() : null;

        if ($adapter instanceof AwsS3V3Adapter && method_exists($storage, 'getClient')) {
            $client = $storage->getClient();
            $bucket = (string) config("filesystems.disks.{$diskName}.bucket");
            $aclOption = config("filesystems.disks.{$diskName}.options.ACL");
            $finfo = new \finfo(FILEINFO_MIME_TYPE);

            $commands = [];
            foreach ($uploads as $item) {
                $mime = $finfo->buffer($item['contents']) ?: 'application/octet-stream';
                $params = [
                    'Bucket' => $bucket,
                    'Key' => $item['path'],
                    'Body' => $item['contents'],
                    'ContentType' => $mime,
                ];
                if (is_string($aclOption) && $aclOption !== '') {
                    $params['ACL'] = $aclOption;
                }
                $commands[] = $client->getCommand('PutObject', $params);
            }

            $errors = [];
            \Aws\CommandPool::batch($client, $commands, [
                'concurrency' => 10,
                'rejected' => function ($reason) use (&$errors) {
                    $errors[] = $reason instanceof \Throwable ? $reason->getMessage() : (string) $reason;
                },
            ]);

            if (!empty($errors)) {
                throw new \RuntimeException('Gagal mengunggah foto produk ke penyimpanan: ' . $errors[0]);
            }

            return;
        }

        foreach ($uploads as $item) {
            $storage->put($item['path'], $item['contents']);
        }
    }

    private function deletePhotos(string $diskName, array $paths): void
    {
        $paths = array_values(array_filter(array_unique($paths)));
        if (empty($paths)) {
            return;
        }

        try {
            Storage::disk($diskName)->delete($paths);
        } catch (\Throwable $e) {
            // Abaikan kegagalan hapus foto lama agar transaksi utama tidak terganggu
        }
    }
}
