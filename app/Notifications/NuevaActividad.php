<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NuevaActividad extends Notification
{
    use Queueable;

    public $mensaje;
    public $url;

    public function __construct($mensaje, $url = '#')
    {
        $this->mensaje = $mensaje;
        $this->url = $url;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'mensaje' => $this->mensaje,
            'url' => $this->url,
            'icono' => 'info' 
        ];
    }
}