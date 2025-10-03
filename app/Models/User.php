<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'birth_date',
        'guest_token',
        'gender',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date'        => 'date',
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Get the locations for the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<UserLocation>
     */
    public function locations(): HasMany
    {
        return $this->hasMany(UserLocation::class);
    }

    /**
     * Get the pictures for the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<UserPicture>
     */
    public function pictures(): HasMany
    {
        return $this->hasMany(UserPicture::class);
    }

    /**
     * Get the likes that the user has given.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Like>
     */
    public function likesGiven(): HasMany
    {
        return $this->hasMany(Like::class, 'liker_id');
    }

    /**
     * Get the likes that the user has received.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Like>
     */
    public function likesReceived(): HasMany
    {
        return $this->hasMany(Like::class, 'liked_id');
    }
}