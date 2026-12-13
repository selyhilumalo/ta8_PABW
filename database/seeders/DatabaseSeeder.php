<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@sipustaka.test'], [
            'name' => 'Petugas Admin',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'user@sipustaka.test'], [
            'name' => 'Anggota Perpustakaan',
            'password' => 'password',
            'role' => 'user',
        ]);

        $buku = [
            ['Laravel untuk Pemula', 'Budi Santoso', 'Informatika', 2021, 10],
            ['Pemrograman Web dengan PHP', 'Siti Aminah', 'Andi Publisher', 2020, 8],
            ['Basis Data MySQL', 'Rudi Hartono', 'Gramedia', 2019, 6],
            ['Algoritma dan Struktur Data', 'Dewi Lestari', 'Erlangga', 2018, 12],
            ['Jaringan Komputer', 'Agus Pratama', 'Informatika', 2022, 5],
            ['Rekayasa Perangkat Lunak', 'Nina Kartika', 'Andi Publisher', 2023, 7],
        ];

        foreach ($buku as [$judul, $penulis, $penerbit, $tahun, $stok]) {
            Buku::updateOrCreate(['judul' => $judul], [
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'stok' => $stok,
            ]);
        }
    }
}
