<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Akun (Admin & Penghuni)
        User::create([
            'name' => 'Admin Pemilik Kost',
            'email' => 'admin@kost.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@kost.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@kost.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 2. Data Kamar (2 Tersedia, 1 Terisi)
        Kamar::create([
            'nomor_kamar' => 'A-01',
            'tipe_kamar' => 'Reguler',
            'harga_bulanan' => 850000,
            'fasilitas' => 'Kasur, Lemari, Meja Belajar, Kamar Mandi Luar',
            'status' => 'tersedia',
        ]);

        Kamar::create([
            'nomor_kamar' => 'A-02',
            'tipe_kamar' => 'Reguler Plus',
            'harga_bulanan' => 1000000,
            'fasilitas' => 'Kasur, Lemari, Meja, Kipas Angin, WiFi',
            'status' => 'tersedia',
        ]);

        $kamarB1 = Kamar::create([
            'nomor_kamar' => 'B-01',
            'tipe_kamar' => 'VIP',
            'harga_bulanan' => 1350000,
            'fasilitas' => 'Kasur Queen, AC, Kamar Mandi Dalam, Lemari, WiFi',
            'status' => 'terisi',
        ]);

        // 3. Data Penghuni Aktif (Budi menempati B-01)
        $penghuniBudi = Penghuni::create([
            'user_id' => $budi->id,
            'kamar_id' => $kamarB1->id,
            'nik' => '3204011508020001',
            'no_hp' => '081234567890',
            'tanggal_masuk' => '2026-11-01',
            'status_huni' => 'aktif',
        ]);

        // 4. Data Tagihan & Pembayaran
        Pembayaran::create([
            'penghuni_id' => $penghuniBudi->id,
            'bulan_tagihan' => 'November 2026',
            'jumlah_bayar' => 1350000,
            'bukti_bayar' => null,
            'status_bayar' => 'lunas',
        ]);

        Pembayaran::create([
            'penghuni_id' => $penghuniBudi->id,
            'bulan_tagihan' => 'Desember 2026',
            'jumlah_bayar' => 1350000,
            'bukti_bayar' => null,
            'status_bayar' => 'belum_lunas',
        ]);
    }
}