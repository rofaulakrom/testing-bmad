<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'Migrasi Infrastruktur Telkomsel',
                'client_name' => 'Telkomsel',
                'category' => 'Cloud Migration',
                'description' => 'Migrasi infrastruktur data pelanggan secara masif ke arsitektur cloud terpusat tanpa mengalami downtime, mengoptimalkan kecepatan akses hingga 40%.',
            ],
            [
                'title' => 'Sistem Keamanan Siber BSSN',
                'client_name' => 'Badan Siber dan Sandi Negara',
                'category' => 'Cyber Security',
                'description' => 'Pengembangan dan implementasi platform pertahanan siber zero-trust untuk melindungi jaringan data nasional dari serangan tingkat tinggi (APT).',
            ],
            [
                'title' => 'Platform E-Procurement BUMN',
                'client_name' => 'Kementerian BUMN',
                'category' => 'Software Development',
                'description' => 'Pembuatan sistem pengadaan barang terintegrasi untuk seluruh BUMN dengan teknologi blockchain untuk menjamin transparansi dan keamanan transaksi.',
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::create([
                'title' => $portfolio['title'],
                'slug' => Str::slug($portfolio['title']),
                'client_name' => $portfolio['client_name'],
                'category' => $portfolio['category'],
                'description' => $portfolio['description'],
            ]);
        }
    }
}
