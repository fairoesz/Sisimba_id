<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // akun admin untuk demo
        User::create([
            'name'     => 'Admin Sisimba',
            'no_wa'    => '081234567890',
            'role'     => 'admin',
            'password' => 'admin123',
        ]);

        // akun user biasa untuk coba login
        User::create([
            'name'     => 'Budi',
            'no_wa'    => '089876543210',
            'role'     => 'user',
            'password' => 'budi123',
        ]);

        // contoh data hewan kurban
        $hewan = [
            ['jenis' => 'kambing', 'nama' => 'Kambing Etawa Jantan', 'harga' => 2500000, 'stok' => 8, 'foto' => 'kambing.svg', 'deskripsi' => 'Kambing etawa sehat, umur 1-2 tahun, bobot sekitar 40 kg.'],
            ['jenis' => 'kambing', 'nama' => 'Kambing Boerawa',        'harga' => 3200000, 'stok' => 5, 'foto' => 'kambing.svg', 'deskripsi' => 'Kambing boerawa gemuk dan kuat, cocok untuk aqiqah maupun kurban.'],
            ['jenis' => 'domba',   'nama' => 'Domba Garut',            'harga' => 2000000, 'stok' => 10, 'foto' => 'domba.svg',  'deskripsi' => 'Domba garut asli, umur 1 tahun, bulu tebal dan sehat.'],
            ['jenis' => 'domba',   'nama' => 'Domba Merino',           'harga' => 2750000, 'stok' => 6, 'foto' => 'domba.svg',  'deskripsi' => 'Domba merino ukuran besar, bobot 50 kg ke atas.'],
            ['jenis' => 'sapi',    'nama' => 'Sapi Limousin',          'harga' => 18000000, 'stok' => 3, 'foto' => 'sapi.svg',  'deskripsi' => 'Sapi limousin kurban pilihan, bobot 400-450 kg, bersertifikat kesehatan.'],
            ['jenis' => 'sapi',    'nama' => 'Sapi Simmental',         'harga' => 20000000, 'stok' => 2, 'foto' => 'sapi.svg',  'deskripsi' => 'Sapi simmental super, bobot 450-500 kg, siap kurban.'],
        ];

        foreach ($hewan as $item) {
            Hewan::create($item);
        }
    }
}
