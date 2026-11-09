<?php

use Laravel\Fortify\Features;

return [

    'guard' => 'web',
    'passwords' => 'users',
    'username' => 'email',
    'email' => 'email',
    'lowercase_usernames' => true,

    /*
    | Halaman tujuan setelah login / register berhasil.
    | Default bawaan package adalah /home (tidak ada di aplikasi ini).
    */
    'home' => '/dashboard',
    'prefix' => '',
    'domain' => null,
    'middleware' => ['web'],
    'limiters' => [
        'login' => 'login',
        'two-factor' => 'two-factor',
    ],
    'views' => true,

    /*
    | Hanya fitur yang halamannya tersedia di starter kit ini.
    | Update profil & password sudah ditangani routes/settings.php,
    | sedangkan 2FA & passkeys tidak punya halaman React di project ini.
    */
    'features' => [
        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
    ],

];
