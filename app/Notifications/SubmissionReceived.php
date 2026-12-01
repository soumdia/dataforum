<?php

namespace App\Notifications;

use App\Models\Soumission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionReceived extends Notification
{
    use Queueable;

    public function __construct(private readonly Soumission $soumission) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle soumission à relire — Data Forum')
            ->greeting('Bonjour '.$notifiable->name)
            ->line('Une nouvelle contribution attend une relecture.')
            ->action('Ouvrir la soumission', route('committee.submissions.show', $this->soumission));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'soumission_id' => $this->soumission->id,
            'title' => $this->soumission->title ?? $this->soumission->targetFiche?->title,
            'url' => route('committee.submissions.show', $this->soumission),
        ];
    }
}
