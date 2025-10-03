<?php

namespace Database\Factories;

use App\Models\UserPicture;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserPictureFactory extends Factory
{
    protected $model = UserPicture::class;

    public function definition(): array
    {
        return [
            'path'       => $this->faker->imageUrl(400, 400, 'people', true),
            'is_primary' => false,
        ];
    }
}