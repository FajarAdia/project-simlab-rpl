<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Komputer & Laptop', 'deskripsi' => 'Perangkat komputer dan laptop praktikum siswa'],
            ['nama_kategori' => 'Perangkat Jaringan', 'deskripsi' => 'Router, switch, dan akses poin lab'],
            ['nama_kategori' => 'Alat Perkabelan', 'deskripsi' => 'Kabel LAN, konektor, dan crimping tool'],
            ['nama_kategori' => 'Multimedia', 'deskripsi' => 'Proyektor, layar, dan perangkat audio'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }

        User::create([
            'nis_nip' => 'NIP001',
            'name' => 'Petugas Laboran',
            'email' => 'laboran@simlab.test',
            'password' => Hash::make('password123'),
            'role' => 'laboran',
        ]);

        User::create([
            'nis_nip' => 'NIS2026001',
            'name' => 'Siswa Pertama',
            'email' => 'siswa1@simlab.test',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        User::create([
            'nis_nip' => 'NIS2026002',
            'name' => 'Siswa Kedua',
            'email' => 'siswa2@simlab.test',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);
    }
}