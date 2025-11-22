<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class DeliveryAssigned extends Notification
{
    use Queueable;

    public function __construct(
        public string $orderCode,
        public string $customerName,
        public ?string $address
    ) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle livraison assignée · '.$this->orderCode)
            ->greeting('Bonjour')
            ->line('Une commande vient de vous être assignée.')
            ->line('Client : '.$this->customerName)
            ->line('Adresse : '.($this->address ?: '—'))
            ->line('Code commande : '.$this->orderCode)
            ->line('Merci et bonne tournée !');
    }
}
