<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\FarmerRegisteredNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendFarmerNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        $admin = User::where('role', 'admin')->first();

        if ($admin) {
            $admin->notify(new FarmerRegisteredNotification());
        }
    }
}
