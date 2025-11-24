<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                    <a href="dashboard.php" class="menu-item active">
                        <span class="menu-icon">📊</span>
                        <span class="menu-text">Dashboard</span>
                    </a>
                    <a href="berita.php" class="menu-item">
                        <span class="menu-icon">📰</span>
                        <span class="menu-text">Berita</span>
                        <span class="menu-badge"></span>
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
                        <span class="menu-badge"></span>
                    </a>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Pengaturan</div>
                    <a href="profile.php" class="menu-item">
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
                    <h1>Dashboard</h1>
                    <div class="header-breadcrumb">Home / Dashboard</div>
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
                <!-- Welcome Banner -->
                <div class="welcome-banner" style="background: linear-gradient(135deg, #000 0%, #1a1a1a 100%); padding: 30px; border-radius: 16px; margin-bottom: 30px; color: #fff;">
                    <h2 style="color: #FFE100; margin-bottom: 10px;">Selamat Datang, <?php echo htmlspecialchars($admin_username); ?>! 👋</h2>
                    <p style="color: rgba(255,255,255,0.7);">Kelola konten dan data sekolah dengan mudah melalui admin panel ini.</p>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon blue">📚</div>
                            <span class="stat-change up">+12%</span>
                        </div>
                        <div class="stat-body">
                            <h3>850</h3>
                            <p>Total Siswa</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon green">👨‍🏫</div>
                            <span class="stat-change up">+5%</span>
                        </div>
                        <div class="stat-body">
                            <h3>65</h3>
                            <p>Tenaga Pendidik</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon yellow">📝</div>
                            <span class="stat-change up">+8</span>
                        </div>
                        <div class="stat-body">
                            <h3>12</h3>
                            <p>Pendaftar PPDB Baru</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon purple">🏆</div>
                            <span class="stat-change up">+3</span>
                        </div>
                        <div class="stat-body">
                            <h3>120</h3>
                            <p>Total Prestasi</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity & Quick Actions -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 30px;">
                    <!-- Recent Activity -->
                    <div style="background: #fff; padding: 25px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <h3 style="margin-bottom: 20px; font-size: 18px;">Aktivitas Terbaru</h3>
                        <div style="display: flex; flex-direction: column; gap: 15px;">
                            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f9fafb; border-radius: 10px;">
                                <span style="font-size: 24px;">📰</span>
                                <div>
                                    <h4 style="font-size: 14px; margin-bottom: 3px;">Berita baru ditambahkan</h4>
                                    <p style="font-size: 12px; color: #999;">2 jam yang lalu</p>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f9fafb; border-radius: 10px;">
                                <span style="font-size: 24px;">📝</span>
                                <div>
                                    <h4 style="font-size: 14px; margin-bottom: 3px;">12 pendaftar PPDB baru</h4>
                                    <p style="font-size: 12px; color: #999;">5 jam yang lalu</p>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f9fafb; border-radius: 10px;">
                                <span style="font-size: 24px;">🏆</span>
                                <div>
                                    <h4 style="font-size: 14px; margin-bottom: 3px;">Prestasi baru diupload</h4>
                                    <p style="font-size: 12px; color: #999;">1 hari yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div style="background: #fff; padding: 25px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <h3 style="margin-bottom: 20px; font-size: 18px;">Quick Actions</h3>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <a href="berita.php?action=add" style="padding: 12px; background: linear-gradient(135deg, #000 0%, #1a1a1a 100%); color: #FFE100; text-decoration: none; border-radius: 8px; text-align: center; font-size: 14px; font-weight: 500;">+ Tambah Berita</a>
                            <a href="prestasi.php?action=add" style="padding: 12px; background: #f5f6fa; color: #000; text-decoration: none; border-radius: 8px; text-align: center; font-size: 14px; font-weight: 500;">+ Tambah Prestasi</a>
                            <a href="ppdb.php" style="padding: 12px; background: #f5f6fa; color: #000; text-decoration: none; border-radius: 8px; text-align: center; font-size: 14px; font-weight: 500;">Lihat Pendaftar PPDB</a>
                            <a href="../index.php" target="_blank" style="padding: 12px; background: #f5f6fa; color: #000; text-decoration: none; border-radius: 8px; text-align: center; font-size: 14px; font-weight: 500;">Lihat Website</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>