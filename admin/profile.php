<?php
session_start();

// Cek login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Handle form submission
$success_message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Dalam implementasi nyata, simpan ke database atau file config
    $success_message = "Profil sekolah berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
            color: #FFE100;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .btn-secondary {
            background: #f5f6fa;
            color: #000;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-secondary:hover {
            background: #e5e6ea;
        }
        
        .profile-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 25px;
        }
        
        /* Logo Card */
        .logo-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
        }
        .logo-preview {
            width: 200px;
            height: 200px;
            margin: 0 auto 20px;
            border-radius: 16px;
            background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
            color: #FFE100;
            font-weight: 700;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .logo-info {
            text-align: center;
            margin-top: 20px;
        }
        .logo-info h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #000;
        }
        .logo-info p {
            font-size: 13px;
            color: #999;
        }
        
        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #f0f0f0;
        }
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .form-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #000;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-icon {
            font-size: 24px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group input[type="url"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #FFE100;
            box-shadow: 0 0 0 4px rgba(255,225,0,0.1);
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #f0f0f0;
        }
        .alert-success {
            background: #e8f5e9;
            color: #27ae60;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Info Stats */
        .info-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .info-stat-item {
            background: #f9fafb;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .info-stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #000;
            margin-bottom: 5px;
        }
        .info-stat-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Social Media Links */
        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .social-facebook { background: #1877f2; color: white; }
        .social-instagram { background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); color: white; }
        .social-twitter { background: #1da1f2; color: white; }
        .social-youtube { background: #ff0000; color: white; }
        .social-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="sidebar-logo-circle">HYBE</div>
                    <div class="sidebar-logo-text">
                        <h3>HYBE School</h3>
                        <p>Admin Panel</p>
                    </div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <div class="menu-section">
                    <div class="menu-section-title">Main Menu</div>
                    <a href="dashboard.php" class="menu-item">
                        <span class="menu-icon">📊</span>
                        <span class="menu-text">Dashboard</span>
                    </a>
                    <a href="berita.php" class="menu-item">
                        <span class="menu-icon">📰</span>
                        <span class="menu-text">Berita</span>
                    </a>
                    <a href="prestasi.php" class="menu-item">
                        <span class="menu-icon">🏆</span>
                        <span class="menu-text">Prestasi</span>
                    </a>
                    <a href="ekskul.php" class="menu-item">
                        <span class="menu-icon">🎯</span>
                        <span class="menu-text">Ekstrakurikuler</span>
                    </a>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Manajemen</div>
                    <a href="guru.php" class="menu-item">
                        <span class="menu-icon">👨‍🏫</span>
                        <span class="menu-text">Data Guru</span>
                    </a>
                    <a href="tendik.php" class="menu-item">
                        <span class="menu-icon">👥</span>
                        <span class="menu-text">Tenaga Kependidikan</span>
                    </a>
                    <a href="ppdb.php" class="menu-item">
                        <span class="menu-icon">📝</span>
                        <span class="menu-text">Pendaftaran PPDB</span>
                    </a>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Pengaturan</div>
                    <a href="profile.php" class="menu-item active">
                        <span class="menu-icon">⚙️</span>
                        <span class="menu-text">Profil Sekolah</span>
                    </a>
                    <a href="settings.php" class="menu-item">
                        <span class="menu-icon">🔧</span>
                        <span class="menu-text">Pengaturan</span>
                    </a>
                    <a href="logout.php" class="menu-item">
                        <span class="menu-icon">🚪</span>
                        <span class="menu-text">Logout</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <div class="header-title">
                    <h1>Profil Sekolah</h1>
                    <div class="header-breadcrumb">Home / Pengaturan / Profil Sekolah</div>
                </div>
                <div class="header-actions">
                    <div class="header-user">
                        <div class="user-avatar">A</div>
                        <div class="user-info">
                            <h4><?php echo htmlspecialchars($admin_username); ?></h4>
                            <p>Administrator</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="admin-content">
                <?php if ($success_message): ?>
                    <div class="alert-success">
                        <span>✓</span>
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <div class="content-header">
                    <div>
                        <h2 style="font-size: 24px; margin-bottom: 5px;">Kelola Profil Sekolah</h2>
                        <p style="color: #999; font-size: 14px;">Perbarui informasi lengkap tentang sekolah</p>
                    </div>
                    <a href="dashboard.php" class="btn-secondary">
                        <span>←</span>
                        Kembali
                    </a>
                </div>

                <div class="profile-container">
                    <!-- Logo & Quick Info -->
                    <div>
                        <div class="logo-card">
                            <div class="logo-preview">
                                HYBE
                            </div>
                            <div class="logo-info">
                                <h3>HYBE School</h3>
                                <p>Sekolah Menengah Atas</p>
                            </div>
                            <button class="btn-primary" style="margin-top: 20px; width: 100%;">
                                <span>📷</span>
                                Ubah Logo
                            </button>
                        </div>

                        <!-- Stats -->
                        <div style="background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 20px;">
                            <h3 style="font-size: 16px; margin-bottom: 15px;">Statistik Sekolah</h3>
                            <div class="info-stats">
                                <div class="info-stat-item">
                                    <div class="info-stat-value">850</div>
                                    <div class="info-stat-label">Siswa</div>
                                </div>
                                <div class="info-stat-item">
                                    <div class="info-stat-value">65</div>
                                    <div class="info-stat-label">Guru</div>
                                </div>
                                <div class="info-stat-item">
                                    <div class="info-stat-value">30</div>
                                    <div class="info-stat-label">Kelas</div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div style="background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 20px;">
                            <h3 style="font-size: 16px; margin-bottom: 15px;">Media Sosial</h3>
                            <div class="social-links">
                                <a href="#" class="social-link social-facebook" title="Facebook">f</a>
                                <a href="#" class="social-link social-instagram" title="Instagram">📷</a>
                                <a href="#" class="social-link social-twitter" title="Twitter">🐦</a>
                                <a href="#" class="social-link social-youtube" title="YouTube">▶</a>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="form-card">
                        <form method="POST">
                            <!-- Informasi Dasar -->
                            <div class="form-section">
                                <h3 class="form-section-title">
                                    <span class="section-icon">🏫</span>
                                    Informasi Dasar
                                </h3>
                                <div class="form-group">
                                    <label for="nama_sekolah">Nama Sekolah *</label>
                                    <input type="text" id="nama_sekolah" name="nama_sekolah" value="SMA HYBE School" required>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="npsn">NPSN</label>
                                        <input type="text" id="npsn" name="npsn" value="12345678" placeholder="Nomor Pokok Sekolah Nasional">
                                    </div>
                                    <div class="form-group">
                                        <label for="nss">NSS</label>
                                        <input type="text" id="nss" name="nss" value="301234567890" placeholder="Nomor Statistik Sekolah">
                                    </div>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="status">Status Sekolah</label>
                                        <select id="status" name="status">
                                            <option value="negeri">Negeri</option>
                                            <option value="swasta" selected>Swasta</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="akreditasi">Akreditasi</label>
                                        <select id="akreditasi" name="akreditasi">
                                            <option value="A" selected>A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="Belum">Belum Terakreditasi</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat & Kontak -->
                            <div class="form-section">
                                <h3 class="form-section-title">
                                    <span class="section-icon">📍</span>
                                    Alamat & Kontak
                                </h3>
                                <div class="form-group">
                                    <label for="alamat">Alamat Lengkap *</label>
                                    <textarea id="alamat" name="alamat" required>Jl. Pendidikan No. 123, Yogyakarta</textarea>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="kelurahan">Kelurahan/Desa</label>
                                        <input type="text" id="kelurahan" name="kelurahan" value="Caturtunggal">
                                    </div>
                                    <div class="form-group">
                                        <label for="kecamatan">Kecamatan</label>
                                        <input type="text" id="kecamatan" name="kecamatan" value="Depok">
                                    </div>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="kabupaten">Kabupaten/Kota</label>
                                        <input type="text" id="kabupaten" name="kabupaten" value="Sleman">
                                    </div>
                                    <div class="form-group">
                                        <label for="provinsi">Provinsi</label>
                                        <input type="text" id="provinsi" name="provinsi" value="D.I. Yogyakarta">
                                    </div>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="kode_pos">Kode Pos</label>
                                        <input type="text" id="kode_pos" name="kode_pos" value="55281">
                                    </div>
                                    <div class="form-group">
                                        <label for="telepon">Telepon</label>
                                        <input type="tel" id="telepon" name="telepon" value="(0274) 123456">
                                    </div>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" id="email" name="email" value="info@hybeschool.sch.id">
                                    </div>
                                    <div class="form-group">
                                        <label for="website">Website</label>
                                        <input type="url" id="website" name="website" value="https://hybeschool.sch.id">
                                    </div>
                                </div>
                            </div>

                            <!-- Kepala Sekolah -->
                            <div class="form-section">
                                <h3 class="form-section-title">
                                    <span class="section-icon">👨‍💼</span>
                                    Kepala Sekolah
                                </h3>
                                <div class="form-group">
                                    <label for="kepala_sekolah">Nama Kepala Sekolah</label>
                                    <input type="text" id="kepala_sekolah" name="kepala_sekolah" value="Drs. Ahmad Sudrajat, M.Pd">
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="nip_kepsek">NIP</label>
                                        <input type="text" id="nip_kepsek" name="nip_kepsek" value="196501011990031001">
                                    </div>
                                    <div class="form-group">
                                        <label for="periode_kepsek">Periode Menjabat</label>
                                        <input type="text" id="periode_kepsek" name="periode_kepsek" value="2020 - Sekarang">
                                    </div>
                                </div>
                            </div>

                            <!-- Visi & Misi -->
                            <div class="form-section">
                                <h3 class="form-section-title">
                                    <span class="section-icon">🎯</span>
                                    Visi & Misi
                                </h3>
                                <div class="form-group">
                                    <label for="visi">Visi Sekolah</label>
                                    <textarea id="visi" name="visi">Menjadi sekolah unggulan yang berprestasi, berkarakter, dan berwawasan global.</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="misi">Misi Sekolah</label>
                                    <textarea id="misi" name="misi" style="min-height: 150px;">1. Menyelenggarakan pendidikan berkualitas dengan kurikulum yang inovatif
2. Mengembangkan karakter siswa yang religius dan berakhlak mulia
3. Meningkatkan prestasi akademik dan non-akademik
4. Membangun kerjasama dengan berbagai pihak untuk kemajuan sekolah</textarea>
                                </div>
                            </div>

                            <!-- Media Sosial -->
                            <div class="form-section">
                                <h3 class="form-section-title">
                                    <span class="section-icon">📱</span>
                                    Media Sosial
                                </h3>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="facebook">Facebook</label>
                                        <input type="url" id="facebook" name="facebook" value="https://facebook.com/hybeschool" placeholder="https://facebook.com/...">
                                    </div>
                                    <div class="form-group">
                                        <label for="instagram">Instagram</label>
                                        <input type="text" id="instagram" name="instagram" value="@hybeschool" placeholder="@username">
                                    </div>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="twitter">Twitter</label>
                                        <input type="text" id="twitter" name="twitter" value="@hybeschool" placeholder="@username">
                                    </div>
                                    <div class="form-group">
                                        <label for="youtube">YouTube</label>
                                        <input type="url" id="youtube" name="youtube" value="https://youtube.com/@hybeschool" placeholder="https://youtube.com/@...">
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <span>💾</span>
                                    Simpan Perubahan
                                </button>
                                <button type="reset" class="btn-secondary">
                                    <span>↻</span>
                                    Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Form submit confirmation
        document.querySelector('form')?.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin menyimpan perubahan profil sekolah?')) {
                e.preventDefault();
            }
        });

        // Auto-save draft (optional feature)
        const formInputs = document.querySelectorAll('input, textarea, select');
        formInputs.forEach(input => {
            input.addEventListener('change', function() {
                // Simulasi auto-save
                console.log('Auto-saving:', this.name, '=', this.value);
            });
        });
    </script>
</body>
</html>