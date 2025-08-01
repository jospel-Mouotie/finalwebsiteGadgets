<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $emailSubject;  // Renommé pour plus de clarté
    public $name;
    public $phone;
    public $email;
    public $items;
    public $total;

  public function __construct($subject, $name, $phone, $email, $items, $total, $whatsappLink)
{
    $this->subject = $subject;
    $this->name = $name;
    $this->phone = $phone;
    $this->email = $email;
    $this->items = $items;
    $this->total = $total;
    $this->whatsappLink = $whatsappLink; // Ajoutez cette ligne
}

public function build()
{
    return $this->subject($this->subject)
                ->view('emails.order-notification')
                ->with([
                    'emailSubject' => $this->subject,
                    'name' => $this->name,
                    'phone' => $this->phone,
                    'email' => $this->email,
                    'items' => $this->items,
                    'total' => $this->total,
                    'whatsappLink' => $this->whatsappLink // Ajoutez cette ligne
                ]);
}
}
