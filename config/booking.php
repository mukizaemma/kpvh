<?php

return [

    // Hotel WhatsApp number that receives bookings: digits only, with country code.
    'whatsapp' => env('BOOKING_WHATSAPP', '250788316330'),

    // Where new, changed and cancelled bookings are emailed.
    // Empty means the email address saved in the admin settings page.
    'notify_email' => env('BOOKING_NOTIFY_EMAIL'),

    // Also check that the guest's email domain can really receive mail.
    'check_email_domain' => env('BOOKING_CHECK_EMAIL_DOMAIN', true),

    'timezone' => 'Africa/Kigali',

];
