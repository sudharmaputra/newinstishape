<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'gambar_mk', 'nama_makanan', 'sajian', 'deskripsi', 'energi', 'kalori',
    'lemak', 'protein', 'karbohidrat', 'waktu_makan', 'user_id',
])]
class Makanan extends Model
{
    protected $table = 'makanan';

    protected function casts(): array
    {
        return [];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function disukai(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'suka', 'makanan_id', 'user_id');
    }

    public function getJumlahSukaAttribute(): int
    {
        return $this->disukai()->count();
    }
}
