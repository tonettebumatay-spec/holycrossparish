<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCertificateRequestNotification extends Notification
{
    use Queueable;

    public $certificate;
    public string $source;

    public function __construct($certificate, string $source = 'web')
    {
        $this->certificate = $certificate;
        $this->source = $source;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $requesterName = $this->certificate->full_name ?? 'User';
        $certType = $this->certificate->certificate_type ?? 'Certificate';
        $title = $this->source === 'app'
            ? 'New Certificate Request (App)'
            : 'New Certificate Request';

        return [
            'title' => $title,
            'message' => "{$requesterName} requested a {$certType} certificate.",
            'type' => 'certificate',
            'id' => $this->certificate->id,
            'url' => route('certificates.index'),
        ];
    }
}