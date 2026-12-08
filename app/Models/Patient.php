<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'nik',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // No. RM dibuat otomatis dari id setelah data tersimpan (tidak bisa bentrok).
        static::created(function (Patient $patient) {
            $patient->no_rm = sprintf('RM-%06d', $patient->id);
            $patient->saveQuietly();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /** Batasi data sesuai role: admin semua, dokter hanya pasien yang pernah dilayaninya, pasien hanya dirinya. */
    public function scopeDapatDilihat(Builder $query, User $user): Builder
    {
        if ($user->hasRole('admin')) {
            return $query;
        }
        if ($user->hasRole('dokter')) {
            $dokterId = $user->doctor?->id ?? 0;

            return $query->whereHas('visits', fn (Builder $v) => $v->where('doctor_id', $dokterId));
        }

        return $query->where('user_id', $user->id);
    }

    public function dapatDilihatOleh(User $user): bool
    {
        return static::query()->whereKey($this->getKey())->dapatDilihat($user)->exists();
    }

    /** Cari berdasarkan nama, No. RM, atau NIK. */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        $kata = trim((string) $kata);

        return $kata === ''
            ? $query
            : $query->where(function (Builder $q) use ($kata) {
                $q->where('nama', 'like', "%{$kata}%")
                  ->orWhere('no_rm', 'like', "%{$kata}%")
                  ->orWhere('nik', 'like', "%{$kata}%");
            });
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir->age;
    }
}
