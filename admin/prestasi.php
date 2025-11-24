<?php
session_start();
include "../config.php";

// Cek login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Action & id
$action = $_GET['action'] ?? 'list';
$prestasi_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Helper: upload gambar
function uploadGambar($fieldName, $destFolder = "../assets/img/prestasi/") {
    if (empty($_FILES[$fieldName]['name'])) return null;

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Error upload file (code: {$_FILES[$fieldName]['error']})");
    }

    $allowed = ['png','jpg','jpeg','gif', 'webp'];
    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new RuntimeException("Format file tidak didukung. Gunakan: png/jpg/jpeg/gif/webp");
    }

    $newName = time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
    $target = rtrim($destFolder, "/") . "/" . $newName;

    if (!is_dir($destFolder)) {
        if (!mkdir($destFolder, 0777, true)) {
            throw new RuntimeException("Gagal membuat folder upload: $destFolder");
        }
    }

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $target)) {
        throw new RuntimeException("Gagal memindahkan file ke folder tujuan.");
    }

    return $newName;
}

// Handle POST (add / edit)
$success_message = null;
$error_message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $tingkat = trim($_POST['tingkat'] ?? '');
    $peringkat = trim($_POST['peringkat'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');
    $siswa = trim($_POST['siswa'] ?? '');
    $pembimbing = trim($_POST['pembimbing'] ?? '');

    if ($judul === '' || $kategori === '') {
        $error_message = "Judul dan kategori wajib diisi.";
    } else {
        try {
            if ($action === 'add') {
                $gambarNama = uploadGambar('gambar');

                $stmt = $conn->prepare("INSERT INTO prestasi (judul, deskripsi, kategori, tingkat, peringkat, tahun, siswa, pembimbing, gambar, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("sssssssss", $judul, $deskripsi, $kategori, $tingkat, $peringkat, $tahun, $siswa, $pembimbing, $gambarNama);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    header("Location: prestasi.php?msg=added");
                    exit;
                } else {
                    $error_message = "Gagal menyimpan prestasi: " . $conn->error;
                }
            } elseif ($action === 'edit' && $prestasi_id) {
                $q = $conn->prepare("SELECT gambar FROM prestasi WHERE id = ?");
                $q->bind_param("i", $prestasi_id);
                $q->execute();
                $res = $q->get_result();
                $row = $res->fetch_assoc();
                $oldGambar = $row['gambar'] ?? null;
                $q->close();

                $gambarBaru = null;
                if (!empty($_FILES['gambar']['name'])) {
                    $gambarBaru = uploadGambar('gambar');
                }

                $finalGambar = $gambarBaru ?: $oldGambar;

                $stmt = $conn->prepare("UPDATE prestasi SET judul=?, deskripsi=?, kategori=?, tingkat=?, peringkat=?, tahun=?, siswa=?, pembimbing=?, gambar=? WHERE id=?");
                $stmt->bind_param("sssssssssi", $judul, $deskripsi, $kategori, $tingkat, $peringkat, $tahun, $siswa, $pembimbing, $finalGambar, $prestasi_id);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    if ($gambarBaru && $oldGambar) {
                        $oldPath = "../assets/img/prestasi/" . $oldGambar;
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                    header("Location: prestasi.php?msg=updated");
                    exit;
                } else {
                    $error_message = "Gagal update prestasi: " . $conn->error;
                }
            }
        } catch (RuntimeException $e) {
            $error_message = $e->getMessage();
        }
    }
}

// Handle delete
if ($action === 'delete' && $prestasi_id) {
    $q = $conn->prepare("SELECT gambar FROM prestasi WHERE id = ?");
    $q->bind_param("i", $prestasi_id);
    $q->execute();
    $res = $q->get_result();
    $row = $res->fetch_assoc();
    $gambarToRemove = $row['gambar'] ?? null;
    $q->close();

    $del = $conn->prepare("DELETE FROM prestasi WHERE id = ?");
    $del->bind_param("i", $prestasi_id);
    if ($del->execute()) {
        if ($gambarToRemove) {
            $p = "../assets/img/prestasi/" . $gambarToRemove;
            if (file_exists($p)) @unlink($p);
        }
        $del->close();
        header("Location: prestasi.php?msg=deleted");
        exit;
    } else {
        $error_message = "Gagal menghapus prestasi: " . $conn->error;
    }
}

// Ambil data untuk list
$search = $_GET['s'] ?? '';
$filter_kategori = $_GET['kategori'] ?? '';

$where_clauses = [];
$params = [];
$types = '';

if ($search !== '') {
    $where_clauses[] = "(judul LIKE ? OR siswa LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

if ($filter_kategori !== '') {
    $where_clauses[] = "kategori = ?";
    $params[] = $filter_kategori;
    $types .= 's';
}

$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';
$sql = "SELECT * FROM prestasi $where_sql ORDER BY tahun DESC, id DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $prestasi_list = $stmt->get_result();
} else {
    $prestasi_list = $conn->query($sql);
}

// Jika edit -> ambil data current
$current_prestasi = null;
if ($action === 'edit' && $prestasi_id) {
    $stmt = $conn->prepare("SELECT * FROM prestasi WHERE id = ?");
    $stmt->bind_param("i", $prestasi_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current_prestasi = $res->fetch_assoc();
    $stmt->close();
}

// Kategori prestasi
$kategori_list = ['Akademik', 'Olahraga', 'Seni', 'Teknologi', 'Sains', 'Keagamaan', 'Lainnya'];
$tingkat_list = ['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Prestasi - Admin Panel</title>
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
            flex-wrap: wrap;
            gap: 15px;
        }
        .table-filters {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .filter-select {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
            cursor: pointer;
        }
        .filter-select:focus {
            outline: none;
            border-color: #FFE100;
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
        .prestasi-thumb {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }
        .prestasi-title {
            font-weight: 600;
            color: #000;
            margin-bottom: 5px;
        }
        .prestasi-info {
            color: #999;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .kategori-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .kategori-akademik { background: #e3f2fd; color: #2196f3; }
        .kategori-olahraga { background: #e8f5e9; color: #27ae60; }
        .kategori-seni { background: #fce4ec; color: #e91e63; }
        .kategori-teknologi { background: #f3e5f5; color: #9c27b0; }
        .kategori-sains { background: #fff3e0; color: #ff9800; }
        .kategori-keagamaan { background: #e0f2f1; color: #009688; }
        .kategori-lainnya { background: #f5f5f5; color: #757575; }
        .tingkat-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            background: #fff3e0;
            color: #f39c12;
        }
        .peringkat-badge {
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .peringkat-1 { background: linear-gradient(135deg, #FFD700, #FFA500); color: #fff; }
        .peringkat-2 { background: linear-gradient(135deg, #C0C0C0, #A8A8A8); color: #fff; }
        .peringkat-3 { background: linear-gradient(135deg, #CD7F32, #B8860B); color: #fff; }
        .peringkat-harapan { background: #e3f2fd; color: #2196f3; }
        .peringkat-favorit { background: #f3e5f5; color: #9c27b0; }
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
        .form-group input[type="number"],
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
            min-height: 120px;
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
        .alert-error {
            background: #ffebee;
            color: #f44336;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .trophy-icon {
            font-size: 24px;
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
                    <a href="prestasi.php" class="menu-item active">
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
                    <h1>Kelola Prestasi</h1>
                    <div class="header-breadcrumb">
                        Home / 
                        <?php if ($action == 'list'): ?>
                            Prestasi
                        <?php elseif ($action == 'add'): ?>
                            Tambah Prestasi
                        <?php elseif ($action == 'edit'): ?>
                            Edit Prestasi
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
                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert-success">
                        <span>✓</span>
                        <?php 
                            if ($_GET['msg'] == 'added') echo "Prestasi berhasil ditambahkan!";
                            if ($_GET['msg'] == 'updated') echo "Prestasi berhasil diperbarui!";
                            if ($_GET['msg'] == 'deleted') echo "Prestasi berhasil dihapus!";
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert-error">
                        <span>⚠</span>
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($action == 'list'): ?>
                    <!-- List View -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Daftar Prestasi</h2>
                            <p style="color: #999; font-size: 14px;">Kelola semua prestasi dan penghargaan siswa</p>
                        </div>
                        <a href="?action=add" class="btn-primary">
                            <span>+</span>
                            Tambah Prestasi
                        </a>
                    </div>

                    <div class="data-table">
                        <div class="table-header">
                            <h3 style="font-size: 16px;">Total: <?php echo $prestasi_list->num_rows; ?> Prestasi</h3>
                            <div class="table-filters">
                                <select class="filter-select" onchange="window.location.href='?kategori=' + this.value">
                                    <option value="">Semua Kategori</option>
                                    <?php foreach($kategori_list as $kat): ?>
                                        <option value="<?php echo $kat; ?>" <?php echo $filter_kategori == $kat ? 'selected' : ''; ?>>
                                            <?php echo $kat; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="search-box">
                                    <span class="search-icon">🔍</span>
                                    <input type="text" placeholder="Cari prestasi..." 
                                           value="<?php echo htmlspecialchars($search); ?>"
                                           onchange="window.location.href='?s=' + this.value">
                                </div>
                            </div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Judul & Siswa</th>
                                    <th>Kategori</th>
                                    <th>Tingkat</th>
                                    <th>Peringkat</th>
                                    <th>Tahun</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($prestasi_list->num_rows > 0): ?>
                                    <?php foreach ($prestasi_list as $prestasi): ?>
                                        <tr>
                                            <td>
                                                <?php if ($prestasi['gambar']): ?>
                                                    <img src="../assets/img/prestasi/<?php echo $prestasi['gambar']; ?>" 
                                                         alt="<?php echo htmlspecialchars($prestasi['judul']); ?>" 
                                                         class="prestasi-thumb">
                                                <?php else: ?>
                                                    <div style="width: 80px; height: 80px; background: #f5f6fa; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 32px;">🏆</div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="prestasi-title"><?php echo htmlspecialchars($prestasi['judul']); ?></div>
                                                <div class="prestasi-info">
                                                    <span>👤 <?php echo htmlspecialchars($prestasi['siswa']); ?></span>
                                                    <?php if ($prestasi['pembimbing']): ?>
                                                        <span>👨‍🏫 <?php echo htmlspecialchars($prestasi['pembimbing']); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="kategori-badge kategori-<?php echo strtolower($prestasi['kategori']); ?>">
                                                    <?php echo htmlspecialchars($prestasi['kategori']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="tingkat-badge">
                                                    <?php echo htmlspecialchars($prestasi['tingkat']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                    $peringkat = strtolower($prestasi['peringkat']);
                                                    $class = '';
                                                    $icon = '';
                                                    if (strpos($peringkat, '1') !== false || strpos($peringkat, 'juara 1') !== false) {
                                                        $class = 'peringkat-1';
                                                        $icon = '🥇';
                                                    } elseif (strpos($peringkat, '2') !== false || strpos($peringkat, 'juara 2') !== false) {
                                                        $class = 'peringkat-2';
                                                        $icon = '🥈';
                                                    } elseif (strpos($peringkat, '3') !== false || strpos($peringkat, 'juara 3') !== false) {
                                                        $class = 'peringkat-3';
                                                        $icon = '🥉';
                                                    } elseif (strpos($peringkat, 'harapan') !== false) {
                                                        $class = 'peringkat-harapan';
                                                        $icon = '⭐';
                                                    } else {
                                                        $class = 'peringkat-favorit';
                                                        $icon = '🌟';
                                                    }
                                                ?>
                                                <span class="peringkat-badge <?php echo $class; ?>">
                                                    <?php echo $icon . ' ' . htmlspecialchars($prestasi['peringkat']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($prestasi['tahun']); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="?action=edit&id=<?php echo $prestasi['id']; ?>" class="btn-icon btn-edit" title="Edit">✏️</a>
                                                    <button onclick="confirmDelete(<?php echo $prestasi['id']; ?>)" class="btn-icon btn-delete" title="Hapus">🗑️</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 50px; color: #999;">
                                            <div style="font-size: 48px; margin-bottom: 15px;">🏆</div>
                                            <p style="font-size: 16px;">Belum ada data prestasi</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                <?php elseif ($action == 'add' || $action == 'edit'): ?>
                    <!-- Add/Edit Form -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">
                                <?php echo $action == 'add' ? 'Tambah Prestasi Baru' : 'Edit Prestasi'; ?>
                            </h2>
                            <p style="color: #999; font-size: 14px;">
                                <?php echo $action == 'add' ? 'Isi form di bawah untuk menambah prestasi baru' : 'Perbarui informasi prestasi'; ?>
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
                                <label for="judul">Judul Prestasi *</label>
                                <input type="text" id="judul" name="judul" 
                                       value="<?php echo htmlspecialchars($current_prestasi['judul'] ?? ''); ?>" 
                                       placeholder="Contoh: Juara 1 Olimpiade Matematika Tingkat Nasional" required>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Deskripsi Prestasi</label>
                                <textarea id="deskripsi" name="deskripsi" 
                                          placeholder="Tulis deskripsi singkat tentang prestasi ini..."><?php echo htmlspecialchars($current_prestasi['deskripsi'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="kategori">Kategori *</label>
                                    <select id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach($kategori_list as $kat): ?>
                                            <option value="<?php echo $kat; ?>" 
                                                <?php echo ($current_prestasi['kategori'] ?? '') == $kat ? 'selected' : ''; ?>>
                                                <?php echo $kat; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="tingkat">Tingkat *</label>
                                    <select id="tingkat" name="tingkat" required>
                                        <option value="">Pilih Tingkat</option>
                                        <?php foreach($tingkat_list as $tkt): ?>
                                            <option value="<?php echo $tkt; ?>" 
                                                <?php echo ($current_prestasi['tingkat'] ?? '') == $tkt ? 'selected' : ''; ?>>
                                                <?php echo $tkt; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="peringkat">Peringkat *</label>
                                    <input type="text" id="peringkat" name="peringkat" 
                                           value="<?php echo htmlspecialchars($current_prestasi['peringkat'] ?? ''); ?>" 
                                           placeholder="Contoh: Juara 1, Juara 2, Harapan 1, dll" required>
                                </div>

                                <div class="form-group">
                                    <label for="tahun">Tahun *</label>
                                    <input type="number" id="tahun" name="tahun" 
                                           value="<?php echo htmlspecialchars($current_prestasi['tahun'] ?? date('Y')); ?>" 
                                           placeholder="<?php echo date('Y'); ?>" 
                                           min="2000" max="<?php echo date('Y'); ?>" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="siswa">Nama Siswa *</label>
                                    <input type="text" id="siswa" name="siswa" 
                                           value="<?php echo htmlspecialchars($current_prestasi['siswa'] ?? ''); ?>" 
                                           placeholder="Nama siswa yang berprestasi" required>
                                </div>

                                <div class="form-group">
                                    <label for="pembimbing">Nama Pembimbing</label>
                                    <input type="text" id="pembimbing" name="pembimbing" 
                                           value="<?php echo htmlspecialchars($current_prestasi['pembimbing'] ?? ''); ?>" 
                                           placeholder="Nama guru pembimbing (opsional)">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Foto Prestasi</label>
                                <label for="gambar" class="file-upload">
                                    <input type="file" id="gambar" name="gambar" accept="image/*">
                                    <div class="upload-icon">📷</div>
                                    <div style="font-weight: 600; margin-bottom: 5px;">Klik untuk upload foto</div>
                                    <div style="font-size: 12px; color: #999;">PNG, JPG, GIF (Max. 2MB)</div>
                                </label>
                                <?php if (!empty($current_prestasi['gambar'])): ?>
                                    <div style="margin-top: 15px;">
                                        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">Foto saat ini:</p>
                                        <img src="../assets/img/prestasi/<?php echo $current_prestasi['gambar']; ?>" 
                                             style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <span>💾</span>
                                    <?php echo $action == 'add' ? 'Simpan Prestasi' : 'Update Prestasi'; ?>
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
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus prestasi ini?')) {
                window.location.href = '?action=delete&id=' + id;
            }
        }

        // File upload preview
        document.getElementById('gambar')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const uploadLabel = e.target.closest('.file-upload');
                uploadLabel.querySelector('.upload-icon').textContent = '✓';
                uploadLabel.querySelector('div:nth-child(3)').textContent = file.name;
                uploadLabel.style.borderColor = '#27ae60';
                uploadLabel.style.background = 'rgba(39, 174, 96, 0.05)';
            }
        });

        // Real-time search
        const searchInput = document.querySelector('.search-box input');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', function(e) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const searchValue = e.target.value;
                    const currentUrl = new URL(window.location.href);
                    if (searchValue) {
                        currentUrl.searchParams.set('s', searchValue);
                    } else {
                        currentUrl.searchParams.delete('s');
                    }
                    window.location.href = currentUrl.toString();
                }, 500);
            });
        }
    </script>
</body>
</html>