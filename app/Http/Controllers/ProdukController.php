<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\AlternatifLegalitas;
use App\Models\PeriodeAlternatif;
use App\Models\PeriodeKurasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    // Menampilkan halaman daftar produk alternatif beserta data legalitasnya
    public function index()
    {
        $produk = Alternatif::with('legalitas')->get();
        return view('admin.produk', compact('produk'));
    }

    // Menyimpan data produk alternatif baru ke database beserta foto produk dan data legalitasnya
    public function store(Request $request)
    {
        // Auto-merge switches status
        $request->merge([
            'is_nib' => $request->no_nib ? 1 : ($request->is_nib ?? 0),
            'is_bpom' => $request->no_bpom ? 1 : ($request->is_bpom ?? 0),
            'is_sp_pirt' => ($request->no_sp_pirt_1 || $request->no_sp_pirt_2) ? 1 : ($request->is_sp_pirt ?? 0),
            'is_sertifikat_halal' => $request->no_sertifikat_halal ? 1 : ($request->is_sertifikat_halal ?? 0),
        ]);

        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'nama_brand_umkm' => 'required|string|max:150',
            'nama_pemilik' => 'required|string|max:150',
            'deskripsi_produk' => 'nullable|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            
            // Legalitas validation
            'is_nib' => 'required|boolean',
            'no_nib' => 'required_if:is_nib,1|nullable|numeric|digits:13',
            'is_bpom' => 'required|boolean',
            'no_bpom' => 'required_if:is_bpom,1|nullable|string|max:100',
            'is_sp_pirt' => 'required|boolean',
            'no_sp_pirt_1' => 'required_if:is_sp_pirt,1|nullable|numeric|digits:13',
            'no_sp_pirt_2' => 'required_if:is_sp_pirt,1|nullable|numeric|digits:2',
            'is_sertifikat_halal' => 'required|boolean',
            'no_sertifikat_halal' => 'required_if:is_sertifikat_halal,1|nullable|numeric|digits:17',
            'keterangan' => 'nullable|string',
        ], [
            'required_if' => 'Nomor dokumen wajib diisi jika status tersedia.',
            'digits' => 'Nomor :attribute harus berjumlah :digits angka.',
            'numeric' => 'Nomor :attribute harus berupa angka.',
        ]);

        DB::beginTransaction();
        try {
            $productData = $request->only(['nama_produk', 'nama_brand_umkm', 'nama_pemilik', 'deskripsi_produk']);
            $productData['is_aktif'] = false;
            
            if ($request->hasFile('foto_produk')) {
                $file = $request->file('foto_produk');
                $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $filename = time() . '_' . Str::uuid()->toString() . '.' . $extension;
                $path = $file->storeAs('produk', $filename, Alternatif::mediaDisk());
                $productData['foto_produk'] = $path;
            }

            $produk = Alternatif::create($productData);

            $legalitasData = [
                'id_alternatif' => $produk->id_alternatif,
                'is_nib' => $request->is_nib,
                'is_bpom' => $request->is_bpom,
                'is_sp_pirt' => $request->is_sp_pirt,
                'is_sertifikat_halal' => $request->is_sertifikat_halal,
                'keterangan' => $request->keterangan,
            ];

            // Format penulisan nomor Sertifikat Halal dengan menambahkan prefiks 'ID' jika diisi
            if ($request->is_sertifikat_halal && $request->no_sertifikat_halal) {
                $legalitasData['no_sertifikat_halal'] = 'ID' . $request->no_sertifikat_halal;
            }

            // Format penggabungan nomor SP-PIRT dari dua bagian input menjadi format XXXXXXXXXXXXX-XX
            if ($request->is_sp_pirt && $request->no_sp_pirt_1 && $request->no_sp_pirt_2) {
                $legalitasData['no_sp_pirt'] = $request->no_sp_pirt_1 . '-' . $request->no_sp_pirt_2;
            }

            if ($request->is_bpom && $request->no_bpom) {
                $legalitasData['no_bpom'] = $request->no_bpom;
            }

            if ($request->is_nib && $request->no_nib) {
                $legalitasData['no_nib'] = $request->no_nib;
            }

            // Menghitung status kelolosan legalitas: Wajib memiliki NIB, Sertifikat Halal, dan salah satu dari BPOM / SP-PIRT
            $lolos = $request->is_nib && 
                     $request->is_sertifikat_halal && 
                     ($request->is_bpom || $request->is_sp_pirt);

            $legalitasData['lolos_filter'] = $lolos;

            AlternatifLegalitas::create($legalitasData);

            if ($lolos) {
                $produk->update(['is_aktif' => true]);
                $this->syncLegalitasToPeriodesBeelum($produk->id_alternatif, true);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage());
        }
    }

    // Memperbarui data detail produk alternatif berdasarkan ID
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pemilik' => 'required|string|max:150',
            'deskripsi_produk' => 'nullable|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $produk = Alternatif::findOrFail($id);
        $data = $request->only(['nama_pemilik', 'deskripsi_produk']);

        if ($request->hasFile('foto_produk')) {
            $disk = Alternatif::mediaDisk();
            if ($produk->foto_produk) {
                Storage::disk($disk)->delete($produk->foto_produk);
            }

            $file = $request->file('foto_produk');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . Str::uuid()->toString() . '.' . $extension;
            $path = $file->storeAs('produk', $filename, $disk);
            $data['foto_produk'] = $path;
        }

        $produk->update($data);
        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus data produk alternatif dari database beserta file fotonya
    public function destroy($id)
    {
        $produk = Alternatif::findOrFail($id);
        
        if ($produk->foto_produk) {
            Storage::disk(Alternatif::mediaDisk())->delete($produk->foto_produk);
        }

        $produk->delete();
        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus.');
    }

    // Memperbarui data dokumen legalitas produk alternatif beserta status kelolosannya
    public function updateLegalitas(Request $request, $id)
    {
        // Menentukan status ketersediaan dokumen secara otomatis berdasarkan keberadaan nomor dokumen
        $request->merge([
            'is_nib' => $request->no_nib ? 1 : $request->is_nib,
            'is_bpom' => $request->no_bpom ? 1 : $request->is_bpom,
            'is_sp_pirt' => ($request->no_sp_pirt_1 || $request->no_sp_pirt_2) ? 1 : $request->is_sp_pirt,
            'is_sertifikat_halal' => $request->no_sertifikat_halal ? 1 : $request->is_sertifikat_halal,
        ]);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'is_nib' => 'required|boolean',
            'no_nib' => 'required_if:is_nib,1|nullable|numeric|digits:13',
            'is_bpom' => 'required|boolean',
            'no_bpom' => 'required_if:is_bpom,1|nullable|string|max:100',
            'is_sp_pirt' => 'required|boolean',
            'no_sp_pirt_1' => 'required_if:is_sp_pirt,1|nullable|numeric|digits:13',
            'no_sp_pirt_2' => 'required_if:is_sp_pirt,1|nullable|numeric|digits:2',
            'is_sertifikat_halal' => 'required|boolean',
            'no_sertifikat_halal' => 'required_if:is_sertifikat_halal,1|nullable|numeric|digits:17',
            'keterangan' => 'nullable|string',
        ], [
            'required_if' => 'Nomor dokumen wajib diisi jika status tersedia.',
            'digits' => 'Nomor :attribute harus berjumlah :digits angka.',
            'numeric' => 'Nomor :attribute harus berupa angka.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error_id', $id);
        }

        $legalitas = \App\Models\AlternatifLegalitas::where('id_alternatif', $id)->firstOrFail();
        $data = $request->except(['no_sp_pirt_1', 'no_sp_pirt_2']);

        // Format penulisan nomor Sertifikat Halal dengan menambahkan prefiks 'ID' jika diisi
        if ($request->is_sertifikat_halal && $request->no_sertifikat_halal) {
            $data['no_sertifikat_halal'] = 'ID' . $request->no_sertifikat_halal;
        }

        // Format penggabungan nomor SP-PIRT dari dua bagian input menjadi format XXXXXXXXXXXXX-XX
        if ($request->is_sp_pirt && $request->no_sp_pirt_1 && $request->no_sp_pirt_2) {
            $data['no_sp_pirt'] = $request->no_sp_pirt_1 . '-' . $request->no_sp_pirt_2;
        }

        if ($request->is_bpom && $request->no_bpom) {
            $data['no_bpom'] = $request->no_bpom;
        }

        // Menghitung status kelolosan legalitas: Wajib memiliki NIB, Sertifikat Halal, dan salah satu dari BPOM / SP-PIRT
        $lolos = $request->is_nib && 
                 $request->is_sertifikat_halal && 
                 ($request->is_bpom || $request->is_sp_pirt);

        $legalitas->update(array_merge($data, ['lolos_filter' => $lolos]));
        $legalitas->alternatif->update(['is_aktif' => true]);

        $this->syncLegalitasToPeriodesBeelum($id, $lolos);

        return redirect()->back()->with('success', 'Legalitas produk berhasil diperbarui.');
    }

    // Menyinkronkan perubahan kelolosan legalitas ke tabel periode_alternatif untuk periode berstatus 'belum' dimulai
    private function syncLegalitasToPeriodesBeelum($idAlternatif, $lolosFilter)
    {
        $periodeIds = PeriodeKurasi::where('status_kurasi', 'belum')->pluck('id_periode_kurasi');

        if ($periodeIds->isNotEmpty()) {
            PeriodeAlternatif::where('id_alternatif', $idAlternatif)
                ->whereIn('id_periode_kurasi', $periodeIds)
                ->update(['status_lolos_legalitas' => $lolosFilter]);
        }
    }

    protected $excelService;

    /**
     * Constructor untuk injeksi ProdukExcelService.
     */
    public function __construct(\App\Services\ProdukExcelService $excelService)
    {
        $this->excelService = $excelService;
    }

    /**
     * Mengunduh berkas template Excel untuk proses import data produk dan legalitas secara massal.
     */
    public function downloadTemplate()
    {
        $spreadsheet = $this->excelService->generateTemplate();
        $filename = 'template_import_produk.xlsx';

        return response()->streamDownload(
            $this->excelService->getDownloadStream($spreadsheet),
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /**
     * Mengimpor data produk beserta legalitasnya dari berkas Excel yang diunggah.
     */
    public function import(Request $request)
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'file_excel' => 'required|file|mimes:xlsx,xls|max:20480',
        ], [
            'file_excel.required' => 'Pilih file Excel (.xlsx atau .xls) terlebih dahulu.',
            'file_excel.file' => 'File Excel gagal diunggah. Pastikan ukurannya tidak melebihi batas server (' . $maxUpload . ').',
            'file_excel.uploaded' => 'File Excel gagal diunggah ke server. Pastikan ukurannya tidak melebihi batas server (' . $maxUpload . ').',
            'file_excel.mimes' => 'Format file harus berupa Excel (.xlsx atau .xls).',
            'file_excel.max' => 'Ukuran file Excel maksimal 20 MB.',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first('file_excel');

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'message' => $firstError,
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->back()->withErrors($validator)->with('error', $firstError);
        }

        $file = $request->file('file_excel');

        try {
            $summary = $this->excelService->importData($file->getRealPath());
            $successMsg = 'Data produk berhasil diimport (' . ($summary['total'] ?? 0) . ' produk diproses).';

            if ($request->ajax() || $request->expectsJson()) {
                session()->flash('success', $successMsg);

                return response()->json([
                    'message' => $successMsg,
                    'summary' => $summary,
                ]);
            }

            return redirect()->back()->with('success', $successMsg);
        } catch (\Throwable $e) {
            $errorMsg = 'Gagal mengimport data: ' . $e->getMessage();

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'message' => $errorMsg,
                ], 422);
            }

            return redirect()->back()->with('error', $errorMsg);
        }
    }
}
