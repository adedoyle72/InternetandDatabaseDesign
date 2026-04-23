<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProjectContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $project;
    public $senderName;
    public $senderEmail;
    public $senderMessage;

    public function __construct($project, $senderName, $senderEmail, $senderMessage)
    {
        $this->project = $project;
        $this->senderName = $senderName;
        $this->senderEmail = $senderEmail;
        $this->senderMessage = $senderMessage;
    }

    public function build()
    {
        return $this->subject('New message about your project: ' . $this->project->title)
                    ->view('emails.project_contact');
    }
}
