<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Provider;
use App\Models\ProviderService;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\User;
use App\Models\Village;
use App\Services\RatingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndProviderSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // Admin default account
        $admin = User::firstOrCreate(
            ['email' => 'admin@tangani.id'],
            [
                'name' => 'Admin TANGANI',
                'phone' => '081200000001',
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'password' => $password,
            ]
        );

        // Customer accounts
        $customerData = [
            ['name' => 'Budi Santoso', 'email' => 'budi@tangani.id', 'phone' => '081271000011', 'address' => 'Jl. Flamboyan, Ratu Agung'],
            ['name' => 'Siti Rahma', 'email' => 'siti@tangani.id', 'phone' => '081271000012', 'address' => 'Jl. Suprapto, Ratu Samban'],
            ['name' => 'Andi Pratama', 'email' => 'andi@tangani.id', 'phone' => '081271000013', 'address' => 'Jl. Sadang, Gading Cempaka'],
        ];

        $customers = [];
        foreach ($customerData as $data) {
            $customers[] = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'role' => User::ROLE_CUSTOMER,
                    'status' => User::STATUS_ACTIVE,
                    'password' => $password,
                ])
            );
        }

        $village = fn (string $name) => Village::where('name', $name)->firstOrFail();
        $cat = fn (string $name) => Category::where('name', $name)->firstOrFail();

        $providersData = [
            [
                'user' => ['name' => 'Hendra Wijaya', 'email' => 'hendra.ac@tangani.id', 'phone' => '085273110001'],
                'provider' => [
                    'business_name' => 'Sejuk Rafflesia AC',
                    'description' => 'Spesialis cuci, servis, bongkar pasang, dan isi freon AC rumah maupun kantor di seluruh Kota Bengkulu. Berpengalaman lebih dari 8 tahun dengan pengerjaan rapi dan bergaransi cek ulang.',
                    'business_address' => 'Jl. Mahakam Raya No. 14',
                    'village' => 'Lingkar Barat',
                    'contact_phone' => '085273110001',
                    'whatsapp_number' => '085273110001',
                    'operating_hours' => 'Senin–Sabtu, 08:00–17:30',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Lingkar Barat', 'Padang Harapan', 'Cempaka Permai', 'Sawah Lebar', 'Kebun Tebeng', 'Panorama', 'Padang Nangka'],
                'services' => [
                    ['cat' => 'Servis AC', 'name' => 'Cuci AC Split 0.5–1 PK', 'desc' => 'Pembersihan indoor, outdoor, filter, dan pengecekan tekanan freon.', 'type' => 'fixed', 'min' => 75000, 'max' => null, 'unit' => 'per unit'],
                    ['cat' => 'Servis AC', 'name' => 'Isi / Tambah Freon R32/R410A', 'desc' => 'Pengisian freon sesuai kondisi kebocoran dan kapasitas PK AC.', 'type' => 'range', 'min' => 150000, 'max' => 300000, 'unit' => 'per unit'],
                    ['cat' => 'Servis AC', 'name' => 'Bongkar Pasang AC', 'desc' => 'Jasa pindah posisi atau instalasi AC baru.', 'type' => 'starting_from', 'min' => 250000, 'max' => null, 'unit' => 'per unit'],
                ],
                'reviews' => [
                    [0, 5, 'Pengerjaan sangat rapi, datang tepat waktu ke Lingkar Barat, dan AC kembali dingin maksimal.'],
                    [1, 5, 'Biaya sesuai estimasi awal, tidak ada tambahan mendadak. Ramah dan menjelaskan kondisi freon dengan jelas.'],
                    [2, 4, 'Bagus dan cepat, cuma sedikit antre saat akhir pekan. Tetap direkomendasikan!'],
                ],
            ],
            [
                'user' => ['name' => 'Riko Saputra', 'email' => 'riko.listrik@tangani.id', 'phone' => '085273110002'],
                'provider' => [
                    'business_name' => 'Terang Jaya Listrik',
                    'description' => 'Melayani instalasi listrik rumah baru, perbaikan korsleting, tambah daya panel MCB, hingga pemasangan lampu dan stop kontak untuk wilayah Kota Bengkulu.',
                    'business_address' => 'Jl. Letjen Suprapto No. 88',
                    'village' => 'Padang Jati',
                    'contact_phone' => '085273110002',
                    'whatsapp_number' => '085273110002',
                    'operating_hours' => 'Setiap Hari, 07:30–20:00',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Padang Jati', 'Anggut Atas', 'Anggut Bawah', 'Penurunan', 'Kebun Dahri', 'Lempuing', 'Nusa Indah', 'Tanah Patah'],
                'services' => [
                    ['cat' => 'Tukang Listrik', 'name' => 'Pengecekan Korsleting & Arus Bocor', 'desc' => 'Pengecekan jalur listrik dan panel MCB menggunakan alat ukur.', 'type' => 'fixed', 'min' => 100000, 'max' => null, 'unit' => 'per kunjungan'],
                    ['cat' => 'Tukang Listrik', 'name' => 'Instalasi Titik Lampu / Stop Kontak', 'desc' => 'Jasa tarik kabel dan pasang titik baru (belum termasuk material).', 'type' => 'range', 'min' => 60000, 'max' => 120000, 'unit' => 'per titik'],
                    ['cat' => 'Tukang Listrik', 'name' => 'Perakitan Panel MCB', 'desc' => 'Rapikan kabel panel dan penggantian MCB pengaman.', 'type' => 'starting_from', 'min' => 200000, 'max' => null, 'unit' => 'per paket'],
                ],
                'reviews' => [
                    [0, 5, 'Korsleting di rumah langsung teratasi dalam 1 jam. Penjelasan teknisnya mudah dimengerti.'],
                    [1, 4, 'Kerjaan rapi dan aman, harga wajar untuk instalasi tambahan 4 titik lampu.'],
                ],
            ],
            [
                'user' => ['name' => 'Darmawan', 'email' => 'darma.ledeng@tangani.id', 'phone' => '085273110003'],
                'provider' => [
                    'business_name' => 'Tirta Lancar Plumbing',
                    'description' => 'Ahli perbaikan pipa bocor, saluran kamar mandi mampet, servis pompa air, dan pemasangan tandon air rumah tangga.',
                    'business_address' => 'Jl. P. Natadirja KM 6',
                    'village' => 'Jalan Gedang',
                    'contact_phone' => '085273110003',
                    'whatsapp_number' => '085273110003',
                    'operating_hours' => 'Senin–Minggu, 08:00–18:00',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Jalan Gedang', 'Padang Harapan', 'Lingkar Barat', 'Lingkar Timur', 'Dusun Besar', 'Jembatan Kecil', 'Pagar Dewa', 'Bumi Ayu'],
                'services' => [
                    ['cat' => 'Tukang Ledeng', 'name' => 'Perbaikan Pipa / Kran Bocor', 'desc' => 'Penanganan kebocoran pipa air bersih atau penggantian kran.', 'type' => 'range', 'min' => 80000, 'max' => 200000, 'unit' => 'per titik'],
                    ['cat' => 'Servis Pompa Air', 'name' => 'Servis Pompa Air Mati / Lemah', 'desc' => 'Cek kapasitor, impeler, dan gulungan dinamo pompa sumur.', 'type' => 'starting_from', 'min' => 90000, 'max' => null, 'unit' => 'per unit'],
                    ['cat' => 'Saluran Mampet', 'name' => 'Pelancaran Saluran WC / Wastafel', 'desc' => 'Pembersihan sumbatan pipa pembuangan tanpa bongkar keramik.', 'type' => 'range', 'min' => 120000, 'max' => 250000, 'unit' => 'per kunjungan'],
                ],
                'reviews' => [
                    [2, 5, 'Saluran wastafel mampet berhari-hari beres tanpa bongkar. Mantap!'],
                    [0, 4, 'Pompa air kembali kencang. Harga transparan dari awal.'],
                ],
            ],
            [
                'user' => ['name' => 'Fajar Hidayat', 'email' => 'fajar.elektro@tangani.id', 'phone' => '085273110004'],
                'provider' => [
                    'business_name' => 'Bengkel Dingin Bengkulu',
                    'description' => 'Fokus perbaikan kulkas 1–2 pintu, freezer, showcase, dan mesin cuci berbagai merek. Siap kunjungan ke rumah pelanggan.',
                    'business_address' => 'Jl. WR Supratman No. 22',
                    'village' => 'Kandang Limun',
                    'contact_phone' => '085273110004',
                    'whatsapp_number' => '085273110004',
                    'operating_hours' => 'Senin–Sabtu, 08:30–17:00',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Kandang Limun', 'Bentiring', 'Bentiring Permai', 'Pematang Gubernur', 'Rawa Makmur', 'Beringin Raya', 'Semarang', 'Surabaya'],
                'services' => [
                    ['cat' => 'Servis Kulkas', 'name' => 'Cek & Perbaikan Kulkas Tidak Dingin', 'desc' => 'Diagnosa kompresor, thermostat, atau kebocoran pipa freon kulkas.', 'type' => 'starting_from', 'min' => 100000, 'max' => null, 'unit' => 'per unit'],
                    ['cat' => 'Servis Mesin Cuci', 'name' => 'Servis Mesin Cuci 1–2 Tabung', 'desc' => 'Perbaikan pengering, drain motor, modul, dan vanbelt.', 'type' => 'range', 'min' => 85000, 'max' => 250000, 'unit' => 'per unit'],
                ],
                'reviews' => [
                    [1, 5, 'Kulkas 2 pintu saya normal lagi, tidak perlu beli baru. Sangat terbantu!'],
                    [2, 3, 'Perbaikan berhasil, hanya jadwal kunjungan agak molor 1 jam dari janji.'],
                ],
            ],
            [
                'user' => ['name' => 'Arif Kurniawan', 'email' => 'arif.komputer@tangani.id', 'phone' => '085273110005'],
                'provider' => [
                    'business_name' => 'Rafflesia Tech Solution',
                    'description' => 'Layanan servis laptop, perakitan PC, instalasi ulang OS, perbaikan printer, serta pemasangan jaringan WiFi dan CCTV untuk rumah & kos.',
                    'business_address' => 'Jl. Kalimantan No. 45',
                    'village' => 'Rawa Makmur',
                    'contact_phone' => '085273110005',
                    'whatsapp_number' => '085273110005',
                    'operating_hours' => 'Senin–Sabtu, 09:00–20:00',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Rawa Makmur', 'Rawa Makmur Permai', 'Kandang Limun', 'Bentiring', 'Sawah Lebar', 'Sawah Lebar Baru', 'Kampung Kelawi'],
                'services' => [
                    ['cat' => 'Servis Laptop & PC', 'name' => 'Install Ulang & Tuning Performa', 'desc' => 'Backup data ringan, instalasi driver, dan optimasi sistem.', 'type' => 'fixed', 'min' => 100000, 'max' => null, 'unit' => 'per unit'],
                    ['cat' => 'Servis Printer', 'name' => 'Perbaikan Printer & Reset Inkpad', 'desc' => 'Cleaning head, tarik kertas macet, dan penggantian selang infus.', 'type' => 'range', 'min' => 75000, 'max' => 180000, 'unit' => 'per unit'],
                    ['cat' => 'Instalasi WiFi & CCTV', 'name' => 'Pemasangan CCTV Paket Rumah', 'desc' => 'Jasa pasang kamera CCTV dan setting pantau lewat HP.', 'type' => 'starting_from', 'min' => 175000, 'max' => null, 'unit' => 'per titik'],
                ],
                'reviews' => [
                    [0, 5, 'Laptop lemot jadi ngebut setelah upgrade SSD dan install ulang. Harga mahasiswa!'],
                ],
            ],
            [
                'user' => ['name' => 'Slamet Riyadi', 'email' => 'slamet.bangunan@tangani.id', 'phone' => '085273110006'],
                'provider' => [
                    'business_name' => 'Karya Amanah Bangunan',
                    'description' => 'Menerima pekerjaan perbaikan atap bocor, pemasangan keramik, pengecatan rumah, dan renovasi kecil area Selebar serta sekitarnya.',
                    'business_address' => 'Jl. Depati Payung Negara No. 9',
                    'village' => 'Pagar Dewa',
                    'contact_phone' => '085273110006',
                    'whatsapp_number' => '085273110006',
                    'operating_hours' => 'Senin–Sabtu, 08:00–17:00',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Pagar Dewa', 'Sukarami', 'Betungan', 'Bumi Ayu', 'Pekan Sabtu', 'Sumur Dewa', 'Kandang', 'Kandang Mas'],
                'services' => [
                    ['cat' => 'Tukang Bangunan', 'name' => 'Perbaikan Atap & Dak Bocor', 'desc' => 'Waterproofing dan penggantian genteng/seng rusak.', 'type' => 'starting_from', 'min' => 150000, 'max' => null, 'unit' => 'per kunjungan'],
                    ['cat' => 'Tukang Cat', 'name' => 'Jasa Pengecatan Dinding Interior', 'desc' => 'Pengecatan rapi 2 lapis (tidak termasuk bahan cat).', 'type' => 'range', 'min' => 25000, 'max' => 45000, 'unit' => 'per meter'],
                ],
                'reviews' => [
                    [2, 5, 'Atap dapur tidak bocor lagi saat hujan deras. Pekerjaan bersih dan disiplin.'],
                    [1, 4, 'Cat dinding rata dan rapi. Komunikasi lewat WhatsApp cepat dibalas.'],
                ],
            ],
            [
                'user' => ['name' => 'Yoga Mahendra', 'email' => 'yoga.motor@tangani.id', 'phone' => '085273110007'],
                'provider' => [
                    'business_name' => 'Bengkel Panggilan Bencoolen',
                    'description' => 'Layanan darurat mogok motor, ganti aki, dan servis ringan panggilan ke rumah atau lokasi mogok di pusat Kota Bengkulu.',
                    'business_address' => 'Jl. Ahmad Yani No. 31',
                    'village' => 'Pasar Baru',
                    'contact_phone' => '085273110007',
                    'whatsapp_number' => '085273110007',
                    'operating_hours' => 'Setiap Hari, 07:00–21:00',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Pasar Baru', 'Malabero', 'Bajak', 'Jitra', 'Kampung Bali', 'Tengah Padang', 'Pondok Besi', 'Kebun Ros', 'Pasar Melintang'],
                'services' => [
                    ['cat' => 'Servis Motor Panggilan', 'name' => 'Servis Ringan & Ganti Oli Panggilan', 'desc' => 'Cek busi, rem, rantai/CVT ringan, dan penggantian oli.', 'type' => 'fixed', 'min' => 65000, 'max' => null, 'unit' => 'per unit'],
                    ['cat' => 'Ganti Aki & Ban', 'name' => 'Jasa Jumper / Pasang Aki Baru', 'desc' => 'Penanganan cepat kendaraan susah starter di lokasi.', 'type' => 'range', 'min' => 50000, 'max' => 100000, 'unit' => 'per kunjungan'],
                ],
                'reviews' => [],
            ],
            [
                'user' => ['name' => 'Nadia Putri', 'email' => 'nadia.clean@tangani.id', 'phone' => '085273110008'],
                'provider' => [
                    'business_name' => 'Bersih Rapi Bengkulu',
                    'description' => 'Teknisi baru untuk jasa bersih rumah, kamar kos, dan cuci sofa/springbed dengan peralatan vakum modern.',
                    'business_address' => 'Jl. Putri Gading Cempaka No. 5',
                    'village' => 'Penurunan',
                    'contact_phone' => '085273110008',
                    'whatsapp_number' => '085273110008',
                    'operating_hours' => 'Senin–Minggu, 08:00–16:30',
                    'status' => Provider::STATUS_PUBLISHED,
                ],
                'areas' => ['Penurunan', 'Kebun Geran', 'Padang Jati', 'Lingkar Barat', 'Padang Harapan', 'Panorama', 'Timur Indah', 'Sawah Lebar'],
                'services' => [
                    ['cat' => 'Bersih Rumah & Kos', 'name' => 'Deep Cleaning Kamar Kos', 'desc' => 'Sapu, pel, bersihkan kamar mandi, dan lap perabot.', 'type' => 'fixed', 'min' => 95000, 'max' => null, 'unit' => 'per paket'],
                    ['cat' => 'Cuci Sofa & Kasur', 'name' => 'Cuci Springbed / Sofa Ekstraksi', 'desc' => 'Angkat noda dan debu tungau menggunakan cairan ramah lingkungan.', 'type' => 'starting_from', 'min' => 120000, 'max' => null, 'unit' => 'per unit'],
                ],
                // Deliberately 0 reviews to showcase fair cold-start handling in FR-08 / FR-09
                'reviews' => [],
            ],
        ];

        $ratingService = app(RatingService::class);
        $sampleReviewForReport = null;

        foreach ($providersData as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['user']['email']],
                [
                    'name' => $item['user']['name'],
                    'phone' => $item['user']['phone'],
                    'role' => User::ROLE_TECHNICIAN,
                    'status' => User::STATUS_ACTIVE,
                    'password' => $password,
                ]
            );

            $homeVillage = $village($item['provider']['village']);

            $provider = Provider::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $item['provider']['business_name'],
                    'slug' => Provider::generateUniqueSlug($item['provider']['business_name']),
                    'description' => $item['provider']['description'],
                    'business_address' => $item['provider']['business_address'],
                    'village_id' => $homeVillage->id,
                    'contact_phone' => $item['provider']['contact_phone'],
                    'whatsapp_number' => $item['provider']['whatsapp_number'],
                    'operating_hours' => $item['provider']['operating_hours'],
                    'status' => $item['provider']['status'],
                ]
            );

            $areaIds = collect($item['areas'])->map(fn ($name) => $village($name)->id)->all();
            $provider->serviceAreas()->syncWithoutDetaching($areaIds);

            if ($provider->services()->count() === 0) {
                foreach ($item['services'] as $svc) {
                    ProviderService::create([
                        'provider_id' => $provider->id,
                        'category_id' => $cat($svc['cat'])->id,
                        'name' => $svc['name'],
                        'description' => $svc['desc'],
                        'price_type' => $svc['type'],
                        'price_min' => $svc['min'],
                        'price_max' => $svc['max'],
                        'price_unit' => $svc['unit'],
                        'is_available' => true,
                    ]);
                }
            }

            foreach ($item['reviews'] as [$customerIndex, $rating, $comment]) {
                $review = Review::firstOrCreate(
                    [
                        'provider_id' => $provider->id,
                        'user_id' => $customers[$customerIndex]->id,
                    ],
                    [
                        'rating' => $rating,
                        'comment' => $comment,
                        'status' => Review::STATUS_VISIBLE,
                    ]
                );

                if (! $sampleReviewForReport && $rating === 3) {
                    $sampleReviewForReport = $review;
                }
            }

            $ratingService->recalculate($provider);
        }

        // Sample pending review report so Admin moderation panel can be explored right away
        if ($sampleReviewForReport && ! ReviewReport::where('review_id', $sampleReviewForReport->id)->exists()) {
            ReviewReport::create([
                'review_id' => $sampleReviewForReport->id,
                'reporter_id' => $sampleReviewForReport->provider->user_id,
                'reason_category' => 'other',
                'reason_detail' => 'Mohon admin meninjau komentar terkait ketepatan waktu kunjungan karena sebelumnya sudah diinformasikan.',
                'status' => ReviewReport::STATUS_PENDING,
            ]);
        }

        // Keep unused variable check happy
        unset($admin);
    }
}
