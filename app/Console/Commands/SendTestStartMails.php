<?php

namespace App\Console\Commands;

use App\Mail\StartTestMail;
use App\Models\TestAssignment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTestStartMails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-test-start-mails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send test link 10 minutes before scheduled time';

    /**
     * Execute the console command.
     */
public function handle()
{
    $now = now();

        Log::info('Scheduler running at ' . $now);

        $assignments = TestAssignment::where('status', 'pending')
            ->where('reminder_sent', false)
            ->whereBetween('scheduled_at', [
                $now->copy()->addMinutes(10)->subSeconds(30),
                $now->copy()->addMinutes(10)->addSeconds(30),
            ])
            ->get();

        Log::info('Assignments found: ' . $assignments->count());

        foreach ($assignments as $assignment) {
            Log::info('Sending test link to ' . $assignment->candidate->email);

            Mail::to($assignment->candidate->email)
                ->send(new StartTestMail($assignment));

            $assignment->update([
                'reminder_sent' => true,
            ]);
        }

        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
}

