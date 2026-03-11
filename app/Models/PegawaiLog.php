<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PegawaiLog extends Model
{
    protected $table = 'pegawai_logs';

    protected $fillable = [
        'pegawai_id',
        'aksi',
        'data_lama',
        'data_baru',
        'user_id',
        'ip_address',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru'  => 'array',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}