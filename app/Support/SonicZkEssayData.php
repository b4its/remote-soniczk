<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Provides structured, verified essay content and system specification data for SONIC-ZK.
 */
final class SonicZkEssayData
{
    /**
     * Build the complete landing page payload.
     *
     * @return array{
     *     meta: array<string, string>,
     *     heroStats: list<array<string, string>>,
     *     backgroundSections: list<array<string, mixed>>,
     *     researchPillars: list<array<string, mixed>>,
     *     designPrinciples: list<array<string, string>>,
     *     conceptualFigures: list<array<string, string>>,
     *     mechanismLayers: list<array<string, mixed>>,
     *     interactionFlow: list<array<string, string>>,
     *     comparisonRows: list<array<string, mixed>>,
     *     threatMatrix: list<array<string, string>>,
     *     validationRoadmap: list<array<string, mixed>>,
     *     sdgImpacts: list<array<string, string>>,
     *     conclusion: array<string, string>,
     *     references: list<array<string, string>>
     * }
     */
    public function payload(): array
    {
        return [
            'meta' => [
                'brand' => 'SONIC-ZK',
                'competition' => 'WISE – World Ideas for Student Essay',
                'theme' => 'Bridging Divides Through Creativity: Youth Contributions to Global Social Development',
                'subtheme' => 'Technology',
                'title' => 'SONIC-ZK: Screenless Acoustic-AR dan Pembayaran Zero-Knowledge untuk Transaksi Privat dan Mandiri bagi Pengguna Tunanetra di Terminal Pembayaran Publik',
                'subtitle' => 'Rancangan konseptual arsitektur pembayaran tanpa layar terminal publik yang memindahkan audio instruksi, pemilihan menu gestur/tombol saku, dan otorisasi berbasis zero-knowledge ke domain perangkat pribadi pengguna.',
                'statusBadge' => 'Purwarupa Konseptual · Menunggu Validasi Pengguna & Audit Keamanan',
                'terminalCode' => 'ATM-SMD-04',
            ],
            'heroStats' => [
                [
                    'value' => '≥ 2,2 Miliar',
                    'label' => 'Gangguan Penglihatan Global',
                    'detail' => 'Estimasi WHO (2023) untuk gangguan penglihatan jarak dekat maupun jauh di seluruh dunia.',
                    'citation' => 'WHO, 2023',
                ],
                [
                    'value' => '43,3 Juta',
                    'label' => 'Estimasi Kebutaan Global (2020)',
                    'detail' => 'Analisis Global Burden of Disease 2019; merupakan estimasi global terpisah dan tidak disamakan dengan seluruh gangguan penglihatan.',
                    'citation' => 'GBD 2019 Collaborators, 2021',
                ],
                [
                    'value' => '0 PIN',
                    'label' => 'PIN Dikirim ke Terminal Publik',
                    'detail' => 'Prinsip desain SONIC-ZK: verifikasi pemilik terjadi lokal di perangkat pengguna dan terminal hanya menerima bukti otorisasi.',
                    'citation' => 'Target Desain Konseptual',
                ],
            ],
            'backgroundSections' => [
                [
                    'id' => 'dilema-akses',
                    'tag' => 'PENDAHULUAN · 01',
                    'title' => 'Hambatan Transaksi dan Dilema Kerahasiaan di Ruang Publik',
                    'paragraphs' => [
                        'Pengguna tunanetra dapat menghadapi hambatan ketika harus menyelesaikan transaksi pada ATM atau terminal pembayaran yang mengandalkan layar sentuh. Ketika petunjuk visual dan tombol fisik digantikan oleh tombol virtual, pengguna memerlukan mekanisme aksesibilitas untuk memahami instruksi sekaligus memasukkan informasi secara mandiri.',
                        'Persoalannya bukan sekadar kemudahan mengoperasikan perangkat, tetapi juga bagaimana menjaga kerahasiaan data autentikasi ketika pengguna meminta bantuan staf atau orang sekitar maupun ketika proses input berlangsung di ruang publik yang rentan pengintaian.',
                    ],
                ],
                [
                    'id' => 'konteks-global-indonesia',
                    'tag' => 'PENDAHULUAN · 02',
                    'title' => 'Skala Kebutuhan Global dan Konteks Akses Layanan Keuangan di Indonesia',
                    'paragraphs' => [
                        'WHO (2023) memperkirakan sedikitnya 2,2 miliar orang di dunia mengalami gangguan penglihatan jarak dekat atau jauh, sementara analisis Global Burden of Disease 2019 memperkirakan sekitar 43,3 juta orang mengalami kebutaan pada 2020. Karena sumber statistik nasional pada daftar referensi esai ini tidak memuat angka prevalensi kebutaan Indonesia secara langsung, esai ini tidak mencantumkan angka nasional tersebut.',
                        'Di Indonesia, laporan Infobanknews (t.t.) menyoroti keterbatasan ATM ramah disabilitas sebagai laporan media (bukan sensus nasional), sementara studi perlindungan konsumen di Pekanbaru (JOM Fakultas Hukum Universitas Riau, 2019) mendokumentasikan kendala nasabah tunanetra. Pembahasan kebijakan OJK dan dorongan inklusi keuangan (Janisriwati, Gaol, & Diaz, 2025; ANTARA, t.t.) menunjukkan perhatian regulasi terhadap akses penyandang disabilitas, namun implementasi pada perangkat lapangan tetap perlu dinilai secara langsung.',
                    ],
                ],
                [
                    'id' => 'celah-pendekatan',
                    'tag' => 'PENDAHULUAN · 03',
                    'title' => 'Celah pada Pendekatan Aksesibilitas Terminal Saat Ini',
                    'paragraphs' => [
                        'Pedoman UK Finance & RNIB (2022) dan panduan Ingenico membahas petunjuk audio serta penanda yang dikenali pada perangkat chip-and-PIN layar sentuh, sedangkan U.S. Patent No. 12,393,936 (2025) menguraikan komunikasi audio nirkabel pada terminal dan Visa (t.t.) membahas aksesibilitas Tap to Phone. Di ranah akademik, tinjauan Akanda dkk. (2025) memetakan tantangan keamanan serta aksesibilitas dalam berbagai usulan autentikasi bagi pengguna tunanetra dan low vision.',
                        'Upaya tersebut memperbaiki antarmuka terminal, tetapi belum memindahkan seluruh proses input rahasia keluar dari terminal publik. SONIC-ZK mengusulkan rancangan konseptual untuk menjembatani celah ini, dengan catatan tegas bahwa integrasi dan keamanannya sebagai sistem pembayaran belum diuji.',
                    ],
                ],
            ],
            'researchPillars' => [
                [
                    'number' => '01',
                    'title' => 'Dilema Privasi dan Aksesibilitas',
                    'summary' => 'Panduan audio terminal saja tidak otomatis menghapus risiko pengintaian atau ketergantungan pada bantuan pihak ketiga saat input rahasia.',
                    'evidence' => 'Pedoman UK Finance & RNIB (2022) dan Ingenico (t.t.) mengatur antarmuka audio-taktil, tetapi tinjauan Akanda dkk. (2025) dan studi kasus di Pekanbaru (JOM FH UNRI, 2019) menunjukkan kerentanan autentikasi tetap muncul. SONIC-ZK menguji gagasan pemindahan tahap pemilihan dan autentikasi ke perangkat pribadi.',
                    'caveat' => 'Efektivitas pemindahan tahap input ke perangkat pribadi masih berupa hipotesis desain yang wajib diuji bersama pengguna tunanetra.',
                ],
                [
                    'number' => '02',
                    'title' => 'Teknologi Pendukung Lintas Disiplin',
                    'summary' => 'Audio konduksi tulang spasial, pelacakan tangan lokal, dan kriptografi zero-knowledge memiliki fondasi riset terpisah yang belum terintegrasi.',
                    'evidence' => 'Audio konduksi tulang dieksplorasi untuk navigasi auditori (Stanley & Walker, 2006/2009; Applied Sciences, 2021), pelacakan 21 titik tangan pada perangkat ditunjukkan oleh MediaPipe Hands (Zhang dkk., 2020), dan skema ZKP / privasi kapasitas pembayaran dikaji dalam literatur identitas terdesentralisasi serta CBDC luring (Khalid dkk., 2023; arXiv, 2025; Dual-Offline Payment, 2026; Offline CBDC, 2025).',
                    'caveat' => 'Kebocoran suara konduksi tulang (Shokz, t.t.), perbedaan gestur pengguna tunanetra pada studi smartwatch (Khanna dkk., 2024), serta integrasi kredensial bank dan nullifier ke jaringan pembayaran saat ini belum dibuktikan.',
                ],
                [
                    'number' => '03',
                    'title' => 'Input Nonvisual dan Risiko Pengamatan',
                    'summary' => 'Metode input nonvisual terdahulu memberi pelajaran berharga, tetapi mekanisme gestur kamera tetap memerlukan pengujian ancaman khusus.',
                    'evidence' => 'OneButtonPIN (Kamarushi dkk., 2022; University of Waterloo, 2023) menguji input satu tombol terhadap pengintip simulasi, ARJUNA (Balayogi & Kuppusamy, 2023) mengkaji input terinspirasi Braille, dan Broken Access (WWW 2025) meneliti kerentanan autentikasi berbantuan pembaca layar.',
                    'caveat' => 'Temuan keamanan metode satu tombol atau Braille tidak dapat digeneralisasi ke gestur tiga arah berbasis kamera kacamata pada SONIC-ZK; evaluasi ancaman gabungan audio-visual harus diuji tersendiri.',
                ],
            ],
            'designPrinciples' => [
                [
                    'code' => 'PRINSIP 01',
                    'title' => 'PIN Tidak Dimasukkan ke Terminal',
                    'description' => 'Kredensial dan PIN pengguna tidak pernah menyentuh layar sentuh atau papan tombol terminal pembayaran publik.',
                ],
                [
                    'code' => 'PRINSIP 02',
                    'title' => 'Informasi Melalui Saluran Privat',
                    'description' => 'Rincian nominal, pedagang, dan pilihan menu diarahkan ke audio konduksi tulang bervolume rendah yang adaptif terhadap kebisingan.',
                ],
                [
                    'code' => 'PRINSIP 03',
                    'title' => 'Proses Sensitif di Perangkat Pengguna',
                    'description' => 'Pelacakan gestur tangan, validasi pemilik via biometrik atau pola privat, serta pembentukan bukti ZKP berjalan lokal di domain pengguna.',
                ],
                [
                    'code' => 'PRINSIP 04',
                    'title' => 'Jalur Aksesibilitas Standar Tetap Tersedia',
                    'description' => 'Terminal tetap mempertahankan fitur aksesibilitas standar dan pengguna dapat memakai tombol saku taktil (pocket clicker) sebagai jalur cadangan.',
                ],
            ],
            'conceptualFigures' => [
                [
                    'id' => 'gambar-1',
                    'code' => 'GAMBAR 1',
                    'title' => 'Kacamata Konduksi Tulang, Pelacak Tangan & Tap NFC',
                    'caption' => 'Konsep SONIC-ZK yang menampilkan kacamata konduksi tulang berkamera pelacak tangan, gestur menunjuk ke tiga zona arah di depan dada, serta penempelan ponsel pada bantalan NFC terminal.',
                    'note' => 'Ilustrasi konseptual perangkat pribadi dan titik kontak NFC.',
                ],
                [
                    'id' => 'gambar-2',
                    'code' => 'GAMBAR 2',
                    'title' => 'Diagram Blok Domain Pengguna vs Domain Terminal',
                    'caption' => 'Pemisahan batas kepercayaan: rahasia PIN, video gestur, dan kunci elemen aman tetap berada di domain pengguna sementara terminal hanya menerima bukti verifikasi zero-knowledge dan nullifier.',
                    'note' => 'Batas privasi kriptografis antar-domain.',
                ],
                [
                    'id' => 'gambar-3',
                    'code' => 'GAMBAR 3',
                    'title' => 'Mode Cadangan Tombol Saku (Pocket Clicker)',
                    'caption' => 'Konsep penggunaan aksesori tombol saku Bluetooth dengan tiga titik taktil yang terhubung ke ponsel saat transaksi di ATM apabila kamera terhalang, gelap, atau pengguna memakai sarung tangan.',
                    'note' => 'Jalur cadangan taktil tanpa kamera.',
                ],
            ],
            'mechanismLayers' => [
                [
                    'step' => '01',
                    'name' => 'Lapisan Sesi',
                    'subtitle' => 'Inisiasi NFC & Tantangan Nonce EMV',
                    'detail' => 'Dimulai saat pengguna menempelkan ponsel pada bantalan NFC terminal. Terminal meneruskan nilai transaksi, kode pedagang, serta tantangan acak baru (nonce) yang fungsinya menyerupai angka acak pada transaksi EMV (Basin dkk., 2021) tanpa sentuhan pada papan tombol fisik.',
                    'status' => 'Spesifikasi Desain · Mendukung fallback BLE bila NFC tidak tersedia',
                ],
                [
                    'step' => '02',
                    'name' => 'Lapisan Acoustic-AR',
                    'subtitle' => 'Audio Spasial 3 Zona & Menu Tanpa Angka Layar',
                    'detail' => 'Dompet meneruskan rincian transaksi ke kacamata konduksi tulang untuk dibacakan dengan volume rendah adaptif kebisingan ruang. Menu diproyeksikan secara spasial ke tiga zona arah di depan dada: Kiri (Cek Saldo atau Rp100.000), Tengah (Rp300.000), dan Kanan (Rp500.000). Pengguna menggeser jari lalu mencubit (pinch) untuk konfirmasi, atau menekan tombol saku taktil.',
                    'status' => 'Perlu Pengukuran · Sisa kebocoran suara di bilik ATM harus diuji (Shokz, t.t.)',
                ],
                [
                    'step' => '03',
                    'name' => 'Lapisan Edge-AI',
                    'subtitle' => 'Pelacakan Landmark Tangan Lokal',
                    'detail' => 'Merujuk pendekatan MediaPipe Hands (Zhang dkk., 2020) untuk mengenali titik acuan tangan secara lokal pada perangkat pengguna. Sistem dirancang hanya meneruskan label pilihan dan status konfirmasi—bukan rekaman video—ke terminal.',
                    'status' => 'Keputusan Desain · Penghapusan rekaman & akurasi bagi pengguna tunanetra wajib diaudit (Khanna dkk., 2024)',
                ],
                [
                    'step' => '04',
                    'name' => 'Lapisan Kriptografi',
                    'subtitle' => 'Bukti Zero-Knowledge, Nullifier & Elemen Aman',
                    'detail' => 'Terinspirasi riset ZKP untuk persetujuan dan kapasitas pembayaran (Khalid dkk., 2023; arXiv, 2025; Dual-Offline Payment, 2026; Offline CBDC, 2025). Ponsel memvalidasi pemilik via sidik jari/gestur rahasia lalu membentuk bukti terikat pada nominal, kode pedagang, dan nonce tanpa membuka PIN maupun saldo penuh.',
                    'status' => 'Belum Terbukti · Skema kredensial bank, nullifier, dan verifikasi terminal masih harus dirumuskan & diuji',
                ],
                [
                    'step' => '05',
                    'name' => 'Lapisan Penyelesaian',
                    'subtitle' => 'Otorisasi Jaringan Penerbit & Pengakuisisi',
                    'detail' => 'Setelah bukti diverifikasi di sisi terminal, token otorisasi diteruskan ke jaringan penerbit dan pengakuisisi untuk penyelesaian transaksi maupun pencairan tunai.',
                    'status' => 'Asumsi Arsitektural · Memerlukan kerja sama bank, penyedia terminal, serta uji interoperabilitas & anti-replay',
                ],
            ],
            'interactionFlow' => [
                [
                    'step' => '1. Tempel',
                    'userAction' => 'Menempelkan ponsel ke bantalan NFC',
                    'systemProcess' => 'Terminal mengirim nominal, pedagang, dan nonce',
                    'observerView' => 'Pengguna menempelkan ponsel',
                ],
                [
                    'step' => '2. Dengar',
                    'userAction' => 'Mendengarkan rincian nominal melalui audio spasial pelan',
                    'systemProcess' => 'Kacamata memutar suara lewat konduksi tulang',
                    'observerView' => 'Hampir senyap, kecuali sisa kebocoran suara',
                ],
                [
                    'step' => '3. Pilih',
                    'userAction' => 'Menggeser jari ke kiri/tengah/kanan dan mencubit (atau menekan tombol saku)',
                    'systemProcess' => 'Kamera/tombol membaca arah pilihan; audio spasial menyebut menu',
                    'observerView' => 'Gerakan jari kecil di dekat dada atau tangan diam di dalam saku',
                ],
                [
                    'step' => '4. Verifikasi',
                    'userAction' => 'Menempelkan sidik jari di HP (atau melakukan pola gestur / ketukan saku rahasia)',
                    'systemProcess' => 'Ponsel memvalidasi pemilik; dompet membuat bukti zero-knowledge',
                    'observerView' => 'Tidak tampak aktivitas rahasia',
                ],
                [
                    'step' => '5. Otorisasi',
                    'userAction' => 'Mendengar "pembayaran diotorisasi"',
                    'systemProcess' => 'Terminal menguji bukti; token dikirim ke bank',
                    'observerView' => 'Layar menampilkan "disetujui"',
                ],
            ],
            'comparisonRows' => [
                [
                    'approach' => 'Panduan audio jack headset',
                    'privateOutput' => 'Ya, memakai headset kabel',
                    'privateInput' => 'Tidak, diketik di terminal',
                    'pinToTerminal' => 'Ya',
                    'limitation' => 'Wajib membawa headset kabel; ketikan tetap bisa diintip',
                    'highlight' => false,
                ],
                [
                    'approach' => 'Mode suara dan bantu taktil (UK Finance & RNIB, 2022)',
                    'privateOutput' => 'Hanya panduan tanpa baca angka',
                    'privateInput' => 'Sentuhan di kaca publik',
                    'pinToTerminal' => 'Ya',
                    'limitation' => 'Bergantung pada kesiapan tiap terminal',
                    'highlight' => false,
                ],
                [
                    'approach' => 'Bantuan staf atau orang asing',
                    'privateOutput' => 'Tidak',
                    'privateInput' => 'Tidak',
                    'pinToTerminal' => 'Ya, diketahui penolong',
                    'limitation' => 'Membuka PIN; memicu kasus penipuan',
                    'highlight' => false,
                ],
                [
                    'approach' => 'Dompet ponsel / QRIS dengan pembaca layar',
                    'privateOutput' => 'Ya, jika memakai earphone',
                    'privateInput' => 'Ya, di ponsel sendiri',
                    'pinToTerminal' => 'Tidak',
                    'limitation' => 'Perlu pindai QR; suara bisa bocor; tidak mendukung tarik tunai',
                    'highlight' => false,
                ],
                [
                    'approach' => 'SONIC-ZK (Usulan Konseptual)',
                    'privateOutput' => 'Konduksi tulang volume rendah',
                    'privateInput' => 'Gestur 3 arah / tombol saku privat',
                    'pinToTerminal' => 'Tidak',
                    'limitation' => 'Belum diuji; perlu validasi kebocoran audio, gestur, keamanan, dan integrasi bank',
                    'highlight' => true,
                ],
            ],
            'threatMatrix' => [
                [
                    'code' => 'T-01',
                    'category' => 'Audio',
                    'threat' => 'Penyadapan suara',
                    'mitigation' => 'Volume konduksi tulang rendah dan adaptif terhadap bising ruangan.',
                    'residualRisk' => 'Sisa kebocoran suara di udara (Shokz, t.t.) perlu diukur di bilik ATM.',
                ],
                [
                    'code' => 'T-02',
                    'category' => 'Visual & Gestur',
                    'threat' => 'Pengamatan gestur tangan',
                    'mitigation' => 'Tata letak tombol selalu diacak; gerakan dibuat kecil dekat tubuh.',
                    'residualRisk' => 'Pengamatan berulang atau gabungan audio-visual masih perlu diuji; riset PIN nonvisual bukan bukti keamanan gestur SONIC-ZK (Kamarushi dkk., 2022).',
                ],
                [
                    'code' => 'T-03',
                    'category' => 'Terminal & Jaringan',
                    'threat' => 'Terminal palsu atau disusupi',
                    'mitigation' => 'PIN dan saldo tidak dikirim; bukti terikat pada nominal, pedagang, dan nonce.',
                    'residualRisk' => 'Serangan relai NFC memerlukan batas jarak atau batas nilai transaksi (Coppola dkk., 2024).',
                ],
                [
                    'code' => 'T-04',
                    'category' => 'Perangkat',
                    'threat' => 'Ponsel hilang atau dicuri',
                    'mitigation' => 'Verifikasi PIN dan batas salah pada elemen aman; blokir jarak jauh oleh bank.',
                    'residualRisk' => 'Keamanan bergantung pada kualitas perangkat keras elemen aman.',
                ],
                [
                    'code' => 'T-05',
                    'category' => 'Kriptografi & Saldo',
                    'threat' => 'Saldo tidak akurat / belanja ganda',
                    'mitigation' => 'Token batas berjangka pendek; nullifier sekali pakai dicek saat penyelesaian.',
                    'residualRisk' => 'Batas token bisa di bawah saldo asli; penyelesaian tetap butuh koneksi.',
                ],
                [
                    'code' => 'T-06',
                    'category' => 'Privasi',
                    'threat' => 'Privasi kamera',
                    'mitigation' => 'Pemrosesan penuh di perangkat; video tidak disimpan atau dikirim.',
                    'residualRisk' => 'Penerimaan sosial terhadap penggunaan kamera di tempat umum.',
                ],
                [
                    'code' => 'T-07',
                    'category' => 'Lingkungan',
                    'threat' => 'Kamera terhalang / gelap / memakai sarung tangan',
                    'mitigation' => 'Menyediakan mode cadangan tombol saku Bluetooth (pocket clicker) dengan tiga titik taktil yang terhubung ke ponsel.',
                    'residualRisk' => 'Pengguna perlu membawa satu aksesori saku berukuran kecil.',
                ],
            ],
            'validationRoadmap' => [
                [
                    'phase' => 'TAHAP 01',
                    'title' => 'Purwarupa Teknis Terkendali',
                    'description' => 'Membangun purwarupa perangkat keras-lunak untuk menguji pelacakan gestur, kualitas dan kebocoran audio konduksi tulang, waktu pemrosesan lokal, serta pembentukan dan verifikasi bukti zero-knowledge.',
                    'metrics' => ['Latensi pelacakan gestur', 'Pengukuran kebocoran dB di bilik ATM', 'Waktu pembangkitan bukti ZKP'],
                ],
                [
                    'phase' => 'TAHAP 02',
                    'title' => 'Uji Partisipan Tunanetra & Low Vision',
                    'description' => 'Evaluasi langsung bersama komunitas dan organisasi tunanetra melalui kolaborasi desain partisipatif, mengadaptasi protokol evaluasi keamanan seperti OneButtonPIN (Kamarushi dkk., 2022) khusus untuk gestur SONIC-ZK.',
                    'metrics' => ['Tingkat keberhasilan & waktu transaksi', 'Kesalahan pemilihan & kemudahan pakai', 'Keberhasilan pengamat menebak input'],
                ],
                [
                    'phase' => 'TAHAP 03',
                    'title' => 'Konsultasi Regulator & Interoperabilitas Bank',
                    'description' => 'Konsultasi teknis bersama perbankan, penyelenggara sistem pembayaran, dan regulator untuk menilai kesesuaian dengan kebijakan inklusi keuangan OJK, perlindungan konsumen, serta standar penyelesaian transaksi.',
                    'metrics' => ['Kesesuaian regulasi & perlindungan konsumen', 'Audit privasi penghapusan frame kamera', 'Interoperabilitas token & nullifier bank'],
                ],
            ],
            'sdgImpacts' => [
                [
                    'goal' => 'SDG 8 · Target 8.10',
                    'title' => 'Akses Layanan Perbankan & Keuangan',
                    'description' => 'Berpotensi memperkuat perluasan akses layanan perbankan yang mandiri dan aman bagi penyandang disabilitas penglihatan.',
                ],
                [
                    'goal' => 'SDG 10 · Target 10.2',
                    'title' => 'Inklusi Sosial dan Ekonomi',
                    'description' => 'Mendukung partisipasi finansial yang setara tanpa harus bergantung pada pihak ketiga untuk memasukkan data rahasia.',
                ],
                [
                    'goal' => 'SDG 9 · Target 9.c',
                    'title' => 'Akses Teknologi Informasi & Komunikasi',
                    'description' => 'Dinyatakan secara hati-hati karena Target 9.c berfokus pada peningkatan akses terhadap TIK; seluruh dampak SDG bersifat potensi yang masih harus diukur lewat uji pengguna dan adopsi layanan.',
                ],
            ],
            'conclusion' => [
                'headline' => 'Menghapus Dilema antara Kemandirian dan Privasi',
                'body' => 'SONIC-ZK menawarkan cara pandang baru terhadap aksesibilitas sistem pembayaran: alih-alih sekadar memodifikasi terminal publik, arsitektur ini memindahkan seluruh proses bermuatan rahasia ke saluran pribadi pengguna sehingga audio dan gestur tetap privat, PIN diverifikasi di perangkat sendiri, dan terminal cukup menerima bukti zero-knowledge. Apabila terbukti efektif melalui tiga tahap validasi bersama komunitas tunanetra, industri pembayaran, dan regulator, gagasan ini menunjukkan bagaimana kreativitas generasi muda mampu menjembatani kesenjangan aksesibilitas tanpa mengorbankan keamanan.',
                'youthRole' => 'Peran generasi muda terletak pada pengembangan purwarupa lintas disiplin (audio spasial, edge-AI, kriptografi terapan) dan pelibatan komunitas tunanetra sejak tahap perancangan awal.',
            ],
            'references' => [
                [
                    'id' => 'ref-01',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'Akanda, M. M. R. R., Lacy, A., & Saxena, N. (2025). SoK: Inaccessible & insecure: An exposition of authentication challenges faced by blind and visually impaired users in state-of-the-art academic proposals. Proceedings of the 34th USENIX Security Symposium (hlm. 1393–1413). USENIX Association.',
                    'url' => 'https://www.usenix.org/system/files/usenixsecurity25-akanda.pdf',
                ],
                [
                    'id' => 'ref-02',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'ANTARA. (t.t.). OJK terus mendorong akses layanan keuangan bagi penyandang disabilitas.',
                    'url' => 'https://www.antaranews.com/berita/4153680/ojk-terus-mendorong-akses-layanan-keuangan-bagi-penyandang-disabilitas',
                ],
                [
                    'id' => 'ref-03',
                    'category' => 'Kriptografi & Privasi',
                    'citation' => 'Khalid, M. I., dkk. (2023). Enhancing Data Protection in Dynamic Consent Management Systems: Formalizing Privacy and Security Definitions with Differential Privacy, Decentralization, and Zero-Knowledge Proofs. Sensors, 23(17), 7604.',
                    'url' => 'https://doi.org/10.3390/s23177604',
                ],
                [
                    'id' => 'ref-04',
                    'category' => 'Kriptografi & Privasi',
                    'citation' => 'A Scalable, Privacy-Preserving Decentralized Identity and Verifiable Data Sharing Framework based on Zero-Knowledge Proofs. (2025). arXiv.',
                    'url' => 'https://arxiv.org/abs/2510.09715',
                ],
                [
                    'id' => 'ref-05',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'Janisriwati, Gaol, & Diaz (2025). Analisis Kritis Kebijakan OJK terhadap Penyandang Disabilitas, INKLUSI 12(1), 15–30 (SINTA 3).',
                    'url' => '',
                ],
                [
                    'id' => 'ref-06',
                    'category' => 'Audio & Gestur',
                    'citation' => 'Zhang, F., Bazarevsky, V., Vakunov, A., dkk. (2020). MediaPipe Hands: On-device Real-time Hand Tracking. Google Research / arXiv.',
                    'url' => 'https://arxiv.org/abs/2006.10214',
                ],
                [
                    'id' => 'ref-07',
                    'category' => 'Audio & Gestur',
                    'citation' => 'Stanley, R. M., & Walker, B. N. (2006 / 2009). Spatial Audio Through a Bone Conduction Interface. International Journal of Audiology.',
                    'url' => 'https://doi.org/10.1080/14992020600876519',
                ],
                [
                    'id' => 'ref-08',
                    'category' => 'Kriptografi & Privasi',
                    'citation' => 'Basin, D., Sasse, R., & Toro-Pozo, J. (2021). The EMV standard: Break, fix, verify. 2021 IEEE Symposium on Security and Privacy.',
                    'url' => 'https://arxiv.org/abs/2006.08249',
                ],
                [
                    'id' => 'ref-09',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'Infobanknews. (t.t.). Studi MRI: Baru 1 dari 10 ATM bank yang ramah penyandang disabilitas.',
                    'url' => 'https://infobanknews.com/studi-mri-baru-1-dari-10-atm-bank-yang-ramah-penyandang-disabilitas',
                ],
                [
                    'id' => 'ref-10',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'Ardiansyah dkk. (2026). ATM Accessibility and Artificial Intelligence in Indonesian Banks, Journal of Central Banking Law and Institutions 5(3), 497–520.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-11',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'Ingenico. (t.t.). Making touchscreen terminals accessible to people with a visual impairment.',
                    'url' => 'https://ingenico.com/en/newsroom/blogs/making-touchscreen-terminals-accessible-people-visual-impairment',
                ],
                [
                    'id' => 'ref-12',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'JOM Fakultas Hukum Universitas Riau. (2019). Perlindungan konsumen terhadap penyandang tuna netra sebagai pengguna jasa perbankan di Kota Pekanbaru (Studi di Bank Rakyat Indonesia Unit Bukit Barisan). JOM Fakultas Hukum, 6(2).',
                    'url' => 'https://jom.unri.ac.id/index.php/JOMFHUKUM/article/download/26123/25294',
                ],
                [
                    'id' => 'ref-13',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'Kamarushi dkk. (2022). OneButtonPIN, PACM HCI. Metode PIN satu tombol, diuji pada 9 peserta tunanetra atau low vision dan 10 pengintip simulasi.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-14',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'Balayogi & Kuppusamy (2023). ARJUNA, Internet Technology Letters 6(6). Model input PIN terinspirasi braille.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-15',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'Broken Access (WWW 2025). Mengkaji kerentanan autentikasi berbantuan pembaca layar.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-16',
                    'category' => 'Audio & Gestur',
                    'citation' => 'Bone Conduction Auditory Navigation Device for Blind People (2021), Applied Sciences 11(8). Mendukung audio arah lewat konduksi tulang, tetapi untuk navigasi, bukan pembayaran.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-17',
                    'category' => 'Audio & Gestur',
                    'citation' => 'Khanna dkk. (2024). Hand Gesture Recognition for Blind Users, CHI 2024. Gestur pengguna tunanetra berbeda cukup besar dari pengguna awas (studi memakai jam tangan pintar).',
                    'url' => '',
                ],
                [
                    'id' => 'ref-18',
                    'category' => 'Kriptografi & Privasi',
                    'citation' => 'Coppola dkk. (2024). PURE, USENIX Security. Proteksi serangan relai berbasis UWB untuk pembayaran nirsentuh.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-19',
                    'category' => 'Kriptografi & Privasi',
                    'citation' => 'Dual-Offline Payment for Payment Capacity Privacy (2026), Electronics 15(2). Zero-knowledge dipakai untuk menyembunyikan saldo saat otorisasi.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-20',
                    'category' => 'Audio & Gestur',
                    'citation' => 'Shokz. (t.t.). When can others actually hear your bone conduction headphones?',
                    'url' => 'https://shokz.com/blogs/news/sound-leakage-of-bone-conduction-headphones',
                ],
                [
                    'id' => 'ref-21',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'UK Finance & Royal National Institute of Blind People. (2022). Touchscreen chip and PIN devices – Guidelines for accessibility (UK Card Payment Terminal Approval Scheme).',
                    'url' => 'https://www.ukfinance.org.uk/system/files/2026-01/Touchscreen%20accessibility.pdf',
                ],
                [
                    'id' => 'ref-22',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'University of Waterloo. (2023). OneButtonPIN increases security for blind and low-vision tech users.',
                    'url' => 'https://uwaterloo.ca/news/media/onebuttonpin-increases-security-blind-and-low-vision-tech',
                ],
                [
                    'id' => 'ref-23',
                    'category' => 'Kriptografi & Privasi',
                    'citation' => 'Offline CBDC dengan secure element (2025, pracetak). Purwarupa pembayaran luring dengan perangkat keras aman dan ZKP.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-24',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'U.S. Patent No. 12,393,936 (2025). Secure wireless audio and speech at a transaction terminal.',
                    'url' => '',
                ],
                [
                    'id' => 'ref-25',
                    'category' => 'Keamanan & Aksesibilitas',
                    'citation' => 'Visa. (t.t.). Helping make payments accessible, one tap at a time.',
                    'url' => 'https://corporate.visa.com/en/sites/visa-perspectives/innovation/tap-to-phone-accessibility.html',
                ],
                [
                    'id' => 'ref-26',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'GBD 2019 Blindness and Vision Impairment Collaborators. (2021). Trends in prevalence of blindness and distance and near vision impairment over 30 years: An analysis for the Global Burden of Disease Study. The Lancet Global Health, 9(2), e130–e143.',
                    'url' => 'https://doi.org/10.1016/S2214-109X(20)30425-3',
                ],
                [
                    'id' => 'ref-27',
                    'category' => 'Kebijakan & Konteks Indonesia',
                    'citation' => 'World Health Organization. (2023, 10 Agustus). Blindness and vision impairment.',
                    'url' => 'https://www.who.int/news-room/fact-sheets/detail/blindness-and-visual-impairment',
                ],
            ],
        ];
    }
}
