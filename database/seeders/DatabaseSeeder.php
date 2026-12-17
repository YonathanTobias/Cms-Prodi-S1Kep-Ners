<?php

namespace Database\Seeders;

use App\Models\Carousel;
use App\Models\Category;
use App\Models\Document;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\NavMenu;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for Prodi S1 Ilmu Keperawatan.
     */
    public function run(): void
    {
        // 1. Akun Pengguna / Administrator
        // Super Admin khusus Orang IT (memiliki akses penuh & manajemen sistem)
        $itAdmin = User::updateOrCreate(
            ['email' => 'it@pantiwaluya.ac.id'],
            [
                'name' => 'Super Admin (Unit IT)',
                'role' => 'super_admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@pantiwaluya.ac.id'],
            [
                'name' => 'Super Admin IT Utama',
                'role' => 'super_admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Akun Kaprodi sebagai Admin Prodi (mengelola konten & layanan akademik)
        $kaprodi = User::updateOrCreate(
            ['email' => 'keperawatan@pantiwaluya.ac.id'],
            [
                'name' => 'Kaprodi S1 Ilmu Keperawatan',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Akun Admin Berita / Humas Prodi
        $newsAdmin = User::updateOrCreate(
            ['email' => 'berita@pantiwaluya.ac.id'],
            [
                'name' => 'Admin Humas & Berita Prodi',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Pengaturan Profil & Identitas Prodi S1 Ilmu Keperawatan
        $defaultSettings = [
            // Identitas Program Studi
            'division_name' => 'Program Studi S1 Ilmu Keperawatan',
            'division_short_name' => 'Prodi S1 Keperawatan',
            'division_acronym' => 'S1 KEPERAWATAN',
            'division_type' => 'prodi',
            'prodi_degree' => 'Sarjana Keperawatan (S.Kep)',
            'prodi_accreditation' => 'Terakreditasi Baik Sekali (LAM-PTKes)',
            'division_tagline' => 'Mewujudkan Sarjana Keperawatan Unggul, Inovatif, dan Berkarakter Kasih',
            'parent_institution' => 'STIKES Panti Waluya Malang',
            
            // Visual & Branding
            'theme_primary_color' => '#c2410c', // Orange Tua (Warna Identitas S1 Keperawatan)
            'theme_secondary_color' => '#9a3412', // Dark Orange / Rust
            'theme_accent_color' => '#ea580c', // Orange-600
            'logo_url' => '',
            'hero_banner_title' => 'Program Studi S1 Ilmu Keperawatan',
            'hero_banner_subtitle' => 'Mencetak Sarjana Keperawatan yang unggul dalam penguasaan sains keperawatan holistik, riset, serta berdaya saing global berlandaskan kasih.',

            // Tentang & Visi Misi
            'about_title' => 'Tentang Prodi S1 Ilmu Keperawatan',
            'about_description' => "Program Studi S1 Ilmu Keperawatan STIKES Panti Waluya Malang menyelenggarakan pendidikan tinggi tahap akademik Sarjana Keperawatan (S.Kep) yang unggul dan berkarakter kasih.\n\nKurikulum kami dirancang berbasis Outcome-Based Education (OBE) dan standar nasional KKNI, berorientasi pada penguasaan landasan ilmiah keperawatan, asuhan keperawatan holistik, paliatif, medikal bedah, serta kegawatdaruratan.\n\nDidukung tenaga pengajar berkualifikasi S2/S3 Keperawatan dan Spesialis, laboratorium berstandar rumah sakit, OSCE Center, serta jaringan Rumah Sakit Pendidikan Tipe A dan B, kami berkomitmen mencetak sarjana keperawatan yang kompeten dan siap melanjutkan ke jenjang Profesi Ners.",
            'vision' => 'Menjadi Program Studi S1 Ilmu Keperawatan yang Unggul, Inovatif, dan Berdaya Saing Global Berlandaskan Nilai-Nilai Kasih dan Kearifan Lokal pada Tahun 2035.',
            'mission' => "1. Menyelenggarakan pendidikan sarjana keperawatan bermutu tinggi berbasis kurikulum OBE (Outcome-Based Education).\n2. Mengembangkan penelitian inovatif berbasis bukti (Evidence-Based Nursing) guna memperkaya ilmu pengetahuan dan mutu pelayanan kesehatan.\n3. Melaksanakan pengabdian kepada masyarakat berbasis hasil riset keperawatan untuk meningkatkan derajat kesehatan komunitas dan kemandirian keluarga.\n4. Membina pembentukan karakter lulusan yang berintegritas tinggi, berdisiplin, beretika luhur, dan berjiwa cinta kasih dalam melayani sesama.\n5. Menjalin kerjasama strategis dengan rumah sakit pendidikan, institusi kesehatan, dan organisasi profesi (PPNI).",
            'prodi_graduate_profile' => "Lulusan Sarjana Keperawatan (S.Kep) dipersiapkan sebagai calon Care Provider yang kompeten secara akademik, Communicator & Educator Kesehatan, calon Manager Layanan Keperawatan, serta Researcher Pemula di bidang keperawatan.",
            
            // Kontak & Lokasi
            'contact_email' => 'keperawatan@pantiwaluya.ac.id',
            'contact_phone' => '(0341) 569275',
            'contact_whatsapp' => '6281234567890',
            'enable_whatsapp_floating' => '1',
            'whatsapp_floating_message' => 'Halo Admin Prodi S1 Keperawatan, saya ingin bertanya seputar informasi akademik.',
            'contact_room' => 'Gedung Rektorat Lt. 2, Ruang Prodi S1 Ilmu Keperawatan',
            'contact_address' => 'Jl. Yulius Usman No. 62, Kasin, Kec. Klojen, Kota Malang, Jawa Timur 65117',
            'operating_hours' => 'Senin - Jumat: 08.00 - 16.00 WIB',
            'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.213601444588!2d112.62473467499647!3d-7.976868692048386!2m3!1f0!2f0!3f0!3m2!1i1024!2f768!4f13.1!3m3!1m2!1s0x2dd62828b49e1a17%3A0xc3cb73f1d3c01fa9!2sSTIKes%20Panti%20Waluya%20Malang!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',

            // Media Sosial
            'social_instagram' => 'https://instagram.com/stikespantiwaluya',
            'social_facebook' => 'https://facebook.com/stikespantiwaluyamalang',
            'social_youtube' => 'https://youtube.com/@stikespantiwaluya',
            'social_website' => 'https://pantiwaluya.ac.id',

            // Statistik Capaian di Beranda
            'stat_1_number' => '98%',
            'stat_1_label' => 'Kelulusan Tepat Waktu',
            'stat_2_number' => '100%',
            'stat_2_label' => 'Dosen S2/S3 Keperawatan',
            'stat_3_number' => '10+',
            'stat_3_label' => 'Lab Simulasi & OSCE',
            'stat_4_number' => '25+',
            'stat_4_label' => 'RS & Wahana Praktik Mitra',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }

        // 3. Kategori Berita & Dokumen
        $cat1 = Category::updateOrCreate(['slug' => 'akademik-perkuliahan'], ['name' => 'Akademik & Perkuliahan', 'type' => 'post', 'description' => 'Informasi perkuliahan dan kurikulum keperawatan']);
        $cat2 = Category::updateOrCreate(['slug' => 'praktik-klinik-profesi'], ['name' => 'Praktik Klinik & Profesi', 'type' => 'post', 'description' => 'Informasi stase klinik dan rotasi RS']);
        $cat3 = Category::updateOrCreate(['slug' => 'pengumuman-prodi'], ['name' => 'Pengumuman Resmi', 'type' => 'post', 'description' => 'Edaran dan pengumuman resmi prodi']);
        $catDoc1 = Category::updateOrCreate(['slug' => 'pedoman-panduan'], ['name' => 'Buku Panduan & Pedoman', 'type' => 'document', 'description' => 'Buku pedoman akademik dan praktik klinik']);
        $catDoc2 = Category::updateOrCreate(['slug' => 'format-skripsi'], ['name' => 'Format Skripsi', 'type' => 'document', 'description' => 'Format penulisan tugas akhir sarjana keperawatan']);
        $catDoc3 = Category::updateOrCreate(['slug' => 'formulir-praktik'], ['name' => 'Formulir Praktik Klinik', 'type' => 'document', 'description' => 'Logbook dan formulir administrasi praktik']);

        // 4. Berita & Pengumuman Prodi
        Post::updateOrCreate(
            ['slug' => 'pelepasan-mahasiswa-praktik-klinik-keperawatan-terpadu'],
            [
                'title' => 'Pelepasan Mahasiswa Praktik Klinik Keperawatan (PKK) di RS Jejaring Pendidikan',
                'category_id' => $cat2->id,
                'user_id' => $superAdmin->id,
                'type' => 'berita',
                'summary' => 'Prodi S1 Ilmu Keperawatan secara resmi memberangkatkan mahasiswa untuk menjalani rotasi praktik klinik keperawatan.',
                'content' => '<p>Program Studi S1 Ilmu Keperawatan STIKES Panti Waluya Malang menyelenggarakan acara pembekalan dan pelepasan mahasiswa Praktik Klinik Keperawatan (PKK) di Rumah Sakit jejaring pendidikan wilayah Jawa Timur.</p><p>Kegiatan praktik klinik ini bertujuan untuk mengasah kompetensi asuhan keperawatan dasar hingga klinis kepada pasien secara holistik, mengutamakan keselamatan pasien (patient safety), dan menjunjung tinggi kode etik keperawatan.</p>',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'views_count' => 195,
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'kuliah-pakar-keperawatan-holistik-dan-paliatif-2025'],
            [
                'title' => 'Kuliah Pakar: Penguatan Kompetensi Asuhan Keperawatan Holistik & Paliatif Era Modern',
                'category_id' => $cat1->id,
                'user_id' => $superAdmin->id,
                'type' => 'berita',
                'summary' => 'Membekali mahasiswa S1 Keperawatan dengan wawasan evidence-based nursing terkini dari praktisi dan pakar keperawatan.',
                'content' => '<p>Dalam rangka memperkaya wawasan akademik berbasis bukti, Prodi S1 Ilmu Keperawatan menyelenggarakan Kuliah Pakar bertema Asuhan Keperawatan Holistik dan Paliatif. Narasumber memaparkan pendekatan terpadu dalam menangani pasien kronis serta peluang riset mahasiswa sarjana.</p>',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views_count' => 280,
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'sosialisasi-alur-penyusunan-skripsi-tahun-akademik-2025'],
            [
                'title' => 'Sosialisasi Alur Penyusunan Skripsi & Seminar Proposal Mahasiswa S1 Keperawatan',
                'category_id' => $cat3->id,
                'user_id' => $superAdmin->id,
                'type' => 'pengumuman',
                'summary' => 'Pedoman pengajuan judul, alur bimbingan dosen pembimbing, hingga syarat kelayakan ujian sidang hasil skripsi.',
                'content' => '<p>Diberitahukan kepada seluruh mahasiswa tingkat akhir Program Studi S1 Ilmu Keperawatan mengenai jadwal pengusulan proposal skripsi. Buku pedoman penulisan dan format lembar pengesahan terbaru telah dapat diunduh pada Pusat Unduhan website resmi prodi.</p>',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(8),
                'views_count' => 164,
            ]
        );

        // 5. Layanan Mahasiswa & Akademik Prodi
        Service::updateOrCreate(
            ['slug' => 'layanan-praktik-klinik-keperawatan'],
            [
                'title' => 'Layanan Praktik Klinik Keperawatan (PKK)',
                'icon' => 'fa-solid fa-user-nurse',
                'summary' => 'Koordinasi penempatan, pembekalan skill lab, dan supervisi praktik klinik tahap akademik di RS jejaring.',
                'description' => 'Program Studi memfasilitasi rotasi praktik klinik keperawatan mahasiswa tahap sarjana di berbagai area keperawatan (KMB, Maternitas, Anak, Jiwa, dan Komunitas) untuk mengaplikasikan teori keperawatan secara langsung.',
                'requirements' => "1. Telah menyelesaikan beban SKS prasyarat akademik\n2. Lulus Uji Keterampilan Klinik (OSCE Internal)\n3. Bukti Vaksinasi & Medical Check-Up\n4. Surat Izin Orang Tua/Wali",
                'procedure' => "1. Mahasiswa melakukan pendaftaran PKK di sistem akademik prodi.\n2. Mengikuti pembekalan teknis dan simulasi laboratorium.\n3. Penyerahan ke Rumah Sakit Pendidikan mitra.\n4. Pelaksanaan praktik klinik dan bimbingan preseptor.",
                'order_index' => 1,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'bimbingan-skripsi-sarjana-keperawatan'],
            [
                'title' => 'Bimbingan & Sidang Skripsi S1 Keperawatan',
                'icon' => 'fa-solid fa-graduation-cap',
                'summary' => 'Pelayanan pengajuan judul, penetapan dosen pembimbing, seminar proposal, hingga sidang hasil skripsi.',
                'description' => 'Layanan akademik bagi mahasiswa S1 Ilmu Keperawatan untuk penyusunan Tugas Akhir Skripsi berbasis riset keperawatan dan Evidence-Based Nursing.',
                'requirements' => "1. KRS Skripsi telah disetujui Dosen PA\n2. Naskah Proposal Penelitian Keperawatan\n3. Lembar Persetujuan Pembimbing\n4. Bebas Administrasi Keuangan",
                'procedure' => "1. Pengajuan judul dan usulan pembimbing ke Koordinator Skripsi.\n2. Penetapan SK Pembimbing oleh Prodi.\n3. Proses bimbingan minimal 8 kali pertemuan.\n4. Pendaftaran seminar proposal dan ujian sidang skripsi.",
                'order_index' => 2,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'layanan-laboratorium-keperawatan-dan-osce'],
            [
                'title' => 'Peminjaman Lab Keperawatan & Simulasi OSCE',
                'icon' => 'fa-solid fa-stethoscope',
                'summary' => 'Fasilitas latihan keterampilan klinis mandiri, penggunaan manekin phantom, dan ujian kompetensi laboratorium.',
                'description' => 'Mahasiswa S1 Ilmu Keperawatan dapat mengakses laboratorium keperawatan terpadu untuk latihan praktik mandiri maupun terjadwal di bawah supervisi laboran dan dosen pengampu.',
                'requirements' => "1. Mahasiswa aktif Prodi S1 Ilmu Keperawatan\n2. Mengisi formulir peminjaman ruang dan alat lab\n3. Mematuhi SOP keselamatan dan kebersihan laboratorium",
                'procedure' => "1. Mengajukan jadwal penggunaan lab ke Koordinator Laboratorium.\n2. Verifikasi ketersediaan alat oleh Pranata Lab.\n3. Pelaksanaan latihan keterampilan klinis.\n4. Pengembalian dan pengecekan kondisi alat.",
                'order_index' => 3,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'pelayanan-administrasi-akademik-mahasiswa'],
            [
                'title' => 'Layanan Administrasi Akademik & Surat Izin Penelitian',
                'icon' => 'fa-solid fa-file-signature',
                'summary' => 'Penerbitan surat izin studi pendahuluan, izin penelitian, rekomendasi beasiswa, dan legalisir berkas.',
                'description' => 'Pusat pelayanan surat-menyurat akademik bagi mahasiswa yang memerlukan perizinan pengambilan data di rumah sakit, puskesmas, klinik, maupun instansi pemerintah terkait.',
                'requirements' => "1. Mengisi formulir permohonan surat secara online\n2. Melampirkan persetujuan Dosen Pembimbing / PA\n3. Menyertakan instrumen dan judul penelitian (bila untuk riset)",
                'procedure' => "1. Mengajukan surat permohonan melalui sistem / loket prodi.\n2. Verifikasi berkas oleh staf tata usaha.\n3. Penandatanganan oleh Ketua Program Studi.\n4. Surat resmi terbit dalam waktu 1-2 hari kerja.",
                'order_index' => 4,
                'is_active' => true,
            ]
        );

        // 6. Dosen & Susunan Pengelola Prodi S1 Ilmu Keperawatan
        TeamMember::updateOrCreate(
            ['name' => 'Ns. Maria Magdalena, M.Kep., Sp.Kep.MB'],
            [
                'title_degree' => 'M.Kep., Sp.Kep.MB',
                'identifier' => 'NIDN. 0712058501',
                'position' => 'Ketua Program Studi S1 Ilmu Keperawatan',
                'type' => 'dosen',
                'expertise' => 'Keperawatan Medikal Bedah & Luka Modern',
                'academic_rank' => 'Lektor',
                'bio' => 'Dosen Keperawatan Medikal Bedah dengan spesialisasi keperawatan kardiovaskuler dan manajemen perawatan luka modern.',
                'email' => 'maria.magdalena@pantiwaluya.ac.id',
                'phone' => '081234567891',
                'order_index' => 1,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Ns. Yohanes Berchmans, M.Kep., Sp.Kep.Kom'],
            [
                'title_degree' => 'M.Kep., Sp.Kep.Kom',
                'identifier' => 'NIDN. 0725088902',
                'position' => 'Sekretaris Program Studi S1 Ilmu Keperawatan',
                'type' => 'dosen',
                'expertise' => 'Keperawatan Komunitas & Promosi Kesehatan',
                'academic_rank' => 'Lektor',
                'bio' => 'Dosen Keperawatan Komunitas dengan fokus penelitian promosi kesehatan masyarakat dan manajemen fasilitas kesehatan primer.',
                'email' => 'yohanes.berchmans@pantiwaluya.ac.id',
                'phone' => '081234567892',
                'order_index' => 2,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Ns. Theresia Avila, M.Kep., Sp.Kep.An'],
            [
                'title_degree' => 'M.Kep., Sp.Kep.An',
                'identifier' => 'NIDN. 0718109003',
                'position' => 'Koordinator Akademik Tahap Sarjana',
                'type' => 'dosen',
                'expertise' => 'Keperawatan Anak & Pediatrik Neonatus',
                'academic_rank' => 'Asisten Ahli',
                'bio' => 'Dosen Keperawatan Anak dengan keahlian asuhan keperawatan neonatus, pediatrik, dan stimulasi tumbuh kembang balita.',
                'email' => 'theresia.avila@pantiwaluya.ac.id',
                'phone' => '081234567893',
                'order_index' => 3,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Ns. Fransiskus Xaverius, M.Kes.'],
            [
                'title_degree' => 'M.Kes.',
                'identifier' => 'NIDN. 0709048704',
                'position' => 'Koordinator Laboratorium Keperawatan & OSCE',
                'type' => 'dosen',
                'expertise' => 'Gawat Darurat, Kritis & BTCLS',
                'academic_rank' => 'Asisten Ahli',
                'bio' => 'Dosen Keperawatan Gawat Darurat dan Kritis dengan sertifikasi instruktur BTCLS dan simulasi kebencanaan.',
                'email' => 'fransiskus.xaverius@pantiwaluya.ac.id',
                'phone' => '081234567894',
                'order_index' => 4,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Ns. Elisabeth Dwi, M.Kep., Sp.Kep.Mat'],
            [
                'title_degree' => 'M.Kep., Sp.Kep.Mat',
                'identifier' => 'NIDN. 0714028805',
                'position' => 'Dosen Keperawatan Maternitas',
                'type' => 'dosen',
                'expertise' => 'Keperawatan Maternitas & Safe Motherhood',
                'academic_rank' => 'Asisten Ahli',
                'bio' => 'Fokus pengajaran dan riset pada kesehatan reproduksi wanita, antenatal care komprehensif, dan pendampingan persalinan.',
                'email' => 'elisabeth.dwi@pantiwaluya.ac.id',
                'phone' => '081234567896',
                'order_index' => 5,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Ns. Petrus Kanisius, M.Kep., Sp.Kep.J'],
            [
                'title_degree' => 'M.Kep., Sp.Kep.J',
                'identifier' => 'NIDN. 0722079106',
                'position' => 'Dosen Keperawatan Jiwa & Psikososial',
                'type' => 'dosen',
                'expertise' => 'Keperawatan Jiwa & Konseling Klinis',
                'academic_rank' => 'Tenaga Pengajar',
                'bio' => 'Penggiat kesehatan jiwa komunitas, terapi modalitas, dan penanganan stres pada mahasiswa dan keluarga.',
                'email' => 'petrus.kanisius@pantiwaluya.ac.id',
                'phone' => '081234567897',
                'order_index' => 6,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Antonius Joko Santoso, S.Kom.'],
            [
                'title_degree' => 'S.Kom.',
                'identifier' => 'NIP. 202109004',
                'position' => 'Staf Administrasi & Tata Usaha Prodi',
                'type' => 'tendik',
                'expertise' => 'Administrasi Akademik & Pengelolaan Sistem Informasi',
                'academic_rank' => 'Pengadministrasi Akademik',
                'bio' => 'Pengelola sistem informasi akademik prodi, administrasi persuratan, dan pelayanan berkas mahasiswa.',
                'email' => 'antonius.joko@pantiwaluya.ac.id',
                'phone' => '081234567895',
                'order_index' => 7,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Siti Rahayu, A.Md.Kes.'],
            [
                'title_degree' => 'A.Md.Kes.',
                'identifier' => 'NIP. 202201012',
                'position' => 'Pranata Laboratorium Pendidikan (Laboran Keperawatan)',
                'type' => 'tendik',
                'expertise' => 'Manajemen Alat Medis Lab, OSCE Center & Praktikum',
                'academic_rank' => 'Laboran Keperawatan',
                'bio' => 'Pengelola sarana dan prasarana laboratorium skill keperawatan, manekin phantom, dan logistik praktikum klinik.',
                'email' => 'siti.rahayu@pantiwaluya.ac.id',
                'phone' => '081234567898',
                'order_index' => 8,
                'is_active' => true,
            ]
        );

        // 7. Agenda Kegiatan Prodi
        Event::updateOrCreate(
            ['slug' => 'ucap-janji-dan-capping-day-mahasiswa-keperawatan'],
            [
                'title' => 'Ucap Janji & Capping Day Mahasiswa S1 Keperawatan',
                'location' => 'Auditorium STIKES Panti Waluya Malang',
                'start_date' => now()->addDays(14)->setTime(8, 30),
                'end_date' => now()->addDays(14)->setTime(13, 0),
                'description' => 'Prosesi sakral pengucapan janji perawat dan pemasangan kap sebagai penanda kesiapan mahasiswa melangkah ke tahapan praktik klinik di rumah sakit.',
                'registration_link' => '',
                'is_active' => true,
            ]
        );

        Event::updateOrCreate(
            ['slug' => 'seminar-nasional-keperawatan-holistik-2025'],
            [
                'title' => 'Seminar Nasional Keperawatan Holistik & Evidence-Based Practice',
                'location' => 'Aula Utama STIKES Panti Waluya Malang',
                'start_date' => now()->addDays(28)->setTime(9, 0),
                'end_date' => now()->addDays(28)->setTime(12, 30),
                'description' => 'Forum ilmiah tahunan Prodi S1 Ilmu Keperawatan yang menghadirkan pakar klinis, akademisi, dan mahasiswa keperawatan.',
                'registration_link' => '',
                'is_active' => true,
            ]
        );

        // 8. Dokumen & Buku Panduan Prodi
        Document::updateOrCreate(
            ['title' => 'Buku Pedoman Akademik Prodi S1 Ilmu Keperawatan Edisi 2025'],
            [
                'category_id' => $catDoc1->id,
                'file_path' => 'documents/buku_pedoman_s1_keperawatan_2025.pdf',
                'file_type' => 'PDF',
                'file_size' => '3.1 MB',
                'description' => 'Panduan lengkap kurikulum OBE, beban SKS, tata tertib akademik, dan capaian pembelajaran S1 Ilmu Keperawatan.',
                'downloads_count' => 412,
                'is_published' => true,
            ]
        );

        Document::updateOrCreate(
            ['title' => 'Buku Panduan Penulisan Skripsi Mahasiswa S1 Keperawatan'],
            [
                'category_id' => $catDoc2->id,
                'file_path' => 'documents/panduan_skripsi_keperawatan.pdf',
                'file_type' => 'PDF',
                'file_size' => '2.5 MB',
                'description' => 'Petunjuk teknis penulisan proposal dan skripsi keperawatan, format sitasi, dan tata cara sidang.',
                'downloads_count' => 380,
                'is_published' => true,
            ]
        );

        Document::updateOrCreate(
            ['title' => 'Format Logbook Harian Praktik Klinik Keperawatan'],
            [
                'category_id' => $catDoc3->id,
                'file_path' => 'documents/format_logbook_klinik.docx',
                'file_type' => 'DOCX',
                'file_size' => '520 KB',
                'description' => 'Format resmi pencatatan tindakan keperawatan dasar hingga klinis dan rekapitulasi presensi praktik.',
                'downloads_count' => 295,
                'is_published' => true,
            ]
        );

        // 9. Banner Carousel Beranda
        Carousel::updateOrCreate(
            ['title' => 'Program Studi S1 Ilmu Keperawatan'],
            [
                'subtitle' => 'Mencetak Sarjana Keperawatan profesional, kompeten, inovatif, dan berkarakter kasih yang siap mengabdi di tingkat nasional maupun internasional.',
                'image_path' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1920&q=80',
                'button_text' => 'Profil Program Studi',
                'button_link' => '/profil',
                'order_index' => 1,
                'is_active' => true,
            ]
        );

        Carousel::updateOrCreate(
            ['title' => 'Laboratorium Keperawatan Komprehensif & OSCE Center'],
            [
                'subtitle' => 'Fasilitas simulasi rumah sakit terpadu untuk mengasah keterampilan klinis, komunikasi terapeutik, dan patient safety.',
                'image_path' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=1920&q=80',
                'button_text' => 'Jelajahi Layanan & Fasilitas',
                'button_link' => '/layanan',
                'order_index' => 2,
                'is_active' => true,
            ]
        );

        // 10. Navigasi Menu Default
        $defaultMenus = [
            ['label' => 'Beranda', 'url' => '/', 'target' => '_self', 'order_index' => 1, 'is_active' => true],
            ['label' => 'Profil Prodi', 'url' => '/profil', 'target' => '_self', 'order_index' => 2, 'is_active' => true],
            ['label' => 'Dosen & Tendik', 'url' => '/dosen-tendik', 'target' => '_self', 'order_index' => 3, 'is_active' => true],
            ['label' => 'Layanan Akademik', 'url' => '/layanan', 'target' => '_self', 'order_index' => 4, 'is_active' => true],
            ['label' => 'Berita & Informasi', 'url' => '/berita', 'target' => '_self', 'order_index' => 5, 'is_active' => true],
            ['label' => 'Agenda Kegiatan', 'url' => '/agenda', 'target' => '_self', 'order_index' => 6, 'is_active' => true],
            ['label' => 'Pusat Unduhan', 'url' => '/unduhan', 'target' => '_self', 'order_index' => 7, 'is_active' => true],
            ['label' => 'Galeri Foto', 'url' => '/galeri', 'target' => '_self', 'order_index' => 8, 'is_active' => true],
            ['label' => 'Kontak Kami', 'url' => '/kontak', 'target' => '_self', 'order_index' => 9, 'is_active' => true],
        ];

        foreach ($defaultMenus as $menu) {
            NavMenu::updateOrCreate(['url' => $menu['url']], $menu);
        }
    }
}
