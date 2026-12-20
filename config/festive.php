<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Festive banner
    |--------------------------------------------------------------------------
    |
    | The banner shows on the public site every year from "start" to "end",
    | both days included (month-day). The season may cross into a new year.
    | Dates follow the hotel's local time, not the server's.
    |
    */

    'enabled' => env('FESTIVE_BANNER', true),

    'start' => '12-15',
    'end' => '01-15',
    'timezone' => 'Africa/Kigali',

];
