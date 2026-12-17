<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update Settings yang masih berisikan identitas gabungan S1 Keperawatan & Profesi Ners
        $settingReplacements = [
            'division_name' => 'Program Studi S1 Ilmu Keperawatan',
            'division_short_name' => 'Prodi S1 Keperawatan',
            'division_acronym' => 'S1 KEPERAWATAN',
            'prodi_degree' => 'Sarjana Keperawatan (S.Kep)',
            'division_tagline' => 'Mewujudkan Sarjana Keperawatan Unggul, Inovatif, dan Berkarakter Kasih',
            'hero_banner_title' => 'Program Studi S1 Ilmu Keperawatan',
            'hero_banner_subtitle' => 'Mencetak Sarjana Keperawatan yang unggul dalam penguasaan sains keperawatan holistik, riset, serta berdaya saing global berlandaskan kasih.',
            'about_title' => 'Tentang Prodi S1 Ilmu Keperawatan',
            'about_description' => "Program Studi S1 Ilmu Keperawatan STIKES Panti Waluya Malang menyelenggarakan pendidikan tinggi tahap akademik Sarjana Keperawatan (S.Kep) yang unggul dan berkarakter kasih.\n\nKurikulum kami dirancang berbasis Outcome-Based Education (OBE) dan standar nasional KKNI, berorientasi pada penguasaan landasan ilmiah keperawatan, asuhan keperawatan holistik, paliatif, medikal bedah, serta kegawatdaruratan.\n\nDidukung tenaga pengajar berkualifikasi S2/S3 Keperawatan dan Spesialis, laboratorium berstandar rumah sakit, OSCE Center, serta jaringan Rumah Sakit Pendidikan Tipe A dan B, kami berkomitmen mencetak sarjana keperawatan yang kompeten.",
            'vision' => 'Menjadi Program Studi S1 Ilmu Keperawatan yang Unggul, Inovatif, dan Berdaya Saing Global Berlandaskan Nilai-Nilai Kasih dan Kearifan Lokal pada Tahun 2035.',
            'mission' => "1. Menyelenggarakan pendidikan sarjana keperawatan bermutu tinggi berbasis kurikulum OBE (Outcome-Based Education).\n2. Mengembangkan penelitian inovatif berbasis bukti (Evidence-Based Nursing) guna memperkaya ilmu pengetahuan dan mutu pelayanan kesehatan.\n3. Melaksanakan pengabdian kepada masyarakat berbasis hasil riset keperawatan untuk meningkatkan derajat kesehatan komunitas dan kemandirian keluarga.\n4. Membina pembentukan karakter lulusan yang berintegritas tinggi, berdisiplin, beretika luhur, dan berjiwa cinta kasih dalam melayani sesama.\n5. Menjalin kerjasama strategis dengan rumah sakit pendidikan, institusi kesehatan, dan organisasi profesi (PPNI).",
            'prodi_graduate_profile' => 'Lulusan Sarjana Keperawatan (S.Kep) dipersiapkan sebagai calon Care Provider yang kompeten secara akademik, Communicator & Educator Kesehatan, calon Manager Layanan Keperawatan, serta Researcher Pemula di bidang keperawatan.',
            'whatsapp_floating_message' => 'Halo Admin Prodi S1 Keperawatan, saya ingin bertanya seputar informasi akademik.',
            'contact_room' => 'Gedung Rektorat Lt. 2, Ruang Prodi S1 Ilmu Keperawatan',
            'stat_1_label' => 'Kelulusan Tepat Waktu',
            'stat_2_label' => 'Dosen S2/S3 Keperawatan',
            'stat_3_number' => '10+',
            'stat_3_label' => 'Lab Simulasi & OSCE',
            'stat_4_number' => '25+',
            'stat_4_label' => 'RS & Wahana Praktik Mitra',
        ];

        foreach ($settingReplacements as $key => $newValue) {
            $current = DB::table('settings')->where('key', $key)->value('value');
            if ($current !== null && (
                stripos($current, 'Ners') !== false ||
                in_array($key, ['stat_3_number', 'stat_3_label', 'stat_4_number', 'stat_4_label'])
            )) {
                DB::table('settings')->where('key', $key)->update(['value' => $newValue]);
            }
        }

        // 2. Update Nama Kaprodi & Jabatan Pengelola jika masih gabungan
        DB::table('users')
            ->where('email', 'keperawatan@pantiwaluya.ac.id')
            ->where('name', 'like', '%Ners%')
            ->update(['name' => 'Kaprodi S1 Ilmu Keperawatan']);

        DB::table('team_members')
            ->where('position', 'like', '%S1 Keperawatan & Ners%')
            ->update(['position' => 'Ketua Program Studi S1 Ilmu Keperawatan']);

        DB::table('team_members')
            ->where('position', 'like', '%Koordinator Profesi Ners%')
            ->update(['position' => 'Sekretaris Program Studi S1 Ilmu Keperawatan']);

        // 3. Update Carousel utama jika masih berjudul gabungan
        DB::table('carousels')
            ->where('title', 'Program Studi S1 Keperawatan & Pendidikan Profesi Ners')
            ->update([
                'title' => 'Program Studi S1 Ilmu Keperawatan',
                'subtitle' => 'Mencetak Sarjana Keperawatan profesional, kompeten, inovatif, dan berkarakter kasih yang siap mengabdi di tingkat nasional maupun internasional.',
            ]);

        // 4. Update Kategori Dokumen jika masih menyebut KIAN
        DB::table('categories')
            ->where('slug', 'format-skripsi-kian')
            ->update([
                'slug' => 'format-skripsi',
                'name' => 'Format Skripsi',
                'description' => 'Format penulisan tugas akhir sarjana keperawatan',
            ]);

        // 5. Update Layanan default yang mengandung Profesi Ners
        DB::table('services')
            ->where('slug', 'layanan-praktik-klinik-dan-stase-ners')
            ->update([
                'slug' => 'layanan-praktik-klinik-keperawatan',
                'title' => 'Layanan Praktik Klinik Keperawatan (PKK)',
                'summary' => 'Koordinasi penempatan, pembekalan skill lab, dan supervisi praktik klinik tahap akademik di RS jejaring.',
                'description' => 'Program Studi memfasilitasi rotasi praktik klinik keperawatan mahasiswa tahap sarjana di berbagai area keperawatan (KMB, Maternitas, Anak, Jiwa, dan Komunitas) untuk mengaplikasikan teori keperawatan secara langsung.',
            ]);

        DB::table('services')
            ->where('slug', 'bimbingan-skripsi-dan-karya-ilmiah-ners')
            ->update([
                'slug' => 'bimbingan-skripsi-sarjana-keperawatan',
                'title' => 'Bimbingan & Sidang Skripsi S1 Keperawatan',
                'summary' => 'Pelayanan pengajuan judul, penetapan dosen pembimbing, seminar proposal, hingga sidang hasil skripsi.',
                'description' => 'Layanan akademik bagi mahasiswa S1 Ilmu Keperawatan untuk penyusunan Tugas Akhir Skripsi berbasis riset keperawatan dan Evidence-Based Nursing.',
                'requirements' => "1. KRS Skripsi telah disetujui Dosen PA\n2. Naskah Proposal Penelitian Keperawatan\n3. Lembar Persetujuan Pembimbing\n4. Bebas Administrasi Keuangan",
                'procedure' => "1. Pengajuan judul dan usulan pembimbing ke Koordinator Skripsi.\n2. Penetapan SK Pembimbing oleh Prodi.\n3. Proses bimbingan minimal 8 kali pertemuan.\n4. Pendaftaran seminar proposal dan ujian sidang skripsi.",
            ]);

        DB::table('services')
            ->where('slug', 'bimbingan-uji-kompetensi-nasional-ners')
            ->update([
                'slug' => 'layanan-laboratorium-keperawatan-dan-osce',
                'title' => 'Peminjaman Lab Keperawatan & Simulasi OSCE',
                'icon' => 'fa-solid fa-stethoscope',
                'summary' => 'Fasilitas latihan keterampilan klinis mandiri, penggunaan manekin phantom, dan ujian kompetensi laboratorium.',
                'description' => 'Mahasiswa S1 Ilmu Keperawatan dapat mengakses laboratorium keperawatan terpadu untuk latihan praktik mandiri maupun terjadwal di bawah supervisi laboran dan dosen pengampu.',
                'requirements' => "1. Mahasiswa aktif Prodi S1 Ilmu Keperawatan\n2. Mengisi formulir peminjaman ruang dan alat lab\n3. Mematuhi SOP keselamatan dan kebersihan laboratorium",
                'procedure' => "1. Mengajukan jadwal penggunaan lab ke Koordinator Laboratorium.\n2. Verifikasi ketersediaan alat oleh Pranata Lab.\n3. Pelaksanaan latihan keterampilan klinis.\n4. Pengembalian dan pengecekan kondisi alat.",
            ]);

        // 6. Update Berita, Pengumuman, Agenda & Dokumen bawaan yang masih menyebut Ners
        DB::table('posts')
            ->where('slug', 'pelepasan-mahasiswa-praktik-klinik-keperawatan-terpadu')
            ->update([
                'summary' => 'Prodi S1 Ilmu Keperawatan secara resmi memberangkatkan mahasiswa untuk menjalani rotasi praktik klinik keperawatan.',
                'content' => '<p>Program Studi S1 Ilmu Keperawatan STIKES Panti Waluya Malang menyelenggarakan acara pembekalan dan pelepasan mahasiswa Praktik Klinik Keperawatan (PKK) di Rumah Sakit jejaring pendidikan wilayah Jawa Timur.</p><p>Kegiatan praktik klinik ini bertujuan untuk mengasah kompetensi asuhan keperawatan dasar hingga klinis kepada pasien secara holistik, mengutamakan keselamatan pasien (patient safety), dan menjunjung tinggi kode etik keperawatan.</p>',
            ]);

        DB::table('posts')
            ->where('slug', 'workshop-persiapan-uji-kompetensi-nasional-ners-2025')
            ->update([
                'slug' => 'kuliah-pakar-keperawatan-holistik-dan-paliatif-2025',
                'title' => 'Kuliah Pakar: Penguatan Kompetensi Asuhan Keperawatan Holistik & Paliatif Era Modern',
                'summary' => 'Membekali mahasiswa S1 Keperawatan dengan wawasan evidence-based nursing terkini dari praktisi dan pakar keperawatan.',
                'content' => '<p>Dalam rangka memperkaya wawasan akademik berbasis bukti, Prodi S1 Ilmu Keperawatan menyelenggarakan Kuliah Pakar bertema Asuhan Keperawatan Holistik dan Paliatif. Narasumber memaparkan pendekatan terpadu dalam menangani pasien kronis serta peluang riset mahasiswa sarjana.</p>',
            ]);

        DB::table('posts')
            ->where('slug', 'sosialisasi-alur-penyusunan-skripsi-dan-kian-tahun-akademik-2025')
            ->update([
                'slug' => 'sosialisasi-alur-penyusunan-skripsi-tahun-akademik-2025',
                'title' => 'Sosialisasi Alur Penyusunan Skripsi & Seminar Proposal Mahasiswa S1 Keperawatan',
                'summary' => 'Pedoman pengajuan judul, alur bimbingan dosen pembimbing, hingga syarat kelayakan ujian sidang hasil skripsi.',
                'content' => '<p>Diberitahukan kepada seluruh mahasiswa tingkat akhir Program Studi S1 Ilmu Keperawatan mengenai jadwal pengusulan proposal skripsi. Buku pedoman penulisan dan format lembar pengesahan terbaru telah dapat diunduh pada Pusat Unduhan website resmi prodi.</p>',
            ]);

        DB::table('events')
            ->where('slug', 'simulasi-try-out-cbt-uji-kompetensi-ners-batch-1')
            ->update([
                'slug' => 'seminar-nasional-keperawatan-holistik-2025',
                'title' => 'Seminar Nasional Keperawatan Holistik & Evidence-Based Practice',
                'location' => 'Aula Utama STIKES Panti Waluya Malang',
                'description' => 'Forum ilmiah tahunan Prodi S1 Ilmu Keperawatan yang menghadirkan pakar klinis, akademisi, dan mahasiswa keperawatan.',
            ]);

        DB::table('documents')
            ->where('title', 'Buku Pedoman Praktik Profesi Ners Edisi 2025')
            ->update([
                'title' => 'Buku Pedoman Akademik Prodi S1 Ilmu Keperawatan Edisi 2025',
                'file_path' => 'documents/buku_pedoman_s1_keperawatan_2025.pdf',
                'description' => 'Panduan lengkap kurikulum OBE, beban SKS, tata tertib akademik, dan capaian pembelajaran S1 Ilmu Keperawatan.',
            ]);

        DB::table('documents')
            ->where('title', 'Buku Panduan Penulisan Skripsi & Karya Ilmiah Akhir Ners (KIAN)')
            ->update([
                'title' => 'Buku Panduan Penulisan Skripsi Mahasiswa S1 Keperawatan',
                'file_path' => 'documents/panduan_skripsi_keperawatan.pdf',
                'description' => 'Petunjuk teknis penulisan proposal dan skripsi keperawatan, format sitasi, dan tata cara sidang.',
            ]);

        Setting::clearCache();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive data cleanup migration
    }
};
