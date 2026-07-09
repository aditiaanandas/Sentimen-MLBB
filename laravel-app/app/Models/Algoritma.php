<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Algoritma extends Model
{
    protected $table = 'algoritma';

    protected $fillable = [
        'nama',
        'deskripsi',
        'akurasi',
        'precision',
        'recall',
        'f1_score',
    ];

    public function prediksi(): HasMany
    {
        return $this->hasMany(Prediksi::class);
    }
}
