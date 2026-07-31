<?php
// Data Proyek Portofolio Aulia Putri Elandi
$projects = [
    [
        "title" => "Analisis Pola Kunjungan Pasien BPJS (RSUD Bandung Kiwari)",
        "short_desc" => "Optimasi jadwal dokter menggunakan algoritma Apriori berbasis data kunjungan.",
        "long_desc" => "Menganalisis data kunjungan pasien BPJS periode Januari 2024 - Februari 2026 untuk mengoptimalkan jadwal tenaga medis. Menggunakan metodologi CRISP-DM dengan library Pandas pada Python. Proses analisis melibatkan penerapan Algoritma Apriori guna menemukan pola kunjungan, nilai support, dan confidence. Hasil akhirnya berupa rekomendasi strategis penjadwalan dan penambahan kuota dokter pada waktu-waktu padat pasien.",
        "role" => "Data Analyst",
        "tags" => ["Python", "Pandas", "Apriori Algorithm", "Data Mining", "CRISP-DM"],
        "image" => "assets/bpjs-analysis.jpg", 
        "link" => ""
    ],
    [
        "title" => "Zenify - Aplikasi Kesehatan Mental",
        "short_desc" => "Platform tes kesehatan mental karyawan berbasis DASS-21 dengan hasil pengukuran otomatis.",
        "long_desc" => "Zenify adalah aplikasi web interaktif untuk mengukur tingkat kesehatan mental karyawan menggunakan instrumen DASS-21 (Depression, Anxiety, Stress Scale). Sistem secara otomatis mengkalkulasi jawaban untuk menampilkan skor akhir, penjelasan kondisi, beserta saran tindak lanjut. Dikembangkan menggunakan PHP Native, CSS, dan JavaScript.",
        "role" => "Web Developer",
        "tags" => ["PHP Native", "CSS/JS", "DASS-21", "UI/UX"],
        "image" => "assets/zenify.jpg", 
        "link" => "https://www.figma.com/proto/g1p4U1VwKBjGipzJQdvgZU/zenify?node-id=1-8&p=f&t=zdU3K9GWzHxKo9wz-1&scaling=scale-down&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=1%3A8"
    ],
    [
        "title" => "Sistem Informasi Manajemen Laundry",
        "short_desc" => "Aplikasi operasional laundry dengan fitur manajemen pesanan, pelanggan, dan ekspor laporan PDF.",
        "long_desc" => "Aplikasi berbasis web komprehensif untuk mendigitalisasi operasional bisnis laundry. Menyediakan menu beranda informatif (statistik pelanggan & status pesanan), manajemen layanan (CRUD), pencatatan pesanan berjalan, pengelolaan data pelanggan, hingga pembuatan laporan transaksi yang dapat difilter dan diekspor ke format PDF. Dibangun menggunakan PHP Native, CSS, dan JavaScript.",
        "role" => "Fullstack Developer",
        "tags" => ["PHP Native", "Web App", "CRUD", "PDF Export"],
        "image" => "assets/laundry.jpg", 
        "link" => "https://youtu.be/ZBsxV6ncaDo?si=XN2Me3Y5ZEbUYm8G"
    ],
    [
        "title" => "KASA - Aplikasi Koperasi Aman Sejahtera",
        "short_desc" => "Sistem pencatatan simpan pinjam dan manajemen anggota koperasi menggunakan framework Laravel.",
        "long_desc" => "Sistem informasi koperasi sederhana berbasis web untuk memfasilitasi transaksi keuangan anggota. KASA dilengkapi dengan fitur pengelolaan data nasabah, pencatatan tabungan, simpanan wajib, hingga manajemen pinjaman yang terintegrasi secara rapi. Dikembangkan secara modern menggunakan framework Laravel.",
        "role" => "Web Developer",
        "tags" => ["Laravel", "Sistem Informasi", "PHP", "Finance"],
        "image" => "assets/koperasi.jpg", 
        "link" => "https://youtu.be/bTx9hLLb4cU?si=XE4ewa3AYXXoYPPr"
    ]
];

