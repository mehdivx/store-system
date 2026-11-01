<?php
namespace App\Notifications;

use App\Support\EncryptedUrl;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $token
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $path = '/reset-password/' . rawurlencode($this->token);

        $encryptedUrl = app(EncryptedUrl::class)->encrypt(
            $path,
            [
                'email' => $notifiable->getEmailForPasswordReset(),
            ]
        );

        $url = rtrim((string) config('app.url'), '/')
            . '/'
            . $encryptedUrl;

        return (new MailMessage)
            ->subject('إعادة تعيين كلمة المرور')
            ->view('emails.reset-password', [
                'url' => $url,
            ]);
    }
}
