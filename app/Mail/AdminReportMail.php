<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectLine;
    public $data;
    public $attachment;

    public function __construct($subject, $data, $attachment = null)
    {
        $this->subjectLine = $subject;
        $this->data = $data;
        $this->attachment = $attachment;
    }

    public function build()
    {
        $email = $this->subject($this->subjectLine)
                      ->view('emails.admin-notification')
                      ->with(['data' => $this->data]);

        if ($this->attachment) {
            $email->attach($this->attachment);
        }

        return $email;
    }
}
