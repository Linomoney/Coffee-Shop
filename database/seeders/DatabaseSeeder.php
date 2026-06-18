<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Meja;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Roles & Permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $kasirRole = Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        $pelangganRole = Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);

        // Generate basic permissions for resources
        $permissions = [
            'ViewAny:Meja', 'View:Meja', 'Create:Meja', 'Update:Meja', 'Delete:Meja',
            'ViewAny:Kategori', 'View:Kategori', 'Create:Kategori', 'Update:Kategori', 'Delete:Kategori',
            'ViewAny:Produk', 'View:Produk', 'Create:Produk', 'Update:Produk', 'Delete:Produk',
            'ViewAny:Transaksi', 'View:Transaksi', 'Create:Transaksi', 'Update:Transaksi', 'Delete:Transaksi',
        ];

        foreach ($permissions as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        // Assign permissions to Admin & Kasir
        $adminRole->syncPermissions(Permission::all());
        $kasirRole->syncPermissions([
            'ViewAny:Meja', 'View:Meja',
            'ViewAny:Kategori', 'View:Kategori',
            'ViewAny:Produk', 'View:Produk',
            'ViewAny:Transaksi', 'View:Transaksi', 'Create:Transaksi', 'Update:Transaksi',
        ]);

        // 2. Buat Users (Pengguna)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Coffee Shop',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->assignRole($superAdminRole);

        $kasirUser = User::firstOrCreate(
            ['email' => 'kasir@gmail.com'],
            [
                'name' => 'Kasir Coffee Shop',
                'password' => Hash::make('password'),
            ]
        );
        $kasirUser->assignRole($kasirRole);

        $pelangganUser = User::firstOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'name' => 'Angga Pelanggan',
                'password' => Hash::make('password'),
            ]
        );
        $pelangganUser->assignRole($pelangganRole);

        // 3. Buat Meja (dengan koordinat visual denah)
        $mejaData = [
            ['nomor_meja' => '01', 'posisi_x' => 1, 'posisi_y' => 1, 'kapasitas' => 2, 'status_meja' => 'kosong'],
            ['nomor_meja' => '02', 'posisi_x' => 2, 'posisi_y' => 1, 'kapasitas' => 2, 'status_meja' => 'kosong'],
            ['nomor_meja' => '03', 'posisi_x' => 3, 'posisi_y' => 1, 'kapasitas' => 2, 'status_meja' => 'kosong'],
            ['nomor_meja' => '04', 'posisi_x' => 1, 'posisi_y' => 2, 'kapasitas' => 4, 'status_meja' => 'kosong'],
            ['nomor_meja' => '05', 'posisi_x' => 2, 'posisi_y' => 2, 'kapasitas' => 4, 'status_meja' => 'kosong'],
            ['nomor_meja' => '06', 'posisi_x' => 3, 'posisi_y' => 2, 'kapasitas' => 4, 'status_meja' => 'kosong'],
            ['nomor_meja' => '07', 'posisi_x' => 1, 'posisi_y' => 3, 'kapasitas' => 6, 'status_meja' => 'terisi'],
            ['nomor_meja' => '08', 'posisi_x' => 2, 'posisi_y' => 3, 'kapasitas' => 6, 'status_meja' => 'kosong'],
            ['nomor_meja' => '09', 'posisi_x' => 3, 'posisi_y' => 3, 'kapasitas' => 2, 'status_meja' => 'kosong'],
            ['nomor_meja' => '10', 'posisi_x' => 2, 'posisi_y' => 4, 'kapasitas' => 4, 'status_meja' => 'kosong'],
        ];

        foreach ($mejaData as $data) {
            Meja::updateOrCreate(['nomor_meja' => $data['nomor_meja']], $data);
        }

        // 4. Buat Kategori
        $kategoriData = [
            ['nama_kategori' => 'Kopi', 'deskripsi' => 'Minuman kopi hangat dan dingin pilihan terbaik.', 'ikon' => '☕', 'urutan' => 1],
            ['nama_kategori' => 'Non-Kopi', 'deskripsi' => 'Minuman segar non-kopi sehat dan nikmat.', 'ikon' => '🍵', 'urutan' => 2],
            ['nama_kategori' => 'Cemilan', 'deskripsi' => 'Kue dan kudapan pendamping minum kopi.', 'ikon' => '🥐', 'urutan' => 3],
            ['nama_kategori' => 'Makanan Berat', 'deskripsi' => 'Menu makanan lezat untuk mengganjal perut lapar.', 'ikon' => '🍛', 'urutan' => 4],
        ];

        $kategoriModels = [];
        foreach ($kategoriData as $data) {
            $kategoriModels[$data['nama_kategori']] = Kategori::updateOrCreate(['nama_kategori' => $data['nama_kategori']], $data);
        }

        // 5. Buat Produk
        $produkData = [
            // Kopi
            [
                'nama_produk' => 'Espresso',
                'harga' => 15000,
                'deskripsi' => 'Ekstrak murni kopi hitam pekat dengan crema tebal aromatik.',
                'kategori_id' => $kategoriModels['Kopi']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Es Kopi Susu Gula Aren',
                'harga' => 18000,
                'deskripsi' => 'Perpaduan espresso, susu segar creamy, dan pemanis gula aren cair khas.',
                'kategori_id' => $kategoriModels['Kopi']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Hot Cappuccino',
                'harga' => 22000,
                'deskripsi' => 'Espresso yang dicampur susu panas dengan foam susu tebal berhias latte art.',
                'kategori_id' => $kategoriModels['Kopi']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Iced Caramel Macchiato',
                'harga' => 25000,
                'deskripsi' => 'Susu segar dingin beraroma vanilla, espresso, dengan saus karamel lezat.',
                'kategori_id' => $kategoriModels['Kopi']->id,
                'tersedia' => true,
            ],
            // Non-Kopi
            [
                'nama_produk' => 'Matcha Latte',
                'harga' => 22000,
                'deskripsi' => 'Teh hijau Jepang premium diseduh dengan susu segar hangat.',
                'kategori_id' => $kategoriModels['Non-Kopi']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Taro Milk Ice',
                'harga' => 20000,
                'deskripsi' => 'Minuman taro manis gurih berpadu dengan es batu dingin menyegarkan.',
                'kategori_id' => $kategoriModels['Non-Kopi']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Iced Lemon Tea',
                'harga' => 12000,
                'deskripsi' => 'Teh hitam klasik dipadukan dengan perasan lemon segar dan es.',
                'kategori_id' => $kategoriModels['Non-Kopi']->id,
                'tersedia' => true,
            ],
            // Cemilan
            [
                'nama_produk' => 'Croissant Chocolate',
                'harga' => 18000,
                'deskripsi' => 'Roti pastry mentega berlapis renyah dengan isian cokelat lumer.',
                'kategori_id' => $kategoriModels['Cemilan']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'French Fries',
                'harga' => 15000,
                'deskripsi' => 'Kentang goreng gurih nan renyah disajikan dengan saus sambal.',
                'kategori_id' => $kategoriModels['Cemilan']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Roti Bakar Keju Cokelat',
                'harga' => 15000,
                'deskripsi' => 'Roti bakar empuk berlumur taburan meses cokelat dan parutan keju.',
                'kategori_id' => $kategoriModels['Cemilan']->id,
                'tersedia' => true,
            ],
            // Makanan Berat
            [
                'nama_produk' => 'Nasi Goreng Spesial',
                'harga' => 25000,
                'deskripsi' => 'Nasi goreng bumbu tradisional disajikan dengan telur mata sapi dan ayam suwir.',
                'kategori_id' => $kategoriModels['Makanan Berat']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Mie Goreng Jawa',
                'harga' => 20000,
                'deskripsi' => 'Mie kuning goreng khas Jawa dengan sayur kol, telur pedas gurih.',
                'kategori_id' => $kategoriModels['Makanan Berat']->id,
                'tersedia' => true,
            ],
            [
                'nama_produk' => 'Ayam Geprek Nasi',
                'harga' => 22000,
                'deskripsi' => 'Nasi hangat dengan ayam goreng tepung renyah yang digeprek dengan sambal korek pedas.',
                'kategori_id' => $kategoriModels['Makanan Berat']->id,
                'tersedia' => true,
            ],
        ];

        $produkModels = [];
        foreach ($produkData as $data) {
            $produkModels[$data['nama_produk']] = Produk::updateOrCreate(['nama_produk' => $data['nama_produk']], $data);
        }

        // 6. Buat Transaksi Dummy Sample
        // Transaksi 1: Selesai hari ini
        $meja4 = Meja::where('nomor_meja', '04')->first();
        $trx1 = Transaksi::updateOrCreate(
            ['nomor_transaksi' => 'TRX-' . date('Ymd') . '-0001'],
            [
                'pengguna_id' => $pelangganUser->id,
                'meja_id' => $meja4->id,
                'nomor_antrian' => 1,
                'status_transaksi' => 'selesai',
                'total_harga' => 58000,
                'catatan' => 'Minta es dikit saja untuk es kopi susunya.',
                'created_at' => now()->subHours(2),
            ]
        );
        $meja4->update(['status_meja' => 'kosong']); // Meja 4 kosong (selesai)

        DetailTransaksi::updateOrCreate(
            ['transaksi_id' => $trx1->id, 'produk_id' => $produkModels['Es Kopi Susu Gula Aren']->id],
            [
                'jumlah' => 2,
                'harga_satuan' => 18000,
                'subtotal' => 36000,
                'catatan_item' => 'Es dikit saja',
            ]
        );
        DetailTransaksi::updateOrCreate(
            ['transaksi_id' => $trx1->id, 'produk_id' => $produkModels['Hot Cappuccino']->id],
            [
                'jumlah' => 1,
                'harga_satuan' => 22000,
                'subtotal' => 22000,
            ]
        );

        // Transaksi 2: Diproses/Aktif hari ini
        $meja7 = Meja::where('nomor_meja', '07')->first();
        $trx2 = Transaksi::updateOrCreate(
            ['nomor_transaksi' => 'TRX-' . date('Ymd') . '-0002'],
            [
                'pengguna_id' => $pelangganUser->id,
                'meja_id' => $meja7->id,
                'nomor_antrian' => 2,
                'status_transaksi' => 'diproses',
                'total_harga' => 47000,
                'catatan' => 'Nasi goreng pedas level 5.',
                'created_at' => now()->subMinutes(30),
            ]
        );
        $meja7->update(['status_meja' => 'terisi']); // Meja 7 terisi

        DetailTransaksi::updateOrCreate(
            ['transaksi_id' => $trx2->id, 'produk_id' => $produkModels['Nasi Goreng Spesial']->id],
            [
                'jumlah' => 1,
                'harga_satuan' => 25000,
                'subtotal' => 25000,
                'catatan_item' => 'Pedas level 5',
            ]
        );
        DetailTransaksi::updateOrCreate(
            ['transaksi_id' => $trx2->id, 'produk_id' => $produkModels['Matcha Latte']->id],
            [
                'jumlah' => 1,
                'harga_satuan' => 22000,
                'subtotal' => 22000,
            ]
        );
    }
}
