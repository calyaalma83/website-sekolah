<?php
include 'config.php';

$guruQuery = mysqli_query($conn, "SELECT * FROM guru ORDER BY id ASC");
$tendikQuery = mysqli_query($conn, "SELECT * FROM tenaga_kependidikan ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - HYBE Vocational School</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Header -->
    <header>
        <div class="header-main">
            <div class="logo-section">
                <a href="index.php" style="display: flex; align-items: center; gap: 15px; text-decoration: none; color: #FFE100;">
                    <div class="logo">HYBE</div>
                    <div class="school-name">
                        <h1>HYBE Vocational School</h1>
                        <p>Unggul dalam Prestasi, Berkarakter Mulia</p>
                    </div>
                </a>
            </div>
        
            <nav class="desktop-nav">
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li>
                        <a href="profile.php" class="active">Profil</a>
                        <div class="dropdown">
                            <a href="#sejarah">Sejarah</a>
                            <a href="#visi-misi">Visi & Misi</a>
                            <a href="#jurusan">Jurusan</a>
                            <a href="#guru">Guru</a>
                            <a href="#tenaga-kependidikan">Tenaga Kependidikan</a>
                        </div>
                    </li>
                    <li><a href="index.php#berita">Berita</a></li>
                    <li><a href="index.php#prestasi">Prestasi</a></li>
                    <li><a href="index.php#ekstrakulikuler">Ekstrakulikuler</a></li>
                    <li><a href="pendaftaran.php">PPDB</a></li>
                </ul>
            </nav>
        
            <button class="hamburger" id="hamburgerBtn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenu">
        <button class="close-menu" id="closeMenuBtn">
            <span></span>
            <span></span>
        </button>
        <nav>
            <ul>
                <li><a href="index.php" class="mobile-link">Beranda</a></li>
                <li class="has-dropdown">
                    <a href="profile.php" class="mobile-link dropdown-toggle">Profil ▼</a>
                    <div class="dropdown">
                        <a href="#sejarah" class="mobile-link">Sejarah</a>
                        <a href="#visi-misi" class="mobile-link">Visi & Misi</a>
                        <a href="#jurusan" class="mobile-link">Jurusan</a>
                        <a href="#guru" class="mobile-link">Guru</a>
                        <a href="#tenaga-kependidikan" class="mobile-link">Tenaga Kependidikan</a>
                    </div>
                </li>
                <li><a href="index.php#berita" class="mobile-link">Berita</a></li>
                <li><a href="index.php#prestasi" class="mobile-link">Prestasi</a></li>
                <li><a href="index.php#ekstrakulikuler" class="mobile-link">Ekstrakulikuler</a></li>
                <li><a href="pendaftaran.php" class="mobile-link">PPDB</a></li>
            </ul>
        </nav>
    </div>

    <!-- Profile Hero Section -->
    <section class="profile-hero">
        <div class="profile-hero-content">
            <h1>Profil Sekolah</h1>
            <p>Mengenal lebih dekat HYBE Vocational School</p>
            <div class="profile-nav-links">
                <a href="#sejarah">Sejarah</a>
                <a href="#visi-misi">Visi & Misi</a>
                <a href="#jurusan">Jurusan</a>
                <a href="#guru">Guru</a>
                <a href="#tenaga-kependidikan">Staff</a>
            </div>
        </div>
    </section>

    <!-- Sejarah Section -->
    <section id="sejarah" class="sejarah-section">
        <div class="container">
            <div class="section-title">
                <h2>Sejarah Sekolah</h2>
                <p>Perjalanan panjang menuju keunggulan pendidikan</p>
            </div>
            <div class="sejarah-content">
                <div class="sejarah-img-wrapper">
                    <img src="assets/img/gedunglama.jpeg" class="sejarah-img" alt="Foto Lama Sekolah">
                </div>
                <div class="sejarah-text">
                    <p>
                        HYBE Vocational School berdiri pada tahun <strong>1998</strong> sebagai sekolah kejuruan yang berfokus 
                        pada pengembangan keterampilan teknologi dan industri. Pada awal berdirinya, sekolah ini hanya memiliki 
                        <strong>3 ruang kelas</strong> dan jumlah siswa kurang dari 100 orang.
                    </p>
                    <p>
                        Seiring berkembangnya kebutuhan tenaga kerja terampil, sekolah terus melakukan inovasi kurikulum, 
                        memperluas sarana prasarana, dan bekerja sama dengan berbagai industri untuk meningkatkan kualitas pembelajaran.
                    </p>
                    <p>
                        Hingga saat ini, HYBE Vocational School memiliki lebih dari <strong>850+ siswa</strong>, berbagai program keahlian,
                        serta fasilitas yang lengkap untuk mendukung proses belajar mengajar.
                    </p>
                    <p>
                        Dengan motto <strong>"Membangun Generasi Unggul dan Berkarakter"</strong>, sekolah berkomitmen 
                        untuk terus mencetak lulusan yang kompeten, profesional, dan siap menghadapi dunia kerja.
                    </p>
                    <div class="sejarah-stats">
                        <div class="sejarah-stat-badge">
                            <span class="number">1998</span>
                            <span class="label">Tahun Berdiri</span>
                        </div>
                        <div class="sejarah-stat-badge">
                            <span class="number">27+</span>
                            <span class="label">Tahun Pengalaman</span>
                        </div>
                        <div class="sejarah-stat-badge">
                            <span class="number">10K+</span>
                            <span class="label">Alumni</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section id="visi-misi" class="visimisi-section">
        <div class="container">
            <div class="section-title">
                <h2>Visi & Misi</h2>
                <p>Landasan dan tujuan kami dalam mendidik generasi unggul</p>
            </div>
            <div class="visimisi-grid">
                <div class="visi-box">
                    <div class="visi-icon">🎯</div>
                    <h3 class="sub-title">Visi</h3>
                    <p>
                        Menjadi sekolah kejuruan unggul yang menghasilkan lulusan berkarakter, profesional,
                        dan siap bersaing di dunia industri maupun wirausaha.
                    </p>
                </div>
                <div class="misi-box">
                    <div class="misi-icon">🚀</div>
                    <h3 class="sub-title">Misi</h3>
                    <div class="misi-cards">
                        <div class="misi-card-item">
                            <span class="misi-number">1</span>
                            <p>Menyelenggarakan pembelajaran berbasis teknologi dan kebutuhan industri.</p>
                        </div>
                        <div class="misi-card-item">
                            <span class="misi-number">2</span>
                            <p>Mengembangkan kompetensi siswa melalui praktik kerja industri dan proyek nyata.</p>
                        </div>
                        <div class="misi-card-item">
                            <span class="misi-number">3</span>
                            <p>Meningkatkan karakter disiplin, tanggung jawab, dan etika profesional.</p>
                        </div>
                    </div>
                </div>
                <div class="misi-box">
                    <div class="misi-icon">💡</div>
                    <h3 class="sub-title">Komitmen</h3>
                    <div class="misi-cards">
                        <div class="misi-card-item">
                            <span class="misi-number">4</span>
                            <p>Menyediakan sarana dan prasarana yang mendukung pembelajaran modern.</p>
                        </div>
                        <div class="misi-card-item">
                            <span class="misi-number">5</span>
                            <p>Menjalin kerja sama dengan dunia usaha dan dunia industri.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jurusan Section -->
    <section id="jurusan" class="jurusan-section">
        <div class="container">
            <div class="section-title">
                <h2>Program Keahlian</h2>
                <p>Pilih jurusan sesuai minat dan bakatmu untuk masa depan cemerlang</p>
            </div>
            <div class="jurusan-grid">
                <div class="jurusan-card">
                    <div class="jurusan-card-header">
                        <div class="jurusan-icon">💻</div>
                        <h3>Rekayasa Perangkat Lunak (RPL)</h3>
                    </div>
                    <div class="jurusan-card-body">
                        <p>Mempelajari pembuatan software, pemrograman, database, UI/UX, serta teknologi web & mobile untuk menjadi developer profesional.</p>
                        <div class="jurusan-tags">
                            <span class="jurusan-tag">Web Development</span>
                            <span class="jurusan-tag">Mobile Apps</span>
                            <span class="jurusan-tag">Database</span>
                            <span class="jurusan-tag">UI/UX</span>
                        </div>
                    </div>
                    <div class="jurusan-card-footer">
                        <a href="#" class="jurusan-btn">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="jurusan-card">
                    <div class="jurusan-card-header">
                        <div class="jurusan-icon">🌐</div>
                        <h3>Teknik Komputer dan Jaringan (TKJ)</h3>
                    </div>
                    <div class="jurusan-card-body">
                        <p>Fokus pada jaringan komputer, server, keamanan jaringan, dan sistem operasi untuk menjadi network engineer handal.</p>
                        <div class="jurusan-tags">
                            <span class="jurusan-tag">Networking</span>
                            <span class="jurusan-tag">Server Admin</span>
                            <span class="jurusan-tag">Cyber Security</span>
                            <span class="jurusan-tag">Cloud</span>
                        </div>
                    </div>
                    <div class="jurusan-card-footer">
                        <a href="#" class="jurusan-btn">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="jurusan-card">
                    <div class="jurusan-card-header">
                        <div class="jurusan-icon">🎨</div>
                        <h3>Multimedia</h3>
                    </div>
                    <div class="jurusan-card-body">
                        <p>Mempelajari desain grafis, editing video, animasi, fotografi, dan produksi konten digital untuk industri kreatif.</p>
                        <div class="jurusan-tags">
                            <span class="jurusan-tag">Graphic Design</span>
                            <span class="jurusan-tag">Video Editing</span>
                            <span class="jurusan-tag">Animation</span>
                            <span class="jurusan-tag">Photography</span>
                        </div>
                    </div>
                    <div class="jurusan-card-footer">
                        <a href="#" class="jurusan-btn">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="jurusan-card">
                    <div class="jurusan-card-header">
                        <div class="jurusan-icon">🎵</div>
                        <h3>Seni Musik</h3>
                    </div>
                    <div class="jurusan-card-body">
                        <p>Berfokus pada keterampilan praktis dalam menciptakan, merekam, dan memanipulasi musik menggunakan teknologi seperti Digital Audio Workstation (DAW).</p>
                        <div class="jurusan-tags">
                            <span class="jurusan-tag">Music Production</span>
                            <span class="jurusan-tag">Sound Design</span>
                            <span class="jurusan-tag">DAW</span>
                            <span class="jurusan-tag">Recording</span>
                        </div>
                    </div>
                    <div class="jurusan-card-footer">
                        <a href="#" class="jurusan-btn">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Guru Section -->
    <section id="guru" class="guru-section">
        <div class="container">
            <div class="section-title">
                <h2>Tenaga Pendidik</h2>
                <p>Guru-guru profesional dan berpengalaman siap membimbing kesuksesanmu</p>
            </div>
            <div class="guru-grid">
                <?php while ($g = mysqli_fetch_assoc($guruQuery)) { ?>
                    <div class="guru-card">
                        <div class="guru-img">
                            <img src="assets/img/<?php echo $g['foto']; ?>" alt="<?php echo $g['nama']; ?>">
                        </div>
                        <div class="guru-info">
                            <h3><?php echo $g['nama']; ?></h3>
                            <p class="guru-position"><?php echo $g['jabatan']; ?></p>
                            <p class="guru-subject"><?php echo $g['mapel']; ?></p>

                            <div class="guru-stats">
                                <div class="guru-stat">
                                    <span class="stat-num"><?php echo $g['pengalaman']; ?>+</span>
                                    <span class="stat-label">Tahun</span>
                                </div>
                                <div class="guru-stat">
                                    <span class="stat-num"><?php echo $g['pendidikan']; ?></span>
                                    <span class="stat-label">Pendidikan</span>
                                </div>
                            </div>

                            <div class="guru-social">
                                <a href="mailto:<?php echo $g['email']; ?>">✉</a>
                                <a href="<?php echo $g['linkedin']; ?>" target="_blank">in</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="guru-view-all">
                <a href="#" class="btn">Lihat Semua Guru →</a>
            </div>
        </div>
    </section>

    <!-- Tenaga Kependidikan Section -->
    <section id="tenaga-kependidikan" class="tendik-section">
        <div class="container">
            <div class="section-title">
                <h2>Tenaga Kependidikan</h2>
                <p>Tim profesional yang mendukung kelancaran operasional sekolah</p>
            </div>
            <div class="tendik-summary">
                <div class="tendik-summary-item">
                    <span class="sum-number">25+</span>
                    <span class="sum-label">Total Staff</span>
                </div>
                <div class="tendik-summary-item">
                    <span class="sum-number">8</span>
                    <span class="sum-label">Divisi</span>
                </div>
                <div class="tendik-summary-item">
                    <span class="sum-number">15+</span>
                    <span class="sum-label">Tahun Pengalaman</span>
                </div>
                <div class="tendik-summary-item">
                    <span class="sum-number">100%</span>
                    <span class="sum-label">Bersertifikat</span>
                </div>
            </div>
            <div class="tendik-grid">
                <?php while ($t = mysqli_fetch_assoc($tendikQuery)) { ?>
                    <div class="tendik-card">
                        <div class="tendik-img">
                            <img src="assets/img/<?php echo $t['foto']; ?>" alt="<?php echo $t['nama']; ?>">
                        </div>
                        <div class="tendik-info">
                            <h3><?php echo $t['nama']; ?></h3>
                            <p class="tendik-position"><?php echo $t['jabatan']; ?></p>
                            <span class="tendik-division"><?php echo $t['divisi']; ?></span>

                            <div class="tendik-contact">
                                <?php if ($t['email']) { ?>
                                    <a href="mailto:<?php echo $t['email']; ?>">✉ Email</a>
                                <?php } ?>
                    
                                <?php if ($t['telepon']) { ?>
                                    <a href="tel:<?php echo $t['telepon']; ?>">📞 Telepon</a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="tendik-view-all">
                <a href="#" class="btn">Lihat Semua Staff →</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>HYBE Vocational School</h3>
                <p>Unggul dalam Prestasi, Berkarakter Mulia</p>
                <p>Membentuk generasi yang cerdas, beriman, dan bertakwa.</p>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>📍 Jl. Pendidikan No. 123, Surakarta</p>
                <p>📞 (021) 1234-5678</p>
                <p>✉️ info@hybevocationalschool.sch.id</p>
                <p>🌐 www.hybevocationalschool.sch.id</p>
            </div>
            <div class="footer-section">
                <h3>Jam Operasional</h3>
                <p>Senin - Jumat: 07.00 - 16.00</p>
                <p>Sabtu: 07.00 - 14.00</p>
                <p>Minggu: Tutup</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 HYBE Vocational School. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>