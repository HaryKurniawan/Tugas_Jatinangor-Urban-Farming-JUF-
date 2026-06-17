<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\QCRecord;
use App\Models\FinancialRecord;
use App\Models\MitraDistribution;
use App\Models\MitraDistributionItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Notification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Seed Products
        $products = [
            [
                'name' => 'Selada Butterhead Hidroponik',
                'slug' => 'selada-butterhead',
                'description' => 'Selada segar renyah premium bebas pestisida kimia. Sangat cocok dijadikan salad, lalapan sehat, burger, atau dimakan segar langsung dari kebun.',
                'image' => 'https://images.unsplash.com/photo-1622205313162-be1d5712a43f?w=600&auto=format&fit=crop&q=80',
                'type' => 'Selada',
                'avg_weight_grams' => 85,
                'min_weight_grams' => 80,
                'max_weight_grams' => 90,
                'price_per_pack' => 5000,
                'price_per_kg' => 20000,
                'stock' => 50,
            ],
            [
                'name' => 'Pakcoy Green Hidroponik',
                'slug' => 'pakcoy-green',
                'description' => 'Pakcoy atau sawi sendok berdaun hijau pekat, berbatang tebal nan renyah. Higienis, tinggi zat besi, sangat lezat untuk ditumis ataupun bahan sup hangat.',
                'image' => 'https://images.unsplash.com/photo-1583594191490-410a563c6ea6?w=600&auto=format&fit=crop&q=80',
                'type' => 'Pakcoy',
                'avg_weight_grams' => 80,
                'min_weight_grams' => 70,
                'max_weight_grams' => 90,
                'price_per_pack' => 4000,
                'price_per_kg' => 20000,
                'stock' => 45,
            ],
            [
                'name' => 'Kangkung Cabut Hidroponik',
                'slug' => 'kangkung-cabut',
                'description' => 'Kangkung air segar hasil penanaman steril baki air bernutrisi. Batang renyah berongga kokoh dan daun tipis berserat halus yang cepat layu melunak saat ditumis.',
                'image' => 'https://images.unsplash.com/photo-1606588590774-64730ebcaf11?w=600&auto=format&fit=crop&q=80',
                'type' => 'Kangkung',
                'avg_weight_grams' => 75,
                'min_weight_grams' => 50,
                'max_weight_grams' => 100,
                'price_per_pack' => 4000,
                'price_per_kg' => 20000,
                'stock' => 30,
            ],
            [
                'name' => 'Bayam Hijau Hidroponik',
                'slug' => 'bayam-hijau',
                'description' => 'Bayam berkuantitas mineral tinggi dengan helai daun lebar yang halus lembek tanpa ulat. Pilihan nutrisi super nomor satu MPASI buat sang buah hati.',
                'image' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=600&auto=format&fit=crop&q=80',
                'type' => 'Bayam',
                'avg_weight_grams' => 75,
                'min_weight_grams' => 50,
                'max_weight_grams' => 100,
                'price_per_pack' => 4000,
                'price_per_kg' => 20000,
                'stock' => 25,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Seed Users
        $users = [
            [
                'name' => 'Admin JUF (Asep)',
                'email' => 'admin@juf.com',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'customer_type' => 'Reguler',
                'role' => 'Admin',
            ],
            [
                'name' => 'Ibu Hajah JUF (Owner)',
                'email' => 'owner@juf.com',
                'password' => Hash::make('password123'),
                'phone' => '081987654321',
                'customer_type' => 'Reguler',
                'role' => 'Pemilik',
            ],
            [
                'name' => 'Anisa Rahmawati',
                'email' => 'anisa@gmail.com',
                'password' => Hash::make('password123'),
                'phone' => '082211223344',
                'customer_type' => 'Reguler',
                'address' => 'Jl. Raya Bandung-Sumedang No. 21',
                'subdistrict' => 'Jatinangor',
                'city' => 'Sumedang',
                'role' => 'Pelanggan',
            ],
            [
                'name' => 'Katering Burger Jatinangor',
                'email' => 'burger@catering.com',
                'password' => Hash::make('password123'),
                'phone' => '085711122233',
                'customer_type' => 'Katering',
                'address' => 'Gg. Kujang No. 3, Hegarmanah',
                'subdistrict' => 'Jatinangor',
                'city' => 'Sumedang',
                'role' => 'Pelanggan',
            ],
            [
                'name' => 'Warung Sehat Jatinangor',
                'email' => 'mitra.sehat@juf.com',
                'password' => Hash::make('password123'),
                'phone' => '081344556677',
                'customer_type' => 'Mitra',
                'address' => 'Ciseke Besar No. 44',
                'subdistrict' => 'Jatinangor',
                'city' => 'Sumedang',
                'role' => 'Pelanggan',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Seed Stock History
        StockHistory::create([
            'date' => now()->subDays(2),
            'vegetable' => 'Selada',
            'type' => 'in',
            'qty' => 58,
            'description' => 'Hasil QC Lolos',
        ]);

        // Seed Financial Records
        FinancialRecord::create([
            'date' => now()->subDays(2),
            'category' => 'Tunai',
            'type' => 'income',
            'amount' => 23000,
            'description' => 'Pembayaran Order INV/20260608/001',
        ]);

        FinancialRecord::create([
            'date' => now()->subDays(1),
            'category' => 'Pengeluaran Operasional',
            'type' => 'expense',
            'amount' => 50000,
            'description' => 'Pembelian Nutrisi AB Mix & Rockwool',
        ]);

        // Seed Notifications
        Notification::create([
            'user_id' => '3', // Anisa
            'title' => 'Registrasi Berhasil',
            'message' => 'Selamat datang di Jatinangor Urban Farming! Akun reguler Anda berhasil diaktifkan.',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => 'admin',
            'title' => 'Pelanggan Baru',
            'message' => 'Pengguna baru mendaftar: Anisa Rahmawati (Reguler).',
            'is_read' => false,
        ]);
    }
}
