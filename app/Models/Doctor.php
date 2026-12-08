<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = ['user_id', 'nama', 'spesialisasi', 'no_str', 'no_hp'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /** Pasien hanya melihat dokter yang sudah melayaninya (kunjungan diperiksa/selesai); role lain semua. */
    public function scopeDapatDilihat(Builder $query, User $user): Builder
    {
        if ($user->hasRole('admin') || $user->hasRole('dokter')) {
            return $query;
        }
        $pasienId = $user->patient?->id ?? 0;

        return $query->whereHas('visits', fn (Builder $v) => $v
            ->where('patient_id', $pasienId)
            ->whereIn('status', ['diperiksa', 'selesai']));
    }

    /** Cari berdasarkan nama, spesialisasi, atau No. STR. */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        $kata = trim((string) $kata);

        return $kata === ''
            ? $query
            : $query->where(function (Builder $q) use ($kata) {
                $q->where('nama', 'like', "%{$kata}%")
                  ->orWhere('spesialisasi', 'like', "%{$kata}%")
                  ->orWhere('no_str', 'like', "%{$kata}%");
            });
    }
}
