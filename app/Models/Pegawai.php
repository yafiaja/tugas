<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Jabatan;
use App\Models\PegawaiLog;

class Pegawai extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'jabatan_id',
        'status',
        'is_hidden',
    ];

    protected $casts = [
        'is_hidden' => 'boolean',
    ];

    // ========================
    // RELATIONSHIPS
    // ========================

    public function jabatanRelasi()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function logs()
    {
        return $this->hasMany(PegawaiLog::class, 'pegawai_id');
    }

    // ========================
    // SCOPES
    // ========================

    /** Hanya tampilkan data yang tidak disembunyikan */
    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false);
    }

    /** Hanya tampilkan data yang disembunyikan */
    public function scopeHidden($query)
    {
        return $query->where('is_hidden', true);
    }

    /** Filter berdasarkan status */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /** Pencarian nama atau NIP */
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('nip', 'like', "%{$keyword}%")
              ->orWhere('jabatan', 'like', "%{$keyword}%");
        });
    }

    // ========================
    // ACCESSORS
    // ========================

    /** CSS class untuk badge status */
    public function getStatusClassAttribute(): string
    {
        return match($this->status) {
            'Aktif'   => 'status-aktif',
            'Pensiun' => 'status-pensiun',
            'Pindah'  => 'status-pindah',
            default   => 'status-aktif',
        };
    }

    // ========================
    // METHODS
    // ========================

    /** Toggle sembunyikan/tampilkan data */
    public function toggleHidden(): bool
    {
        $this->is_hidden = !$this->is_hidden;
        return $this->save();
    }
}