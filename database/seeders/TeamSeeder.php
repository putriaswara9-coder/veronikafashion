<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teamMembers = [
            [
                'name' => 'Tantri Latifa Hanum',
                'position' => 'Administrasi',
                'icon' => 'fa-clipboard-list',
                'description' => 'Mengelola operasional dan administrasi perusahaan',
                'email' => 'tantri@veronikafashion.com',
                'phone' => '(021) 1111-1111'
            ],
            [
                'name' => 'Dina Mardian Syahputri',
                'position' => 'Kasir',
                'icon' => 'fa-calculator',
                'description' => 'Menangani pembayaran dan keuangan pesanan',
                'email' => 'dina@veronikafashion.com',
                'phone' => '(021) 2222-2222'
            ],
            [
                'name' => 'Ilham Ginting',
                'position' => 'Logistik & Kurir',
                'icon' => 'fa-truck',
                'description' => 'Mengelola pengiriman dan logistik produk',
                'email' => 'ilham@veronikafashion.com',
                'phone' => '(021) 3333-3333'
            ],
            [
                'name' => 'Rezky Richardo',
                'position' => 'Logistik & Kurir',
                'icon' => 'fa-box',
                'description' => 'Mengelola pengemasan dan pengiriman produk',
                'email' => 'rezky@veronikafashion.com',
                'phone' => '(021) 4444-4444'
            ]
        ];

        foreach ($teamMembers as $member) {
            Team::create($member);
        }
    }
}
