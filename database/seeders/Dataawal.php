<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class Dataawal extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'admin';
        $user->email = 'admin@kasir.com';
        $user->password = bcrypt('123123');
        $user->role = 'admin';
        $user->save();

        $user2 = new User();
        $user2->name = 'kasir';
        $user2->email = 'kasir@kasir.com';
        $user2->password = bcrypt('123123');
        $user2->role = 'kasir';
        $user2->save();


        $produk1 = new Produk();
        $produk1->kode = '80001';
        $produk1->nama = 'Puncak Harum';
        $produk1->harga = 10000;
        $produk1->stok = 999;
        $produk1->created_at = now();
        $produk1->updated_at = now();
        $produk1->save();

        $produk2 = new Produk();
        $produk2->kode = '80002';
        $produk2->nama = 'Tangko';
        $produk2->harga = 13500;
        $produk2->stok = 29;
        $produk2->created_at = now();
        $produk2->updated_at = now();
        $produk2->save();

        $produk3 = new Produk();
        $produk3->kode = '80003';
        $produk3->nama = 'Bakso Gelas rasa Mie Ayam';
        $produk3->harga = 22000;
        $produk3->stok = 13;
        $produk3->created_at = now();
        $produk3->updated_at = now();
        $produk3->save();

    }
}
