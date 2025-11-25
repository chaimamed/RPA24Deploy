<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $title;
    public array $lines;
    public ?string $actionText;
    public ?string $actionUrl;

    public function __construct(
        string $subject,
        string $title,
        array $lines = [],
        ?string $actionText = null,
        ?string $actionUrl = null
    ){
        $this->subject($subject);
        $this->title = $title;
        $this->lines = $lines;
        $this->actionText = $actionText;
        $this->actionUrl  = $actionUrl;
    }

    public function build()
    {
        return $this->view('emails.notification')
                    ->with([
                        'title'      => $this->title,
                        'lines'      => $this->lines,
                        'actionText' => $this->actionText,
                        'actionUrl'  => $this->actionUrl,
                    ]);
    }
}