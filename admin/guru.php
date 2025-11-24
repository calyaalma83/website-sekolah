<?php
session_start();
include "../config.php"; // koneksi database

// Check login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';


// =============================================
// 1. Ambil semua data guru dari database
// =============================================

$guru_list = [];
$result = mysqli_query($conn, "SELECT * FROM guru ORDER BY id DESC");

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $guru_list[] = $row;
    }
}


// =============================================
// 2. Handle action (list, view, edit, delete)
// =============================================
$action = $_GET['action'] ?? 'list';
$guru_id = $_GET['id'] ?? null;

$current_guru = null;

if ($guru_id && in_array($action, ['edit', 'view'])) {

    $stmt = mysqli_prepare($conn, "SELECT * FROM guru WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $guru_id);
    mysqli_stmt_execute($stmt);

    $result2 = mysqli_stmt_get_result($stmt);
    $current_guru = mysqli_fetch_assoc($result2);
}


// =============================================
// 3. Handle form submit (insert/update)
// =============================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama        = $_POST['nama'];
    $jabatan     = $_POST['jabatan'];
    $mapel       = $_POST['mapel'];
    $pengalaman  = $_POST['pengalaman'];
    $pendidikan  = $_POST['pendidikan'];
    $email       = $_POST['email'];
    $linkedin    = $_POST['linkedin'];
    $foto        = $_POST['foto']; // jika upload manual, sesuaikan nanti

    if ($action == 'edit' && $guru_id) {
        // UPDATE
        $query = "UPDATE guru SET 
                    nama=?, jabatan=?, mapel=?, pengalaman=?, pendidikan=?, 
                    foto=?, email=?, linkedin=? 
                  WHERE id=?";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssssi",
            $nama, $jabatan, $mapel, $pengalaman, $pendidikan,
            $foto, $email, $linkedin, $guru_id
        );
        mysqli_stmt_execute($stmt);

        $success_message = "Data guru berhasil diperbarui!";
    } else {
        // INSERT
        $query = "INSERT INTO guru 
            (nama, jabatan, mapel, pengalaman, pendidikan, foto, email, linkedin)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssss",
            $nama, $jabatan, $mapel, $pengalaman, $pendidikan,
            $foto, $email, $linkedin
        );
        mysqli_stmt_execute($stmt);

        $success_message = "Data guru berhasil ditambahkan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Guru - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for guru page */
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
        
        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .filter-tab {
            padding: 10px 20px;
            border-radius: 8px;
            background: #f5f6fa;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .filter-tab:hover {
            background: #e5e6ea;
        }
        .filter-tab.active {
            background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
            color: #FFE100;
        }
        
        .data-table {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-box {
            position: relative;
            width: 300px;
        }
        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }
        .search-box input:focus {
            outline: none;
            border-color: #FFE100;
        }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #999;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f9fafb;
            padding: 15px 25px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 20px 25px;
            border-top: 1px solid #f0f0f0;
            font-size: 14px;
        }
        tr:hover td {
            background: #f9fafb;
        }
        .guru-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .guru-avatar {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #f0f0f0;
        }
        .guru-info h4 {
            font-weight: 600;
            color: #000;
            margin-bottom: 3px;
            font-size: 14px;
        }
        .guru-info p {
            color: #999;
            font-size: 12px;
        }
        .mapel-badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            background: #e3f2fd;
            color: #2196f3;
            display: inline-block;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-active {
            background: #e8f5e9;
            color: #27ae60;
        }
        .status-inactive {
            background: #ffebee;
            color: #e74c3c;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 16px;
            border: none;
            cursor: pointer;
        }
        .btn-view { background: #e3f2fd; color: #2196f3; }
        .btn-edit { background: #fff3e0; color: #ff9800; }
        .btn-delete { background: #ffebee; color: #f44336; }
        .btn-view:hover { background: #2196f3; color: #fff; }
        .btn-edit:hover { background: #ff9800; color: #fff; }
        .btn-delete:hover { background: #f44336; color: #fff; }
        
        /* Form Styles */
        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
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
        .form-group input[type="tel"],
        .form-group select,
        .form-group textarea {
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
        .file-upload {
            border: 2px dashed #e0e0e0;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .file-upload:hover {
            border-color: #FFE100;
            background: rgba(255,225,0,0.05);
        }
        .file-upload input[type="file"] {
            display: none;
        }
        .upload-icon {
            font-size: 48px;
            margin-bottom: 10px;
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
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        /* Detail View */
        .detail-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .detail-header {
            display: flex;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 1px solid #f0f0f0;
            margin-bottom: 25px;
        }
        .detail-avatar {
            width: 120px;
            height: 120px;
            border-radius: 16px;
            object-fit: cover;
            border: 3px solid #f0f0f0;
        }
        .detail-info h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .detail-info p {
            color: #999;
            margin-bottom: 15px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .detail-item {
            padding: 15px;
            background: #f9fafb;
            border-radius: 10px;
        }
        .detail-label {
            font-size: 12px;
            color: #999;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #000;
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
                        <span class="menu-badge">5</span>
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
                    <a href="guru.php" class="menu-item active">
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
                        <span class="menu-badge">12</span>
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
                    <h1>Kelola Data Guru</h1>
                    <div class="header-breadcrumb">
                        Home / 
                        <?php if ($action == 'list'): ?>
                            Data Guru
                        <?php elseif ($action == 'add'): ?>
                            Tambah Guru
                        <?php elseif ($action == 'edit'): ?>
                            Edit Guru
                        <?php elseif ($action == 'view'): ?>
                            Detail Guru
                        <?php endif; ?>
                    </div>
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
                <?php if (isset($success_message)): ?>
                    <div class="alert-success">
                        <span>✓</span>
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($action == 'list'): ?>
                    <!-- List View -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Daftar Guru</h2>
                            <p style="color: #999; font-size: 14px;">Kelola data tenaga pendidik sekolah</p>
                        </div>
                        <a href="?action=add" class="btn-primary">
                            <span>+</span>
                            Tambah Guru
                        </a>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="filter-tabs">
                        <button class="filter-tab active">Semua Guru (<?php echo count($guru_list); ?>)</button>
                        <button class="filter-tab">Kepala Sekolah</button>
                        <button class="filter-tab">Ketua Jurusan</button>
                        <button class="filter-tab">Guru Mata Pelajaran</button>
                    </div>

                    <div class="data-table">
                        <div class="table-header">
                            <h3 style="font-size: 16px;">Total: <?php echo count($guru_list); ?> Guru</h3>
                            <div class="search-box">
                                <span class="search-icon">🔍</span>
                                <input type="text" placeholder="Cari guru..." id="searchInput">
                            </div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Guru</th>
                                    <th>Jabatan</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Pengalaman</th>
                                    <th>Email</th>
                                    <th>LinkedIn</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="guruTableBody">
                                <?php foreach ($guru_list as $guru): ?>
                                    <tr>
                                        <td>
                                            <div class="guru-profile">
                                                <img src="../assets/img/<?php echo $guru['foto']; ?>" 
                                                     alt="<?php echo htmlspecialchars($guru['nama']); ?>" 
                                                     class="guru-avatar"
                                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2250%22 viewBox=%220 0 50 50%22%3E%3Crect fill=%22%23f0f0f0%22 width=%2250%22 height=%2250%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-size=%2220%22 fill=%22%23999%22%3E👤%3C/text%3E%3C/svg%3E'">
                                                <div class="guru-info">
                                                    <h4><?php echo htmlspecialchars($guru['nama']); ?></h4>
                                                    <p><?php echo htmlspecialchars($guru['pendidikan']); ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($guru['jabatan']); ?></td>
                                        <td>
                                            <span class="mapel-badge"><?php echo htmlspecialchars($guru['mapel']); ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($guru['pengalaman']); ?></td>
                                        <td>
                                            <div style="font-size: 13px;">
                                                📧 <?php echo htmlspecialchars($guru['email']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($guru['linkedin'])): ?>
                                                <a href="<?php echo htmlspecialchars($guru['linkedin']); ?>" target="_blank" style="color: #0077b5; text-decoration: none; font-size: 13px;">
                                                    🔗 LinkedIn
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #999; font-size: 13px;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?action=view&id=<?php echo $guru['id']; ?>" class="btn-icon btn-view" title="Lihat">👁️</a>
                                                <a href="?action=edit&id=<?php echo $guru['id']; ?>" class="btn-icon btn-edit" title="Edit">✏️</a>
                                                <button onclick="confirmDelete(<?php echo $guru['id']; ?>, '<?php echo htmlspecialchars($guru['nama']); ?>')" class="btn-icon btn-delete" title="Hapus">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php elseif ($action == 'view' && $current_guru): ?>
                    <!-- Detail View -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Detail Guru</h2>
                            <p style="color: #999; font-size: 14px;">Informasi lengkap data guru</p>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <a href="?action=edit&id=<?php echo $current_guru['id']; ?>" class="btn-primary">
                                <span>✏️</span>
                                Edit Data
                            </a>
                            <a href="?action=list" class="btn-secondary">
                                <span>←</span>
                                Kembali
                            </a>
                        </div>
                    </div>

                    <div class="detail-card">
                        <div class="detail-header">
                            <img src="../assets/img/<?php echo $current_guru['foto']; ?>" 
                                 alt="<?php echo htmlspecialchars($current_guru['nama']); ?>" 
                                 class="detail-avatar"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22 viewBox=%220 0 120 120%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22120%22 height=%22120%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-size=%2248%22 fill=%22%23999%22%3E👤%3C/text%3E%3C/svg%3E'">
                            <div class="detail-info">
                                <h2><?php echo htmlspecialchars($current_guru['nama']); ?></h2>
                                <p><?php echo htmlspecialchars($current_guru['jabatan']); ?></p>
                                <span class="mapel-badge"><?php echo htmlspecialchars($current_guru['mapel']); ?></span>
                            </div>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-item">
                                <div class="detail-label">Pengalaman Mengajar</div>
                                <div class="detail-value"><?php echo htmlspecialchars($current_guru['pengalaman']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Pendidikan Terakhir</div>
                                <div class="detail-value"><?php echo htmlspecialchars($current_guru['pendidikan']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Email</div>
                                <div class="detail-value"><?php echo htmlspecialchars($current_guru['email']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">LinkedIn</div>
                                <div class="detail-value">
                                    <?php if (!empty($current_guru['linkedin'])): ?>
                                        <a href="<?php echo htmlspecialchars($current_guru['linkedin']); ?>" target="_blank" style="color: #0077b5; text-decoration: none;">
                                            🔗 Lihat Profil
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($action == 'add' || $action == 'edit'): ?>
                    <!-- Add/Edit Form -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">
                                <?php echo $action == 'add' ? 'Tambah Guru Baru' : 'Edit Data Guru'; ?>
                            </h2>
                            <p style="color: #999; font-size: 14px;">
                                <?php echo $action == 'add' ? 'Isi form di bawah untuk menambah guru baru' : 'Perbarui informasi data guru'; ?>
                            </p>
                        </div>
                        <a href="?action=list" class="btn-secondary">
                            <span>←</span>
                            Kembali
                        </a>
                    </div>

                    <div class="form-card">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap *</label>
                                <input type="text" id="nama" name="nama" 
                                       value="<?php echo $current_guru['nama'] ?? ''; ?>" 
                                       placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="jabatan">Jabatan *</label>
                                    <select id="jabatan" name="jabatan" required>
                                        <option value="">Pilih Jabatan</option>
                                        <option value="Kepala Sekolah" <?php echo ($current_guru['jabatan'] ?? '') == 'Kepala Sekolah' ? 'selected' : ''; ?>>Kepala Sekolah</option>
                                        <option value="Wakil Kepala Sekolah" <?php echo ($current_guru['jabatan'] ?? '') == 'Wakil Kepala Sekolah' ? 'selected' : ''; ?>>Wakil Kepala Sekolah</option>
                                        <option value="Ketua Jurusan RPL" <?php echo ($current_guru['jabatan'] ?? '') == 'Ketua Jurusan RPL' ? 'selected' : ''; ?>>Ketua Jurusan RPL</option>
                                        <option value="Ketua Jurusan TKJ" <?php echo ($current_guru['jabatan'] ?? '') == 'Ketua Jurusan TKJ' ? 'selected' : ''; ?>>Ketua Jurusan TKJ</option>
                                        <option value="Ketua Jurusan MM" <?php echo ($current_guru['jabatan'] ?? '') == 'Ketua Jurusan MM' ? 'selected' : ''; ?>>Ketua Jurusan MM</option>
                                        <option value="Guru Mata Pelajaran" <?php echo ($current_guru['jabatan'] ?? 'Guru Mata Pelajaran') == 'Guru Mata Pelajaran' ? 'selected' : ''; ?>>Guru Mata Pelajaran</option>
                                        <option value="Wali Kelas" <?php echo ($current_guru['jabatan'] ?? '') == 'Wali Kelas' ? 'selected' : ''; ?>>Wali Kelas</option>
                                        <option value="Pembina Ekstrakurikuler" <?php echo ($current_guru['jabatan'] ?? '') == 'Pembina Ekstrakurikuler' ? 'selected' : ''; ?>>Pembina Ekstrakurikuler</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="mapel">Mata Pelajaran *</label>
                                    <select id="mapel" name="mapel" required>
                                        <option value="">Pilih Mata Pelajaran</option>
                                        <option value="Matematika" <?php echo ($current_guru['mapel'] ?? '') == 'Matematika' ? 'selected' : ''; ?>>Matematika</option>
                                        <option value="Bahasa Indonesia" <?php echo ($current_guru['mapel'] ?? '') == 'Bahasa Indonesia' ? 'selected' : ''; ?>>Bahasa Indonesia</option>
                                        <option value="Bahasa Inggris" <?php echo ($current_guru['mapel'] ?? '') == 'Bahasa Inggris' ? 'selected' : ''; ?>>Bahasa Inggris</option>
                                        <option value="Pemrograman Web" <?php echo ($current_guru['mapel'] ?? '') == 'Pemrograman Web' ? 'selected' : ''; ?>>Pemrograman Web</option>
                                        <option value="Basis Data" <?php echo ($current_guru['mapel'] ?? '') == 'Basis Data' ? 'selected' : ''; ?>>Basis Data</option>
                                        <option value="Jaringan Komputer" <?php echo ($current_guru['mapel'] ?? '') == 'Jaringan Komputer' ? 'selected' : ''; ?>>Jaringan Komputer</option>
                                        <option value="Desain Grafis" <?php echo ($current_guru['mapel'] ?? '') == 'Desain Grafis' ? 'selected' : ''; ?>>Desain Grafis</option>
                                        <option value="Multimedia" <?php echo ($current_guru['mapel'] ?? '') == 'Multimedia' ? 'selected' : ''; ?>>Multimedia</option>
                                        <option value="Fisika" <?php echo ($current_guru['mapel'] ?? '') == 'Fisika' ? 'selected' : ''; ?>>Fisika</option>
                                        <option value="Kimia" <?php echo ($current_guru['mapel'] ?? '') == 'Kimia' ? 'selected' : ''; ?>>Kimia</option>
                                        <option value="PKN" <?php echo ($current_guru['mapel'] ?? '') == 'PKN' ? 'selected' : ''; ?>>PKN</option>
                                        <option value="Sejarah" <?php echo ($current_guru['mapel'] ?? '') == 'Sejarah' ? 'selected' : ''; ?>>Sejarah</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="pengalaman">Pengalaman Mengajar *</label>
                                    <input type="text" id="pengalaman" name="pengalaman" 
                                           value="<?php echo $current_guru['pengalaman'] ?? ''; ?>" 
                                           placeholder="Contoh: 10 tahun" required>
                                </div>

                                <div class="form-group">
                                    <label for="pendidikan">Pendidikan Terakhir *</label>
                                    <input type="text" id="pendidikan" name="pendidikan" 
                                           value="<?php echo $current_guru['pendidikan'] ?? ''; ?>" 
                                           placeholder="Contoh: S1 Pendidikan Matematika" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" 
                                       value="<?php echo $current_guru['email'] ?? ''; ?>" 
                                       placeholder="email@hybeschool.sch.id" required>
                            </div>

                            <div class="form-group">
                                <label for="linkedin">LinkedIn (Opsional)</label>
                                <input type="text" id="linkedin" name="linkedin" 
                                       value="<?php echo $current_guru['linkedin'] ?? ''; ?>" 
                                       placeholder="https://linkedin.com/in/username">
                            </div>

                            <div class="form-group">
                                <label>Foto Profil</label>
                                <label for="foto" class="file-upload">
                                    <input type="file" id="foto" name="foto" accept="image/*">
                                    <div class="upload-icon">📷</div>
                                    <div style="font-weight: 600; margin-bottom: 5px;">Klik untuk upload foto</div>
                                    <div style="font-size: 12px; color: #999;">PNG, JPG (Max. 2MB)</div>
                                </label>
                                <?php if (!empty($current_guru['foto'])): ?>
                                    <div style="margin-top: 15px;">
                                        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">Foto saat ini:</p>
                                        <img src="../assets/img/<?php echo $current_guru['foto']; ?>" 
                                             style="max-width: 150px; border-radius: 12px; border: 2px solid #f0f0f0;"
                                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22150%22 height=%22150%22 viewBox=%220 0 150 150%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22150%22 height=%22150%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-size=%2260%22 fill=%22%23999%22%3E👤%3C/text%3E%3C/svg%3E'">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <span>💾</span>
                                    <?php echo $action == 'add' ? 'Simpan Data Guru' : 'Update Data Guru'; ?>
                                </button>
                                <a href="?action=list" class="btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>

                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function confirmDelete(id, nama) {
            if (confirm('Apakah Anda yakin ingin menghapus data guru "' + nama + '"?')) {
                alert('Data guru ' + nama + ' akan dihapus');
                // window.location.href = '?action=delete&id=' + id;
            }
        }

        // File upload preview
        document.getElementById('foto')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const uploadLabel = e.target.closest('.file-upload');
                uploadLabel.querySelector('.upload-icon').textContent = '✓';
                uploadLabel.querySelector('div:nth-child(3)').textContent = file.name;
                uploadLabel.style.borderColor = '#27ae60';
                uploadLabel.style.background = 'rgba(39, 174, 96, 0.05)';
            }
        });

        // Search functionality
        document.getElementById('searchInput')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#guruTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Filter tabs functionality
        document.querySelectorAll('.filter-tab').forEach((tab, index) => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Filter rows
                const rows = document.querySelectorAll('#guruTableBody tr');
                rows.forEach(row => {
                    const jabatan = row.cells[1].textContent.trim();
                    if (index === 0) {
                        // Show all
                        row.style.display = '';
                    } else if (index === 1) {
                        // Show Kepala Sekolah only
                        row.style.display = jabatan.includes('Kepala Sekolah') ? '' : 'none';
                    } else if (index === 2) {
                        // Show Ketua Jurusan only
                        row.style.display = jabatan.includes('Ketua Jurusan') ? '' : 'none';
                    } else if (index === 3) {
                        // Show Guru Mata Pelajaran only
                        row.style.display = jabatan === 'Guru Mata Pelajaran' ? '' : 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>