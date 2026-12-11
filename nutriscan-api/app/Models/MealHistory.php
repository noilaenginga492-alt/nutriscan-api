<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealHistory extends Model
{
    protected $table = 'meal_histories';
    protected $primaryKey = 'meal_id';

    protected $fillable = [
        'user_id',
        'meal_description',
        'calories',
        'sugar',
        'sodium',
        'feedback',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
