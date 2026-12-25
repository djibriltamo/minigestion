<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Order $order)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Commande {$this->order->reference} : {$this->order->status->label()}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Le statut de votre commande {$this->order->reference} est maintenant : {$this->order->status->label()}.")
            ->action('Voir mes commandes', route('orders.index'))
            ->line("Merci d'utiliser notre application et de nous faire confiance.");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => "Commande {$this->order->reference} : {$this->order->status->label()}",
            'url' => route('orders.index'),
        ];
    }
}
