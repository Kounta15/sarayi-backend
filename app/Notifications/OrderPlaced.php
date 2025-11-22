<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OrderPlaced extends Notification
{
    use Queueable;

    public function __construct(
        public string $code,
        public int $total,
        public ?string $customerName = null
    ) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle commande reçue · '.$this->code)
            ->greeting('Bonjour'.($this->customerName ? ' '.$this->customerName : ''))
            ->line('Votre commande a été enregistrée.')
            ->line('Code : '.$this->code)
            ->line('Total : '.number_format($this->total, 0, ',', ' ').' FCFA')
            ->action('Suivre ma commande', route('orders.track', $this->code))
            ->line('Merci d’avoir commandé chez ISI-FOOD !');
    }
}
