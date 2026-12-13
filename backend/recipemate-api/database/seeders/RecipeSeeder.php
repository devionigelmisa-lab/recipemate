<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $userId = DB::table('users')->value('id') ?? 1;

        $meatId = DB::table('categories')->where('name', 'Daging')->value('id') ?? 1;
        $makananlautId = DB::table('categories')->where('name', 'Makanan Laut')->value('id') ?? 2;
        $sayuranId = DB::table('categories')->where('name', 'Sayuran')->value('id') ?? 3;
        $telurtahutempeId = DB::table('categories')->where('name', 'Telur, Tahu & Tempe')->value('id') ?? 4;
        $nasimieId = DB::table('categories')->where('name', 'Nasi & Mie')->value('id') ?? 5;

        $recipes = [
            [
                'user_id' => $userId,
                'category_id' => $meatId,
                'title' => 'Ayam Kecap Pedas Manis',
                'description' => 'Potongan daging ayam fillet empuk yang dimasak dengan bumbu kecap manis dan cabai merah.',
                'ingredients' => "300 gr Daging Ayam Fillet\n4 sdm Kecap Manis\n1 sdm Saus Tiram\n3 buah Cabai Merah Keriting\n3 siung Bawang Merah\n2 siung Bawang Putih\nGaram dan Gula Pasir secukupnya",
                'instructions' => "1. Marinasi daging ayam fillet dengan sedikit garam dan bawang putih halus selama 10 menit.\n2. Tumis ayam hingga berubah warna kecokelatan.\n3. Masukkan irisan cabai merah, bawang merah, kecap manis, saus tiram, dan sedikit air.\n4. Masak hingga kuah mengental dan bumbu meresap sempurna.",
                'cooking_time' => 25,
                'servings' => 3,
                'image' => '/images/ayamkecap.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $meatId,
                'title' => 'Ayam Goreng Lengkuas',
                'description' => 'Ayam ungkep bumbu kuning dengan serundeng lengkuas gurih dan renyah yang meresap hingga ke tulang.',
                'ingredients' => "500 gr Daging Ayam Potong\n100 gr Lengkuas (parut kasar)\n4 siung Bawang Putih\n5 siung Bawang Merah\n2 cm Kunyit\n1 sdt Ketumbar Bubuk\n2 lembar Daun Salam\nGaram dan Minyak Goreng secukupnya",
                'instructions' => "1. Haluskan bawang putih, bawang merah, kunyit, ketumbar, dan garam.\n2. Ungkep potongan ayam bersama bumbu halus, lengkuas parut, daun salam, dan sedikit air hingga empuk dan air menyusut.\n3. Goreng ayam dalam minyak panas hingga kecokelatan, lalu goreng sisa remahan lengkuas hingga renyah dan taburkan di atas ayam.",
                'cooking_time' => 40,
                'servings' => 4,
                'image' => '/images/ayam-goreng-lengkuas.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $makananlautId,
                'title' => 'Udang Saus Tiram Bawang Putih',
                'description' => 'Udang segar yang ditumis cepat dengan saus tiram gurih, bawang putih harum, dan irisan daun bawang.',
                'ingredients' => "250 gr Udang Kupas Segar\n2 sdm Saus Tiram\n1 sdm Kecap Manis\n3 siung Bawang Putih (cincang halus)\n2 buah Cabai Merah Keriting\n1 batang Daun Bawang\nMinyak Goreng dan Garam secukupnya",
                'instructions' => "1. Bersihkan udang, belah punggungnya, lalu bilas hingga bersih.\n2. Panaskan sedikit minyak goreng, tumis bawang putih cincang dan irisan cabai hingga harum.\n3. Masukkan udang, masak hingga berubah warna kemerahan.\n4. Tambahkan saus tiram, kecap manis, garam, dan sedikit air, aduk rata hingga bumbu meresap lalu taburi daun bawang.",
                'cooking_time' => 15,
                'servings' => 2,
                'image' => '/images/udangsaustiram.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $makananlautId,
                'title' => 'Cumi Asam Manis',
                'description' => 'Potongan cumi segar empuk dengan siraman saus asam manis pedas segar yang menggugah selera.',
                'ingredients' => "300 gr Cumi Segar (potong cincin)\n3 sdm Saus Tomat\n1 sdm Saus Sambal\n1 sdm Saus Tiram\n3 siung Bawang Putih\n1/2 buah Bawang Bombai\n1 buah Tomat Merah\nGaram, Gula Pasir, dan Air secukupnya",
                'instructions' => "1. Cuci bersih cumi yang sudah dipotong cincin, lumuri sedikit air jeruk nipis selama 5 menit lalu bilas.\n2. Tumis bawang putih dan bawang bombai hingga harum.\n3. Masukkan saus tomat, saus sambal, saus tiram, potongan tomat, garam, gula, dan sedikit air.\n4. Masukkan cumi dan masak cepat selama 2–3 menit agar tekstur tetap empuk dan tidak alot.",
                'cooking_time' => 20,
                'servings' => 3,
                'image' => '/images/cumi-asam-manis.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $sayuranId,
                'title' => 'Tumis Wortel & Sayuran Saus Tiram',
                'description' => 'Tumisan sayuran segar renyah dengan irisan wortel manis, bawang putih, dan bumbu saus tiram praktis.',
                'ingredients' => "2 buah Wortel (iris serong tipis)\n150 gr Buncis atau Sawi Hijau\n3 siung Bawang Putih (geprek)\n2 siung Bawang Merah (iris tipis)\n1 sdm Saus Tiram\nGaram dan Gula Pasir secukupnya\n2 sdm Minyak Goreng",
                'instructions' => "1. Panaskan minyak goreng, tumis bawang putih dan bawang merah hingga harum.\n2. Masukkan irisan wortel terlebih dahulu bersama sedikit air, masak hingga setengah empuk.\n3. Masukkan sayuran hijau, saus tiram, garam, dan sedikit gula pasir.\n4. Aduk cepat dengan api besar selama 2 menit agar sayuran tetap hijau dan renyah, lalu sajikan.",
                'cooking_time' => 15,
                'servings' => 3,
                'image' => '/images/tumiswortel.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $sayuranId,
                'title' => 'Capcay Kuah Sayuran',
                'description' => 'Aneka sayuran segar dalam kuah kaldu gurih hangat yang menyehatkan dan cocok untuk menu keluarga.',
                'ingredients' => "2 buah Wortel (iris tipis)\n100 gr Kembang Kol\n100 gr Sawi Putih\n3 siung Bawang Putih (cincang)\n1 sdm Saus Tiram\n1 sdt Tepung Maizena (larutkan)\nGaram, Merica, dan Air Kaldu secukupnya",
                'instructions' => "1. Panaskan sedikit minyak, tumis bawang putih cincang hingga harum.\n2. Masukkan wortel dan kembang kol, tuang air kaldu dan masak hingga sayuran mulai empuk.\n3. Masukkan sawi putih, saus tiram, garam, dan merica.\n4. Tuang larutan tepung maizena untuk sedikit mengentalkan kuah, aduk sebentar lalu angkat.",
                'cooking_time' => 20,
                'servings' => 3,
                'image' => '/images/capcay-kuah.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $sayuranId,
                'title' => 'Tumis Kangkung Bawang Putih',
                'description' => 'Tumis kangkung hijau renyah dengan aroma bawang putih tumis dan sentuhan saus tiram yang gurih.',
                'ingredients' => "2 ikat Kangkung Segar (siangi)\n4 siung Bawang Putih (iris tipis)\n3 siung Bawang Merah (iris tipis)\n2 buah Cabai Merah Keriting\n1 sdm Saus Tiram\nGaram dan Minyak Goreng secukupnya",
                'instructions' => "1. Cuci bersih kangkung yang sudah dipetik daun dan batang mudanya.\n2. Panaskan minyak dengan api besar, tumis bawang putih, bawang merah, dan cabai hingga harum.\n3. Masukkan kangkung, saus tiram, garam, dan sedikit air.\n4. Aduk cepat sekitar 1–2 menit agar kangkung tetap hijau segar, lalu segera sajikan.",
                'cooking_time' => 10,
                'servings' => 2,
                'image' => '/images/tumis-kangkung.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $sayuranId,
                'title' => 'Tumis Sawi Putih & Telur',
                'description' => 'Kombinasi sawi putih renyah dan orak-arik telur dengan bumbu bawang putih sederhana yang praktis.',
                'ingredients' => "250 gr Sawi Putih (potong-potong)\n2 butir Telur Ayam\n3 siung Bawang Putih (cincang)\n2 siung Bawang Merah (iris)\n1 sdm Saus Tiram\nGaram, Merica, dan Minyak Goreng secukupnya",
                'instructions' => "1. Kocok lepas telur, buat orak-arik di wajan lalu sisihkan ke pinggir.\n2. Tumis bawang putih dan bawang merah hingga wangi.\n3. Masukkan potongan sawi putih, aduk bersama telur.\n4. Tambahkan saus tiram, garam, merica, dan sedikit air, masak sebentar hingga sawi layu namun tetap renyah.",
                'cooking_time' => 15,
                'servings' => 2,
                'image' => '/images/tumis-sawi-putih-telur.jpg',
            ],
            [
                'user_id' => $userId,
                'category_id' => $sayuranId,
                'title' => 'Perkedel Kentang Gurih',
                'description' => 'Perkedel kentang lembut di dalam dan renyah di luar dengan aroma bawang goreng dan seledri.',
                'ingredients' => "500 gr Kentang (kupas dan potong)\n1 butir Telur Ayam (pisahkan kuning dan putihnya)\n2 sdm Bawang Merah Goreng\n2 siung Bawang Putih (haluskan)\n1 batang Daun Seledri (iris halus)\nGaram, Merica, dan Minyak Goreng secukupnya",
                'instructions' => "1. Goreng potongan kentang hingga matang dan empuk, tiriskan lalu haluskan selagi hangat.\n2. Campurkan kentang halus dengan bawang putih, bawang goreng, seledri, kuning telur, garam, dan merica.\n3. Bentuk adonan menjadi bulatan pipih.\n4. Celupkan ke dalam putih telur kocok, lalu goreng dalam minyak panas hingga kuning keemasan.",
                'cooking_time' => 30,
                'servings' => 4,
                'image' => '/images/perkedel-kentang.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $telurtahutempeId,
                'title' => 'Tahu & Telur Orak-Arik Kecap Pedas',
                'description' => 'Perpaduan tahu putih lembut dan telur orak-arik yang dimasak dengan bumbu kecap pedas manis ekonomis.',
                'ingredients' => "4 buah Tahu Putih (potong dadu kecil)\n2 butir Telur Ayam\n3 siung Bawang Merah\n2 siung Bawang Putih\n3 buah Cabai Merah Keriting\n2 sdm Kecap Manis\n1 batang Daun Bawang\nGaram dan Minyak Goreng secukupnya",
                'instructions' => "1. Goreng potongan tahu hingga berkulit kecokelatan, tiriskan.\n2. Tumis irisan bawang merah, bawang putih, dan cabai merah hingga harum.\n3. Sisihkan bumbu ke pinggir wajan, masukkan telur lalu buat orak-arik.\n4. Masukkan tahu goreng, kecap manis, garam, dan daun bawang, aduk rata hingga bumbu meresap.",
                'cooking_time' => 20,
                'servings' => 3,
                'image' => '/images/tahutelur.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $telurtahutempeId,
                'title' => 'Semur Tahu & Telur Kecap',
                'description' => 'Tahu goreng dan telur rebus yang dimasak perlahan dalam kuah semur kecap manis berempah hangat.',
                'ingredients' => "4 buah Tahu Putih (belah dua dan goreng)\n4 butir Telur Ayam (rebus dan kupas)\n4 sdm Kecap Manis\n4 siung Bawang Merah\n3 siung Bawang Putih\n1/2 sdt Pala Bubuk\n1 batang Serai\nGaram, Gula, dan Air secukupnya",
                'instructions' => "1. Haluskan bawang merah, bawang putih, dan pala bubuk, lalu tumis bersama serai hingga harum.\n2. Masukkan air, kecap manis, garam, dan gula, aduk hingga mendidih.\n3. Masukkan telur rebus dan tahu goreng.\n4. Masak dengan api kecil hingga kuah menyusut dan bumbu meresap ke dalam tahu serta telur.",
                'cooking_time' => 30,
                'servings' => 4,
                'image' => '/images/semur-tahu-telur.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $telurtahutempeId,
                'title' => 'Tahu Saus Tiram',
                'description' => 'Potongan tahu goreng lembut yang disiram tumisan saus tiram kental dengan irisan bawang dan cabai.',
                'ingredients' => "5 buah Tahu Putih (potong kotak dan goreng)\n2 sdm Saus Tiram\n1 sdm Kecap Manis\n3 siung Bawang Putih (cincang)\n2 buah Cabai Merah Keriting\n1 batang Daun Bawang\n1 sdt Tepung Maizena (larutkan)\nMinyak Goreng dan Air secukupnya",
                'instructions' => "1. Goreng tahu hingga berkulit kecokelatan, angkat dan tiriskan.\n2. Tumis bawang putih cincang dan irisan cabai hingga harum.\n3. Tambahkan saus tiram, kecap manis, sedikit air, dan larutan maizena hingga mengental.\n4. Masukkan tahu goreng dan irisan daun bawang, aduk perlahan hingga terbalut saus lalu sajikan.",
                'cooking_time' => 20,
                'servings' => 3,
                'image' => '/images/tahu-saus-tiram.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $telurtahutempeId,
                'title' => 'Telur Balado Pedas',
                'description' => 'Telur rebus goreng berkulit renyah yang dibalut sambal balado cabai merah segar yang gurih pedas.',
                'ingredients' => "5 butir Telur Ayam (rebus dan kupas)\n6 buah Cabai Merah Keriting\n3 buah Cabai Rawit Merah\n5 siung Bawang Merah\n2 siung Bawang Putih\n1 buah Tomat Merah\nGaram, Gula Pasir, dan Minyak Goreng secukupnya",
                'instructions' => "1. Goreng telur rebus utuh dalam minyak panas hingga permukaan berkulit kuning kecokelatan, tiriskan.\n2. Haluskan cabai merah, cabai rawit, bawang merah, bawang putih, dan tomat.\n3. Tumis bumbu balado hingga matang dan harum, bumbui dengan garam dan sedikit gula pasir.\n4. Masukkan telur goreng, aduk hingga seluruh permukaan telur terbalut sambal balado.",
                'cooking_time' => 25,
                'servings' => 4,
                'image' => '/images/telur-balado.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $telurtahutempeId,
                'title' => 'Tempe Orek Kecap Manis',
                'description' => 'Potongan tempe goreng kering yang dimasak dengan bumbu kecap manis, lengkuas, dan irisan cabai.',
                'ingredients' => "1 papan Tempe (potong korek api)\n3 sdm Kecap Manis\n3 siung Bawang Merah (iris tipis)\n2 siung Bawang Putih (iris tipis)\n3 buah Cabai Merah Keriting (iris serong)\n1 ruas Lengkuas (geprek)\n1 lembar Daun Salam\nGaram, Gula Merah, dan Minyak Goreng secukupnya",
                'instructions' => "1. Goreng potongan tempe hingga kering dan berwarna kecokelatan, tiriskan.\n2. Tumis bawang merah, bawang putih, cabai, lengkuas, dan daun salam hingga harum.\n3. Masukkan kecap manis, sedikit gula merah, garam, dan sedikit air hingga berbuih.\n4. Masukkan tempe goreng, aduk cepat hingga bumbu merata dan meresap.",
                'cooking_time' => 20,
                'servings' => 3,
                'image' => '/images/tempe-orek-kecap.jpe',
            ],
            [
                'user_id' => $userId,
                'category_id' => $nasimieId,
                'title' => 'Nasi Goreng Telur',
                'description' => 'Nasi goreng sederhana dengan telur dan bumbu rumahan yang gurih dan praktis.',
                'ingredients' => "2 piring Beras Putih (nasi)\n2 butir Telur Ayam\n3 siung Bawang Putih\n2 siung Bawang Merah\n2 sdm Kecap Manis\n1 sdm Saus Tiram\nGaram secukupnya\n1 batang Daun Bawang",
                'instructions' => "1. Tumis bawang putih dan bawang merah hingga harum.\n2. Masukkan telur dan orak-arik hingga matang.\n3. Masukkan nasi putih, kecap manis, saus tiram, dan garam.\n4. Aduk rata dengan api besar hingga harum, lalu sajikan dengan taburan daun bawang.",
                'cooking_time' => 15,
                'servings' => 2,
                'image' => '/images/nasgor.jpg',
            ],
        ];

        foreach ($recipes as $recipe) {
            DB::table('recipes')->updateOrInsert(
                ['title' => $recipe['title']],
                array_merge($recipe, [
                    'slug' => Str::slug($recipe['title']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}
