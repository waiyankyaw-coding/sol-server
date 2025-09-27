<?php

use Illuminate\Support\Str;

return [

    // you have this near the top:
'domain' => env('SESSION_DOMAIN', null),
'secure' => env('SESSION_SECURE_COOKIE', false),
'same_site' => env('SESSION_SAME_SITE', 'lax'),

];
