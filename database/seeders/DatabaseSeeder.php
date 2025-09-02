<?php

namespace Database\Seeders;
use App\Models\kategori;
use App\Models\dataBarang;
use App\Models\pinjam;
use App\Models\Role;
use App\Models\User;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        kategori::create(['nama_kategori'=>'Hardware']);
        kategori::create(['nama_kategori'=>'Wireless']);
        kategori::create(['nama_kategori'=>'Jaringan']);
        kategori::create(['nama_kategori'=>'Kabel']);

        // dataBarang::create([
        //     'nama_barang'=>'monitor',
        //     'kategori_id'=>'1',
        //     'stock'=>'10',
        //     'produksi_barang'=>'Pabrik',
        //     'gambar_barang'=>'monitor.png',
        //     'tanggal_masuk'=> '2024-02-18'
        // ]);

        // pinjam::create([
        //     'nama_barang'=>'monitor',
        //     'nama_peminjam'=>'Diaz',
        //     'tanggal_pinjam'=>'2024-02-18',
        //     'tanggal_kembali'=>'2024-02-20'
        // ]);

        // Role::create([
        //     'role_name' => 'superadmin',
        // ]);

        // Role::create([
        //     'role_name' => 'pegawai',
        // ]);
        
        User::factory(5)->create();

        // User::create([
        //     'name'=>'admin',
        //     'username'=>'atmin',
        //     'email'=>'admin@gmail.com',
        //     'password'=>'password',
        //     'role_id'=>'1'
        //]);
    }
}
