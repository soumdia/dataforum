<?php

namespace App\Notifications;

use App\Models\Soumission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionReviewed extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Soumission $soumission,
        private readonly ?string $comment,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Mise à jour de votre contribution — Data Forum')
            ->greeting('Bonjour '.$notifiable->name)
            ->line('Statut : '.$this->soumission->status_label);

        if ($this->comment !== null) {
            $message->line('Commentaire du comité : '.$this->comment);
        }

        return $message->action('Consulter ma contribution', route('contributions.show', $this->soumission));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'soumission_id' => $this->soumission->id,
            'status' => $this->soumission->status,
            'comment' => $this->comment,
            'url' => route('contributions.show', $this->soumission),
        ];
    }
}
