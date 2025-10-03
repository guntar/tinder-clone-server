<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class UserLocation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'location',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [];

    /**
     * Get the user that owns the location.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, UserLocation>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the latitude from the POINT location.
     *
     * @return float|null
     */
    public function getLatitudeAttribute(): ?float
    {
        $point = DB::selectOne("SELECT ST_Y(location) as latitude FROM user_locations WHERE id = ?", [$this->id]);
        return $point->latitude ?? null;
    }

    /**
     * Get the longitude from the POINT location.
     *
     * @return float|null
     */
    public function getLongitudeAttribute(): ?float
    {
        $point = DB::selectOne("SELECT ST_X(location) as longitude FROM user_locations WHERE id = ?", [$this->id]);
        return $point->longitude ?? null;
    }
}