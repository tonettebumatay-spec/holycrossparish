<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification
{
    use Queueable;

    public $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'New Appointment Request',
            'message' => "{$this->appointment->user_name} requested a {$this->appointment->service_type}.",
            'type' => 'appointment',
            'id' => $this->appointment->id,
            'url' => route('appointments.index') // Link papunta sa page
        ];
    }
}