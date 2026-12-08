<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Terapkan pengurutan dari ?sort=...&dir=asc|desc.
     * $peta: kunci => nama kolom (string) atau Closure(query, arah).
     * $default: urutan bawaan [[kolom, arah], ...] yang juga dipakai sebagai pengurut tambahan.
     */
    protected function urutkan($query, Request $request, array $peta, array $default)
    {
        $kunci = $request->query('sort');
        $arah  = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        if (is_string($kunci) && isset($peta[$kunci])) {
            $aksi = $peta[$kunci];
            $aksi instanceof Closure ? $aksi($query, $arah) : $query->orderBy($aksi, $arah);
        }

        foreach ($default as [$kolom, $arahDefault]) {
            $query->orderBy($kolom, $arahDefault);
        }

        return $query;
    }
}
