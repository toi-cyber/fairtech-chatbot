<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Mail\Mailable;

class CustomVerifyEmail extends VerifyEmail
{
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new Mailable)
        ->to($notifiable->email) //送り先のメールアドレスがあるカラムを指定
        ->subject('【Legal AI】本人確認と仮登録完了メール')
        ->view('emails.verify_email')
        ->with([
            'verify_url' => $verificationUrl,
            'contact_url' => config('app.url'),
            'contact_mail' => config('mail.from.address')
        ]);
    }
}
