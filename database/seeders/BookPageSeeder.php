<?php

namespace Database\Seeders;

use App\Models\BookPage;
use Illuminate\Database\Seeder;

class BookPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['page_number' => '1', 'title' => 'Sampul', 'summary' => 'Sampul depan komik AR Project Circulation.', 'marker_code' => 'MKR-01', 'is_ar_ready' => true],
            ['page_number' => '2', 'title' => 'Daftar Isi', 'summary' => 'Peta halaman 1-54 bernuansa sci-fi biru-sian.', 'marker_code' => 'MKR-02', 'is_ar_ready' => false],
            ['page_number' => '15-16', 'title' => 'Pertukaran Gas di Paru-Paru', 'summary' => 'Difusi O2 dan CO2 di alveolus.', 'marker_code' => 'MKR-15', 'is_ar_ready' => true],
            ['page_number' => '53', 'title' => 'Bad Ending', 'summary' => 'Cabang akhir ketika homeostasis gagal.', 'marker_code' => 'MKR-53', 'is_ar_ready' => true],
            ['page_number' => '54', 'title' => 'Sampul Belakang', 'summary' => 'Penutup dan informasi marker AR.', 'marker_code' => 'MKR-54', 'is_ar_ready' => false],
        ];

        foreach ($pages as $page) {
            BookPage::updateOrCreate(['page_number' => $page['page_number']], $page);
        }
    }
}