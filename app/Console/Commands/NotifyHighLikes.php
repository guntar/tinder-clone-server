<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\NotificationSent;
use App\Enums\ActionType;
use App\Enums\NotificationType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class NotifyHighLikes extends Command
{
    protected $signature = 'notify:high-likes';
    protected $description = 'Send email to admin for users with more than 50 likes who have not been notified yet';

    public function handle()
    {
        $users = User::withCount(['likesReceived' => fn($q) => $q->where('status', ActionType::LIKE)])->get();

        $usersToNotify = $users->filter(fn($user) =>
            $user->likes_received_count >= 50 &&
            !NotificationSent::where('user_id', $user->id)
                              ->where('type', NotificationType::LIKE_THRESHOLD)
                              ->exists()
        );

        $emailTo = config('app.email');

        foreach ($usersToNotify as $user) {
            Mail::raw("User {$user->name} (ID: {$user->id}) reached {$user->likes_received_count} likes.", fn($message) =>
                $message->to($emailTo)->subject('User reached 50+ likes')
            );

            NotificationSent::create([
                'user_id' => $user->id,
                'type' => NotificationType::LIKE_THRESHOLD,
                'sent_at' => now(),
            ]);
        }

        $this->info('Emails sent to admin for users with >50 likes.');
    }
}