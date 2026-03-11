<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jabatan;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        // ========================
        // 1. Seed Master Jabatan
        // ========================
        $jabatanData = [
            ['nama_jabatan' => 'Sekertaris Dewan',          'kode_jabatan' => 'SEKWAN'],
            ['nama_jabatan' => 'Kepala Bagian Umum',         'kode_jabatan' => 'KABAG-UM'],
            ['nama_jabatan' => 'Staf Administrasi',          'kode_jabatan' => 'STAF-ADM'],
            ['nama_jabatan' => 'Kepala Sub Bagian',          'kode_jabatan' => 'KASUBAG'],
            ['nama_jabatan' => 'Analis Kebijakan',           'kode_jabatan' => 'ANL-KBJ'],
            ['nama_jabatan' => 'Pranata Komputer',           'kode_jabatan' => 'PRTK-KMP'],
            ['nama_jabatan' => 'Bendahara Pengeluaran',      'kode_jabatan' => 'BND-KLR'],
            ['nama_jabatan' => 'Kepala Bidang SDM',          'kode_jabatan' => 'KABID-SDM'],
        ];

        foreach ($jabatanData as $jab) {
            Jabatan::firstOrCreate(['kode_jabatan' => $jab['kode_jabatan']], $jab);
        }

        // ========================
        // 2. Seed Data Pegawai Fix (sesuai screenshot)
        // ========================
        $pegawaiFix = [
            [
                'nip'     => '196410081860310009',
                'nama'    => 'Muh Gufransan J',
                'jabatan' => 'Sekertaris Dewan',
                'status'  => 'Aktif',
            ],
            [
                'nip'     => '196410081860310010',
                'nama'    => 'Muh Habib Al Rasyid E',
                'jabatan' => 'Sekertaris Dewan',
                'status'  => 'Pensiun',
            ],
            [
                'nip'     => '196410081860310011',
                'nama'    => 'Muh Habib Al Rasyid E',
                'jabatan' => 'Sekertaris Dewan',
                'status'  => 'Pindah',
            ],
        ];

        foreach ($pegawaiFix as $data) {
            Pegawai::firstOrCreate(['nip' => $data['nip']], array_merge($data, ['is_hidden' => false]));
        }

        // ========================
        // 3. Seed Data Dummy (97 pegawai tambahan)
        // ========================
        Pegawai::factory()->count(97)->create();

        $this->command->info('✅ Seeder PegawaiSeeder selesai! Total: ' . Pegawai::count() . ' pegawai.');
    }
}