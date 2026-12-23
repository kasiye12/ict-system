<?php
namespace App\Notifications;

use App\Models\InventoryItem;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LowStockNotification extends Notification
{
    use Queueable;

    public $item;

    public function __construct(InventoryItem $item)
    {
        $this->item = $item;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⚠️ Low Stock Alert: ' . $this->item->name)
            ->greeting('Attention ' . $notifiable->name . ',')
            ->line('The following item has dropped below its minimum stock level.')
            ->line('**Item:** ' . $this->item->name . ' (' . $this->item->item_code . ')')
            ->line('**Current Stock:** ' . $this->item->qty_on_hand . ' ' . $this->item->unit)
            ->line('**Minimum Required:** ' . $this->item->min_stock)
            ->action('View Inventory', route('inventory.show', $this->item))
            ->line('Please initiate a purchase request to replenish this item.');
    }
}
