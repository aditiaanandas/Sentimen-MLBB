<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingApp extends Model
{
    protected $table = 'rating_app';

    protected $fillable = [
        'user_id',
        'rating',
        'komentar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
