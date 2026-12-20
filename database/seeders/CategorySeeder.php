<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'icon' => 'bi-snow',
                'description' => 'Perbaikan dan perawatan AC, kulkas, mesin cuci, dan perangkat elektronik rumah tangga.',
                'children' => ['Servis AC', 'Servis Kulkas', 'Servis Mesin Cuci', 'Servis TV & Audio'],
            ],
            [
                'name' => 'Bangunan & Listrik',
                'icon' => 'bi-lightning-charge',
                'description' => 'Instalasi listrik, perbaikan atap, cat dinding, dan renovasi bangunan.',
                'children' => ['Tukang Listrik', 'Tukang Bangunan', 'Tukang Cat', 'Tukang Kayu & Pintu'],
            ],
            [
                'name' => 'Plumbing & Air',
                'icon' => 'bi-droplet',
                'description' => 'Perbaikan pipa bocor, pompa air, tandon, dan saluran mampet.',
                'children' => ['Tukang Ledeng', 'Servis Pompa Air', 'Saluran Mampet', 'Instalasi Tandon & Filter'],
            ],
            [
                'name' => 'Komputer & Jaringan',
                'icon' => 'bi-laptop',
                'description' => 'Servis laptop, PC, printer, instalasi WiFi, dan CCTV.',
                'children' => ['Servis Laptop & PC', 'Servis Printer', 'Instalasi WiFi & CCTV'],
            ],
            [
                'name' => 'Otomotif',
                'icon' => 'bi-car-front',
                'description' => 'Perbaikan panggilan untuk sepeda motor, mobil, dan aki kendaraan.',
                'children' => ['Servis Motor Panggilan', 'Servis Mobil Panggilan', 'Ganti Aki & Ban'],
            ],
            [
                'name' => 'Kebersihan & Rumah',
                'icon' => 'bi-house-heart',
                'description' => 'Jasa cuci sofa, bersih rumah, dan perawatan taman.',
                'children' => ['Bersih Rumah & Kos', 'Cuci Sofa & Kasur', 'Perawatan Taman'],
            ],
        ];

        foreach ($categories as $item) {
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'parent_id' => null,
                    'name' => $item['name'],
                    'icon' => $item['icon'],
                    'description' => $item['description'],
                    'is_active' => true,
                ]
            );

            foreach ($item['children'] as $childName) {
                Category::firstOrCreate(
                    ['slug' => Str::slug($childName)],
                    [
                        'parent_id' => $parent->id,
                        'name' => $childName,
                        'icon' => $item['icon'],
                        'description' => "Layanan {$childName} di wilayah Kota Bengkulu.",
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
