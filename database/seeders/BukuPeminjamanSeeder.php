<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuPeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 10,
            ],
            [
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2014,
                'stok' => 8,
            ],
            [
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2009,
                'stok' => 7,
            ],
            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2018,
                'stok' => 5,
            ],
            [
                'judul' => 'Bulan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2015,
                'stok' => 6,
            ],
            [
                'judul' => 'Dilan 1990',
                'penulis' => 'Pidi Baiq',
                'penerbit' => 'Pastel Books',
                'tahun_terbit' => 2014,
                'stok' => 9,
            ],
            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2019,
                'stok' => 4,
            ],
            [
                'judul' => 'Perahu Kertas',
                'penulis' => 'Dee Lestari',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2009,
                'stok' => 6,
            ],
            [
                'judul' => 'Hujan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2016,
                'stok' => 8,
            ],
            [
                'judul' => 'Rich Dad Poor Dad',
                'penulis' => 'Robert T. Kiyosaki',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2018,
                'stok' => 5,
            ],
        ];

        foreach ($buku as $data) {
            $ada = DB::table('buku')
                ->where('judul', $data['judul'])
                ->where('penulis', $data['penulis'])
                ->exists();

            if (!$ada) {
                DB::table('buku')->insert(array_merge($data, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        $peminjaman = [
            ['nama_peminjam' => 'Andi', 'judul_buku' => 'Laskar Pelangi', 'tanggal_pinjam' => '2026-12-01', 'tanggal_kembali' => null, 'status' => 'Dipinjam'],
            ['nama_peminjam' => 'Budi', 'judul_buku' => 'Bumi', 'tanggal_pinjam' => '2026-12-02', 'tanggal_kembali' => '2026-12-07', 'status' => 'Dikembalikan'],
            ['nama_peminjam' => 'Citra', 'judul_buku' => 'Negeri 5 Menara', 'tanggal_pinjam' => '2026-12-03', 'tanggal_kembali' => null, 'status' => 'Dipinjam'],
            ['nama_peminjam' => 'Dina', 'judul_buku' => 'Filosofi Teras', 'tanggal_pinjam' => '2026-12-04', 'tanggal_kembali' => '2026-12-09', 'status' => 'Dikembalikan'],
            ['nama_peminjam' => 'Eka', 'judul_buku' => 'Bulan', 'tanggal_pinjam' => '2026-12-05', 'tanggal_kembali' => null, 'status' => 'Dipinjam'],
            ['nama_peminjam' => 'Fajar', 'judul_buku' => 'Dilan 1990', 'tanggal_pinjam' => '2026-12-06', 'tanggal_kembali' => null, 'status' => 'Dipinjam'],
            ['nama_peminjam' => 'Gita', 'judul_buku' => 'Atomic Habits', 'tanggal_pinjam' => '2026-12-07', 'tanggal_kembali' => '2026-12-11', 'status' => 'Dikembalikan'],
            ['nama_peminjam' => 'Hana', 'judul_buku' => 'Perahu Kertas', 'tanggal_pinjam' => '2026-12-08', 'tanggal_kembali' => null, 'status' => 'Dipinjam'],
            ['nama_peminjam' => 'Intan', 'judul_buku' => 'Hujan', 'tanggal_pinjam' => '2026-12-09', 'tanggal_kembali' => '2026-12-12', 'status' => 'Dikembalikan'],
            ['nama_peminjam' => 'Joko', 'judul_buku' => 'Rich Dad Poor Dad', 'tanggal_pinjam' => '2026-12-10', 'tanggal_kembali' => null, 'status' => 'Dipinjam'],
        ];

        foreach ($peminjaman as $data) {
            $ada = DB::table('peminjaman')
                ->where('nama_peminjam', $data['nama_peminjam'])
                ->where('judul_buku', $data['judul_buku'])
                ->where('tanggal_pinjam', $data['tanggal_pinjam'])
                ->exists();

            if (!$ada) {
                DB::table('peminjaman')->insert(array_merge($data, [
                    'bukti_path' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }
}
