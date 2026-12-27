<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MaritimeCourse extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'Pelatihan Keselamatan',
        'Praktik Pelayaran',
        'Sertifikasi',
    ];

    public const STATUS = [
        'Terjadwal',
        'Berlangsung',
        'Selesai',
    ];

    protected $table = 'maritime_courses';

    protected $fillable = [
        'kode_jadwal',
        'judul',
        'kategori',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'kapal_latih',
        'instruktur',
        'kuota_maksimal',
        'peserta_terdaftar',
        'deskripsi',
        'gambar',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'kuota_maksimal' => 'integer',
        'peserta_terdaftar' => 'integer',
    ];

    protected $appends = [
        'sisa_kursi',
        'persentase_terisi',
        'rentang_tanggal',
        'tanggal_mulai_label',
        'tanggal_selesai_label',
        'gambar_url',
    ];

    public function getSisaKursiAttribute(): int
    {
        return max(0, $this->kuota_maksimal - $this->peserta_terdaftar);
    }

    public function getPersentaseTerisiAttribute(): int
    {
        if ($this->kuota_maksimal <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->peserta_terdaftar / $this->kuota_maksimal) * 100));
    }

    public function getRentangTanggalAttribute(): string
    {
        /** @var Carbon $mulai */
        $mulai = $this->tanggal_mulai;
        /** @var Carbon $selesai */
        $selesai = $this->tanggal_selesai;

        if ($mulai->year === $selesai->year) {
            return $mulai->translatedFormat('d M').' – '.$selesai->translatedFormat('d M Y');
        }

        return $mulai->translatedFormat('d M Y').' – '.$selesai->translatedFormat('d M Y');
    }

    public function getTanggalMulaiLabelAttribute(): string
    {
        return $this->tanggal_mulai->translatedFormat('d F Y');
    }

    public function getTanggalSelesaiLabelAttribute(): string
    {
        return $this->tanggal_selesai->translatedFormat('d F Y');
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset($this->gambar) : null;
    }

    public function scopeSearch($query, ?string $keyword)
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
                ->orWhere('kode_jadwal', 'like', "%{$keyword}%")
                ->orWhere('kapal_latih', 'like', "%{$keyword}%")
                ->orWhere('instruktur', 'like', "%{$keyword}%")
                ->orWhere('lokasi', 'like', "%{$keyword}%")
                ->orWhere('kategori', 'like', "%{$keyword}%");
        });
    }

    public function scopeKategori($query, ?string $kategori)
    {
        if (! $kategori || $kategori === 'Semua') {
            return $query;
        }

        return $query->where('kategori', $kategori);
    }

    public function scopeStatus($query, ?string $status)
    {
        if (! $status || $status === 'Semua') {
            return $query;
        }

        return $query->where('status', $status);
    }
}
