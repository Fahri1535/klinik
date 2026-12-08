<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Visit extends Model
{
    public const STATUS = ['menunggu', 'diperiksa', 'selesai', 'batal'];

    protected $fillable = ['patient_id', 'doctor_id', 'schedule_id', 'tanggal', 'no_antrian', 'keluhan', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function medicalRecord(): HasOne
    {
        return $this->hasOne(MedicalRecord::class);
    }

    /** Batasi data sesuai role: admin semua, dokter miliknya, pasien miliknya. */
    public function scopeDapatDilihat(Builder $query, User $user): Builder
    {
        if ($user->hasRole('admin')) {
            return $query;
        }
        if ($user->hasRole('dokter')) {
            return $query->where('doctor_id', $user->doctor?->id ?? 0);
        }

        return $query->where('patient_id', $user->patient?->id ?? 0);
    }

    public function dapatDilihatOleh(User $user): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('dokter') && $user->doctor?->id === $this->doctor_id)
            || ($user->hasRole('pasien') && $user->patient?->id === $this->patient_id);
    }

    /** Dokter pemilik kunjungan yang belum selesai/batal boleh memeriksa. */
    public function bisaDiperiksaOleh(User $user): bool
    {
        return $user->hasRole('dokter')
            && $user->doctor?->id === $this->doctor_id
            && in_array($this->status, ['menunggu', 'diperiksa'], true);
    }

    /** Status yang boleh dituju user ini dari status sekarang. */
    public function statusTujuan(User $user): array
    {
        $s = $this->status;
        $hasil = [];

        if ($user->hasRole('admin')) {
            if ($s === 'menunggu') {
                $hasil[] = 'diperiksa';
            }
            if (in_array($s, ['menunggu', 'diperiksa'], true)) {
                $hasil[] = 'batal';
            }
        } elseif ($user->hasRole('dokter') && $user->doctor?->id === $this->doctor_id) {
            if ($s === 'menunggu') {
                $hasil[] = 'diperiksa';
            }
        } elseif ($user->hasRole('pasien') && $user->patient?->id === $this->patient_id) {
            if ($s === 'menunggu') {
                $hasil[] = 'batal';
            }
        }

        return $hasil;
    }
}
