<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $status,
        private readonly ?string $reason = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Mise à jour de votre compte Data Forum')
            ->greeting('Bonjour '.$notifiable->name);

        return match ($this->status) {
            'valide' => $message
                ->line('Votre compte Data Forum a été validé. Vous pouvez accéder à votre espace membre après avoir confirmé votre adresse e-mail.')
                ->action('Accéder à Data Forum', route('login')),
            'refuse' => $message
                ->line('Votre demande de compte Data Forum n’a pas été acceptée.')
                ->line('Motif : '.$this->reason),
            'suspendu' => $message->line('Votre compte Data Forum a été suspendu. Contactez l’équipe si vous souhaitez obtenir des précisions.'),
            default => $message->line('Votre compte Data Forum est de nouveau actif.'),
        };
    }
}
