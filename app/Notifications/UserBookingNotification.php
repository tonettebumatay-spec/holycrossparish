<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserBookingNotification extends Notification
{
    use Queueable;

    public $title;
    public $message;
    public $appointmentId;

    public function __construct($title, $message, $appointmentId)
    {
        $this->title = $title;
        $this->message = $message;
        $this->appointmentId = $appointmentId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'type' => 'booking',
            'id' => $this->appointmentId,
            'url' => route('appointments.index'), // O kung saan mo gusto pumunta pag clinick
        ];
    }
}