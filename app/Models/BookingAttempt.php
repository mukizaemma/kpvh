<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A booking the guest submitted but the website did not accept.
 */
class BookingAttempt extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['contacted_at' => 'datetime'];

    public function followUpLink(): ?string
    {
        $link = (new Reservation(['phone' => $this->phone]))->guestWhatsappLink();
        $text = 'Hello '.trim((string) $this->names).', this is Kivu Peace View Hotel. We saw that your booking on our website did not go through. Can we help you finish it?';

        return $link ? $link.'?text='.rawurlencode($text) : null;
    }
}
