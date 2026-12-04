<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SmartGate Terms and Conditions Configuration
    |--------------------------------------------------------------------------
    |
    | Incrementing the version requires all users to review and accept the
    | updated Terms and Conditions before accessing the SmartGate dashboard.
    |
    */
    'version' => env('SMARTGATE_TERMS_VERSION', '1.0'),
    'effective_date' => '2026-12-03',
];
