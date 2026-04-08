<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyakit;

class PenyakitSeeder extends Seeder
{
    public function run(): void
    {
        $penyakits = [
            [
                'kode' => 'H01',
                'nmpenyakit' => 'Hama Ulat Tritip Plutela (Plutela Xylostella)',
                'keterangan' => 'Ulat Tritip Plutela adalah larva dari ngengat Plutella xylostella yang menyerang tanaman sawi dengan menggigit dan membuat lubang-lubang kecil pada daun. Serangan ini menyebabkan daun berlubang dan mengurangi kemampuan fotosintesis tanaman, yang mengakibatkan penurunan kualitas dan hasil panen.',
                'solusi' => 'Untuk mengatasi serangan ulat tritip Plutella pada tanaman sawi, gunakan insektisida secara bergantian, manfaatkan musuh alami seperti parasitoid dan predator, dan lakukan rotasi tanaman. Jaga kebersihan lahan, gunakan jaring pelindung, dan lakukan inspeksi rutin.',
            ],
            [
                'kode' => 'H02',
                'nmpenyakit' => 'Hama Ulat Grayak (Spodoptera Litura)',
                'keterangan' => 'Ulat Grayak adalah larva dari ngengat Spodoptera litura yang memakan daun sawi pada malam hari dan bersembunyi di tanah pada siang hari. Hama ini menyebabkan kerusakan besar pada dedaunan.',
                'solusi' => 'Untuk mengatasi ulat grayak pada sawi, gunakan insektisida dan gantilah secara berkala untuk mencegah resistensi. Manfaatkan musuh alami seperti parasitoid dan predator. Lakukan rotasi tanaman.',
            ],
            [
                'kode' => 'H03',
                'nmpenyakit' => 'Hama Ulat Tanah (Agrotis SP.)',
                'keterangan' => 'Ulat Tanah adalah larva dari ngengat Agrotis spp. yang menyerang tanaman sawi dengan memotong bibit di permukaan tanah dan memakan akar serta batang muda.',
                'solusi' => 'Penerapan pengendalian hayati dengan memanfaatkan nematoda parasit atau bakteri entomopatogen. Penggunaan insektisida yang efektif dan perangkap feromon.',
            ],
            [
                'kode' => 'H04',
                'nmpenyakit' => 'Hama Leaf Miner (Lirimyza sp)',
                'keterangan' => 'Leaf Miner adalah larva dari lalat kecil Liriomyza spp. yang memakan jaringan daun dari dalam, menciptakan jalur-jalur transparan pada daun sawi.',
                'solusi' => 'Gunakan insektisida selektif yang efektif terhadap larva leaf miner. Manfaatkan pengendalian hayati dengan parasitoid alami. Jaga kebersihan lahan.',
            ],
            [
                'kode' => 'H05',
                'nmpenyakit' => 'Hama Belalang (Orthoptera)',
                'keterangan' => 'Belalang dari ordo Orthoptera memakan berbagai bagian tanaman sawi, termasuk daun, batang, dan biji.',
                'solusi' => 'Gunakan insektisida yang efektif, lakukan pemantauan rutin dan pengendalian mekanis. Manfaatkan predator alami seperti burung.',
            ],
            [
                'kode' => 'H06',
                'nmpenyakit' => 'Hama Uret (Lepidiota Stigma)',
                'keterangan' => 'Uret adalah larva dari kumbang Lepidiota stigma yang memakan akar tanaman sawi, menyebabkan tanaman layu dan mati.',
                'solusi' => 'Penggunaan insektisida yang efektif seperti chlorpyrifos atau carbaryl. Pemantauan rutin dan praktik sanitasi tanaman.',
            ],
            [
                'kode' => 'H07',
                'nmpenyakit' => 'Hama Ulat Krop (Crocidolomia Binotalis)',
                'keterangan' => 'Ulat Krop adalah larva dari ngengat Crocidolomia binotalis yang menyerang tanaman sawi dengan memakan krop atau kuncup bunga.',
                'solusi' => 'Pengendalian ulat krop melibatkan penggunaan insektisida yang sesuai dan efektif. Pemantauan secara rutin terhadap tanaman.',
            ],
            [
                'kode' => 'H08',
                'nmpenyakit' => 'Hama Kutu Daun (Aphids)',
                'keterangan' => 'Kutu Daun adalah serangga kecil dari keluarga Aphididae yang menyedot getah dari daun dan batang sawi.',
                'solusi' => 'Penggunaan insektisida seperti neem oil atau sabun insektisida. Memanfaatkan musuh alami seperti ladybugs.',
            ],
            [
                'kode' => 'H09',
                'nmpenyakit' => 'Hama Kumbang Daun (Phyllotreta Spp.)',
                'keterangan' => 'Kumbang Daun adalah kumbang kecil dari genus Phyllotreta yang memakan daun tanaman sawi, meninggalkan lubang-lubang kecil pada daun.',
                'solusi' => 'Penerapan pengendalian mekanis seperti pemungutan manual. Penggunaan insektisida ramah lingkungan. Rotasi tanaman.',
            ],
            [
                'kode' => 'H10',
                'nmpenyakit' => 'Hama Siput (Gastropada)',
                'keterangan' => 'Siput dari kelas Gastropoda memakan daun, batang, dan buah tanaman sawi, menyebabkan kerusakan besar pada tanaman.',
                'solusi' => 'Pembersihan manual, aplikasi penghalang fisik, penggunaan perangkap siput, dan penerapan insektisida atau racun siput yang aman.',
            ],
            [
                'kode' => 'P01',
                'nmpenyakit' => 'Penyakit Busuk Daun (Phytophthora sp.)',
                'keterangan' => 'Busuk Daun disebabkan oleh jamur Phytophthora sp. menyebabkan daun sawi berubah warna menjadi coklat atau hitam dan membusuk.',
                'solusi' => 'Meningkatkan drainase tanah, membuang tanaman terinfeksi, penggunaan fungisida yang efektif terhadap Phytophthora.',
            ],
            [
                'kode' => 'P02',
                'nmpenyakit' => 'Penyakit Akar Gada (Plasmodiophora Brassicae)',
                'keterangan' => 'Akar Gada disebabkan oleh patogen Plasmodiophora brassicae, menginfeksi akar sawi dan menyebabkan pembengkakan.',
                'solusi' => 'Menjaga pH tanah di kisaran 7,2 melalui penambahan kapur. Rotasi tanaman dengan tanaman non-kubis selama 3-4 tahun.',
            ],
            [
                'kode' => 'P03',
                'nmpenyakit' => 'Penyakit Bercak Daun (Phoma spp.)',
                'keterangan' => 'Penyakit Bercak Daun disebabkan oleh jamur Phoma spp. menghasilkan bercak-bercak bulat kecil berwarna coklat atau hitam pada daun.',
                'solusi' => 'Gunakan benih sehat dan tahan penyakit. Hindari penyiraman berlebihan. Pemangkasan daun terinfeksi dan penggunaan fungisida.',
            ],
            [
                'kode' => 'P04',
                'nmpenyakit' => 'Penyakit Layu Fusarium',
                'keterangan' => 'Layu Fusarium disebabkan oleh jamur Fusarium oxysporum yang menginfeksi sistem pembuluh tanaman.',
                'solusi' => 'Membuang tanaman terinfeksi, menjaga kebersihan lahan, menggunakan varietas tahan fusarium, memperbaiki drainase tanah.',
            ],
            [
                'kode' => 'P05',
                'nmpenyakit' => 'Penyakit Mosaik (Turnip Mosaic Virus)',
                'keterangan' => 'Virus Mosaik pada sawi disebabkan oleh Turnip Mosaic Virus (TuMV). Gejala termasuk pola mosaik pada daun.',
                'solusi' => 'Mengendalikan vektor penular seperti kutu daun. Menanam varietas tahan. Membuang tanaman terinfeksi.',
            ],
            [
                'kode' => 'P06',
                'nmpenyakit' => 'Penyakit Busuk Lunak (Pectobacterium carotovorum)',
                'keterangan' => 'Busuk Lunak disebabkan oleh bakteri Pectobacterium carotovorum yang menginfeksi jaringan tanaman.',
                'solusi' => 'Buang tanaman terinfeksi segera. Hindari luka pada tanaman. Menjaga kebersihan lahan dengan sanitasi baik.',
            ],
            [
                'kode' => 'P07',
                'nmpenyakit' => 'Penyakit Karat Putih (Albugo candida)',
                'keterangan' => 'Karat Putih disebabkan oleh jamur Albugo candida yang menghasilkan pustula putih pada daun, batang, dan bunga sawi.',
                'solusi' => 'Penghilangan bagian tanaman terinfeksi. Mengurangi kelembapan dengan meningkatkan sirkulasi udara. Penggunaan fungisida.',
            ],
            [
                'kode' => 'P08',
                'nmpenyakit' => 'Penyakit Busuk Hitam (Xanthomonas campestris)',
                'keterangan' => 'Busuk Hitam disebabkan oleh bakteri Xanthomonas campestris menyebabkan pembusukan hitam pada tepi daun, batang, dan akar.',
                'solusi' => 'Penggunaan benih bebas patogen. Menjaga kebersihan lahan. Menggunakan bakterisida yang sesuai.',
            ],
            [
                'kode' => 'P09',
                'nmpenyakit' => 'Penyakit Busuk Batang (Sclerotinia sclerotiorum)',
                'keterangan' => 'Busuk Batang disebabkan oleh jamur Sclerotinia sclerotiorum yang menginfeksi batang tanaman sawi.',
                'solusi' => 'Membuang tanaman terinfeksi. Menjaga kelembapan tanah tetap rendah. Penggunaan fungisida yang efektif.',
            ],
            [
                'kode' => 'P10',
                'nmpenyakit' => 'Penyakit Embun Bulu (Downy Mildew)',
                'keterangan' => 'Embun Bulu disebabkan oleh jamur Pseudoperonospora cubensis yang menghasilkan bercak kuning pada daun.',
                'solusi' => 'Meningkatkan sirkulasi udara. Menanam varietas tahan. Menggunakan fungisida yang efektif terhadap downy mildew.',
            ],
        ];

        foreach ($penyakits as $penyakit) {
            Penyakit::create($penyakit);
        }
    }
}
