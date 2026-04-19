<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tgl_ukur', 'tinggi', 'berat', 'tensi_kon', 'tensi_rel',
    'bmi', 'kategori_id', 'user_id',
])]
class Ukur extends Model
{
    protected $table = 'ukur';

    protected function casts(): array
    {
        return [
            'tgl_ukur' => 'date',
            'tinggi' => 'decimal:2',
            'berat' => 'decimal:2',
            'bmi' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
