<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectIndonesianSeeder extends Seeder
{
    public function run(?string $onlySlug = null): void
    {
        $translations = [
            'kost-perintis-utama' => [
                'title' => 'Kost Perintis Utama',
                'meta_title' => 'Kost Perintis Utama | Kontraktor Rumah Kost Bali',
                'meta_description' => 'Pembangunan rumah kost 2 lantai di Bali oleh PT Sistem Jaya Abadi dengan parkir beratap, balkon bersama, instalasi MEP rapi, dan material tropis tahan lama.',
                'description' => implode("\n\n", [
                    'Dirancang untuk hunian sewa jangka panjang di Bali, Kost Perintis Utama adalah bangunan rumah kost dua lantai yang memadukan kamar privat ringkas dengan area bersama yang lapang. Tata ruangnya mengutamakan kenyamanan harian penghuni sekaligus kemudahan operasional bagi pemilik.',
                    'Fasad bangunan tampil bersih lewat kombinasi dinding plester putih, kusen pintu dan jendela kayu, serta railing besi hitam doff. Di area depan, halaman berpaving dan pura kecil memberi karakter khas Bali, sementara kanopi parkir mobil dan motor dipisahkan secara jelas dari jalur pejalan kaki.',
                    'Setiap kamar dilengkapi akses masuk beratap dan meteran listrik tersendiri, dengan jalur pipa serta kabel listrik yang dikelompokkan pada titik servis agar mudah dirawat. Overstek atap yang lebar, lantai keramik berkualitas, dan ventilasi silang menjaga koridor tetap terang serta sejuk sepanjang tahun. Di lantai atas, tersedia area santai balkon dengan tempat duduk kayu dan railing kaca.',
                    'Lobi lantai dasar ditata menggunakan kolom batu alam, sofa kayu, dan panel ukiran Bali sebagai area penerimaan utama. Sistem drainase terintegrasi, penghijauan tepi, dan pemilihan kayu tahan cuaca memastikan perawatan bangunan tetap praktis tanpa mengganggu kenyamanan penghuni.',
                ]),
            ],
            'kost-cendrawasih' => [
                'title' => 'Kost Cendrawasih',
                'meta_title' => 'Kost Cendrawasih Benoa | Kontraktor Rumah Kost Bali',
                'meta_description' => 'Proyek pembangunan rumah kost 1 lantai di Benoa, Kuta Selatan dengan bale Bali, dinding batu alam, taman tengah teduh, dan parkir motor beratap oleh SJA.',
                'description' => implode("\n\n", [
                    'Berlokasi di Jalan Cendrawasih, Benoa, Kuta Selatan, Kost Cendrawasih merupakan rumah kost satu lantai yang memadukan fungsi kamar sewa praktis dengan sentuhan arsitektur tradisional Bali. Halaman tengah berpaving menghubungkan deretan kamar langsung ke taman asri dan bale Bali terbuka.',
                    'Dinding plester putih, bukaan kayu, serta ukiran di atas pintu menyelaraskan bangunan baru ini dengan karakter lokal sekitar. Bagian dinding bawah dilapisi batu alam untuk melindungi bangunan dari cipratan hujan dan lembap tanah, sementara gerbang masuk berpilar batu dengan pintu kayu gelap dan atap ukir memberi batas privasi yang jelas dari jalan.',
                    'Deretan kamar ditarik mundur di balik selasar beratap sehingga tercipta ruang transisi yang teduh antara kamar dan area bersama. Overstek atap yang dalam serta bukaan jendela yang saling berhadapan memaksimalkan ventilasi silang, sementara bale Bali menjadi ruang komunal nyaman untuk bersantai, makan, atau bekerja dengan tenang.',
                    'Area parkir motor ditempatkan terpisah dari jalur utama penghuni. Kombinasi lantai keramik tahan pakai, drainase halaman yang tertata, dan tanaman tropis minim perawatan membuat properti sewa ini mudah dikelola dalam jangka panjang.',
                ]),
            ],
            'karang-graha-homestay' => [
                'title' => 'Karang Graha Homestay',
                'meta_title' => 'Karang Graha Homestay Benoa | Jasa Bangun Homestay Bali',
                'meta_description' => 'Pembangunan homestay 2 lantai di Benoa, Bali oleh PT Sistem Jaya Abadi mengelilingi kolam renang dengan balkon tamu, resepsionis, dan sentuhan kayu ukir.',
                'description' => implode("\n\n", [
                    'Karang Graha Homestay adalah proyek akomodasi dua lantai di Benoa, Kuta Selatan, yang ditata mengelilingi kolam renang utama dan taman tropis. Dirancang bagi wisatawan yang menginap di kawasan Nusa Dua dan Pantai Benoa, tata massanya memprioritaskan ketenangan dan privasi tamu.',
                    'Bangunan melingkupi area kolam renang untuk menyaring pandangan dari bangunan sekitar sambil menjaga pencahayaan alami dan aliran angin tetap lega. Perpaduan dinding putih, kolom batu alam, railing kayu gelap, dan pintu kaca setinggi ruangan menghadirkan suasana tropis yang elegan. Setiap kamar di lantai satu dan dua menghadap langsung ke teras atau balkon teduh dengan pemandangan kolam.',
                    'Tamu disambut melalui pintu masuk berkusen kayu ukir dan atap tradisional yang diapit pot tanaman artistik. Di area dalam, lantai keramik poles, elemen kayu hangat, dan meja resepsionis yang berada dekat pintu masuk mendukung kelancaran check-in tanpa mengganggu ketenangan area kolam.',
                    'Teras kolam renang menggunakan tepian batu alam, kayu olahan tahan lembap, serta taman tepi yang rapi. Saluran drainase menyatu di bawah perkerasan teras, sementara area parkir dan jalur servis terpisah sepenuhnya dari sirkulasi tamu.',
                ]),
            ],
            'kost-gandamayu' => [
                'title' => 'Kost Gandamayu',
                'meta_title' => 'Kost Gandamayu Benoa Bali | Sewa Kost AC Rp 2 Jt/Bulan',
                'meta_description' => 'Sewa kost lengkap di Benoa, Kuta Selatan mulai Rp 2 juta/bulan. Fasilitas AC, kamar mandi dalam, kasur, lemari, balkon & parkir motor. Cek unitnya!',
                'description' => implode("\n\n", [
                    'Kost Gandamayu adalah rumah kost dua lantai siap huni di kawasan Benoa, Kuta Selatan, Bali dengan harga sewa Rp 2.000.000 per bulan. Setiap kamar sudah dilengkapi AC serta fasilitas hunian lengkap sehingga cocok untuk karyawan, pekerja pariwisata, maupun penghuni jangka panjang yang mencari tempat tinggal bersih, aman, dan tenang dekat Nusa Dua.',
                    '### Fasilitas Kamar Lengkap',
                    implode("\n", [
                        '- AC di setiap kamar agar ruangan tetap sejuk dan nyaman sepanjang hari',
                        '- Tempat tidur lengkap dengan kasur dan lemari pakaian siap pakai',
                        '- Kamar mandi dalam yang bersih dengan finishing keramik terawat',
                        '- Meteran listrik mandiri per kamar untuk pemakaian yang transparan',
                        '- Pintu dan jendela kayu dengan pencahayaan serta sirkulasi udara alami',
                    ]),
                    '### Fasilitas Bangunan & Lingkungan',
                    implode("\n", [
                        '- Bangunan kost 2 lantai berstruktur beton bertulang kokoh hasil pembangunan PT Sistem Jaya Abadi',
                        '- Balkon teduh di lantai atas serta koridor berlapis keramik dinding dan roster dekoratif yang sejuk',
                        '- Halaman depan berpaving rapi, tembok keliling, dan gerbang masuk yang aman',
                        '- Area parkir motor di dalam halaman yang terpisah dari akses jalan penghuni',
                    ]),
                    '### Lokasi Strategis di Benoa, Kuta Selatan',
                    'Berlokasi strategis di lingkungan tenang kawasan Benoa, Kost Gandamayu hanya sekitar 5 menit menuju Pantai Benoa (1,7 km), 11 menit ke Bali Collection Nusa Dua (4,2 km), 12 menit ke BIMC Hospital Nusa Dua (5 km), dan 23 menit ke Bandara Internasional Ngurah Rai (10,5 km). Hubungi tim kami melalui WhatsApp untuk cek ketersediaan kamar atau menjadwalkan survei lokasi.',
                ]),
            ],
            'kost-bukit-hijau-jimbaran' => [
                'title' => 'Kost Bukit Hijau Jimbaran',
                'meta_title' => 'Kost Bukit Hijau Jimbaran | Kontraktor Kost di Bali',
                'meta_description' => 'Proyek konstruksi rumah kost 2 lantai di Jimbaran, Bali oleh PT Sistem Jaya Abadi dengan dua blok kamar, struktur beton bertulang, dan halaman tengah.',
                'description' => implode("\n\n", [
                    'Berlokasi strategis dekat Pantai Jimbaran dan kawasan Kampus Udayana, Kuta Selatan, Kost Bukit Hijau Jimbaran adalah proyek rumah kost dua lantai dengan konsep dua blok kamar sejajar yang mengapit halaman tengah. Koridor terbuka dan tangga beton luar menghubungkan kedua sayap bangunan secara efisien.',
                    'Tahapan konstruksi memprioritaskan penyelesaian struktur beton bertulang, pasangan bata, pelat atap, dan area basah sebelum masuk ke pekerjaan interior. Metode ini melindungi kusen dan material finishing dari cuaca hujan selama proses pemasangan pintu kayu, jendela, serta keramik koridor format besar di kedua lantai.',
                    'Koridor penghubung utama dan area servis memisahkan dua blok hunian agar aktivitas pengiriman barang, perawatan berkala, dan lalu-lalang penghuni tidak saling mengganggu. Di lantai atas, balkon bersama menghadap ke halaman tengah sekaligus memasukkan cahaya alami ke bagian inti denah.',
                    'Perpaduan dinding plester, lantai beton, pekerjaan kayu, dan railing powder-coated dipadukan dengan overstek lebar untuk ventilasi silang yang optimal. Saat ini proyek melanjutkan tahap penyelesaian fasad, penataan taman, dan pemasangan gerbang utama.',
                ]),
            ],
            'kos-d-mundeh' => [
                'title' => 'Kos D-Mundeh',
                'meta_title' => 'Kos D-Mundeh Benoa | Bangun Kost Turnkey di Bali',
                'meta_description' => 'Rumah kost 2 lantai ber-AC siap huni di Benoa, Bali garapan PT Sistem Jaya Abadi secara turnkey, lengkap dengan balkon, kanopi parkir, dan gerbang aman.',
                'description' => implode("\n\n", [
                    'Diserahterimakan secara turnkey dan kini telah beroperasi penuh di Benoa, Kuta Selatan, Kos D-Mundeh merupakan rumah kost dua lantai ber-AC dengan tampilan modern minimalis. Fasad plester abu-abu dan railing baja hitam berpadu rapi dengan gerbang masuk berhiaskan sepasang patung Bali serta halaman depan berpaving.',
                    'Kamar-kamar di kedua lantai ditata sepanjang koridor terbuka agar penghuni tetap menikmati udara segar di samping kenyamanan AC di dalam kamar. Setiap unit dilengkapi pintu dan jendela kayu, instalasi AC, serta meteran listrik mandiri, dengan kamar lantai atas terhubung ke balkon menerus berhias pot tanaman.',
                    'Di lantai dasar, kanopi baja ringan melindungi area parkir motor yang terpisah dari jalur masuk penghuni. Perkerasan paving blok abu-abu, taman tepi, tembok keliling, dan gerbang besi menghadirkan tampilan depan yang bersih, aman, dan mudah dirawat.',
                    'PT Sistem Jaya Abadi menangani seluruh lingkup pekerjaan terima beres dalam satu tim terpadu, mulai dari konstruksi struktur, finishing arsitektur, instalasi listrik dan plumbing, hingga penataan lansekap siap huni.',
                ]),
            ],
            'kost-kedaung' => [
                'title' => 'Kost Kedaung',
                'meta_title' => 'Kost Kedaung Benoa | Kontraktor Kost Denah U di Bali',
                'meta_description' => 'Konstruksi rumah kost 2 lantai berbentuk U di Benoa, Bali oleh PT Sistem Jaya Abadi dengan pintu kaca tinggi, furnitur kayu, dapur mini, dan dinding roster.',
                'description' => implode("\n\n", [
                    'Mengusung denah berbentuk huruf U mengelilingi halaman tengah di Benoa, Kuta Selatan, Kost Kedaung adalah proyek rumah kost dua lantai yang menggabungkan pencahayaan lega dengan ketahanan material pesisir. Paduan cat krem dan peach, atap genteng terakota, serta pintu kaca besar memberi nuansa hunian yang lebih hangat dibanding bangunan kost pada umumnya.',
                    'Kamar lantai dasar terhubung langsung ke halaman melalui pintu kaca setinggi ruangan, sementara lantai dua memiliki selasar beratap dengan railing baja hitam. Kolom berlapis batu alam, dinding roster dekoratif, lampu dinding, dan pura Bali di area masuk memperkuat identitas tropis bangunan.',
                    'Bagian interior kamar dirancang siap pakai untuk hunian jangka panjang, dilengkapi keramik dinding format besar, lemari kayu, meja kerja, serta dapur mini (kitchenette). Area basah dan jalur utilitas dikelompokkan agar perawatan mudah tanpa mengganggu area santai di halaman tengah.',
                    'Struktur utama beton bertulang, rangka atap, dan pemasangan kaca telah rampung. Pekerjaan kini berfokus pada paving halaman, penataan taman tropis, serta finishing akhir menggunakan material yang tangguh terhadap udara pantai Bali Selatan.',
                ]),
            ],
            'guest-house-perintis' => [
                'title' => 'Guest House Perintis',
                'meta_title' => 'Guest House Perintis Bali | Kontraktor Guest House',
                'meta_description' => 'Pembangunan guest house 2 lantai di Bali oleh PT Sistem Jaya Abadi dengan atap limas genteng, teras atas lebar, dinding roster, dan struktur beton bertulang.',
                'description' => implode("\n\n", [
                    'Sedang dalam tahap pembangunan di kawasan Perintis Utama, Bali, Guest House Perintis merupakan properti akomodasi dua lantai yang menonjolkan teras lantai atas yang lega dan alur kedatangan tamu yang tertata. Struktur beton bertulang, dinding bata plester, dan atap limas genteng tanah liat membentuk siluet bangunan tropis yang kokoh.',
                    'Di lantai dua, deretan kamar tamu ditempatkan mundur di belakang teras menerus agar setiap kamar memperoleh keteduhan maksimal sekaligus ruang duduk luar yang nyaman. Sementara itu, lantai dasar ditata mengelilingi halaman depan dan area drop-off beratap untuk kenyamanan kedatangan tamu.',
                    'Bukaan jendela lebar dipadukan dengan dinding roster untuk menjaga privasi tamu tanpa menghalangi sirkulasi udara silang. Rangka struktur, pasangan dinding, dan struktur atap telah berdiri, kini dilanjutkan pemasangan genteng, plesteran dinding, kaca, serta instalasi awal mekanikal, elektrikal, dan plumbing (MEP).',
                    'Finishing keramik, pintu kayu solid, elemen besi powder-coated, gerbang masuk, dan lansekap dikerjakan dalam satu kesatuan kontrak agar guest house siap beroperasi segera setelah serah terima.',
                ]),
            ],
            'kedaung-homestay' => [
                'title' => 'Kedaung Homestay',
                'meta_title' => 'Kedaung Homestay Benoa | Jasa Bangun Homestay Bali',
                'meta_description' => 'Proyek pembangunan homestay 1 lantai atap datar di Benoa, Bali oleh PT Sistem Jaya Abadi dengan taman tengah berbentuk U, struktur beton, dan fasad roster.',
                'description' => implode("\n\n", [
                    'Berada di lingkungan tenang kawasan Benoa, Kuta Selatan, Kedaung Homestay adalah proyek akomodasi satu lantai beratap datar dengan denah huruf U terbuka yang mengelilingi taman tengah. Pepohonan besar yang sudah ada di lahan dipertahankan sejak awal konstruksi agar suasana teduh dan asri langsung terasa saat bangunan selesai.',
                    'Kamar-kamar tamu disusun di tepi taman di balik selasar beratap yang menghubungkan pintu masuk, area bersantai bersama, dan setiap unit kamar. Bukaan kaca lebar serta dinding roster di bagian depan menjaga keseimbangan antara privasi tamu, pencahayaan alami, dan aliran udara tropis.',
                    'Pekerjaan struktur kasar, meliputi rangka beton bertulang, pasangan dinding bata, dan pelat atap beton, telah selesai sepenuhnya. Saat ini tim mengerjakan plester dan acian dinding, pemasangan kaca, serta instalasi jaringan listrik dan plumbing tanam.',
                    'Dengan kombinasi dinding plester, lantai keramik, pintu kayu, dan elemen logam berlapis cat pelindung, bangunan ini akan hadir sebagai homestay bertaman yang tenang dan mudah dikelola, hanya beberapa menit dari Pantai Benoa dan Nusa Dua.',
                ]),
            ],
        ];

        foreach ($translations as $slug => $translation) {
            if ($onlySlug !== null && $slug !== $onlySlug) {
                continue;
            }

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
