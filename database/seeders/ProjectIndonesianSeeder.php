<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectIndonesianSeeder extends Seeder
{
    public function run(): void
    {
        $translations = [
            'kost-perintis-utama' => [
                'title' => 'Kost Perintis Utama',
                'meta_title' => 'Kost Perintis Utama | Rumah Kost di Bali',
                'meta_description' => 'Rumah kost dua lantai karya PT Sistem Jaya Abadi dengan parkir beratap, balkon bersama, taman, dan material tropis yang tahan lama.',
                'description' => implode("\n\n", [
                    'Rumah kost dua lantai di Bali yang dirancang untuk penghuni jangka panjang yang membutuhkan tempat tinggal tenang dan terkelola. Bangunan ini memadukan kamar privat yang ringkas, koridor bersama yang lebar, dan area luar yang mendukung aktivitas harian.',
                    'Fasadnya menggunakan dinding plester putih, pintu dan jendela kayu, serta railing besi hitam. Halaman berpaving dan pura kecil memberikan identitas yang jelas pada pintu masuk. Kanopi beratap menyediakan parkir motor dan mobil, terpisah dari jalur pejalan kaki.',
                    'Setiap kamar memiliki meteran listrik sendiri dan pintu masuk beratap. Keramik berkilau, overstek atap yang dalam, dan ventilasi silang menjaga koridor tetap terang dan nyaman di iklim tropis. Di lantai atas, lounge balkon bersama dengan kursi kayu dan railing kaca menjadi ruang luar bagi penghuni.',
                    'Lobi lantai dasar menggunakan sofa kayu, kolom batu, dan panel ukir Bali sebagai area berkumpul utama. Penanaman, drainase, dan akses servis diintegrasikan agar bangunan mudah dirawat tanpa mengganggu penghuni.',
                    'Tata letak kamar menjaga ruang privat tetap ringkas dan memberikan akses masuk, jendela, serta titik meteran yang jelas. Koridor bersama cukup lebar untuk pergerakan, pengiriman, dan perawatan rutin. Jalur pipa dan listrik dikelompokkan untuk memudahkan servis, sementara kanopi parkir terpisah dari jalur hunian.',
                    'Finishing tahan lama mencakup dinding plester, keramik lantai, logam powder-coated, dan kayu tahan lapuk. Tanaman memperlembut area berpaving dan membantu mengelola limpasan air, sementara pura dan lobi memberi identitas yang mudah dikenali bagi penghuni dan tamu.',
                ]),
            ],
            'kost-cendrawasih' => [
                'title' => 'Kost Cendrawasih',
                'meta_title' => 'Kost Cendrawasih, Benoa | Rumah Kost oleh SJA',
                'meta_description' => 'Rumah kost satu lantai di Benoa, Bali karya PT Sistem Jaya Abadi, dengan paviliun Bali, taman, dan parkir motor beratap.',
                'description' => implode("\n\n", [
                    'Rumah kost satu lantai di Jalan Cendrawasih, Benoa, Kuta Selatan. Proyek ini memadukan deretan kamar sewa dengan courtyard bersama, paviliun tradisional Bali, dan taman.',
                    'Bangunan memiliki dinding plester putih, pintu dan jendela kayu, serta alas batu. Panel ukir di atas pintu dan gerbang beratap tradisional menghubungkan bangunan baru dengan bahasa arsitektur lokal. Courtyard berpaving menghubungkan kamar, paviliun, dan pintu masuk.',
                    'Setiap kamar membuka ke jalur beratap. Overstek atap yang dalam dan ventilasi silang menjaga jalur dan kamar tetap nyaman, sementara taman dan paviliun menyediakan ruang luar teduh. Motor diparkir di dalam lahan, terpisah dari jalur utama.',
                    'Gerbang masuk menggunakan pilar batu, pintu kayu gelap, dan atap ukir. Di dalam, area bersama difinishing dengan keramik tahan lama dan tanaman rendah perawatan, membuat properti mudah dioperasikan dan dirawat.',
                    'Barisan kamar dibuat mundur dari courtyard, menciptakan transisi teduh antara ruang privat dan bersama. Jendela dan pintu diposisikan untuk ventilasi silang, dan alas batu melindungi dinding bawah dari cipratan dan lembap. Paviliun menjadi ruang luar teduh untuk pertemuan, makan, atau bekerja tenang.',
                    'Gerbang dan dinding pembatas menciptakan ambang yang jelas dari jalan. Di dalam, paving, tanaman, dan drainase dirancang untuk penggunaan harian, dengan ruang motor menjauh dari kamar. Hasilnya adalah properti sewa kecil yang mudah diawasi, dibersihkan, dan dirawat.',
                ]),
            ],
            'karang-graha-homestay' => [
                'title' => 'Karang Graha Homestay',
                'meta_title' => 'Karang Graha Homestay, Benoa | PT Sistem Jaya Abadi',
                'meta_description' => 'Homestay dua lantai di Benoa, Bali karya PT Sistem Jaya Abadi, mengelilingi kolam renang dengan balkon tamu, taman tropis, dan detail kayu ukir.',
                'description' => implode("\n\n", [
                    'Homestay dua lantai di Benoa, Kuta Selatan, yang ditata mengelilingi kolam renang dan courtyard bertaman. Proyek ini mencakup kamar tamu, balkon, front office, dan area luar bersama untuk menginap singkat.',
                    'Bangunan membentuk courtyard terlindung di sekitar kolam. Dinding putih, railing kayu gelap, kolom batu, dan kaca setinggi ruangan menciptakan karakter tropis yang tenang. Kamar di kedua lantai membuka ke teras atau balkon, dengan kursi kayu dan pemandangan ke arah air.',
                    'Pintu masuk menggunakan kusen kayu ukir, atap tradisional, dan sepasang planter skulptural. Di dalam, lobi dan sirkulasi difinishing dengan keramik poles dan kayu hangat, dengan detail ukir dan papan front office yang jelas.',
                    'Teras kolam dibatasi batu dan tanaman, dengan sun lounger dan taman kecil. Area servis, parkir, dan drainase dipisahkan dari jalur tamu agar courtyard tetap tenang dan rapi.',
                    'Kamar tamu ditata di dua lantai mengelilingi kolam, dengan teras dan balkon teduh yang memberi perluasan ruang luar. Tata letak memisahkan sirkulasi tamu dari akses servis, dan front office berada dekat pintu masuk untuk check-in dan operasional harian.',
                    'Kolam dan courtyard menjadi fokus proyek. Tepi batu, bedeng tanaman, dan taman kompak menutup bangunan tetangga sambil menjaga ruang tetap terbuka ke langit. Keramik tahan lama dan kayu yang dirawat digunakan di area basah, dan drainase terintegrasi ke desain teras.',
                ]),
            ],
            'kost-gandamayu' => [
                'title' => 'Kost Gandamayu',
                'meta_title' => 'Kost Gandamayu, Benoa | Rumah Kost oleh SJA',
                'meta_description' => 'Rumah kost dua lantai yang sedang dibangun di Benoa, Bali oleh PT Sistem Jaya Abadi, dengan koridor berkeramik, joinery kayu, balkon, dan courtyard beratap.',
                'description' => implode("\n\n", [
                    'Rumah kost dua lantai yang sedang dibangun di Benoa, Kuta Selatan. Bangunan menggunakan fasad plester putih, atap genteng tanah liat oranye, jendela dan pintu kayu, serta railing besi hitam, dengan balkon teduh di lantai atas.',
                    'Tata letak menempatkan barisan kamar sewa mengelilingi courtyard berpaving. Koridor lebar, dinding berkeramik, dan panel angin dekoratif membuat area bersama tahan lama dan mudah dibersihkan. Setiap kamar memiliki pintu kayu, jendela, dan meteran listrik sendiri, dengan jalur listrik dan plumbing dikelompokkan untuk memudahkan servis.',
                    'Struktur dibangun dengan kerangka beton bertulang, dinding bata, dan plat atap beton. Tangga luar memberi akses langsung ke lantai atas, sementara kamar lantai dasar membuka ke courtyard. Lahan juga mencakup dinding pembatas, gerbang masuk, dan ruang parkir motor.',
                    'Palet material sengaja dipilih agar rendah perawatan: keramik lantai, dinding plester, baja powder-coated, dan kayu tersegel. Overstek atap yang dalam melindungi bukaan dari matahari dan hujan, dan orientasi courtyard mendukung cahaya alami di koridor bersama.',
                    'Pekerjaan lansekap dan finishing sedang berjalan di sekitar bangunan. Setelah selesai, properti akan menyediakan kamar tinggal jangka panjang dengan ventilasi silang, ruang luar teduh, dan pemisahan jelas antara sirkulasi penghuni dan akses servis.',
                ]),
            ],
            'kost-bukit-hijau-jimbaran' => [
                'title' => 'Kost Bukit Hijau Jimbaran',
                'meta_title' => 'Kost Bukit Hijau, Jimbaran | Rumah Kost oleh SJA',
                'meta_description' => 'Rumah kost dua lantai yang sedang dibangun di Jimbaran, Bali oleh PT Sistem Jaya Abadi, dengan struktur beton, koridor berkeramik, pintu kayu, dan courtyard.',
                'description' => implode("\n\n", [
                    'Rumah kost dua lantai yang sedang dibangun di Jimbaran, Kuta Selatan. Proyek ditata mengelilingi courtyard, dengan dua blok kamar sejajar yang dihubungkan koridor terbuka dan tangga luar.',
                    'Struktur menggunakan kerangka beton bertulang dengan dinding bata dan plester. Pintu serta kusen jendela kayu sedang dipasang, dan koridor difinishing dengan keramik lantai besar. Plat atap dan bukaan lantai atas sudah terpasang, sementara pekerjaan finishing berlanjut di fasad dan interior.',
                    'Setiap kamar sewa membuka ke jalur beratap. Tata letak memisahkan dua blok dengan area servis dan tulang sirkulasi utama, sehingga pengiriman, perawatan, dan pergerakan penghuni dapat berjalan terpisah. Lantai atas memiliki area balkon bersama dengan pemandangan ke courtyard.',
                    'Palet material memadukan dinding plester, lantai beton, joinery kayu, dan railing powder-coated. Overstek dalam dan ventilasi silang dirancang untuk iklim tropis, dan courtyard membawa cahaya siang ke tengah denah. Lansekap dan pekerjaan gerbang akhir masih berlangsung.',
                    'Urutan konstruksi memprioritaskan kerangka struktur, atap, dan area basah sebelum finishing, sehingga bangunan terlindung dari hujan selama fit-out interior. Layanan MEP dikoordinasikan dengan tata letak kamar agar perawatan di masa depan tetap sederhana.',
                ]),
            ],
            'kos-d-mundeh' => [
                'title' => 'Kos D-Mundeh',
                'meta_title' => 'Kos D-Mundeh, Benoa | Rumah Kost oleh SJA',
                'meta_description' => 'Rumah kost dua lantai yang telah selesai di Benoa, Bali oleh PT Sistem Jaya Abadi, dengan kamar ber-AC, balkon, parkir beratap, dan gerbang.',
                'description' => implode("\n\n", [
                    'Rumah kost dua lantai yang telah selesai di Benoa, Kuta Selatan. Bangunan memiliki fasad plester abu-abu, railing baja hitam, kamar ber-AC, dan gerbang masuk dengan sepasang patung serta halaman berpaving.',
                    'Tata letak menempatkan kamar di sepanjang koridor terbuka di kedua lantai. Setiap kamar memiliki pintu kayu, jendela, unit AC, dan meteran listrik sendiri. Kamar lantai atas membuka ke balkon menerus dengan pot tanaman, sementara lantai dasar terhubung langsung ke area parkir berpaving.',
                    'Kanopi ringan menyediakan parkir motor beratap, terpisah dari jalur penghuni. Halaman berpaving blok abu-abu dan dibatasi tanaman, memberikan pintu masuk yang bersih dan rendah perawatan. Dinding pembatas dan gerbang baja memberikan keamanan dan ambang yang jelas dari jalan.',
                    'Bangunan kini telah dihuni. Keramik tahan lama, dinding plester, baja powder-coated, dan tanaman tropis menjaga properti tetap praktis dioperasikan, sementara balkon dan koridor terbuka memberikan ventilasi dan ruang luar bagi penghuni.',
                    'Proyek diserahterimakan sebagai rumah kost turnkey, dengan pekerjaan struktur, finishing arsitektur, layanan listrik dan plumbing, serta lansekap eksterior dikoordinasikan oleh satu tim.',
                ]),
            ],
            'kost-kedaung' => [
                'title' => 'Kost Kedaung',
                'meta_title' => 'Kost Kedaung, Benoa | Rumah Kost oleh SJA',
                'meta_description' => 'Rumah kost dua lantai yang sedang dibangun di Benoa, Bali oleh PT Sistem Jaya Abadi, dengan courtyard berbentuk U, pintu kaca, koridor berkeramik, dan kamar berfinishing kayu.',
                'description' => implode("\n\n", [
                    'Rumah kost dua lantai yang sedang dibangun di Benoa, Kuta Selatan. Bangunan membentuk courtyard berbentuk U dengan balkon menerus, pintu kaca besar, finishing dinding krem dan peach, serta atap genteng oranye.',
                    'Lantai dasar membuka ke courtyard melalui pintu kaca setinggi ruangan, sementara lantai atas menggunakan railing baja hitam dan koridor beratap. Panel breeze-block dekoratif, kolom berlapis batu, dan lampu dinding memberi karakter tropis yang khas. Pura Bali berukir berada di area masuk.',
                    'Kamar difinishing dengan keramik dinding format besar, lemari kayu, meja, dan kitchenette kompak. Area basah dan titik servis dikelompokkan untuk memudahkan perawatan, dan tata letak koridor memisahkan sirkulasi penghuni dari courtyard.',
                    'Kerangka struktur, atap, dan kaca sudah terpasang. Pekerjaan saat ini berfokus pada paving courtyard, lansekap, dan finishing akhir. Setelah selesai, denah berbentuk U akan menyediakan ruang luar teduh, ventilasi silang, dan area berkumpul tengah yang jelas bagi penghuni.',
                    'Palet material memadukan keramik, dinding plester, batu alam, kayu, dan logam hitam, dipilih untuk daya tahan di iklim pesisir.',
                ]),
            ],
            'guest-house-perintis' => [
                'title' => 'Guest House Perintis',
                'meta_title' => 'Guest House Perintis, Bali | PT Sistem Jaya Abadi',
                'meta_description' => 'Guest house dua lantai yang sedang dibangun di Bali oleh PT Sistem Jaya Abadi, dengan atap limas, layar breeze-block, teras terbuka, dan struktur beton bertulang.',
                'description' => implode("\n\n", [
                    'Guest house dua lantai yang sedang dibangun di kawasan Perintis Utama, Bali. Bangunan menggunakan kerangka beton bertulang, dinding plester, atap genteng limas, dan teras terbuka lebar di lantai atas.',
                    'Fasad memadukan bukaan jendela besar, layar breeze-block, dan overstek atap dalam. Lantai atas dibuat mundur di belakang teras menerus, memberikan keteduhan dan akses luar bagi kamar tamu. Lantai dasar ditata mengelilingi halaman masuk dan area drop-off beratap.',
                    'Struktur dibangun dengan kerangka beton, dinding bata, dan atap miring. Scaffolding dan penyimpanan material menempati halaman depan selama pemasangan genteng, finishing dinding, dan kaca diselesaikan. Layanan MEP sedang dipasang sebelum finishing akhir.',
                    'Palet material memadukan dinding plester, keramik, pintu kayu, dan logam powder-coated. Panel breeze-block memberikan privasi dan ventilasi silang tanpa menutup fasad. Lansekap dan gerbang masuk menjadi bagian dari fase konstruksi yang sama.',
                    'Setelah selesai, properti akan beroperasi sebagai guest house dengan alur kedatangan yang jelas, teras teduh, dan hubungan langsung antara kamar dan area luar.',
                ]),
            ],
            'kedaung-homestay' => [
                'title' => 'Kedaung Homestay',
                'meta_title' => 'Kedaung Homestay, Benoa | PT Sistem Jaya Abadi',
                'meta_description' => 'Homestay satu lantai yang sedang dibangun di Benoa, Bali oleh PT Sistem Jaya Abadi, dengan courtyard berbentuk U, cangkang beton, layar breeze-block, dan taman tropis.',
                'description' => implode("\n\n", [
                    'Homestay satu lantai yang sedang dibangun di Benoa, Kuta Selatan. Bangunan membentuk U dangkal mengelilingi courtyard bertaman, dengan atap datar, dinding beton, dan layar breeze-block di pintu masuk.',
                    'Tata letak menempatkan kamar tamu di sepanjang tepi courtyard, dengan jalur beratap yang menghubungkan pintu masuk, area bersama, dan kamar. Bukaan besar dan panel breeze-block memberikan ventilasi silang dan privasi sambil menjaga interior tetap terhubung ke taman.',
                    'Struktur dibangun dengan kerangka beton bertulang, dinding bata, dan plat atap beton. Cangkang bangunan sudah selesai, dan pekerjaan saat ini mencakup finishing dinding, kaca, plumbing, dan instalasi listrik. Penyimpanan material dan akses lahan dijaga di dalam courtyard selama konstruksi.',
                    'Palet material memadukan dinding plester, keramik, pintu kayu, dan logam dicat. Pohon yang ada dipertahankan di sekitar lahan, dan courtyard dirancang untuk membawa cahaya serta hijau ke tengah denah.',
                    'Setelah selesai, homestay akan menyediakan sejumlah kamar tamu, area bersama beratap, dan taman yang tenang dekat Benoa.',
                ]),
            ],
        ];

        foreach ($translations as $slug => $translation) {
            $project = Project::where('slug', $slug)->first();

            if (! $project) {
                continue;
            }

            $project->translations()->updateOrCreate(
                ['locale' => 'id'],
                $translation
            );
        }
    }
}
