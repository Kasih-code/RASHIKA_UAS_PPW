<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            'admin' => ['name' => 'Admin Akademik', 'role' => 'admin'],
            'pemohon_1' => ['name' => 'Pemohon Satu', 'role' => 'pemohon'],
            'pemohon_2' => ['name' => 'Pemohon Dua', 'role' => 'pemohon'],
        ];

        foreach ($users as $username => $attributes) {
            User::updateOrCreate(
                ['email' => $username.'@uas.test'],
                [...$attributes, 'password' => 'password'],
            );
        }

        $jenisSurats = [
            ['kode' => 'JS01', 'nama' => 'Surat Aktif Kuliah'],
            ['kode' => 'JS02', 'nama' => 'Surat Pengantar Penelitian'],
        ];

        foreach ($jenisSurats as $attributes) {
            JenisSurat::updateOrCreate(['kode' => $attributes['kode']], $attributes);
        }

        $permintaans = [
            ['kode' => 'SR01', 'user' => 'pemohon_1', 'jenis_surat' => 'JS01'],
            ['kode' => 'SR02', 'user' => 'pemohon_2', 'jenis_surat' => 'JS02'],
        ];

        foreach ($permintaans as $attributes) {
            $user = User::where('email', $attributes['user'].'@uas.test')->firstOrFail();
            $jenisSurat = JenisSurat::where('kode', $attributes['jenis_surat'])->firstOrFail();

            $user->permintaans()->firstOrCreate(
                ['kode' => $attributes['kode']],
                [
                    'jenis_surat_id' => $jenisSurat->id,
                    'catatan' => 'Permintaan awal Paket E',
                    'status' => 'menunggu',
                ],
            );
        }
    }
}
