<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Paket 500 Watt',
                'watt' => 500,
                'price' => 350000,
                'description' => 'Cocok untuk: Arisan, Pengajian Kecil, Rapat RT/RW',
                'specs' => json_encode(['2 Speaker Aktif', '2 Mic Wireless', 'Mixer 4 Channel', 'Operator 4 Jam']),
                'image' => null,
            ],
            [
                'name' => 'Paket 1.000 Watt',
                'watt' => 1000,
                'price' => 500000,
                'description' => 'Cocok untuk: Ulang Tahun, Syukuran, Acara Kantor',
                'specs' => json_encode(['4 Speaker Aktif', '3 Mic Wireless', 'Mixer 8 Channel', 'Operator 6 Jam']),
                'image' => null,
            ],
            [
                'name' => 'Paket 2.000 Watt',
                'watt' => 2000,
                'price' => 750000,
                'description' => 'Cocok untuk: Pernikahan Kecil, Seminar, Workshop',
                'specs' => json_encode(['6 Speaker + 2 Sub', '4 Mic Wireless', 'Mixer 12 Channel', 'Operator Full Day']),
                'image' => null,
            ],
            [
                'name' => 'Paket 5.000 Watt',
                'watt' => 5000,
                'price' => 1500000,
                'description' => 'Cocok untuk: Hajatan, Pernikahan, Event Kampus',
                'specs' => json_encode(['8 Speaker Line Array', '4 Subwoofer 15"', '6 Mic Wireless', 'Mixer Digital 16 Ch']),
                'image' => null,
            ],
            [
                'name' => 'Paket 10.000 Watt',
                'watt' => 10000,
                'price' => 3000000,
                'description' => 'Cocok untuk: Konser Kecil, Festival, Karnaval',
                'specs' => json_encode(['12 Speaker Line Array', '6 Subwoofer 18"', '8 Mic Wireless Premium', 'Mixer Digital 24 Ch']),
                'image' => null,
            ],
            [
                'name' => 'Paket 20.000 Watt',
                'watt' => 20000,
                'price' => 6000000,
                'description' => 'Cocok untuk: Konser Besar, Event Kota, Pameran',
                'specs' => json_encode(['20 Speaker Line Array', '10 Subwoofer 18"', '12 Mic + Instrument', 'Mixer Digital 32 Ch']),
                'image' => null,
            ],
            [
                'name' => 'Paket 30.000 Watt',
                'watt' => 30000,
                'price' => 10000000,
                'description' => 'Cocok untuk: Konser Artis, Music Festival',
                'specs' => json_encode(['30+ Speaker Profesional', '16 Subwoofer Double 18"', 'Full Band Equipment', 'Tim Teknisi 5 Orang']),
                'image' => null,
            ],
            [
                'name' => 'Paket 40.000 Watt',
                'watt' => 40000,
                'price' => 15000000,
                'description' => 'Cocok untuk: Konser Internasional, Stadium Event',
                'specs' => json_encode(['40+ Speaker Kelas Dunia', '20+ Subwoofer Premium', 'Full Production Team', 'Lighting + LED Screen']),
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
