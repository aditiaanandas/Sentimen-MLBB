<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Prediksi extends Model
{
    protected $table = 'prediksi';

    protected $fillable = [
        'user_id',
        'algoritma_id',
        'teks_asli',
        'teks_bersih',
        'hasil_prediksi',
        'confidence',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function algoritma(): BelongsTo
    {
        return $this->belongsTo(Algoritma::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }
}
