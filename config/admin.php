<?php

// The first admin account. AdminUserSeeder reads these values,
// which come from the .env file so that they are never in the code.
return [
    'name' => env('ADMIN_NAME', 'Administrator'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
