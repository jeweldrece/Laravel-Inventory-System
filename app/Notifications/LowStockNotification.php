<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    protected $product;

    /**
     * Create a new notification instance.
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Notification channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail message.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⚠ Low Stock Alert')
            ->greeting('Hello!')
            ->line('A product has reached its minimum stock level.')
            ->line('Product: ' . $this->product->product_name)
            ->line('Category: ' . $this->product->category)
            ->line('Current Stock: ' . $this->product->stock)
            ->line('Minimum Stock: ' . $this->product->minimum_stock)
            ->action('Open Inventory System', url('/products'))
            ->line('Please restock this item as soon as possible.');
    }

    /**
     * Array representation.
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}