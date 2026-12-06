<?php

return [

    'name' => env('SITE_NAME', 'Angga Saputra'),

    'role' => env('SITE_ROLE', 'Profesional Manufaktur Elektromedis · Mahasiswa Universitas Ciputra'),

    'tagline' => 'Menghubungkan rekayasa perangkat elektromedik dengan pengalaman web yang cepat, rapi, dan berpusat pada pengguna.',

    'bio' => 'Profesional di bidang industri manufaktur elektromedis yang saat ini melanjutkan kuliah di Universitas Ciputra.',

    'location' => 'Surabaya, Indonesia',

    'email' => env('SITE_EMAIL', 'angga.saputra@example.com'),

    'availability' => 'Terbuka untuk proyek freelance & kolaborasi',

    'socials' => [
        [
            'label' => 'GitHub',
            'url' => env('SITE_GITHUB', 'https://github.com/anggasaputra'),
            'icon' => 'github',
        ],
        [
            'label' => 'LinkedIn',
            'url' => env('SITE_LINKEDIN', 'https://www.linkedin.com/in/anggasaputra'),
            'icon' => 'linkedin',
        ],
        [
            'label' => 'Instagram',
            'url' => env('SITE_INSTAGRAM', 'https://instagram.com/anggasaputra'),
            'icon' => 'instagram',
        ],
    ],

];
