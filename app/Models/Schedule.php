<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected $fillable = ['doctor_id', 'hari', 'jam_mulai', 'jam_selesai', 'kuota'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /** Nama hari (Indonesia) dari sebuah tanggal. */
    public static function hariDari($tanggal): string
    {
        return self::HARI[Carbon::parse($tanggal)->dayOfWeekIso - 1];
    }

    public function getJamMulaiHmAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5);
    }

    public function getJamSelesaiHmAttribute(): string
    {
        return substr($this->jam_selesai, 0, 5);
    }

    public function getJamLabelAttribute(): string
    {
        return $this->jam_mulai_hm.' - '.$this->jam_selesai_hm;
    }
}
