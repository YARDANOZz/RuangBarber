<?php

return [

    'name' => 'Ruang Barber',
    'tagline' => 'Urban Grooming',
    'owner' => 'Ramses',
    'head_capster' => 'Dwi Maulana',
    'headline' => ['LOOK SHARP.', 'FEEL CONFIDENT.'],
    'description' => 'Ruang Barber delivers clean fades, precision haircuts, and a premium grooming experience tailored for everyday confidence.',

    'whatsapp_number' => env('RUANG_BARBER_WHATSAPP', '6281234567890'),
    'whatsapp_display' => env('RUANG_BARBER_WHATSAPP_DISPLAY', '+62 812-3456-7890'),
    'whatsapp_message' => 'Halo Ruang Barber, saya ingin booking / bertanya tentang layanan.',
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

    'services' => [
        [
            'name' => 'Signature Haircut',
            'category' => 'Potong Rambut',
            'description' => 'Konsultasi gaya, potongan presisi, dan finishing rapi sesuai bentuk wajah serta karakter Anda.',
            'image' => 'images/hero-barber.jpg',
            'position' => 'center 30%',
        ],
        [
            'name' => 'Precision Skin Fade',
            'category' => 'Fade Specialist',
            'description' => 'Gradasi fade bersih dari kulit hingga rambut dengan detail lineup yang tegas dan tahan lama.',
            'image' => 'images/services/skin-fade.jpg',
            'position' => 'center',
        ],
        [
            'name' => 'Beard Trim & Line Up',
            'category' => 'Perawatan Jenggot',
            'description' => 'Penataan jenggot, kumis, dan garis rahang menggunakan razor untuk tampilan maskulin yang terawat.',
            'image' => 'images/services/beard-trim.jpg',
            'position' => 'center',
        ],
        [
            'name' => 'Hair Wash & Styling',
            'category' => 'Styling',
            'description' => 'Cuci rambut menyegarkan dilanjutkan penataan gaya dengan produk grooming premium pilihan kami.',
            'image' => 'images/services/hair-styling.jpg',
            'position' => 'center',
        ],
        [
            'name' => 'Kids Haircut',
            'category' => 'Anak',
            'description' => 'Potongan rambut nyaman dan menyenangkan untuk buah hati, dengan barber yang sabar dan berpengalaman.',
            'image' => 'images/services/kids-haircut.jpg',
            'position' => 'center',
        ],
        [
            'name' => 'Hair Color & Treatment',
            'category' => 'Perawatan',
            'description' => 'Pewarnaan rambut pria dan perawatan kulit kepala untuk menjaga rambut tetap sehat, kuat, dan bervolume.',
            'image' => 'images/services/hair-color.jpg',
            'position' => 'center',
        ],
    ],

    'values' => [
        [
            'icon' => 'bi-scissors',
            'title' => 'Barber Berpengalaman',
            'text' => 'Tim kapster terlatih yang memahami tren modern dan teknik potong klasik.',
        ],
        [
            'icon' => 'bi-shield-check',
            'title' => 'Higienis & Steril',
            'text' => 'Peralatan disterilkan, handuk dan neck strip sekali pakai untuk setiap pelanggan.',
        ],
        [
            'icon' => 'bi-droplet-half',
            'title' => 'Produk Grooming Premium',
            'text' => 'Menggunakan dan menyediakan produk perawatan rambut pria pilihan terbaik.',
        ],
        [
            'icon' => 'bi-cup-hot',
            'title' => 'Suasana Nyaman',
            'text' => 'Interior hangat dan santai, tempat ideal untuk tampil percaya diri setiap hari.',
        ],
    ],

    'gallery' => [
        ['image' => 'images/about-interior.jpg', 'caption' => 'Barber station & interior', 'position' => 'center'],
        ['image' => 'images/services/skin-fade.jpg', 'caption' => 'Precision skin fade', 'position' => 'center'],
        ['image' => 'images/hero-barber.jpg', 'caption' => 'Signature haircut session', 'position' => 'center 30%'],
        ['image' => 'images/services/beard-trim.jpg', 'caption' => 'Beard trim & line up', 'position' => 'center'],
        ['image' => 'images/services/hair-styling.jpg', 'caption' => 'Hair wash & styling', 'position' => 'center'],
        ['image' => 'images/login-bg.jpg', 'caption' => 'Detail perlengkapan barber', 'position' => 'center 45%'],
        ['image' => 'images/services/kids-haircut.jpg', 'caption' => 'Kids haircut', 'position' => 'center'],
        ['image' => 'images/services/hair-color.jpg', 'caption' => 'Hair color & treatment', 'position' => 'center'],
    ],

];
