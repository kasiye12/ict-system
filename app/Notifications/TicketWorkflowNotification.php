<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketWorkflowNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Ticket $ticket,
        public string $title,
        public string $message,
        public string $event = 'ticket_update',
        public ?string $actorName = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'url' => route('tickets.show', $this->ticket),
            'type' => $this->event,
            'ticket_id' => $this->ticket->id,
            'ticket_no' => $this->ticket->ticket_no,
            'actor' => $this->actorName,
        ];
    }
}
