<?php

// Clinic contact details used on the website, in emails and in PDFs.
// Override them in .env; empty values fall back to these defaults.
return [
    'name' => env('CLINIC_NAME') ?: 'Clinic Al Adarissa',
    'address' => env('CLINIC_ADDRESS') ?: 'OUED FES, Fes, Morocco',
    'phone' => env('CLINIC_PHONE') ?: '(+212) 615485601',
    'email' => env('CLINIC_EMAIL') ?: 'stagechu1@gmail.com',
    'website' => env('CLINIC_WEBSITE') ?: env('APP_URL'),

    // Inbox that receives appointment requests from the public form.
    'appointments_email' => env('CLINIC_APPOINTMENTS_EMAIL') ?: (env('CLINIC_EMAIL') ?: 'stagechu1@gmail.com'),
];
