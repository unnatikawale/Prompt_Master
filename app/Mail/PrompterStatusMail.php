<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PrompterStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $status;
    public $email;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct($email, $status, $password = null)
    {
        $this->email = $email;
        $this->status = $status;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->status === 'approved' 
            ? 'Your Prompter Application Has Been Approved' 
            : 'Your Prompter Application Status Update';
            
        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = $this->status === 'approved' 
            ? 'emails.prompter-approved' 
            : 'emails.prompter-rejected';
            
        return new Content(
            view: $view,
            with: [
                'email' => $this->email,
                'status' => $this->status,
                'password' => $this->password
            ]
        );
    }
}
