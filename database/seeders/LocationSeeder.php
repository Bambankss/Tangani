<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Data resmi 9 Kecamatan dan 67 Kelurahan Kota Bengkulu (Kemendagri).
     */
    public function run(): void
    {
        $locations = [
            'Gading Cempaka' => [
                'Cempaka Permai',
                'Jalan Gedang',
                'Lingkar Barat',
                'Padang Harapan',
                'Sido Mulyo',
            ],
            'Kampung Melayu' => [
                'Kandang',
                'Kandang Mas',
                'Muara Dua',
                'Padang Serai',
                'Sumber Jaya',
                'Teluk Sepang',
            ],
            'Muara Bangka Hulu' => [
                'Bentiring',
                'Bentiring Permai',
                'Beringin Raya',
                'Kandang Limun',
                'Pematang Gubernur',
                'Rawa Makmur',
                'Rawa Makmur Permai',
            ],
            'Ratu Agung' => [
                'Kebun Beler',
                'Kebun Kenanga',
                'Kebun Tebeng',
                'Lempuing',
                'Nusa Indah',
                'Sawah Lebar',
                'Sawah Lebar Baru',
                'Tanah Patah',
            ],
            'Ratu Samban' => [
                'Anggut Atas',
                'Anggut Bawah',
                'Anggut Dalam',
                'Belakang Pondok',
                'Kebun Dahri',
                'Kebun Geran',
                'Padang Jati',
                'Penggantungan',
                'Penurunan',
            ],
            'Selebar' => [
                'Betungan',
                'Bumi Ayu',
                'Pagar Dewa',
                'Pekan Sabtu',
                'Sukarami',
                'Sumur Dewa',
            ],
            'Singaran Pati' => [
                'Dusun Besar',
                'Jembatan Kecil',
                'Lingkar Timur',
                'Padang Nangka',
                'Panorama',
                'Timur Indah',
            ],
            'Sungai Serut' => [
                'Kampung Kelawi',
                'Pasar Bengkulu',
                'Semarang',
                'Surabaya',
                'Suka Merindu',
                'Tanjung Agung',
                'Tanjung Jaya',
            ],
            'Teluk Segara' => [
                'Bajak',
                'Berkas',
                'Jitra',
                'Kampung Bali',
                'Kebun Keling',
                'Kebun Ros',
                'Malabero',
                'Pasar Baru',
                'Pasar Melintang',
                'Pintu Batu',
                'Pondok Besi',
                'Sumur Meleleh',
                'Tengah Padang',
            ],
        ];

        foreach ($locations as $districtName => $villages) {
            $district = District::firstOrCreate(
                ['slug' => Str::slug($districtName)],
                ['name' => $districtName]
            );

            foreach ($villages as $villageName) {
                Village::firstOrCreate(
                    ['district_id' => $district->id, 'name' => $villageName],
                    ['slug' => Str::slug($districtName . '-' . $villageName)]
                );
            }
        }
    }
}
