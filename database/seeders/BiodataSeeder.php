<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Biodata;
use App\Models\Prestasi;

class BiodataSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama'       => 'MOCH. RAMZY  NAUFAL ENDI PUTRA',
                'email'      => 'ramzy@example.com',
                'telepon'    => '081234567890',
                'pekerjaan'  => 'Software Engineer',
                'perusahaan' => 'PT. Teknologi Maju',
                'deskripsi'  => 'Mahasiswa Teknik Informatika yang antusias di bidang web development.',
                'prestasis'  => [
                    ['judul' => 'Juara 1 Hackathon Nasional', 'institusi' => 'Kemendikbud', 'tahun' => 2024, 'keterangan' => 'Membuat aplikasi smart city'],
                    ['judul' => 'Sertifikasi Laravel', 'institusi' => 'Laracasts', 'tahun' => 2023, 'keterangan' => 'Sertifikat resmi Laravel developer'],
                ],
            ],
            [
                'nama'       => 'Budi Santoso',
                'email'      => 'budi@example.com',
                'telepon'    => '082345678901',
                'pekerjaan'  => 'Backend Developer',
                'perusahaan' => 'CV. Digital Kreatif',
                'deskripsi'  => 'Berpengalaman 3 tahun di backend dengan PHP dan Node.js.',
                'prestasis'  => [
                    ['judul' => 'Best Employee 2023', 'institusi' => 'CV. Digital Kreatif', 'tahun' => 2023, 'keterangan' => 'Karyawan terbaik semester 1'],
                    ['judul' => 'Speaker di Tech Conf', 'institusi' => 'JakartaTech', 'tahun' => 2024, 'keterangan' => 'Presentasi tentang REST API design'],
                ],
            ],
            [
                'nama'       => 'Siti Rahayu',
                'email'      => 'siti@example.com',
                'telepon'    => '083456789012',
                'pekerjaan'  => 'UI/UX Designer',
                'perusahaan' => 'Startup Inovasi',
                'deskripsi'  => 'Passionate dalam menciptakan desain yang user-friendly.',
                'prestasis'  => [
                    ['judul' => 'Juara 2 UI Design Contest', 'institusi' => 'Google Indonesia', 'tahun' => 2024, 'keterangan' => 'Desain aplikasi kesehatan'],
                ],
            ],
            [
                'nama'       => 'Ahmad Fauzi',
                'email'      => 'ahmad@example.com',
                'telepon'    => '084567890123',
                'pekerjaan'  => 'Data Analyst',
                'perusahaan' => 'PT. Data Insight',
                'deskripsi'  => 'Menganalisis data untuk mendukung keputusan bisnis.',
                'prestasis'  => [
                    ['judul' => 'Sertifikasi Data Science', 'institusi' => 'Coursera', 'tahun' => 2023, 'keterangan' => 'IBM Data Science Professional Certificate'],
                    ['judul' => 'Finalis Kompetisi Data', 'institusi' => 'Tokopedia', 'tahun' => 2024, 'keterangan' => 'Top 10 dari 500 peserta'],
                ],
            ],
        ];

        foreach ($data as $item) {
            $prestasis = $item['prestasis'];
            unset($item['prestasis']);

            $biodata = Biodata::create($item);

            foreach ($prestasis as $p) {
                $biodata->prestasis()->create($p);
            }
        }
    }
}