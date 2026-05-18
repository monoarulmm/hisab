<?php

namespace App\Mail;

use App\Models\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NoticePublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $notice;

    public function __construct(Notice $notice)
    {
        $this->notice = $notice;
    }

    public function build()
    {
        return $this->subject('নতুন মেস নোটিশ: ' . $this->notice->title)
            ->view('emails.notice_notification'); // এই ভিউটি পরে তৈরি করছি
    }
}
