<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\TestAssignment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class StartTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public TestAssignment $assignment;
    public function __construct(TestAssignment $assignment)
    {
        $this->assignment = $assignment;
    }

    public function build()
    {
        return $this->subject('Lien pour accéder au test')
            ->view('emails.start_test');
    }

}
