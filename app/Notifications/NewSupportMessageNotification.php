<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSupportMessageNotification extends Notification
{
    use Queueable;

    public $conversation;

    public function __construct($conversation)
    {
        $this->conversation = $conversation;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $senderName = $this->conversation->user_name ?? ($this->conversation->user->name ?? 'User');

        return [
            'title' => 'New Support Message',
            'message' => "New message from {$senderName}.",
            'type' => 'support',
            'id' => $this->conversation->id,
            'url' => route('support.show', $this->conversation->id),
        ];
    }
}