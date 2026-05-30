<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        // Student Data (Step 1)
        'nama_lengkap',
        'nama_panggilan',
        'nik',
        'tanggal_lahir',
        'tempat_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'no_telepon',
        'email',
        'asal_sekolah',
        'tahun_tamat',
        
        // Parent Data (Step 2)
        'nama_ayah',
        'nik_ayah',
        'pekerjaan_ayah',
        'no_telepon_ayah',
        'nama_ibu',
        'nik_ibu',
        'pekerjaan_ibu',
        'no_telepon_ibu',
        'alamat_orang_tua',
        'nama_wali',
        'hubungan_wali',
        'no_telepon_wali',
        
        // Documents (Step 3)
        'foto_santri',
        'akta_kelahiran',
        'kartu_keluarga',
        'ijazah',
        'surat_rekomendasi',
        'bukti_pembayaran',
        
        // Status and Tracking
        'status',
        'catatan',
        'submitted_at',
        'verified_at',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tahun_tamat' => 'integer',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    public static function getStatuses()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public function getStatusLabelAttribute()
    {
        return self::getStatuses()[$this->status] ?? 'Unknown';
    }
}
