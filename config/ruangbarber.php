<?php

return [

    'name' => 'R&B Barbershop',
    'tagline' => 'Urban Grooming',
    'owner' => 'Ramses',
    'head_capster' => 'Dwi Maulana',
    'headline' => ['LOOK SHARP.', 'FEEL CONFIDENT.'],
    'description' => 'R&B Barbershop delivers clean fades, precision haircuts, and an unhurried urban grooming experience tailored for everyday confidence.',

    'whatsapp_number' => env('RUANG_BARBER_WHATSAPP', '6281234567890'),
    'whatsapp_display' => env('RUANG_BARBER_WHATSAPP_DISPLAY', '+62 812-3456-7890'),
    'email' => 'hello@ruangbarber.id',
    'instagram' => '@ruangbarber',

    'address' => 'Jl. Merdeka No. 88, Kec. Banda Sakti, Lhokseumawe, Aceh 24351',
    'maps_query' => '5.2362573,97.0260679',
    'maps_url' => 'https://maps.app.goo.gl/wg9FApjbnKwrDJni8',

    'opening_hours' => [
        ['day' => 'Senin - Jumat', 'hours' => '09.00 - 21.00'],
        ['day' => 'Sabtu', 'hours' => '09.00 - 22.00'],
        ['day' => 'Minggu', 'hours' => '10.00 - 20.00'],
    ],

];
