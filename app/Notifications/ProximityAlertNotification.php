<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProximityAlertNotification extends Notification
{
    use Queueable;

    public $log;

    public function __construct($log)
    {
        $this->log = $log;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => '🚚 Delivery within ' . $this->log->distance . ' meters!',
            'delivery_lat' => $this->log->delivery_lat,
            'delivery_lng' => $this->log->delivery_lng,
            'distance' => $this->log->distance,
        ];
    }
}
