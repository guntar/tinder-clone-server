<?php

namespace Database\Factories;

use App\Models\UserLocation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class UserLocationFactory extends Factory
{
    protected $model = UserLocation::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->city,
            'location' => DB::raw("ST_GeomFromText('POINT({$this->faker->longitude(95,141)} {$this->faker->latitude(-11,6)})')"),
        ];
    }
}