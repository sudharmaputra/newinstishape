<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kategori_bmi', 'tips', 'user_id'])]
class Kategori extends Model
{
    protected $table = 'kategori';

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ukur(): HasMany
    {
        return $this->hasMany(Ukur::class);
    }
}
