<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Titipan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed 2 Akun Demo JWT Authentication
        User::updateOrCreate(
            ['email' => 'admin@nitipdong.test'],
            [
                'name'     => 'Admin NitipDong',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@nitipdong.test'],
            [
                'name'     => 'Budi Pratama',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Seed Tabel Kategoris (4 Kategori)
        $makananBerat = Kategori::create([
            'nama_kategori' => 'Makanan Berat',
            'deskripsi'     => 'Nasi ayam geprek, nasi padang, mie ayam, soto, dan menu mengenyangkan.',
        ]);

        $minumanKopi = Kategori::create([
            'nama_kategori' => 'Minuman & Kopi',
            'deskripsi'     => 'Es kopi susu gula aren, matcha latte, es teh jumbo, dan jus segar.',
        ]);

        $cemilanDessert = Kategori::create([
            'nama_kategori' => 'Cemilan / Dessert',
            'deskripsi'     => 'Croissant, dimsum, risoles mayo, pisang cokelat, dan jajanan sore.',
        ]);

        $fastFood = Kategori::create([
            'nama_kategori' => 'Fast Food',
            'deskripsi'     => 'Burger, fried chicken, kentang goreng, dan paket hemat cepat saji.',
        ]);

        // 3. Seed Tabel Titipans (6 Data Realistis NitipDong)
        Titipan::create([
            'kategori_id'         => $makananBerat->id,
            'nama_pemesan'        => 'Syauqi Faradiz',
            'nama_menu'           => 'Ayam Geprek Sambal Korek Level 3 + Nasi',
            'jumlah'              => 1,
            'harga_satuan'        => 18000,
            'ongkir_proporsional' => 2500,
            'diskon_proporsional' => 2000,
            'status_bayar'        => 'Lunas',
            'catatan'             => 'Sambal dipisah, minta timun agak banyak.',
        ]);

        Titipan::create([
            'kategori_id'         => $minumanKopi->id,
            'nama_pemesan'        => 'Lalu Fathan',
            'nama_menu'           => 'Es Kopi Susu Gula Aren Double Shot',
            'jumlah'              => 2,
            'harga_satuan'        => 18000,
            'ongkir_proporsional' => 2500,
            'diskon_proporsional' => 3000,
            'status_bayar'        => 'Belum Lunas',
            'catatan'             => 'Less sugar 50%, less ice.',
        ]);

        Titipan::create([
            'kategori_id'         => $makananBerat->id,
            'nama_pemesan'        => 'Putu Oka',
            'nama_menu'           => 'Nasi Padang Rendang Daging + Perkedel',
            'jumlah'              => 1,
            'harga_satuan'        => 26000,
            'ongkir_proporsional' => 2500,
            'diskon_proporsional' => 0,
            'status_bayar'        => 'Lunas',
            'catatan'             => 'Kuah gulai dan daun singkong dipisah.',
        ]);

        Titipan::create([
            'kategori_id'         => $cemilanDessert->id,
            'nama_pemesan'        => 'Nadia Putri',
            'nama_menu'           => 'Croissant Cokelat Keju + Dimsum Mentai',
            'jumlah'              => 1,
            'harga_satuan'        => 28000,
            'ongkir_proporsional' => 2500,
            'diskon_proporsional' => 2500,
            'status_bayar'        => 'Belum Lunas',
            'catatan'             => 'Minta dihangatkan sebentar sebelum dikirim.',
        ]);

        Titipan::create([
            'kategori_id'         => $fastFood->id,
            'nama_pemesan'        => 'Budi Pratama',
            'nama_menu'           => 'Paket Chicken Burger + Kentang Medium',
            'jumlah'              => 1,
            'harga_satuan'        => 32000,
            'ongkir_proporsional' => 2500,
            'diskon_proporsional' => 4000,
            'status_bayar'        => 'Lunas',
            'catatan'             => 'Saus tomat 2 sachet, saus sambal 3 sachet.',
        ]);

        Titipan::create([
            'kategori_id'         => $minumanKopi->id,
            'nama_pemesan'        => 'Dewi Lestari',
            'nama_menu'           => 'Iced Matcha Oat Latte Large',
            'jumlah'              => 1,
            'harga_satuan'        => 24000,
            'ongkir_proporsional' => 2500,
            'diskon_proporsional' => 0,
            'status_bayar'        => 'Belum Lunas',
            'catatan'             => 'Pakai oat milk, tanpa whipped cream.',
        ]);
    }
}
