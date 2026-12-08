<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Notifikasi dalam aplikasi (disimpan di tabel notifications). Data: ikon, tone, judul, pesan, url. */
class KlinikNotification extends Notification
{
    public function __construct(public array $data)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return $this->data;
    }
}
