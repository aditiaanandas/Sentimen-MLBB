<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'prediksi_id',
        'user_id',
        'status',
    ];

    public function prediksi()
    {
        return $this->belongsTo(Prediksi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
