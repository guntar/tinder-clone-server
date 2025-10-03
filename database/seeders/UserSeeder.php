<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserLocation;
use App\Models\UserPicture;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        User::factory(200)->create()->each(function ($user) use ($faker) {
            UserLocation::factory()->create([
                'user_id' => $user->id,
            ]);

            $genderSlug = $user->gender === 'male' ? 'men' : 'women';
            $randomId   = rand(1, 90);
            for ($i = 0; $i < 3; $i++) {
                UserPicture::create([
                    'user_id'    => $user->id,
                    'path'       => "https://randomuser.me/api/portraits/{$genderSlug}/{$randomId}.jpg",
                    'is_primary' => $i === 0, 
                ]);
            }
        });
    }
}