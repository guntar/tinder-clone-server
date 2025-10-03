<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Like;

class LikeSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $targetUsers = $users->take(5);

        foreach ($targetUsers as $target) {
            $likers = $users
                ->where('id', '!=', $target->id)
                ->where('gender', '!=', $target->gender)
                ->shuffle()
                ->take(51);

            foreach ($likers as $liker) {
                Like::create([
                    'liker_id' => $liker->id,
                    'liked_id' => $target->id,
                    'status'   => 'like',
                    'created_at' => now(),
                ]);
            }
        }
    }
}
