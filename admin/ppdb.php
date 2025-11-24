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
$ppdb_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Handle delete
if ($action === 'delete' && $ppdb_id) {
    // Hapus foto jika ada
    $q = $conn->prepare("SELECT foto, ijazah, kk, akta FROM ppdb WHERE id = ?");
    $q->bind_param("i", $ppdb_id);
    $q->execute();
    $res = $q->get_result();
    $row = $res->fetch_assoc();
    $q->close();

    $del = $conn->prepare("DELETE FROM ppdb WHERE id = ?");
    $del->bind_param("i", $ppdb_id);
    if ($del->execute()) {
        // Hapus file-file
        foreach(['foto', 'ijazah', 'kk', 'akta'] as $field) {
            if (!empty($row[$field])) {
                $path = "../uploads/" . $row[$field];
                if (file_exists($path)) @unlink($path);
            }
        }
        $del->close();
        header("Location: ppdb.php?msg=deleted");
        exit;
    }
}

// Ambil data untuk list dengan filter dan search
$search = $_GET['s'] ?? '';
$filter_jurusan = $_GET['jurusan'] ?? '';

$where_clauses = [];
$params = [];
$types = '';

if ($search !== '') {
    $where_clauses[] = "(nama_lengkap LIKE ? OR nisn LIKE ? OR email LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'sss';
}

if ($filter_jurusan !== '') {
    $where_clauses[] = "jurusan_1 = ?";
    $params[] = $filter_jurusan;
    $types .= 's';
}

$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';
$sql = "SELECT * FROM ppdb $where_sql ORDER BY created_at DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $ppdb_list = $stmt->get_result();
} else {
    $ppdb_list = $conn->query($sql);
}

$stats = [
    'total' => $conn->query("SELECT COUNT(*) as count FROM ppdb")->fetch_assoc()['count']
];