// Data Pengalaman Kerja (Persis sesuai CV)
$experiences = [
    [
        "company" => "PT Aurora Tekno Global",
        "period" => "April 2026 - Juni 2026",
        "role" => "Praktik Kerja Lapangan - Admin Rekonsiliasi",
        "points" => [
            "Melakukan proses rekonsiliasi data transaksi antara rekening Bank, Laporan Posisi Perusahaan (LPP), dan laporan dari mitra yang diterima melalui email, untuk memastikan kesesuaian data antar sumber.",
            "Menyusun Berita Acara (BA) Settlement sebagai dokumentasi hasil rekonsiliasi, kemudian mengirimkan BA tersebut beserta bukti transfer kepada mitra terkait.",
            "Melakukan input data hasil rekonsiliasi ke dalam jurnal perusahaan."
        ]
    ],
    [
        "company" => "PT Jerbee Indonesia",
        "period" => "Agustus 2024 - September 2024",
        "role" => "Praktik Kerja Lapangan",
        "points" => [
            "Membangun Zenify, aplikasi berbasis web untuk tes kesehatan mental karyawan, sesuai kebutuhan perusahaan.",
            "Menyusun dokumentasi teknis aplikasi, mencakup alur sistem dan fitur yang telah dikembangkan.",
            "Menangani dan membalas pertanyaan customer melalui chat."
        ]
    ],
    [
        "company" => "Institut Digital Ekonomi LPKIA",
        "period" => "Maret 2024 - Mei 2024",
        "role" => "Co-Assistant Dosen - Mata Kuliah Komputer Aplikasi Bisnis",
        "points" => [
            "Memantau kegiatan mahasiswa selama praktikum untuk memastikan pengerjaan sesuai instruksi yang diberikan.",
            "Memberikan penjelasan tambahan kepada mahasiswa yang belum memahami materi yang disampaikan oleh dosen."
        ]
    ],
    [
        "company" => "Smartone",
        "period" => "Desember 2021 - Agustus 2022",
        "role" => "Admin Finance",
        "points" => [
            "Membuat faktur dan surat jalan untuk keperluan transaksi perusahaan.",
            "Menjawab pertanyaan customer seputar pembayaran melalui chat dan telepon.",
            "Memastikan status pelunasan barang yang keluar.",
            "Mengarsipkan surat PO, faktur, dan surat jalan."
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Aulia Putri Elandi</title>
    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigasi Bar -->
    <nav class="navbar">
        <div class="logo">Aulia<span>.</span></div>
        <div class="nav-links">
            <a href="#home">Beranda</a>
            <a href="#about">Tentang</a>
            <a href="#skills">Keahlian</a>
            <a href="#experience">Pengalaman</a>
            <a href="#portfolio">Proyek</a>
            <button id="theme-toggle" class="theme-btn">
                <span id="theme-icon">🌙</span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero fade-in">
        <div class="hero-container">
            <div class="hero-content">
                <p class="greeting">Halo, saya</p>
                <h1>Aulia Putri <span class="highlight">Elandi.</span></h1>
                <p class="subtitle">Mahasiswa Sistem Informasi yang berfokus pada <strong>Web Development</strong>, <strong>Data Analysis</strong>, dan <strong>Rekonsiliasi Keuangan</strong>.</p>
                <div class="hero-buttons">
                    <a href="#portfolio" class="btn-primary">Lihat Karya</a>
                    <a href="#about" class="btn-outline">Tentang Saya</a>
                </div>
            </div>
            
            <div class="hero-image-wrapper">
                <div class="profile-glow"></div>
                <img src="foto.png" alt="Aulia Putri Elandi" class="profile-img" onerror="this.src='https://via.placeholder.com/300x300/8b639b/ffffff?text=Foto+Aulia'">
            </div>
        </div>
    </section>

    <!-- Tentang Saya -->
    <section id="about" class="about fade-in">
        <div class="section-header">
            <h2>Tentang Saya</h2>
            <div class="divider"></div>
        </div>
        <div class="about-card">
            <p>
                Mahasiswa aktif Program Studi <strong>Sistem Informasi</strong> dengan pengalaman praktik kerja di bidang rekonsiliasi keuangan, pengembangan aplikasi berbasis web, serta analisis data menggunakan Python dan <em>machine learning</em>.
            </p>
            <p>
                Memiliki kemampuan analitis, <em>problem solving</em>, dan kolaborasi tim yang baik, dengan minat pada analisis data, <em>machine learning</em>, perancangan strategis sistem informasi, keuangan, administrasi, dan pemrograman.
            </p>
            <div class="edu-badge">
                🎓 <strong>Institut Digital Ekonomi LPKIA</strong> — Program Studi Sistem Informasi | 2022 - Sekarang
            </div>
        </div>
    </section>

    <!-- Keahlian & Sertifikasi -->
    <section id="skills" class="skills fade-in">
        <div class="section-header">
            <h2>Kemampuan & Sertifikasi</h2>
            <div class="divider"></div>
        </div>
        <div class="skills-grid">
            <div class="skill-card">
                <h3>💻 Web Development</h3>
                <p>PHP, Visual Studio Code</p>
            </div>
            <div class="skill-card">
                <h3>📊 Data Analysis</h3>
                <p>R, Python, R Studio, Tableau, Microsoft Power BI</p>
            </div>
            <div class="skill-card">
                <h3>📄 Perangkat Lunak Umum</h3>
                <p>Microsoft Word, Microsoft Excel, Microsoft PowerPoint</p>
            </div>
            <div class="skill-card highlight-card">
                <h3>🏆 Sertifikat</h3>
                <p><strong>MOS Excel 2019</strong></p>
            </div>
        </div>
    </section>

    <!-- Pengalaman Kerja -->
    <section id="experience" class="experience fade-in">
        <div class="section-header">
            <h2>Pengalaman Kerja</h2>
            <div class="divider"></div>
        </div>
        <div class="timeline">
            <?php foreach($experiences as $exp): ?>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-period"><?= $exp['period'] ?></span>
                        <h3><?= $exp['role'] ?></h3>
                        <h4><?= $exp['company'] ?></h4>
                        <ul class="timeline-points">
                            <?php foreach($exp['points'] as $point): ?>
                                <li><?= htmlspecialchars($point) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Organisasi & Pengabdian -->
    <section id="organization" class="organization fade-in">
        <div class="section-header">
            <h2>Pengalaman Organisasi & Pengabdian</h2>
            <div class="divider"></div>
        </div>
        <div class="skills-grid">
            <div class="skill-card">
                <h3>UKM Data Science (LPKIA)</h3>
                <p><strong>Bendahara:</strong> Bertanggung jawab mengelola keuangan kas organisasi.<br>
                <strong>Sekretaris (Workshop):</strong> Menyusun proposal dan laporan pertanggungjawaban kegiatan.</p>
            </div>
            <div class="skill-card">
                <h3>Pengabdian Masyarakat (Kelurahan Cibangkong)</h3>
                <p><strong>Oktober 2024 - Desember 2024:</strong><br>
                • Melakukan penyuluhan langsung mengenai pentingnya pengelolaan sampah rumah tangga ramah lingkungan.<br>
                • Memonitor & mencatat kebiasaan pengelolaan sampah di setiap rumah.<br>
                • Memberikan edukasi berbasis data tentang pemilahan sampah organik & anorganik.<br>
                • Berkolaborasi menentukan langkah edukasi, metode monitoring, dan sistem pencatatan.</p>
            </div>
        </div>
    </section>

    <!-- Portofolio Proyek -->
    <section id="portfolio" class="portfolio fade-in">
        <div class="section-header">
            <h2>Portofolio Karya</h2>
            <div class="divider"></div>
        </div>
        
        <div class="project-grid">
            <?php foreach($projects as $project): ?>
                <div class="project-card">
                    <div class="project-img">
                        <img src="<?= $project['image'] ?>" alt="<?= htmlspecialchars($project['title']) ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="img-placeholder" style="display:none;"></div>
                    </div>
                    <div class="project-info">
                        <h3><?= $project['title'] ?></h3>
                        <p><?= $project['short_desc'] ?></p>
                        
                        <button class="btn-text btn-detail" 
                            data-title="<?= htmlspecialchars($project['title']) ?>"
                            data-desc="<?= htmlspecialchars($project['long_desc']) ?>"
                            data-role="<?= htmlspecialchars($project['role']) ?>"
                            data-tags="<?= htmlspecialchars(implode(', ', $project['tags'])) ?>"
                            data-image="<?= htmlspecialchars($project['image']) ?>"
                            data-link="<?= htmlspecialchars($project['link']) ?>">
                            Lihat Detail
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer>
        <div style="margin-bottom: 1rem;">
            <a href="https://www.linkedin.com/in/aulia-putri-elandi-551a4a415?utm_source=share_via&utm_content=profile&utm_medium=member_android" target="_blank" class="footer-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                Mari Terhubung di LinkedIn
            </a>
        </div>
        <p>&copy; <?= date("Y") ?> Aulia Putri Elandi</p>
    </footer>

    

    <!-- Modal Box Detail Proyek -->
    <div id="project-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-layout">
                <div class="modal-image-area">
                    <img id="modal-img" src="" alt="Detail Proyek" onerror="this.style.display='none';">
                </div>
                <div class="modal-text-area">
                    <h2 id="modal-title">Judul Proyek</h2>
                    <p class="modal-role" id="modal-role">Peran</p>
                    <div class="modal-tags" id="modal-tags"></div>
                    <h3>Detail Pengerjaan</h3>
                    <p id="modal-desc">Deskripsi akan muncul di sini...</p>
                    
                    <div id="modal-link-container" style="margin-top: 1.5rem; display: none;">
                        <a id="modal-link-btn" href="#" target="_blank" class="btn-primary" style="display: inline-block; padding: 0.6rem 1.2rem; font-size: 0.9rem;">Lihat Tautan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>