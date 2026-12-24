<?php
namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewTicketNotification extends Notification
{
    use Queueable;

    public $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New help desk request',
            'message' => $this->ticket->ticket_no . ' was submitted by ' . $this->ticket->requester->name . ' and is waiting for review.',
            'url' => route('tickets.show', $this->ticket),
            'type' => 'ticket_created',
            'ticket_id' => $this->ticket->id,
            'ticket_no' => $this->ticket->ticket_no,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚨 New Ticket: ' . $this->ticket->ticket_no . ' - ' . ucfirst($this->ticket->priority))
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A new support ticket has been submitted by ' . $this->ticket->requester->name . '.')
            ->line('**Category:** ' . $this->ticket->category->name)
            ->line('**Description:** ' . $this->ticket->description)
            ->action('View & Assign Ticket', route('tickets.show', $this->ticket))
            ->line('Please resolve this as soon as possible to maintain our SLA.');
    }
}
