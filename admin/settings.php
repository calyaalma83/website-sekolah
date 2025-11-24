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
$active_tab = $_GET['tab'] ?? 'general';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['tab'] ?? 'general';
    
    // Dalam implementasi nyata, simpan ke database atau file config
    if ($tab === 'general') {
        $success_message = "Pengaturan umum berhasil disimpan!";
    } elseif ($tab === 'appearance') {
        $success_message = "Pengaturan tampilan berhasil disimpan!";
    } elseif ($tab === 'security') {
        $success_message = "Pengaturan keamanan berhasil diperbarui!";
    } elseif ($tab === 'email') {
        $success_message = "Pengaturan email berhasil disimpan!";
    } elseif ($tab === 'backup') {
        $success_message = "Backup berhasil dibuat!";
    }
    
    $active_tab = $tab;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin Panel</title>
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
        .btn-danger {
            background: #ffebee;
            color: #f44336;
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
        .btn-danger:hover {
            background: #f44336;
            color: white;
        }
        
        /* Settings Layout */
        .settings-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 25px;
        }
        
        /* Tabs Navigation */
        .settings-nav {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        .settings-nav-title {
            font-size: 16px;
            font-weight: 700;
            color: #000;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .settings-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 10px;
            text-decoration: none;
            color: #666;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .settings-nav-item:hover {
            background: #f9fafb;
            color: #000;
        }
        .settings-nav-item.active {
            background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
            color: #FFE100;
        }
        .settings-nav-icon {
            font-size: 20px;
        }
        
        /* Settings Content */
        .settings-content {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .settings-section {
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid #f0f0f0;
        }
        .settings-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .settings-section-title {
            font-size: 20px;
            font-weight: 700;
            color: #000;
            margin-bottom: 10px;
        }
        .settings-section-desc {
            font-size: 14px;
            color: #999;
            margin-bottom: 25px;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 25px;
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
        .form-group input[type="password"],
        .form-group input[type="number"],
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
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #FFE100;
            box-shadow: 0 0 0 4px rgba(255,225,0,0.1);
        }
        .form-help {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        /* Toggle Switch */
        .toggle-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .toggle-group:last-child {
            border-bottom: none;
        }
        .toggle-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #000;
            margin-bottom: 3px;
        }
        .toggle-info p {
            font-size: 12px;
            color: #999;
        }
        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        .toggle-switch input:checked + .toggle-slider {
            background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
        }
        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }
        
        /* Alert */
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
        .alert-warning {
            background: #fff3e0;
            color: #ff9800;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-info {
            background: #e3f2fd;
            color: #2196f3;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Action Buttons */
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #f0f0f0;
        }
        
        /* System Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-card {
            background: #f9fafb;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }
        .info-card-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .info-card-value {
            font-size: 24px;
            font-weight: 700;
            color: #000;
            margin-bottom: 5px;
        }
        .info-card-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        
        /* Hidden class for tabs */
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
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
                    <a href="profile.php" class="menu-item">
                        <span class="menu-icon">⚙️</span>
                        <span class="menu-text">Profil Sekolah</span>
                    </a>
                    <a href="settings.php" class="menu-item active">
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
                    <h1>Pengaturan</h1>
                    <div class="header-breadcrumb">Home / Pengaturan / Sistem</div>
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
                        <h2 style="font-size: 24px; margin-bottom: 5px;">Pengaturan Sistem</h2>
                        <p style="color: #999; font-size: 14px;">Kelola konfigurasi dan pengaturan website</p>
                    </div>
                    <a href="dashboard.php" class="btn-secondary">
                        <span>←</span>
                        Kembali
                    </a>
                </div>

                <div class="settings-container">
                    <!-- Settings Navigation -->
                    <div class="settings-nav">
                        <h3 class="settings-nav-title">Kategori</h3>
                        <a href="?tab=general" class="settings-nav-item <?php echo $active_tab === 'general' ? 'active' : ''; ?>">
                            <span class="settings-nav-icon">⚙️</span>
                            <span>Umum</span>
                        </a>
                        <a href="?tab=appearance" class="settings-nav-item <?php echo $active_tab === 'appearance' ? 'active' : ''; ?>">
                            <span class="settings-nav-icon">🎨</span>
                            <span>Tampilan</span>
                        </a>
                        <a href="?tab=security" class="settings-nav-item <?php echo $active_tab === 'security' ? 'active' : ''; ?>">
                            <span class="settings-nav-icon">🔒</span>
                            <span>Keamanan</span>
                        </a>
                        <a href="?tab=email" class="settings-nav-item <?php echo $active_tab === 'email' ? 'active' : ''; ?>">
                            <span class="settings-nav-icon">📧</span>
                            <span>Email</span>
                        </a>
                        <a href="?tab=backup" class="settings-nav-item <?php echo $active_tab === 'backup' ? 'active' : ''; ?>">
                            <span class="settings-nav-icon">💾</span>
                            <span>Backup & Restore</span>
                        </a>
                        <a href="?tab=system" class="settings-nav-item <?php echo $active_tab === 'system' ? 'active' : ''; ?>">
                            <span class="settings-nav-icon">🖥️</span>
                            <span>Informasi Sistem</span>
                        </a>
                    </div>

                    <!-- Settings Content -->
                    <div class="settings-content">
                        <!-- General Settings Tab -->
                        <div class="tab-content <?php echo $active_tab === 'general' ? 'active' : ''; ?>">
                            <form method="POST">
                                <input type="hidden" name="tab" value="general">
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Pengaturan Umum</h3>
                                    <p class="settings-section-desc">Konfigurasi dasar website sekolah</p>
                                    
                                    <div class="form-group">
                                        <label for="site_title">Judul Website</label>
                                        <input type="text" id="site_title" name="site_title" value="HYBE School - Sekolah Unggulan">
                                        <div class="form-help">Judul ini akan muncul di browser tab dan mesin pencari</div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="site_tagline">Tagline</label>
                                        <input type="text" id="site_tagline" name="site_tagline" value="Membentuk Generasi Cerdas dan Berkarakter">
                                        <div class="form-help">Deskripsi singkat tentang sekolah</div>
                                    </div>
                                    
                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="timezone">Zona Waktu</label>
                                            <select id="timezone" name="timezone">
                                                <option value="Asia/Jakarta" selected>WIB - Jakarta</option>
                                                <option value="Asia/Makassar">WITA - Makassar</option>
                                                <option value="Asia/Jayapura">WIT - Jayapura</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="language">Bahasa</label>
                                            <select id="language" name="language">
                                                <option value="id" selected>Bahasa Indonesia</option>
                                                <option value="en">English</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Fitur Website</h3>
                                    <p class="settings-section-desc">Aktifkan atau nonaktifkan fitur tertentu</p>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Mode Maintenance</h4>
                                            <p>Tampilkan halaman maintenance untuk pengunjung</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="maintenance_mode">
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Registrasi User</h4>
                                            <p>Izinkan pengunjung untuk mendaftar akun</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="allow_registration" checked>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Komentar Berita</h4>
                                            <p>Aktifkan sistem komentar pada berita</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="allow_comments" checked>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn-primary">
                                        <span>💾</span>
                                        Simpan Perubahan
                                    </button>
                                    <button type="reset" class="btn-secondary">Reset</button>
                                </div>
                            </form>
                        </div>

                        <!-- Appearance Tab -->
                        <div class="tab-content <?php echo $active_tab === 'appearance' ? 'active' : ''; ?>">
                            <form method="POST">
                                <input type="hidden" name="tab" value="appearance">
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Tema & Warna</h3>
                                    <p class="settings-section-desc">Sesuaikan tampilan website</p>
                                    
                                    <div class="form-group">
                                        <label for="theme">Tema</label>
                                        <select id="theme" name="theme">
                                            <option value="default" selected>Default (Hitam & Kuning)</option>
                                            <option value="blue">Blue Theme</option>
                                            <option value="green">Green Theme</option>
                                            <option value="red">Red Theme</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="primary_color">Warna Primer</label>
                                            <input type="text" id="primary_color" name="primary_color" value="#FFE100">
                                        </div>
                                        <div class="form-group">
                                            <label for="secondary_color">Warna Sekunder</label>
                                            <input type="text" id="secondary_color" name="secondary_color" value="#000000">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Layout</h3>
                                    <p class="settings-section-desc">Pengaturan tata letak halaman</p>
                                    
                                    <div class="form-group">
                                        <label for="posts_per_page">Berita per Halaman</label>
                                        <input type="number" id="posts_per_page" name="posts_per_page" value="12" min="6" max="24">
                                        <div class="form-help">Jumlah berita yang ditampilkan per halaman</div>
                                    </div>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Sidebar</h4>
                                            <p>Tampilkan sidebar di halaman berita</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="show_sidebar" checked>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn-primary">
                                        <span>💾</span>
                                        Simpan Perubahan
                                    </button>
                                    <button type="reset" class="btn-secondary">Reset</button>
                                </div>
                            </form>
                        </div>

                        <!-- Security Tab -->
                        <div class="tab-content <?php echo $active_tab === 'security' ? 'active' : ''; ?>">
                            <form method="POST">
                                <input type="hidden" name="tab" value="security">
                                
                                <div class="alert-warning">
                                    <span>⚠️</span>
                                    Perubahan pengaturan keamanan dapat mempengaruhi akses ke admin panel
                                </div>
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Password & Akses</h3>
                                    <p class="settings-section-desc">Kelola keamanan akun administrator</p>
                                    
                                    <div class="form-group">
                                        <label for="current_password">Password Saat Ini</label>
                                        <input type="password" id="current_password" name="current_password" placeholder="Masukkan password saat ini">
                                    </div>
                                    
                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="new_password">Password Baru</label>
                                            <input type="password" id="new_password" name="new_password" placeholder="Minimal 8 karakter">
                                        </div>
                                        <div class="form-group">
                                            <label for="confirm_password">Konfirmasi Password</label>
                                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password baru">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Keamanan Lanjutan</h3>
                                    <p class="settings-section-desc">Fitur keamanan tambahan</p>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Two-Factor Authentication</h4>
                                            <p>Aktifkan autentikasi 2 faktor untuk keamanan ekstra</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="enable_2fa">
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Login Attempt Limit</h4>
                                            <p>Batasi percobaan login yang gagal</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="login_limit" checked>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="session_timeout">Session Timeout (menit)</label>
                                        <input type="number" id="session_timeout" name="session_timeout" value="30" min="5" max="120">
                                        <div class="form-help">Waktu sebelum otomatis logout karena tidak aktif</div>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn-primary">
                                        <span>💾</span>
                                        Simpan Perubahan
                                    </button>
                                    <button type="reset" class="btn-secondary">Reset</button>
                                </div>
                            </form>
                        </div>

                        <!-- Email Tab -->
                        <div class="tab-content <?php echo $active_tab === 'email' ? 'active' : ''; ?>">
                            <form method="POST">
                                <input type="hidden" name="tab" value="email">
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Konfigurasi Email</h3>
                                    <p class="settings-section-desc">Pengaturan SMTP untuk pengiriman email</p>
                                    
                                    <div class="form-group">
                                        <label for="smtp_host">SMTP Host</label>
                                        <input type="text" id="smtp_host" name="smtp_host" value="smtp.gmail.com" placeholder="smtp.example.com">
                                    </div>
                                    
                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="smtp_port">SMTP Port</label>
                                            <input type="number" id="smtp_port" name="smtp_port" value="587">
                                        </div>
                                        <div class="form-group">
                                            <label for="smtp_encryption">Enkripsi</label>
                                            <select id="smtp_encryption" name="smtp_encryption">
                                                <option value="tls" selected>TLS</option>
                                                <option value="ssl">SSL</option>
                                                <option value="none">None</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="smtp_username">Username/Email</label>
                                            <input type="email" id="smtp_username" name="smtp_username" value="admin@hybeschool.sch.id">
                                        </div>
                                        <div class="form-group">
                                            <label for="smtp_password">Password</label>
                                            <input type="password" id="smtp_password" name="smtp_password" placeholder="••••••••">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="from_email">Email Pengirim</label>
                                        <input type="email" id="from_email" name="from_email" value="noreply@hybeschool.sch.id">
                                        <div class="form-help">Email yang akan muncul sebagai pengirim</div>
                                    </div>
                                </div>
                                
                                <div class="settings-section">
                                    <h3 class="settings-section-title">Notifikasi Email</h3>
                                    <p class="settings-section-desc">Atur kapan email notifikasi dikirim</p>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Notifikasi PPDB Baru</h4>
                                            <p>Kirim email saat ada pendaftar PPDB baru</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="notify_ppdb" checked>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                    
                                    <div class="toggle-group">
                                        <div class="toggle-info">
                                            <h4>Notifikasi Berita</h4>
                                            <p>Kirim email saat berita baru dipublikasikan</p>
                                        </div>
                                        <label class="toggle-switch">
                                            <input type="checkbox" name="notify_news" checked>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn-primary">
                                        <span>💾</span>
                                        Simpan Perubahan
                                    </button>
                                    <button type="button" class="btn-secondary" onclick="alert('Mengirim email test...')">
                                        <span>📧</span>
                                        Test Email
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Backup Tab -->
                        <div class="tab-content <?php echo $active_tab === 'backup' ? 'active' : ''; ?>">
                            <div class="alert-info">
                                <span>ℹ️</span>
                                Backup otomatis dilakukan setiap hari pukul 02:00 WIB
                            </div>
                            
                            <div class="settings-section">
                                <h3 class="settings-section-title">Backup Database</h3>
                                <p class="settings-section-desc">Download atau restore backup database</p>
                                
                                <div style="background: #f9fafb; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                                    <h4 style="font-size: 14px; margin-bottom: 15px;">Backup Terbaru</h4>
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: white; border-radius: 8px; margin-bottom: 10px;">
                                        <div>
                                            <strong>backup_2025-01-24.sql</strong>
                                            <div style="font-size: 12px; color: #999; margin-top: 3px;">24 Januari 2025, 02:00 WIB • 2.4 MB</div>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <button class="btn-secondary" style="padding: 8px 16px; font-size: 13px;">
                                                ⬇️ Download
                                            </button>
                                            <button class="btn-danger" style="padding: 8px 16px; font-size: 13px;">
                                                ↻ Restore
                                            </button>
                                        </div>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: white; border-radius: 8px;">
                                        <div>
                                            <strong>backup_2025-01-23.sql</strong>
                                            <div style="font-size: 12px; color: #999; margin-top: 3px;">23 Januari 2025, 02:00 WIB • 2.3 MB</div>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <button class="btn-secondary" style="padding: 8px 16px; font-size: 13px;">
                                                ⬇️ Download
                                            </button>
                                            <button class="btn-danger" style="padding: 8px 16px; font-size: 13px;">
                                                ↻ Restore
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <form method="POST" style="border: none; padding: 0;">
                                    <input type="hidden" name="tab" value="backup">
                                    <button type="submit" class="btn-primary">
                                        <span>💾</span>
                                        Buat Backup Baru
                                    </button>
                                </form>
                            </div>
                            
                            <div class="settings-section">
                                <h3 class="settings-section-title">Pengaturan Backup Otomatis</h3>
                                <p class="settings-section-desc">Konfigurasi backup otomatis</p>
                                
                                <div class="toggle-group">
                                    <div class="toggle-info">
                                        <h4>Backup Otomatis</h4>
                                        <p>Aktifkan backup database otomatis harian</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="auto_backup" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                                
                                <div class="form-group">
                                    <label for="backup_time">Waktu Backup</label>
                                    <input type="time" id="backup_time" name="backup_time" value="02:00" style="width: 200px;">
                                </div>
                                
                                <div class="form-group">
                                    <label for="backup_retention">Simpan Backup (hari)</label>
                                    <input type="number" id="backup_retention" name="backup_retention" value="7" min="1" max="30">
                                    <div class="form-help">Backup lama akan dihapus otomatis setelah periode ini</div>
                                </div>
                            </div>
                        </div>

                        <!-- System Info Tab -->
                        <div class="tab-content <?php echo $active_tab === 'system' ? 'active' : ''; ?>">
                            <div class="settings-section">
                                <h3 class="settings-section-title">Informasi Sistem</h3>
                                <p class="settings-section-desc">Detail teknis server dan aplikasi</p>
                                
                                <div class="info-cards">
                                    <div class="info-card">
                                        <div class="info-card-icon">🖥️</div>
                                        <div class="info-card-value">PHP 8.2</div>
                                        <div class="info-card-label">PHP Version</div>
                                    </div>
                                    <div class="info-card">
                                        <div class="info-card-icon">🗄️</div>
                                        <div class="info-card-value">MySQL 8.0</div>
                                        <div class="info-card-label">Database</div>
                                    </div>
                                    <div class="info-card">
                                        <div class="info-card-icon">💾</div>
                                        <div class="info-card-value">128 MB</div>
                                        <div class="info-card-label">Memory Limit</div>
                                    </div>
                                </div>
                                
                                <div style="background: #f9fafb; padding: 20px; border-radius: 12px;">
                                    <table style="width: 100%; font-size: 14px;">
                                        <tr style="border-bottom: 1px solid #e0e0e0;">
                                            <td style="padding: 12px 0; font-weight: 600;">Server Software</td>
                                            <td style="padding: 12px 0; text-align: right; color: #666;">Apache/2.4.52</td>
                                        </tr>
                                        <tr style="border-bottom: 1px solid #e0e0e0;">
                                            <td style="padding: 12px 0; font-weight: 600;">Operating System</td>
                                            <td style="padding: 12px 0; text-align: right; color: #666;">Linux Ubuntu 22.04</td>
                                        </tr>
                                        <tr style="border-bottom: 1px solid #e0e0e0;">
                                            <td style="padding: 12px 0; font-weight: 600;">Max Upload Size</td>
                                            <td style="padding: 12px 0; text-align: right; color: #666;">10 MB</td>
                                        </tr>
                                        <tr style="border-bottom: 1px solid #e0e0e0;">
                                            <td style="padding: 12px 0; font-weight: 600;">Max Execution Time</td>
                                            <td style="padding: 12px 0; text-align: right; color: #666;">60 seconds</td>
                                        </tr>
                                        <tr style="border-bottom: 1px solid #e0e0e0;">
                                            <td style="padding: 12px 0; font-weight: 600;">Disk Space Used</td>
                                            <td style="padding: 12px 0; text-align: right; color: #666;">450 MB / 10 GB</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 12px 0; font-weight: 600;">Website Version</td>
                                            <td style="padding: 12px 0; text-align: right; color: #666;">v1.0.0</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="settings-section">
                                <h3 class="settings-section-title">Maintenance Tools</h3>
                                <p class="settings-section-desc">Tools untuk optimasi dan pemeliharaan sistem</p>
                                
                                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                                    <button class="btn-secondary" style="justify-content: center;">
                                        <span>🗑️</span>
                                        Clear Cache
                                    </button>
                                    <button class="btn-secondary" style="justify-content: center;">
                                        <span>🔧</span>
                                        Optimize Database
                                    </button>
                                    <button class="btn-secondary" style="justify-content: center;">
                                        <span>📊</span>
                                        View Error Logs
                                    </button>
                                    <button class="btn-danger" style="justify-content: center;">
                                        <span>⚠️</span>
                                        Reset to Default
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Tab switching functionality
        const navItems = document.querySelectorAll('.settings-nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                // Update URL without page reload
                const url = new URL(window.location);
                const tab = this.getAttribute('href').split('=')[1];
                url.searchParams.set('tab', tab);
                window.history.pushState({}, '', url);
            });
        });
        
        // Confirm dangerous actions
        document.querySelectorAll('.btn-danger').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin? Tindakan ini tidak dapat dibatalkan.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Password strength indicator (optional)
        const newPassword = document.getElementById('new_password');
        if (newPassword) {
            newPassword.addEventListener('input', function() {
                const strength = this.value.length;
                if (strength < 8) {
                    this.style.borderColor = '#f44336';
                } else if (strength < 12) {
                    this.style.borderColor = '#ff9800';
                } else {
                    this.style.borderColor = '#27ae60';
                }
            });
        }
    </script>
</body>
</html>