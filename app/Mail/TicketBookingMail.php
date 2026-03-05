<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketBookingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking; // Biến chứa thông tin vé

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('🎟️ Xác nhận đặt vé thành công - CINE TICKET')
                    ->view('emails.ticket'); // Trỏ tới file giao diện email
    }
}