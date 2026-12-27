<?php

namespace Database\Seeders;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pakai poli yang sudah ada, atau buat "Poli Umum" jika belum ada sama sekali
        $poli = Poli::first() ?? Poli::create([
            'nama_poli' => 'Poli Umum',
            'keterangan' => 'Pelayanan kesehatan umum',
        ]);

        $users = [
            [
                'nama' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'role' => 'admin',
            ],
            [
                'nama' => 'Dokter',
                'email' => 'dokter@gmail.com',
                'password' => Hash::make('dokter'),
                'role' => 'dokter',
                'id_poli' => $poli->id,
            ],
            [
                'nama' => 'Pasien',
                'email' => 'pasien@gmail.com',
                'password' => Hash::make('pasien'),
                'role' => 'pasien',
            ],
        ];

        foreach ($users as $data) {
            // Aman dijalankan ulang: tidak membuat user ganda & tidak mereset password
            $user = User::firstOrCreate(['email' => $data['email']], $data);

            if ($user->role === 'dokter' && ! $user->id_poli) {
                $user->update(['id_poli' => $poli->id]);
            }
        }
    }
}
