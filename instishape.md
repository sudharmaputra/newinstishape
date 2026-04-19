Fundamental Metrics for Body Mass and Energy Expenditure
Berikut adalah rangkuman mengenai kategori BMI dan cara perhitungan TEE berdasarkan informasi yang terdapat dalam sumber:
Rangkuman Kategori BMI dan Nilainya
Penentuan status berat badan seseorang dilakukan setelah menghitung nilai BMI dengan rumus: BMI=W/(H)
2
(Berat dalam kg dibagi kuadrat tinggi dalam meter)
. Berdasarkan Tabel 2.2, klasifikasi nilai BMI adalah sebagai berikut
:
Kurus (Kurang): Nilai BMI di bawah 18 (<18).
Normal (Ideal): Nilai BMI antara 18 sampai 25 (18-25).
Gemuk (Lebih): Nilai BMI di atas 25 (>25).

---

Rangkuman Perhitungan TEE (Total Energy Expenditure)
TEE adalah total pengeluaran energi harian yang ditentukan oleh faktor umur (U), berat badan (BB), tinggi badan (TB), jenis kelamin, dan aktivitas harian
.

1. Cara Hitung TEE Berdasarkan Kelompok Usia
   Sistem menggunakan model persamaan yang berbeda untuk setiap kategori usia
   :
   Anak-anak (3-9 Tahun) & Remaja (10-18 Tahun):
   Laki-laki: TEE=[88.5−(61.9×U)+PA×(26.7×BB+903×TB)]+Tambahan Energi
   . (Tambahan: +20 Kal untuk anak-anak, +25 Kal untuk remaja).
   Perempuan: TEE=[135.3−(30.8×U)+PA×(10×BB+934×TB)]+Tambahan Energi
   . (Tambahan: +20 Kal untuk anak-anak, +25 Kal untuk remaja).
   Dewasa (19-55 Tahun):
   Laki-laki: TEE=[662−(9.53×U)+PA×(15.91×BB+539.6×TB)]
   .
   Perempuan: TEE=[354−(6.91×U)+PA×(9.36×BB+726×TB)]
   .
2. Koefisien Aktivitas Fisik (PA)
   Nilai PA sangat menentukan besaran TEE. Contoh nilai PA untuk kategori Dewasa adalah
   :
   Sangat Ringan: 1.0 (Laki-laki & Perempuan).
   Ringan: 1.11 (Laki-laki) / 1.12 (Perempuan).
   Aktif: 1.25 (Laki-laki) / 1.27 (Perempuan).
   Sangat Aktif: 1.48 (Laki-laki) / 1.45 (Perempuan).
3. Nilai Kecukupan Energi Total
   Setelah mendapatkan nilai TEE, jumlah kalori yang dianjurkan untuk mempertahankan kesehatan dihitung dengan menambahkan 10% dari nilai TEE tersebut
   :
   Total Kecukupan Energi=TEE+(0.1×TEE)

Nutritional Monitoring and Energy Expenditure Analysis
Berdasarkan skenario yang Anda berikan (Laki-laki, lahir 24 Desember 1994, berat 80 kg, tinggi 170 cm, tensi 120/80 mmHg) dan data dari sumber, berikut adalah algoritma sistem beserta hasil perhitungannya:

1. Algoritma Sistem Monitoring & Rekomendasi
   Sistem bekerja dengan tahapan logika sebagai berikut:
   Input Data: Pengguna memasukkan profil (nama, jenis kelamin, tanggal lahir/usia) dan data fisik (berat badan, tinggi badan, tingkat aktivitas)
   .
   Hitung BMI: Sistem menghitung nilai BMI menggunakan rumus W/(H)
   2

.
Klasifikasi Status: Hasil BMI dicocokkan dengan Tabel 2.2 untuk menentukan kategori (Kurus, Normal, atau Gemuk)
.
Hitung TEE: Sistem menghitung total pengeluaran energi harian berdasarkan kategori usia dan jenis kelamin
.
Hitung Gizi Makro: Menghitung kebutuhan gram Karbohidrat, Lemak, dan Protein menggunakan rasio standar ahli gizi (70:15:15)
.
Filter Ahli Gizi: Sistem menerapkan aturan khusus: jika BMI > 25 (Gemuk), maka rekomendasi menu disaring menjadi "Rendah Lemak dan Karbohidrat"
.
Output: Menampilkan hasil di dashboard dan memberikan saran menu makan pagi, siang, dan malam melalui metode Demographic Filtering
.

---

