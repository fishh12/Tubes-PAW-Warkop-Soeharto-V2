<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cabang = Cabang::updateOrCreate(
            ['kode_cabang' => 'WS-PWT-01'],
            [
                'nama_cabang' => 'Warkop Soeharto Gelora Indah',
                'alamat' => 'Jl. Prof. Dr. Suharso, Gelora Indah, Purwokerto Timur, Kabupaten Banyumas',
                'aktif' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'cabang_id' => null,
                'nama' => 'Owner Warkop Soeharto',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'aktif' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir1'],
            [
                'cabang_id' => $cabang->id,
                'nama' => 'Kasir Gelora Indah',
                'password' => Hash::make('password123'),
                'role' => 'kasir',
                'aktif' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'dapur1'],
            [
                'cabang_id' => $cabang->id,
                'nama' => 'Dapur & Barista 1',
                'password' => Hash::make('password123'),
                'role' => 'dapur_barista',
                'aktif' => true,
            ]
        );

        $makanan = KategoriMenu::updateOrCreate(
            ['nama_kategori' => 'Makanan'],
            ['urutan' => 1]
        );
        $minuman = KategoriMenu::updateOrCreate(
            ['nama_kategori' => 'Minuman'],
            ['urutan' => 2]
        );
        $camilan = KategoriMenu::updateOrCreate(
            ['nama_kategori' => 'Camilan'],
            ['urutan' => 3]
        );

        $daftarMeja = [
            ['nomor_meja' => 'IN-01', 'area' => 'indoor', 'kode_qr' => 'QR-WSPWT01-IN01'],
            ['nomor_meja' => 'IN-02', 'area' => 'indoor', 'kode_qr' => 'QR-WSPWT01-IN02'],
            ['nomor_meja' => 'OUT-01', 'area' => 'outdoor', 'kode_qr' => 'QR-WSPWT01-OUT01'],
            ['nomor_meja' => 'OUT-02', 'area' => 'outdoor', 'kode_qr' => 'QR-WSPWT01-OUT02'],
        ];

        foreach ($daftarMeja as $item) {
            Meja::updateOrCreate(
                ['kode_qr' => $item['kode_qr']],
                [
                    'cabang_id' => $cabang->id,
                    'nomor_meja' => $item['nomor_meja'],
                    'area' => $item['area'],
                    'aktif' => true,
                ]
            );
        }

        $daftarMenu = [
            [
                'kategori_id' => $makanan->id,
                'nama_menu' => 'Indomie Goreng Telur Spesial',
                'deskripsi' => 'Indomie goreng dengan telur mata sapi dan sayuran segar',
                'harga' => 12000,
                'tersedia' => true,
                'aktif' => true,
            ],
            [
                'kategori_id' => $makanan->id,
                'nama_menu' => 'Nasi Goreng Warkop Soeharto',
                'deskripsi' => 'Nasi goreng kampung bumbu rempah khas dengan kerupuk',
                'harga' => 15000,
                'tersedia' => true,
                'aktif' => true,
            ],
            [
                'kategori_id' => $minuman->id,
                'nama_menu' => 'Kopi Tubruk Robusta',
                'deskripsi' => 'Kopi hitam robusta pilihan diseduh panas',
                'harga' => 7000,
                'tersedia' => true,
                'aktif' => true,
            ],
            [
                'kategori_id' => $minuman->id,
                'nama_menu' => 'Es Kopi Susu Soeharto',
                'deskripsi' => 'Perpaduan kopi robusta dan susu kental manis dingin',
                'harga' => 10000,
                'tersedia' => true,
                'aktif' => true,
            ],
            [
                'kategori_id' => $minuman->id,
                'nama_menu' => 'Es Teh Melati',
                'deskripsi' => 'Teh tubruk melati segar dengan es batu',
                'harga' => 5000,
                'tersedia' => true,
                'aktif' => true,
            ],
            [
                'kategori_id' => $camilan->id,
                'nama_menu' => 'Tempe Mendoan Hangat',
                'deskripsi' => 'Tempe mendoan khas Banyumas disajikan dengan sambal kecap',
                'harga' => 8000,
                'tersedia' => true,
                'aktif' => true,
            ],
        ];

        foreach ($daftarMenu as $item) {
            Menu::updateOrCreate(
                ['nama_menu' => $item['nama_menu']],
                $item
            );
        }
    }
}