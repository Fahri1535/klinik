<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    /** Stok di bawah angka ini dianggap menipis. */
    public const STOK_MENIPIS = 10;

    protected $fillable = ['kode', 'nama', 'jenis', 'satuan', 'stok', 'harga'];

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        $kata = trim((string) $kata);

        return $kata === ''
            ? $query
            : $query->where(function (Builder $q) use ($kata) {
                $q->where('nama', 'like', "%{$kata}%")
                  ->orWhere('kode', 'like', "%{$kata}%")
                  ->orWhere('jenis', 'like', "%{$kata}%");
            });
    }

    public function scopeMenipis(Builder $query): Builder
    {
        return $query->where('stok', '<', self::STOK_MENIPIS);
    }

    public function getMenipisAttribute(): bool
    {
        return $this->stok < self::STOK_MENIPIS;
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
