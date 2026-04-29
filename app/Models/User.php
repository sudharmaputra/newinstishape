<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'role', 'gambar',
    'no_telp', 'jenis_kel', 'tgl_lahir', 'alamat', 'jabatan', 'id_pengguna',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->id_pengguna)) {
                do {
                    $id = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
                } while (static::where('id_pengguna', $id)->exists());
                $user->id_pengguna = $id;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'tgl_lahir'         => 'date',
            'password'          => 'hashed',
        ];
    }

    public function getUsiaAttribute(): int
    {
        return $this->tgl_lahir?->age ?? 0;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function ukur(): HasMany
    {
        return $this->hasMany(Ukur::class);
    }

    public function makananSuka(): BelongsToMany
    {
        return $this->belongsToMany(Makanan::class, 'suka', 'user_id', 'makanan_id');
    }
}
