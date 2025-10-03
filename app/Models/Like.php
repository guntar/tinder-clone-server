<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'liker_id',
        'liked_id',
        'status',
    ];

    /**
     * Get the user who gave the like.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, Like>
     */
    public function liker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liker_id');
    }

    /**
     * Get the user who received the like.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, Like>
     */
    public function liked(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liked_id');
    }
}