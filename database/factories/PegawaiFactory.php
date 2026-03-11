<?php

namespace Database\Factories;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

class PegawaiFactory extends Factory
{
    protected $model = Pegawai::class;

    private array $jabatanList = [
        'Sekertaris Dewan',
        'Kepala Bagian Umum',
        'Staf Administrasi',
        'Kepala Sub Bagian',
        'Analis Kebijakan',
        'Pranata Komputer',
        'Bendahara Pengeluaran',
        'Kepala Bidang SDM',
    ];

    public function definition(): array
    {
        $tahunLahir = $this->faker->numberBetween(1960, 1985);
        $bulanLahir = str_pad($this->faker->numberBetween(1, 12), 2, '0', STR_PAD_LEFT);
        $tanggalLahir = str_pad($this->faker->numberBetween(1, 28), 2, '0', STR_PAD_LEFT);
        $nomorUrut = str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT);
        $nip = "{$tahunLahir}{$bulanLahir}{$tanggalLahir}1860{$nomorUrut}";

        return [
            'nip'       => $nip,
            'nama'      => $this->faker->name('male'),
            'jabatan'   => $this->faker->randomElement($this->jabatanList),
            'status'    => $this->faker->randomElement(['Aktif', 'Aktif', 'Aktif', 'Pensiun', 'Pindah']),
            'is_hidden' => false,
        ];
    }

    public function aktif(): static
    {
        return $this->state(['status' => 'Aktif']);
    }

    public function pensiun(): static
    {
        return $this->state(['status' => 'Pensiun']);
    }

    public function pindah(): static
    {
        return $this->state(['status' => 'Pindah']);
    }

    public function hidden(): static
    {
        return $this->state(['is_hidden' => true]);
    }
}