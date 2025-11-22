<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public string $code,
        public string $newStatus  // recue, preparee, prete, livree, annulee
    ) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        $labels = [
            'recue' => 'Reçue',
            'preparee' => 'En préparation',
            'prete' => 'Prête',
            'livree' => 'Livrée',
            'annulee' => 'Annulée',
        ];

        return (new MailMessage)
            ->subject('Mise à jour commande · '.$this->code)
            ->greeting('Bonjour')
            ->line('Le statut de votre commande a changé.')
            ->line('Nouveau statut : '.$labels[$this->newStatus] ?? $this->newStatus)
            ->action('Voir le suivi', route('orders.track', $this->code))
            ->line('Merci pour votre confiance.');
    }
}
