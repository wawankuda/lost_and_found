<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Kampus',
            'identity' => 'admin01',
            'phone' => '081200000001',
            'role' => 'admin',
            'email' => 'admin@lostnfound.test',
            'password' => 'password123',
        ]);

        $farel = User::create([
            'name' => 'Farel Hagasa Tarigan',
            'identity' => '1304220001',
            'phone' => '081234567890',
            'role' => 'user',
            'email' => 'farel@lostnfound.test',
            'password' => 'password123',
        ]);

        $items = [
            [
                'user_id' => $farel->id,
                'name' => 'Dompet Kulit Hitam',
                'category' => 'Aksesoris',
                'type' => 'Hilang',
                'location' => 'Gedung Kuliah A',
                'reported_date' => '2026-11-08',
                'description' => 'Dompet kulit berwarna hitam tertinggal di sekitar ruang kelas. Di dalamnya terdapat beberapa kartu identitas.',
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=800',
                'reporter' => 'Andi Pratama',
                'whatsapp' => '6281234567890',
            ],
            [
                'user_id' => $farel->id,
                'name' => 'Botol Minum Tumbler',
                'category' => 'Perlengkapan',
                'type' => 'Ditemukan',
                'location' => 'Perpustakaan',
                'reported_date' => '2026-11-07',
                'description' => 'Ditemukan botol minum tumbler berwarna putih di meja dekat jendela perpustakaan.',
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=800',
                'reporter' => 'Siti Rahma',
                'whatsapp' => '6281234567891',
            ],
            [
                'user_id' => $farel->id,
                'name' => 'Headphone Wireless',
                'category' => 'Elektronik',
                'type' => 'Hilang',
                'location' => 'Laboratorium Komputer',
                'reported_date' => '2026-11-06',
                'description' => 'Headphone wireless warna hitam hilang setelah kegiatan praktikum.',
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800',
                'reporter' => 'Budi Santoso',
                'whatsapp' => '6281234567892',
            ],
            [
                'user_id' => $farel->id,
                'name' => 'Kartu Tanda Mahasiswa',
                'category' => 'Identitas',
                'type' => 'Ditemukan',
                'location' => 'Kantin Kampus',
                'reported_date' => '2026-11-05',
                'description' => 'Ditemukan kartu mahasiswa di sekitar kantin kampus. Silakan hubungi pelapor untuk konfirmasi.',
                'status' => 'Selesai',
                'image' => 'https://images.unsplash.com/photo-1589330694653-ded6df03f754?w=800',
                'reporter' => 'Dina Putri',
                'whatsapp' => '6281234567893',
            ],
            [
                'user_id' => null,
                'name' => 'Kunci Kendaraan',
                'category' => 'Aksesoris',
                'type' => 'Hilang',
                'location' => 'Area Parkir',
                'reported_date' => '2026-11-04',
                'description' => 'Satu set kunci kendaraan dengan gantungan kecil berwarna biru.',
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1582139329536-e7284fece509?w=800',
                'reporter' => 'Rizky Maulana',
                'whatsapp' => '6281234567894',
            ],
            [
                'user_id' => null,
                'name' => 'Tas Ransel Abu-abu',
                'category' => 'Tas',
                'type' => 'Ditemukan',
                'location' => 'Gedung Kuliah B',
                'reported_date' => '2026-11-03',
                'description' => 'Tas ransel abu-abu ditemukan di bangku lantai dua Gedung Kuliah B.',
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800',
                'reporter' => 'Fajar Nugraha',
                'whatsapp' => '6281234567895',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
