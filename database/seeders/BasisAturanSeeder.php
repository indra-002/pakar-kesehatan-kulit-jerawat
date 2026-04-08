<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BasisAturan;
use App\Models\DetailBasisAturan;
use App\Models\Gejala;
use App\Models\Penyakit;

class BasisAturanSeeder extends Seeder
{
    public function run(): void
    {
        // Map: aturan => [penyakit_kode, [gejala_kode list]]
        $rules = [
            ['penyakit' => 'H05', 'gejalas' => ['G08', 'G10', 'G32', 'G36', 'G40', 'G41']],
            ['penyakit' => 'H09', 'gejalas' => ['G01', 'G08', 'G10', 'G28', 'G46']],
            ['penyakit' => 'H08', 'gejalas' => ['G01', 'G04', 'G15', 'G45']],
            ['penyakit' => 'H04', 'gejalas' => ['G01', 'G15', 'G28', 'G38', 'G39']],
            ['penyakit' => 'H10', 'gejalas' => ['G10', 'G32', 'G40', 'G47', 'G48']],
            ['penyakit' => 'H02', 'gejalas' => ['G08', 'G10', 'G30', 'G32', 'G33', 'G34', 'G35', 'G36']],
            ['penyakit' => 'H07', 'gejalas' => ['G01', 'G08', 'G10', 'G29', 'G32', 'G43', 'G44']],
            ['penyakit' => 'H03', 'gejalas' => ['G05', 'G08', 'G10', 'G32', 'G37']],
            ['penyakit' => 'H01', 'gejalas' => ['G03', 'G08', 'G10', 'G28', 'G29', 'G30', 'G31', 'G32']],
            ['penyakit' => 'H06', 'gejalas' => ['G05', 'G08', 'G19', 'G42']],
            ['penyakit' => 'P01', 'gejalas' => ['G01', 'G02', 'G03', 'G04', 'G05']],
            ['penyakit' => 'P02', 'gejalas' => ['G01', 'G05', 'G06', 'G07', 'G08']],
            ['penyakit' => 'P03', 'gejalas' => ['G03', 'G08', 'G09', 'G10']],
            ['penyakit' => 'P04', 'gejalas' => ['G01', 'G05', 'G11', 'G12', 'G13']],
            ['penyakit' => 'P05', 'gejalas' => ['G01', 'G03', 'G07', 'G08', 'G13', 'G14', 'G15']],
            ['penyakit' => 'P06', 'gejalas' => ['G01', 'G04', 'G05', 'G13', 'G16', 'G17']],
            ['penyakit' => 'P07', 'gejalas' => ['G02', 'G03', 'G08', 'G18', 'G19']],
            ['penyakit' => 'P08', 'gejalas' => ['G05', 'G07', 'G20', 'G21', 'G22']],
            ['penyakit' => 'P09', 'gejalas' => ['G05', 'G23', 'G24', 'G25']],
            ['penyakit' => 'P10', 'gejalas' => ['G02', 'G08', 'G19', 'G26', 'G27']],
        ];

        foreach ($rules as $rule) {
            $penyakit = Penyakit::where('kode', $rule['penyakit'])->first();
            if (!$penyakit) continue;

            $basisAturan = BasisAturan::create([
                'penyakit_id' => $penyakit->id,
            ]);

            foreach ($rule['gejalas'] as $kodeGejala) {
                $gejala = Gejala::where('kode', $kodeGejala)->first();
                if (!$gejala) continue;

                DetailBasisAturan::create([
                    'basis_aturan_id' => $basisAturan->id,
                    'gejala_id' => $gejala->id,
                ]);
            }
        }
    }
}
