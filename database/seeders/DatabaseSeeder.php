<?php

namespace Database\Seeders;

use App\Models\Disease;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\User;
use App\Models\Vegetable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna Demo
        $petani = User::firstOrCreate(
            ['email' => 'petani@panentepat.test'],
            [
                'name' => 'Budi Santoso (Petani Muda)',
                'password' => Hash::make('password'),
                'role' => 'petani',
            ]
        );

        $pakar = User::firstOrCreate(
            ['email' => 'pakar@panentepat.test'],
            [
                'name' => 'Dr. Ir. Siti Rahmawati, M.P. (Pakar Agroteknologi)',
                'password' => Hash::make('password'),
                'role' => 'pakar',
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@panentepat.test'],
            [
                'name' => 'Administrator PanenTepat',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. 5 Komoditas Sayuran Unggulan
        $cabai = Vegetable::firstOrCreate(
            ['name' => 'Cabai Merah'],
            [
                'scientific_name' => 'Capsicum annuum L.',
                'harvest_cycle_days' => 80,
                'description' => 'Tanaman perdu semusim yang sangat populer di Indonesia, bernilai ekonomis tinggi, membutuhkan sinar matahari penuh dan drainase tanah yang baik.',
            ]
        );

        $tomat = Vegetable::firstOrCreate(
            ['name' => 'Tomat'],
            [
                'scientific_name' => 'Solanum lycopersicum',
                'harvest_cycle_days' => 65,
                'description' => 'Sayuran buah kaya vitamin C dan likopen. Rentan terhadap kelembapan tinggi dan memerlukan ajir penopang serta pemangkasan tunas air secara teratur.',
            ]
        );

        $pakcoy = Vegetable::firstOrCreate(
            ['name' => 'Sawi Pakcoy'],
            [
                'scientific_name' => 'Brassica rapa subsp. chinensis',
                'harvest_cycle_days' => 35,
                'description' => 'Sayuran daun hijau yang sangat digemari petani urban dan hidroponik karena masa tanam yang singkat, renyah, dan kaya serat.',
            ]
        );

        $kangkung = Vegetable::firstOrCreate(
            ['name' => 'Kangkung'],
            [
                'scientific_name' => 'Ipomoea aquatica',
                'harvest_cycle_days' => 25,
                'description' => 'Tanaman sayur daun yang sangat adaptif, berumur genjah, cepat dipanen, dan dapat dibudidayakan secara darat maupun semi-akuatik.',
            ]
        );

        $terong = Vegetable::firstOrCreate(
            ['name' => 'Terong'],
            [
                'scientific_name' => 'Solanum melongena',
                'harvest_cycle_days' => 75,
                'description' => 'Tanaman solanaceae dengan buah silindris berwarna ungu atau hijau, menyukai tanah gembur kaya humus dan intensitas sinar matahari cukup.',
            ]
        );

        // 3. Penyakit Tanaman Sayuran (Minimal 2 per komoditas)
        $diseasesData = [
            // Cabai Merah
            [
                'vegetable_id' => $cabai->id,
                'name' => 'Antraknosa (Patek)',
                'pathogen_type' => 'jamur',
                'symptoms' => 'Bercak melingkar melekuk berwarna cokelat kehitaman pada buah cabai, kemudian timbul titik-titik spora berwarna oranye atau kehitaman konsentris. Buah membusuk kering dan gugur prematur.',
                'organic_treatment' => 'Semprotkan ekstrak daun mimba atau rendaman rimpang kunyit. Aplikasi agens hayati Trichoderma sp. atau Gliocladium sp. pada pangkal batang secara rutin sejak fase vegetatif.',
                'chemical_treatment' => 'Gunakan fungisida berbahan aktif Mankozeb, Propineb, atau Azoksistrobin sesuai dosis anjuran. Lakukan rotasi bahan aktif untuk mencegah resistensi jamur.',
                'prevention' => 'Gunakan benih cabai bersertifikat bebas patogen. Atur jarak tanam minimal 50-60 cm agar sirkulasi udara baik. Hindari penggunaan pupuk nitrogen berkadar tinggi secara berlebihan saat musim hujan.',
            ],
            [
                'vegetable_id' => $cabai->id,
                'name' => 'Layu Fusarium',
                'pathogen_type' => 'jamur',
                'symptoms' => 'Tulang daun pucuk memucat, daun layu sebelah pada siang hari yang terik kemudian segar kembali di pagi/malam hari, hingga akhirnya seluruh tanaman layu permanen dan mati. Jika pangkal batang dibelah, tampak cincin berkas pembuluh berwarna cokelat gelap.',
                'organic_treatment' => 'Kocorkan suspensi Trichoderma harzianum pada lubang tanam seminggu sebelum pindah tanam. Cabut dan musnahkan tanaman yang layu parah, lalu taburkan kapur dolomit di bekas lubang tanam.',
                'chemical_treatment' => 'Kocorkan fungisida sistemik berbahan aktif Karbendazim atau Benomil pada lubang tanam tanaman di sekitarnya untuk membatasi penyebaran miselium jamur di dalam tanah.',
                'prevention' => 'Lakukan pergiliran tanaman bukan famili Solanaceae (cabai, tomat, terong) minimal selama 2-3 musim. Buat guludan/bedengan tinggi (minimal 40 cm) dengan saluran drainase yang lancar.',
            ],

            // Tomat
            [
                'vegetable_id' => $tomat->id,
                'name' => 'Busuk Daun (Late Blight)',
                'pathogen_type' => 'jamur',
                'symptoms' => 'Bercak basah berwarna hijau gelap keabu-abuan pada tepi atau ujung daun yang cepat membesar, menjadi cokelat nekrotik, dan tepi lesi tampak lapisan jamur putih keperakan saat kondisi lembap. Batang dan buah dapat terserang bercak cokelat berminyak.',
                'organic_treatment' => 'Semprotkan larutan baking soda (natrium bikarbonat 5 gram/liter air + sedikit sabun cair lembut) atau ekstrak bawang putih sebagai fungisida kontak alami.',
                'chemical_treatment' => 'Aplikasi fungisida berbahan aktif Dimetomorf, Simoksanil, Klorotalonil, atau Tembaga Hidroksida secara preventif terutama ketika cuaca sering berkabut atau hujan rintik.',
                'prevention' => 'Pasang mulsa plastik hitam perak untuk mencegah cipratan spora dari tanah ke daun bawah. Pangkas daun tua yang menyentuh tanah dan hindari penyiraman air dari atas (overhead watering).',
            ],
            [
                'vegetable_id' => $tomat->id,
                'name' => 'Bercak Daun Septoria',
                'pathogen_type' => 'jamur',
                'symptoms' => 'Bercak-bercak kecil berbentuk bundar (diameter 2-3 mm) dengan tepi berwarna cokelat tua dan bagian tengah berwarna putih keabuan. Pada pusat bercak terdapat titik hitam kecil (piknidia). Daun bawah menguning lalu mengering.',
                'organic_treatment' => 'Pangkas dan bakar daun-daun bagian bawah yang terinfeksi. Semprotkan bioprotektan Bacillus subtilis atau suspensi mikroba fotosintetik secara berselang.',
                'chemical_treatment' => 'Semprotkan fungisida kontak berbahan aktif Tembaga Oksiklorida atau Mankozeb pada permukaan atas dan bawah daun secara merata.',
                'prevention' => 'Sanitasi sisa-sisa gulma di sekitar bedengan. Jangan bekerja atau menyentuh tanaman tomat saat dedaunan masih basah oleh embun pagi.',
            ],

            // Sawi Pakcoy
            [
                'vegetable_id' => $pakcoy->id,
                'name' => 'Busuk Basah (Soft Rot)',
                'pathogen_type' => 'bakteri',
                'symptoms' => 'Jaringan batang dan pangkal pelepah daun menjadi lembek, berair, berlendir, dan mengeluarkan aroma busuk yang sangat menyengat khas fermentasi bakteri. Tanaman cepat roboh dan hancur dalam 2-3 hari.',
                'organic_treatment' => 'Segera cabut dan buang tanaman yang terinfeksi ke dalam kantong tertutup jauh dari lahan. Siram tanah bekas tanaman dengan larutan asap cair (wood vinegar) konsentrasi 1:200.',
                'chemical_treatment' => 'Gunakan bakterisida berbahan aktif Streptomisin Sulfat atau Kasugamisin secara berhati-hati pada tanaman sehat di sekeliling area terserang.',
                'prevention' => 'Hindari melukai akar atau batang saat penyiangan gulma. Pastikan bedengan tidak tergenang air saat hujan lebat. Sterilisasi pisau panen dan alat pertanian dengan alkohol atau pemutih encer.',
            ],
            [
                'vegetable_id' => $pakcoy->id,
                'name' => 'Ulat Grayak (Spodoptera litura)',
                'pathogen_type' => 'hama',
                'symptoms' => 'Daun berlubang-lubang tidak beraturan, bahkan menyisakan epidermis atas yang transparan tipis atau hanya menyisakan tulang daun pada serangan berat. Sering ditemukan kotoran ulat berwarna hitam kehijauan pada celah ketiak daun.',
                'organic_treatment' => 'Semprotkan bioinsektisida berbahan Bacillus thuringiensis (Bt) pada sore hari, atau pestisida nabati rebusan tembakau dan ekstrak daun sirsak.',
                'chemical_treatment' => 'Semprotkan insektisida berbahan aktif Emamektin Benzoat, Klorantraniliprol, atau Spinetoram saat populasi ulat melewati ambang kendali ekonomi.',
                'prevention' => 'Pasang perangkap feromon seksual dan lampu perangkap (light trap) di pinggir lahan untuk menangkap ngengat dewasa sebelum bertelur. Pasang jaring serangga (insect net) pada instalasi hidroponik.',
            ],

            // Kangkung
            [
                'vegetable_id' => $kangkung->id,
                'name' => 'Karat Putih',
                'pathogen_type' => 'jamur',
                'symptoms' => 'Muncul tonjolan bisul atau pustul berwarna putih kekuningan di bagian bawah daun kangkung. Pada bagian atas daun yang sejajar, tampak bercak klorotik kuning pucat. Daun menjadi keriting dan kaku.',
                'organic_treatment' => 'Semprotkan air rebusan sirih dan lengkuas yang telah disaring, atau aplikasi biofungisida berbahan Trichoderma secara preventif.',
                'chemical_treatment' => 'Aplikasikan fungisida protektif berbahan aktif Ziram, Klorotalonil, atau Azoksistrobin dengan perekat perata pestisida agar larutan menempel pada daun kangkung yang berlilin.',
                'prevention' => 'Gunakan jarak tanam yang tidak terlalu rapat (atur kerapatan tebar benih). Hindari genangan air yang mengendap terlalu lama pada budidaya kangkung darat.',
            ],
            [
                'vegetable_id' => $kangkung->id,
                'name' => 'Bercak Daun Cercospora',
                'pathogen_type' => 'jamur',
                'symptoms' => 'Bercak kecil berbentuk bulat konsentris berwarna cokelat kemerahan dengan cincin halo kuning di sekelilingnya. Jika bercak membesar, bagian tengahnya robek atau berlubang (shot-hole effect).',
                'organic_treatment' => 'Semprotkan larutan belerang cair (sulfur) konsentrasi rendah atau ekstrak daun nimba secara berkala tiap 5 hari.',
                'chemical_treatment' => 'Semprotkan fungisida kontak Mankozeb atau Karbendazim sesuai dosis rekomendasi.',
                'prevention' => 'Lakukan pergiliran komoditas sayuran daun. Bersihkan guluma inang di tepi pematang kebun.',
            ],

            // Terong
            [
                'vegetable_id' => $terong->id,
                'name' => 'Layu Bakteri (Ralstonia)',
                'pathogen_type' => 'bakteri',
                'symptoms' => 'Tanaman layu mendadak dan cepat dari pucuk ke bawah saat kondisi panas tanpa didahului penguningan daun yang jelas (daun tetap berwarna hijau saat layu). Jika pangkal batang dipotong dan dicelupkan ke segelas air bening, akan keluar eksudat benang lendir putih susu (bacterial ooze).',
                'organic_treatment' => 'Cabut dan bakar tanaman terinfeksi hingga ke akarnya. Tambahkan biokontrol Pseudomonas fluorescens pada lubang tanam di sekitarnya.',
                'chemical_treatment' => 'Bakterisida Oksitetrasiklin atau Tembaga Oksisulfat dapat digunakan secara kocor pada tanaman di blok yang belum memperlihatkan gejala.',
                'prevention' => 'Gunakan bibit hasil sambung pucuk (grafting) dengan batang bawah terong liar (takokak / Solanum torvum) yang tahan penyakit tular tanah. Atur pH tanah pada rentang netral (6.0 - 6.8).',
            ],
            [
                'vegetable_id' => $terong->id,
                'name' => 'Virus Kuning / Gemini Virus (Vektor Kutu Kebul)',
                'pathogen_type' => 'virus',
                'symptoms' => 'Helaian daun muda mengeriting ke atas, menyusut mengecil (cupping), tulang daun menebal, dan warna daun berubah menjadi mozaik belang kuning cerah. Tanaman tumbuh kerdil dan gagal menghasilkan buah.',
                'organic_treatment' => 'Kendalikan populasi vektor serangga (kutu kebul) dengan menyemprotkan minyak nimba murni (neem oil) atau sabun kalium cair. Pasang perangkap lekat kuning (yellow sticky trap) setinggi tajuk tanaman.',
                'chemical_treatment' => 'Kendalikan kutu kebul vektor virus menggunakan insektisida sistemik berbahan aktif Tiametoksam, Imidakloprid, atau Asetamiprid.',
                'prevention' => 'Gunakan mulsa plastik perak untuk memantulkan sinar ultraviolet yang mengusir kutu kebul. Eradikasi segera gulma babadotan (Ageratum conyzoides) di sekitar kebun yang menjadi reservoir virus.',
            ],
        ];

        foreach ($diseasesData as $diseaseItem) {
            Disease::firstOrCreate(
                [
                    'vegetable_id' => $diseaseItem['vegetable_id'],
                    'name' => $diseaseItem['name'],
                ],
                $diseaseItem
            );
        }

        // 4. Seed Contoh Topik Diskusi Forum Komunitas
        $firstPost = ForumPost::firstOrCreate(
            ['title' => 'Daun cabai merah saya timbul bercak cekung melingkar di bedeng A, apakah ini patek?'],
            [
                'user_id' => $petani->id,
                'vegetable_id' => $cabai->id,
                'content' => 'Halo rekan petani dan pakar, musim hujan minggu ini intensitasnya cukup tinggi. Saya menemukan beberapa buah cabai merah di bedengan blok timur mengalami bercak hitam melekuk seperti terbakar rokok. Apakah ini gejala antraknosa (patek)? Mohon saran penanganan organik yang efektif agar tidak menular ke bedeng sebelah.',
            ]
        );

        // Komentar dan Verifikasi Solusi oleh Pakar
        $comment1 = ForumComment::firstOrCreate(
            [
                'post_id' => $firstPost->id,
                'user_id' => $pakar->id,
            ],
            [
                'comment' => 'Salam sukses bertani, Mas Budi. Benar sekali, ciri lesi melingkar yang melekuk ke dalam pada buah cabai di musim hujan adalah gejala khas Antraknosa (Colletotrichum sp.). Langkah mendesak: 1) Segera petik dan kubur seluruh buah yang bergejala, jangan biarkan jatuh membusuk di bedengan. 2) Pangkas daun tua di bagian bawah untuk memperbaiki aerasi. 3) Semprotkan agens hayati Trichoderma atau ekstrak daun nimba dicampur rimpang kunyit selang 3 hari sekali pada sore hari. Pastikan drainase air lancar.',
                'is_verified_solution' => true,
            ]
        );

        $secondPost = ForumPost::firstOrCreate(
            ['title' => 'Tips mencegah ulat grayak pada sawi pakcoy hidroponik tanpa racun kimia berbahaya'],
            [
                'user_id' => $petani->id,
                'vegetable_id' => $pakcoy->id,
                'content' => 'Bagi teman-teman urban farming yang menanam pakcoy di greenhouse atau pekarangan rumah, bagaimana cara terbaik menangani kupu-kupu malam yang suka bertelur dan menetas jadi ulat grayak? Daun pakcoy saya mulai berlubang kecil-kecil.',
            ]
        );

        ForumComment::firstOrCreate(
            [
                'post_id' => $secondPost->id,
                'user_id' => $pakar->id,
            ],
            [
                'comment' => 'Untuk pakcoy hidroponik, langkah terbaik adalah pasang insect net ukuran minimal 40 mesh di sekeliling instalasi agar ngengat tidak bisa masuk. Jika sudah ada ulat kecil yang menetas, semprotkan bioinsektisida Bacillus thuringiensis (Bt) pada sore hari menjelang malam saat ulat mulai aktif makan. Bt aman untuk manusia dan sayuran langsung bisa dicuci bersih saat panen.',
                'is_verified_solution' => true,
            ]
        );
    }
}
