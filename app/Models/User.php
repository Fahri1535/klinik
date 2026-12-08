<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'foto',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** URL foto profil, atau null bila belum ada / file hilang. */
    public function getFotoUrlAttribute(): ?string
    {
        return ($this->foto && is_file(public_path($this->foto))) ? asset($this->foto) : null;
    }

    /** Data pasien yang terhubung ke akun ini (jika role pasien). */
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    /** Data dokter yang terhubung ke akun ini (jika role dokter). */
    public function doctor(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }
}
