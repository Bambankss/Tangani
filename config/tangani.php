<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Media Storage Disk
    |--------------------------------------------------------------------------
    | Use "public" for local development. In production with Supabase Storage
    | (S3-compatible API), set TANGANI_MEDIA_DISK=s3 and configure AWS_* vars.
    */
    'media_disk' => env('TANGANI_MEDIA_DISK', 'public'),

    'max_image_kb' => 2048,
    'max_service_images' => 3,

    'price_units' => [
        'per kunjungan' => 'Per Kunjungan',
        'per unit' => 'Per Unit',
        'per jam' => 'Per Jam',
        'per titik' => 'Per Titik',
        'per paket' => 'Per Paket',
        'per meter' => 'Per Meter',
        'lainnya' => 'Lainnya',
    ],

    'price_types' => [
        'fixed' => 'Harga Tetap',
        'range' => 'Rentang Harga',
        'starting_from' => 'Mulai Dari',
    ],

    'report_reasons' => [
        'spam' => 'Spam / Promosi Tidak Relevan',
        'hate_speech' => 'Ujaran Kebencian / Kata Kasar',
        'defamation' => 'Fitnah / Konten Tidak Relevan',
        'fake_review' => 'Dugaan Ulasan Palsu',
        'personal_data' => 'Memuat Data Pribadi',
        'other' => 'Lainnya',
    ],
];
