<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

// Model representasi data produk alternatif (UMKM) yang dikurasi
class Alternatif extends Model
{
    protected $table = 'alternatif';
    protected $primaryKey = 'id_alternatif';

    // Sinkronisasi timestamps default Laravel dengan database
    public $timestamps = true;

    protected $fillable = [
        'nama_produk',
        'nama_brand_umkm',
        'nama_pemilik',
        'deskripsi_produk',
        'foto_produk',
        'is_aktif',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    // Nama disk object storage terkonfigurasi untuk media foto produk
    public static function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'neon');
    }

    // Accessor URL foto produk yang agnostik terhadap provider object storage
    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto_produk) {
            return null;
        }

        if (str_starts_with($this->foto_produk, 'http://') || str_starts_with($this->foto_produk, 'https://')) {
            return $this->foto_produk;
        }

        $storage = Storage::disk(self::mediaDisk());

        if ($storage->providesTemporaryUrls()) {
            return $storage->temporaryUrl($this->foto_produk, now()->addHours(2));
        }

        return $storage->url($this->foto_produk);
    }

    // Relasi satu-ke-satu ke dokumen data legalitas produk
    public function legalitas()
    {
        return $this->hasOne(AlternatifLegalitas::class, 'id_alternatif', 'id_alternatif');
    }
}
