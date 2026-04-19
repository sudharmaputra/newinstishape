<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $blogs = [
            [
                'title'      => 'Apa Itu Indeks Massa Tubuh (IMT)?',
                'short_desc' => 'Indeks Massa Tubuh (IMT) atau Body Mass Index (BMI) adalah ukuran yang digunakan untuk menilai apakah berat badan seseorang tergolong normal, kurang, atau berlebih berdasarkan tinggi badan. IMT dihitung dengan membagi berat badan (kg) dengan kuadrat tinggi badan (m²). Kemenkes menganjurkan IMT ideal untuk orang dewasa berada di rentang 18,5–24,9.',
                'url'        => 'https://p2ptm.kemkes.go.id/informasi-p2ptm/obesitas/apa-yang-dimaksud-dengan-indeks-massa-tubuh-imt',
            ],
            [
                'title'      => 'Obesitas dan Risiko Penyakit Tidak Menular',
                'short_desc' => 'Obesitas merupakan salah satu faktor risiko utama penyakit tidak menular seperti diabetes melitus tipe 2, hipertensi, dan penyakit jantung koroner. Data Riskesdas menunjukkan prevalensi obesitas di Indonesia terus meningkat setiap tahunnya. Pengendalian berat badan melalui pola makan sehat dan aktivitas fisik rutin adalah kunci pencegahan.',
                'url'        => 'https://p2ptm.kemkes.go.id/informasi-p2ptm/obesitas',
            ],
            [
                'title'      => 'Pedoman Gizi Seimbang untuk Orang Dewasa',
                'short_desc' => 'Gizi seimbang adalah susunan pangan sehari-hari yang mengandung zat gizi dalam jenis dan jumlah yang sesuai dengan kebutuhan tubuh. Kemenkes merekomendasikan konsumsi karbohidrat 50–65%, protein 10–20%, dan lemak 20–30% dari total energi harian. Pola makan "Isi Piringku" menjadi panduan visual untuk memenuhi kebutuhan gizi setiap makan.',
                'url'        => 'https://www.kemkes.go.id/artikel/view/19011500003/isi-piringku-panduan-makan-sehat-setiap-hari.html',
            ],
            [
                'title'      => 'Hipertensi: Kenali, Cegah, dan Kendalikan',
                'short_desc' => 'Hipertensi atau tekanan darah tinggi adalah kondisi ketika tekanan darah sistolik ≥140 mmHg dan/atau diastolik ≥90 mmHg. Di Indonesia, hipertensi menjadi penyebab kematian tertinggi akibat penyakit tidak menular. Pemantauan tekanan darah secara rutin, membatasi konsumsi garam, dan aktivitas fisik teratur sangat dianjurkan oleh Kemenkes.',
                'url'        => 'https://p2ptm.kemkes.go.id/informasi-p2ptm/hipertensi',
            ],
            [
                'title'      => 'Aktivitas Fisik untuk Kesehatan Optimal',
                'short_desc' => 'WHO dan Kemenkes merekomendasikan orang dewasa melakukan aktivitas fisik sedang minimal 150–300 menit per minggu, atau aktivitas fisik berat minimal 75–150 menit per minggu. Aktivitas fisik terbukti menurunkan risiko penyakit kardiovaskular, diabetes, dan membantu menjaga berat badan ideal. Pilih aktivitas yang menyenangkan agar dapat dilakukan secara konsisten.',
                'url'        => 'https://promkes.kemkes.go.id/aktivitas-fisik',
            ],
            [
                'title'      => 'Diabetes Melitus: Gejala, Pencegahan, dan Pengelolaan',
                'short_desc' => 'Diabetes melitus adalah penyakit kronis akibat gangguan produksi atau fungsi insulin sehingga kadar gula darah meningkat. Indonesia masuk dalam 10 besar negara dengan jumlah penderita diabetes terbanyak di dunia. Kemenkes mendorong deteksi dini melalui pemeriksaan gula darah rutin, pola makan rendah gula, dan gaya hidup aktif sebagai langkah pencegahan utama.',
                'url'        => 'https://p2ptm.kemkes.go.id/informasi-p2ptm/diabetes-melitus',
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::create([...$blog, 'user_id' => $admin->id]);
        }
    }
}