2. Perhitungan Berdasarkan Skenario
   Berdasarkan tanggal lahir 24 Desember 1994 dan tanggal saat ini (19 April 2026), usia pengguna adalah 31 tahun.
   A. Perhitungan BMI (Body Mass Index):
   Rumus: 80/(1.7×1.7)
   Hasil: 27,68 kg/m²
   Klasifikasi: Gemuk (Lebih) (karena > 25)
   .
   B. Perhitungan TEE (Total Energy Expenditure): Menggunakan rumus laki-laki dewasa (19-55 tahun) dengan asumsi aktivitas fisik Sangat Ringan (PA = 1.0)
   :
   Langkah 1 (TEE Dasar): [662−(9.53×31)+1.0×(15.91×80+539.6×1.7)]
   662−295,43+(1272,8+917,32)
   366,57+2190,12=2556,69 Kalori
   .
   Langkah 2 (Total Kecukupan Energi): 2556,69+(0,1×2556,69)=2812,36 Kalori
   .
   C. Perhitungan Gizi Makro (Baseline Ideal): Berdasarkan rasio 15% Protein, 15% Lemak, dan 70% Karbohidrat
   :
   Protein: (2812,36×0,15)/4=105,46 gram
   .
   Lemak: (2812,36×0,15)/9=46,87 gram
   .
   Karbohidrat: (2812,36×0,70)/4=492,16 gram
   .

---

3. Rekomendasi Makanan
   Karena status BMI pengguna adalah Gemuk (Lebih), sistem akan memberikan rekomendasi berikut berdasarkan saran ahli gizi dalam sumber
   :
   Strategi Diet: Pengguna disarankan untuk mengonsumsi makanan yang Rendah Lemak dan Rendah Karbohidrat
   .
   Tujuan: Mengurangi asupan dari angka "baseline" (492g karbohidrat dan 46g lemak) agar berat badan bergerak menuju kategori ideal (BMI 18-25).
   Kriteria Menu: Sistem akan menampilkan menu dari database yang memiliki karakteristik Tinggi Protein namun tetap menjaga total kalori di bawah angka TEE untuk menciptakan defisit energi yang sehat
   .
   Monitoring Tensi: Dengan tensi 120/80 mmHg, kondisi pengguna saat ini berada dalam batas normal untuk beraktivitas, namun tetap perlu dipantau secara rutin melalui sistem untuk melihat pengaruh pola makan terhadap tekanan darah
   .

IoT BMI Monitoring Database Schema Structure
Berikut adalah data struktur tabel dalam format JSON yang hanya mencakup nama tabel, kolom, dan tipe datanya berdasarkan kamus data pada sumber
,
,
:
{
"database": "monitoring_bmi_iot",
"tables": [
{
<!-- Gunakan tabel default laravel -->
"table_name": "admin",  
 "columns": [
{ "name": "id_admin", "type": "INTEGER" },
{ "name": "username", "type": "VARCHAR" },
{ "name": "password", "type": "VARCHAR" },
{ "name": "email", "type": "VARCHAR" },
{ "name": "level", "type": "INTEGER" }
]
},
{
"table_name": "pengguna",
"columns": [
{ "name": "id_pengguna", "type": "INTEGER" },
{ "name": "username", "type": "VARCHAR" },
{ "name": "password", "type": "VARCHAR" },
{ "name": "gambar_pe", "type": "STRING" },
{ "name": "email", "type": "VARCHAR" },
{ "name": "no_telp", "type": "VARCHAR" },
{ "name": "nama", "type": "VARCHAR" },
{ "name": "jenis_kel", "type": "VARCHAR" },
{ "name": "tgl_lahir", "type": "DATE" },
{ "name": "Usia", "type": "INTEGER" },
{ "name": "alamat", "type": "VARCHAR" },
{ "name": "jabatan", "type": "VARCHAR" },
{ "name": "created_at", "type": "TIMESTAMP" }
]
},
{
"table_name": "kategori",
"columns": [
{ "name": "id_kategori", "type": "INTEGER" },
{ "name": "kategori_bmi", "type": "VARCHAR" },
{ "name": "tips", "type": "VARCHAR" },
{ "name": "id_admin", "type": "INT" }
]
},
{
"table_name": "ukur",
"columns": [
{ "name": "id_ukur", "type": "INTEGER" },
{ "name": "tgl_ukur", "type": "DATE" },
{ "name": "tinggi", "type": "FLOAT" },
{ "name": "berat", "type": "FLOAT" },
{ "name": "tensi_kon", "type": "INTEGER" },
{ "name": "tensi_rel", "type": "INTEGER" },
{ "name": "bmi", "type": "FLOAT" },
{ "name": "id_kategori", "type": "INTEGER" },
{ "name": "id_pengguna", "type": "INTEGER" },
{ "name": "time_upload", "type": "TIMESTAMP" }
]
},
{
"table_name": "makanan",
"columns": [
{ "name": "id_makanan", "type": "INTEGER" },
{ "name": "gambar_mk", "type": "STRING" },
{ "name": "nama_makanan", "type": "VARCHAR" },
{ "name": "deskripsi", "type": "VARCHAR" },
{ "name": "energi", "type": "INTEGER" },
{ "name": "kalori", "type": "INTEGER" },
{ "name": "lemak", "type": "FLOAT" },
{ "name": "protein", "type": "FLOAT" },
{ "name": "karbohidrat", "type": "FLOAT" },
{ "name": "suka", "type": "INTEGER" },
{ "name": "id_admin", "type": "INTEGER" }
]
},
{
"table_name": "suka",
"columns": [
{ "name": "id_pengguna", "type": "INTEGER" },
{ "name": "id_makanan", "type": "INTEGER" }
]
}
]
}
