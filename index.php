<?php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HYBE Vocational School</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Header -->
    <header>
        <div class="header-main">
            <div class="logo-section">
                <div class="logo">HYBE</div>
                <div class="school-name">
                    <h1>HYBE Vocational School</h1>
                    <p>Unggul dalam Prestasi, Berkarakter Mulia</p>
                </div>
            </div>
        
            <!-- Desktop Navigation -->
            <nav class="desktop-nav">
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li>
                        <a href="profile.php">Profil</a>
                        <div class="dropdown">
                            <a href="profile.php#sejarah">Sejarah</a>
                            <a href="profile.php#visi-misi">Visi & Misi</a>
                            <a href="profile.php#jurusan">Jurusan</a>
                            <a href="profile.php#guru">Guru</a>
                            <a href="profile.php#tenaga-kependidikan">Tenaga Kependidikan</a>
                        </div>
                    </li>
                    <li><a href="#berita">Berita</a></li>
                    <li><a href="#prestasi">Prestasi</a></li>
                    <li><a href="#ekstrakulikuler">Ekstrakulikuler</a></li>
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
                <li><a href="#beranda" class="mobile-link">Beranda</a></li>
                <li class="has-dropdown">
                    <a href="profile.php" class="mobile-link dropdown-toggle">Profil ▼</a>
                    <div class="dropdown">
                        <a href="profile.php#sejarah" class="mobile-link">Sejarah</a>
                        <a href="profile.php#visi-misi" class="mobile-link">Visi & Misi</a>
                        <a href="profile.php#jurusan" class="mobile-link">Jurusan</a>
                        <a href="profile.php#guru" class="mobile-link">Guru</a>
                        <a href="profile.php#tenaga-kependidikan" class="mobile-link">Tenaga Kependidikan</a>
                    </div>
                </li>
                <li><a href="#berita" class="mobile-link">Berita</a></li>
                <li><a href="#prestasi" class="mobile-link">Prestasi</a></li>
                <li><a href="#ekstrakulikuler" class="mobile-link">Ekstrakulikuler</a></li>
                <li><a href="pendaftaran.php" class="mobile-link">PPDB</a></li>
            </ul>
        </nav>
    </div>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-content">
            <h2>Welcome to<br>HYBE Vocational School</h2>
            <p>Berbudaya, Berkarakter, Berprestasi</p>
            <a href="#sambutan" class="btn">Lihat Selengkapnya →</a>
        </div>
    </section>

    <!-- Sambutan Kepala Sekolah -->
    <section class="sambutan" id="sambutan">
        <div class="container">
            <div class="section-title">
                <h2>Sambutan Kepala Sekolah</h2>
            </div>
            <div class="sambutan-content">
                <div class="sambutan-img">
                    <img src="assets/img/kepsek.jpg" alt="Kepala Sekolah">
                </div>
                <div class="sambutan-text">
                    <h3>Dr. Arifin Wijaya, M.Pd.</h3>
                    <p>Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                    <p>Puji syukur kita panjatkan kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Selamat datang di website HYBE Vocational School. Kami berkomitmen untuk memberikan pendidikan berkualitas yang tidak hanya mengembangkan kemampuan akademis, tetapi juga membentuk karakter yang mulia.</p>
                    <p>Dengan dukungan tenaga pendidik yang profesional, fasilitas yang memadai, dan kurikulum yang terintegrasi, kami siap mencetak generasi muda yang siap menghadapi tantangan masa depan.</p>
                    <p>Mari bersama-sama kita wujudkan cita-cita untuk mencerdaskan kehidupan bangsa.</p>
                    <p><strong>Wassalamu'alaikum Warahmatullahi Wabarakatuh</strong></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="number">850+</div>
                <div class="label">Siswa Aktif</div>
            </div>
            <div class="stat-item">
                <div class="number">65+</div>
                <div class="label">Tenaga Pendidik</div>
            </div>
            <div class="stat-item">
                <div class="number">95%</div>
                <div class="label">Kelulusan UN</div>
            </div>
            <div class="stat-item">
                <div class="number">120+</div>
                <div class="label">Prestasi</div>
            </div>
        </div>
    </section>

    <!-- Berita -->
    <section class="berita-section" id="berita">
        <div class="container">
            <div class="section-title">
                <h2>Berita Terkini</h2>
                <p>Informasi dan kegiatan terbaru dari sekolah</p>
            </div>
            <div class="cards-grid">
                <?php
                include "config.php";

                $q = $conn->query("SELECT * FROM berita WHERE status='published' ORDER BY tanggal DESC");

                if ($q->num_rows > 0) {
                    while ($row = $q->fetch_assoc()) {
                        ?>
                        <div class="card">
                            <div class="card-img">
                                <img src="assets/img/<?= $row['gambar'] ?>">
                            </div> 
                            <div class="card-content">
                                <h3><?php echo $row['judul']; ?></h3>
                                <p><?php echo substr($row['konten'], 0, 120); ?>...</p>
                                <a href="detail-berita.php?id=<?php echo $row['id']; ?>" class="btn-small">Baca Selengkapnya</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p style='text-align:center;'>Belum ada berita.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Prestasi -->
    <section class="prestasi-section" id="prestasi">
        <div class="container">
            <div class="section-title">
                <h2>Prestasi Siswa</h2>
                <p>Pencapaian membanggakan siswa-siswi kami</p>
            </div>
            <div class="cards-grid">
                <?php
                $prestasi = $conn->query("SELECT * FROM prestasi ORDER BY created_at DESC LIMIT 3");

                if ($prestasi->num_rows > 0) {
                    while ($p = $prestasi->fetch_assoc()) {
                ?>
                    <div class="card">
                        <div class="card-img">
                            <img src="assets/img/prestasi/<?= $p['gambar'] ?>">
                        </div>
                        <div class="card-content">
                            <h3><?= $p['judul'] ?></h3>
                            <p><?= $p['kategori'] ?> - Tingkat <?= $p['tingkat'] ?> <?= $p['tahun'] ?></p>
                        </div>
                    </div>
                <?php
                    }
                } else {
                    echo "<p style='text-align:center;'>Belum ada prestasi.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Ekstrakurikuler -->
    <section class="ekskul-section" id="ekstrakulikuler">
        <div class="container">
            <div class="section-title">
                <h2>Ekstrakurikuler</h2>
                <p>Kembangkan bakat dan minatmu</p>
            </div>
            <div class="cards-grid">
                <div class="card">
                    <div class="card-img"><img src="assets/img/sport.jpg"></div>
                    <div class="card-content">
                        <h3>Olahraga</h3>
                        <p>Taekwondo, Basket, Futsal, Voli, Badminton, dan Renang</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-img"><img src="assets/img/dance.jpg"></div>
                    <div class="card-content">
                        <h3>Seni & Budaya</h3>
                        <p>Tari, Musik, Teater, dan Seni Rupa</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-img"><img src="assets/img/akademik.jpg"></div>
                    <div class="card-content">
                        <h3>Akademik</h3>
                        <p>Olimpiade Sains, English Club, Japanesse Club, Korean Club dan Jurnalistik</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-img"><img src="assets/img/teknologi.jpg"></div>
                    <div class="card-content">
                        <h3>Teknologi</h3>
                        <p>Robotik, Programming, dan Multimedia</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-img"><img src="assets/img/osis.jpg"></div>
                    <div class="card-content">
                        <h3>Organisasi</h3>
                        <p>OSIS, MPK, Rohis, Rohkat, Rohkris</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-img"><img src="assets/img/pramuka.jpg"></div>
                    <div class="card-content">
                        <h3>Kepemimpinan</h3>
                        <p>Pramuka, Paskibraka, Pecinta Alam</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PPDB Section -->
    <section class="ppdb" id="ppdb">
        <h2>Penerimaan Peserta Didik Baru (PPDB)</h2>
        <p>Tahun Ajaran 2025/2026</p>
        <p>Bergabunglah bersama kami dan raih masa depan cemerlang!</p>
        <a href="pendaftaran.php" class="btn">Daftar PPDB Online</a>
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