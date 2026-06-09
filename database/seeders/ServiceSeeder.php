<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Manajemen Infrastruktur Cloud',
                'short_desc' => 'Penyediaan server, migrasi data, dan keamanan jaringan berbasis cloud computing untuk perusahaan besar.',
                'full_desc' => "Layanan Manajemen Infrastruktur Cloud kami dirancang untuk memastikan operasional IT bisnis Anda berjalan 24/7 tanpa gangguan. Kami menyediakan dukungan end-to-end mulai dari strategi migrasi ke cloud, pengelolaan arsitektur multi-cloud, hingga optimasi biaya operasional server.\n\nKeuntungan:\n- Skalabilitas tanpa batas untuk menghadapi lonjakan traffic\n- Perlindungan data tingkat enterprise\n- Ketersediaan layanan (Uptime) hingga 99.99%"
            ],
            [
                'name' => 'Pengembangan Perangkat Lunak',
                'short_desc' => 'Pembuatan aplikasi web dan mobile kustom yang dirancang khusus untuk alur kerja perusahaan Anda.',
                'full_desc' => "Pengembangan Perangkat Lunak Kustom kami memfokuskan diri pada memecahkan masalah spesifik di dalam bisnis Anda yang tidak bisa diselesaikan oleh software siap pakai. Tim kami menguasai teknologi modern untuk web platform dan aplikasi seluler lintas platform.\n\nPendekatan Kami:\n- Analisis Kebutuhan Bisnis yang komprehensif\n- Proses pengembangan Agile dengan iterasi cepat\n- UI/UX yang modern dan intuitif\n- Dukungan pemeliharaan pasca-rilis"
            ],
            [
                'name' => 'Keamanan Siber Enterprise',
                'short_desc' => 'Audit keamanan komprehensif, perlindungan titik akhir, dan kepatuhan regulasi data untuk mitigasi risiko.',
                'full_desc' => "Keamanan siber bukanlah opsi, melainkan keharusan untuk skala enterprise. Layanan kami akan membantu mendeteksi, mencegah, dan merespons ancaman keamanan siber sebelum mereka merugikan bisnis Anda.\n\nLayanan Meliputi:\n- Penetration Testing & Vulnerability Assessment\n- Implementasi Zero Trust Architecture\n- Pemantauan Keamanan 24/7 (SOC)\n- Pelatihan Keamanan untuk karyawan"
            ],
        ];

        foreach ($services as $service) {
            Service::create([
                'name' => $service['name'],
                'slug' => Str::slug($service['name']),
                'short_desc' => $service['short_desc'],
                'full_desc' => $service['full_desc'],
            ]);
        }
    }
}
