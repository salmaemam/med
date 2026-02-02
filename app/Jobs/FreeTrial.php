<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class FreeTrial implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Decrement all
        User::where('free_trial_days', '>', 0)
            ->decrement('free_trial_days');

        // Disable free trial where it ended today
        User::where('free_trial_days', 0)
            ->update(['in_free_trial' => 0]);
    }
}