// Jika view detail -> ambil data
$current_ppdb = null;
if ($action === 'view' && $ppdb_id) {
    $stmt = $conn->prepare("SELECT * FROM ppdb WHERE id = ?");
    $stmt->bind_param("i", $ppdb_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current_ppdb = $res->fetch_assoc();
    $stmt->close();
}

$jurusan_list = ['IPA', 'IPS', 'Bahasa'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran PPDB - Admin Panel</title>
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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .stat-icon.blue { background: #e3f2fd; }
        .stat-icon.yellow { background: #fff3e0; }
        .stat-icon.green { background: #e8f5e9; }
        .stat-icon.red { background: #ffebee; }
        .stat-body h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .stat-body p {
            color: #999;
            font-size: 14px;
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
            flex-wrap: wrap;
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
        .student-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .student-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            background: #f5f6fa;
        }
        .student-details h4 {
            font-weight: 600;
            margin-bottom: 3px;
        }
        .student-details p {
            color: #999;
            font-size: 13px;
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

        /* Detail View */
        .detail-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .detail-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 25px;
        }
        .detail-photo {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .detail-identity h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .detail-identity p {
            color: #999;
            font-size: 14px;
        }
        .detail-section {
            margin-bottom: 30px;
        }
        .detail-section h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #000;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: #000;
        }
        .document-preview {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .document-item {
            text-align: center;
        }
        .document-item img {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .document-item a {
            font-size: 13px;
            color: #2196f3;
            text-decoration: none;
        }
        .status-actions {
            display: flex;
            gap: 15px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 10px;
            align-items: center;
        }
        .status-actions select {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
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
                    <a href="ppdb.php" class="menu-item active">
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
                    <h1>Pendaftaran PPDB</h1>
                    <div class="header-breadcrumb">
                        Home / 
                        <?php if ($action == 'list'): ?>
                            PPDB
                        <?php elseif ($action == 'view'): ?>
                            Detail Pendaftar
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
                            if ($_GET['msg'] == 'deleted') echo "Data pendaftaran berhasil dihapus!";
                        ?>
                    </div>
                <?php endif; ?>

                <?php if ($action == 'list'): ?>
                    <!-- Statistics -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="stat-icon blue">📝</div>
                            </div>
                            <div class="stat-body">
                                <h3><?php echo $stats['total']; ?></h3>
                                <p>Total Pendaftar</p>
                            </div>
                        </div>
                    </div>

                    <!-- List View -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Daftar Pendaftar</h2>
                            <p style="color: #999; font-size: 14px;">Kelola semua pendaftaran siswa baru</p>
                        </div>
                        <a href="../ppdb.php" target="_blank" class="btn-secondary">
                            <span>🔗</span>
                            Lihat Form PPDB
                        </a>
                    </div>

                    <div class="data-table">
                        <div class="table-header">
                            <h3 style="font-size: 16px;">Total: <?php echo $ppdb_list->num_rows; ?> Pendaftar</h3>
                            <div class="table-filters">
                                <select class="filter-select" onchange="updateFilter('jurusan', this.value)">
                                    <option value="">Semua Jurusan</option>
                                    <?php foreach($jurusan_list as $jur): ?>
                                        <option value="<?php echo $jur; ?>" <?php echo $filter_jurusan == $jur ? 'selected' : ''; ?>>
                                            <?php echo $jur; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="search-box">
                                    <span class="search-icon">🔍</span>
                                    <input type="text" placeholder="Cari nama / NISN / email..." 
                                           value="<?php echo htmlspecialchars($search); ?>"
                                           id="searchInput">
                                </div>
                            </div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Pendaftar</th>
                                    <th>NISN</th>
                                    <th>Asal Sekolah</th>
                                    <th>Jurusan Pilihan</th>
                                    <th>No. HP</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($ppdb_list->num_rows > 0): ?>
                                    <?php foreach ($ppdb_list as $ppdb): ?>
                                        <tr>
                                            <td>
                                                <div class="student-info">
                                                    <?php if ($ppdb['foto']): ?>
                                                        <img src="../uploads/<?php echo $ppdb['foto']; ?>" 
                                                             alt="<?php echo htmlspecialchars($ppdb['nama_lengkap']); ?>" 
                                                             class="student-avatar">
                                                    <?php else: ?>
                                                        <div class="student-avatar" style="display: flex; align-items: center; justify-content: center; font-size: 20px;">👤</div>
                                                    <?php endif; ?>
                                                    <div class="student-details">
                                                        <h4><?php echo htmlspecialchars($ppdb['nama_lengkap']); ?></h4>
                                                        <p><?php echo htmlspecialchars($ppdb['email']); ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($ppdb['nisn']); ?></td>
                                            <td><?php echo htmlspecialchars($ppdb['asal_sekolah']); ?></td>
                                            <td>
                                                <div style="font-weight: 600;"><?php echo htmlspecialchars($ppdb['jurusan_1']); ?></div>
                                                <?php if ($ppdb['jurusan_2']): ?>
                                                    <div style="font-size: 12px; color: #999;">Alt: <?php echo htmlspecialchars($ppdb['jurusan_2']); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($ppdb['no_hp']); ?></td>
                                            <td><?php echo date('d M Y', strtotime($ppdb['created_at'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="?action=view&id=<?php echo $ppdb['id']; ?>" class="btn-icon btn-view" title="Lihat Detail">👁️</a>
                                                    <button onclick="confirmDelete(<?php echo $ppdb['id']; ?>)" class="btn-icon btn-delete" title="Hapus">🗑️</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 50px; color: #999;">
                                            <div style="font-size: 48px; margin-bottom: 15px;">📝</div>
                                            <p style="font-size: 16px;">Belum ada data pendaftaran</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                <?php elseif ($action == 'view' && $current_ppdb): ?>
                    <!-- Detail View -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Detail Pendaftar</h2>
                            <p style="color: #999; font-size: 14px;">Informasi lengkap calon siswa</p>
                        </div>
                        <a href="?action=list" class="btn-secondary">
                            <span>←</span>
                            Kembali
                        </a>
                    </div>

                    <!-- Student Identity -->
                    <div class="detail-card">
                        <div class="detail-header">
                            <?php if ($current_ppdb['foto']): ?>
                                <img src="../uploads/<?php echo $current_ppdb['foto']; ?>" 
                                     alt="Foto Siswa" class="detail-photo">
                            <?php else: ?>
                                <div class="detail-photo" style="display: flex; align-items: center; justify-content: center; background: #f5f6fa; font-size: 48px;">👤</div>
                            <?php endif; ?>
                            <div class="detail-identity">
                                <h2><?php echo htmlspecialchars($current_ppdb['nama_lengkap']); ?></h2>
                                <p>NISN: <?php echo htmlspecialchars($current_ppdb['nisn']); ?> | NIK: <?php echo htmlspecialchars($current_ppdb['nik']); ?></p>
                            </div>
                        </div>

                        <!-- Data Pribadi -->
                        <div class="detail-section">
                            <h3>📋 Data Pribadi</h3>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <div class="detail-label">Tempat Lahir</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['tempat_lahir']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Tanggal Lahir</div>
                                    <div class="detail-value"><?php echo date('d F Y', strtotime($current_ppdb['tanggal_lahir'])); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Jenis Kelamin</div>
                                    <div class="detail-value"><?php echo $current_ppdb['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Agama</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['agama']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Email</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['email']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">No. HP</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['no_hp']); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="detail-section">
                            <h3>📍 Alamat</h3>
                            <div class="detail-item">
                                <div class="detail-label">Alamat Lengkap</div>
                                <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['alamat']); ?></div>
                            </div>
                        </div>

                        <!-- Data Orang Tua -->
                        <div class="detail-section">
                            <h3>👨‍👩‍👧 Data Orang Tua</h3>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <div class="detail-label">Nama Ayah</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['nama_ayah']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Pekerjaan Ayah</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['pekerjaan_ayah']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Nama Ibu</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['nama_ibu']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Pekerjaan Ibu</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['pekerjaan_ibu']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">No. HP Orang Tua</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['no_hp_ortu']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Penghasilan Orang Tua</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['penghasilan']); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Pendidikan -->
                        <div class="detail-section">
                            <h3>🎓 Data Pendidikan</h3>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <div class="detail-label">Asal Sekolah</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['asal_sekolah']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Jurusan Pilihan 1</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['jurusan_1']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Jurusan Pilihan 2</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['jurusan_2']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Alasan Memilih Sekolah</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($current_ppdb['alasan']); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Dokumen -->
                        <div class="detail-section">
                            <h3>📄 Dokumen Pendukung</h3>
                            <div class="document-preview">
                                <?php if ($current_ppdb['foto']): ?>
                                    <div class="document-item">
                                        <img src="../uploads/<?php echo $current_ppdb['foto']; ?>" alt="Foto">
                                        <div><strong>Foto</strong></div>
                                        <a href="../uploads/<?php echo $current_ppdb['foto']; ?>" target="_blank">Lihat</a>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($current_ppdb['ijazah']): ?>
                                    <div class="document-item">
                                        <img src="../uploads/<?php echo $current_ppdb['ijazah']; ?>" alt="Ijazah">
                                        <div><strong>Ijazah</strong></div>
                                        <a href="../uploads/<?php echo $current_ppdb['ijazah']; ?>" target="_blank">Lihat</a>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($current_ppdb['kk']): ?>
                                    <div class="document-item">
                                        <img src="../uploads/<?php echo $current_ppdb['kk']; ?>" alt="KK">
                                        <div><strong>Kartu Keluarga</strong></div>
                                        <a href="../uploads/<?php echo $current_ppdb['kk']; ?>" target="_blank">Lihat</a>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($current_ppdb['akta']): ?>
                                    <div class="document-item">
                                        <img src="../uploads/<?php echo $current_ppdb['akta']; ?>" alt="Akta">
                                        <div><strong>Akta Kelahiran</strong></div>
                                        <a href="../uploads/<?php echo $current_ppdb['akta']; ?>" target="_blank">Lihat</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                <?php elseif ($action == 'view' && !$current_ppdb): ?>
                    <div style="text-align: center; padding: 100px 20px;">
                        <div style="font-size: 64px; margin-bottom: 20px;">😕</div>
                        <h2 style="margin-bottom: 10px;">Data Tidak Ditemukan</h2>
                        <p style="color: #999; margin-bottom: 30px;">Pendaftar yang Anda cari tidak ditemukan</p>
                        <a href="?action=list" class="btn-secondary">
                            <span>←</span>
                            Kembali ke Daftar
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini?\n\nPeringatan: Semua dokumen terkait juga akan dihapus!')) {
                window.location.href = '?action=delete&id=' + id;
            }
        }

        function updateFilter(type, value) {
            const url = new URL(window.location.href);
            if (value) {
                url.searchParams.set(type, value);
            } else {
                url.searchParams.delete(type);
            }
            url.searchParams.delete('action');
            window.location.href = url.toString();
        }

        // Real-time search
        const searchInput = document.getElementById('searchInput');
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
                    currentUrl.searchParams.delete('action');
                    window.location.href = currentUrl.toString();
                }, 800);
            });
        }

        // Auto-hide success message
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.transition = 'opacity 0.5s ease';
                successAlert.style.opacity = '0';
                setTimeout(() => successAlert.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>