<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        $gejalas = [
            ['kode' => 'G01', 'nmgejala' => 'Daun menguning'],
            ['kode' => 'G02', 'nmgejala' => 'Daun mengering'],
            ['kode' => 'G03', 'nmgejala' => 'Terdapat bercak coklat pada daun'],
            ['kode' => 'G04', 'nmgejala' => 'Tanaman busuk dan berlendir'],
            ['kode' => 'G05', 'nmgejala' => 'Tanaman layu'],
            ['kode' => 'G06', 'nmgejala' => 'Akar mengalami pembengkakan'],
            ['kode' => 'G07', 'nmgejala' => 'Tanaman Kecil'],
            ['kode' => 'G08', 'nmgejala' => 'Pertumbuhan lambat dan terhambat'],
            ['kode' => 'G09', 'nmgejala' => 'Bercak daun yang berbentuk oval dan menyebar'],
            ['kode' => 'G10', 'nmgejala' => 'Daun berlubang'],
            ['kode' => 'G11', 'nmgejala' => 'Layu pada bagian cabang batang'],
            ['kode' => 'G12', 'nmgejala' => 'Batang mengering dan berwarna coklat'],
            ['kode' => 'G13', 'nmgejala' => 'Akar busuk'],
            ['kode' => 'G14', 'nmgejala' => 'Daun bergaris-garis yang berwarna hijau muda atau tua'],
            ['kode' => 'G15', 'nmgejala' => 'Daun menggulung atau melengkung'],
            ['kode' => 'G16', 'nmgejala' => 'Tercium bau busuk'],
            ['kode' => 'G17', 'nmgejala' => 'Batang busuk'],
            ['kode' => 'G18', 'nmgejala' => 'Terdapat bercak putih seperti tepung'],
            ['kode' => 'G19', 'nmgejala' => 'Tanaman terlihat lemah'],
            ['kode' => 'G20', 'nmgejala' => 'Bercak hitam mengikuti jalur pada daun'],
            ['kode' => 'G21', 'nmgejala' => 'Garis jalur pada daun berwarna hitam'],
            ['kode' => 'G22', 'nmgejala' => 'Seluruh daun mati'],
            ['kode' => 'G23', 'nmgejala' => 'Terdapat bercak berair pada batang'],
            ['kode' => 'G24', 'nmgejala' => 'Terdapat bagian batang yang seperti kapas'],
            ['kode' => 'G25', 'nmgejala' => 'Batang lemah dan mudah patah'],
            ['kode' => 'G26', 'nmgejala' => 'Bercak kuning dipermukaan atas daun'],
            ['kode' => 'G27', 'nmgejala' => 'Lapisan abu-abu keunguan pada permukaan daun'],
            ['kode' => 'G28', 'nmgejala' => 'Bercak transparan pada daun'],
            ['kode' => 'G29', 'nmgejala' => 'Terdapat ulat hijau/coklat kecil pada bawah daun'],
            ['kode' => 'G30', 'nmgejala' => 'Terdapat telur putih kekuningan pada bawah daun'],
            ['kode' => 'G31', 'nmgejala' => 'Pupa atau kepompong yang berwarna coklat kehijauan'],
            ['kode' => 'G32', 'nmgejala' => 'Tunas yang rusak'],
            ['kode' => 'G33', 'nmgejala' => 'Kerusakan parah pada daun'],
            ['kode' => 'G34', 'nmgejala' => 'Terdapat ulat besar'],
            ['kode' => 'G35', 'nmgejala' => 'Adanya kotoran ulat berupa butiran hitam kecil'],
            ['kode' => 'G36', 'nmgejala' => 'Tanaman tampak gundul'],
            ['kode' => 'G37', 'nmgejala' => 'Terdapat lubang pada batang'],
            ['kode' => 'G38', 'nmgejala' => 'Terdapat seperti terowongan atau jalur berbelok-belok pada daun'],
            ['kode' => 'G39', 'nmgejala' => 'Terlihat hama kecil didalam daun'],
            ['kode' => 'G40', 'nmgejala' => 'Daun sobek atau terpotong'],
            ['kode' => 'G41', 'nmgejala' => 'Tepi daun bergerigi'],
            ['kode' => 'G42', 'nmgejala' => 'Akar tanaman rusak atau terpotong'],
            ['kode' => 'G43', 'nmgejala' => 'Tanaman terlihat kotor'],
            ['kode' => 'G44', 'nmgejala' => 'Tunas yang tidak sempurna'],
            ['kode' => 'G45', 'nmgejala' => 'Terdapat kutu daun pada atas atau bawah daun'],
            ['kode' => 'G46', 'nmgejala' => 'Terdapat kumbang dewasa berwarna coklat'],
            ['kode' => 'G47', 'nmgejala' => 'Terdapat bekas lendir pada daun atau batang'],
            ['kode' => 'G48', 'nmgejala' => 'Terdapat siput dewasa atau telur disekitar tanaman'],
        ];

        foreach ($gejalas as $gejala) {
            Gejala::create($gejala);
        }
    }
}
