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
$tendik_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Helper: upload foto
function uploadFoto($fieldName, $destFolder = "../assets/img/") {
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
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $divisi = trim($_POST['divisi'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');

    if ($nama === '' || $jabatan === '') {
        $error_message = "Nama dan jabatan wajib diisi.";
    } else {
        try {
            // Tambah data baru
            if ($action === 'add') {
                $fotoNama = uploadFoto('foto');

                $stmt = $conn->prepare("INSERT INTO tenaga_kependidikan (nama, jabatan, divisi, foto, email, telepon, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("ssssss", $nama, $jabatan, $divisi, $fotoNama, $email, $telepon);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    header("Location: tendik.php?msg=added");
                    exit;
                } else {
                    $error_message = "Gagal menyimpan data: " . $conn->error;
                }
            }

            // Edit data
            elseif ($action === 'edit' && $tendik_id) {
                // Ambil foto lama
                $q = $conn->prepare("SELECT foto FROM tenaga_kependidikan WHERE id = ?");
                $q->bind_param("i", $tendik_id);
                $q->execute();
                $res = $q->get_result();
                $row = $res->fetch_assoc();
                $oldFoto = $row['foto'] ?? null;
                $q->close();

                // Upload foto baru jika ada
                $fotoBaru = null;
                if (!empty($_FILES['foto']['name'])) {
                    $fotoBaru = uploadFoto('foto');
                }

                $finalFoto = $fotoBaru ?: $oldFoto;

                $stmt = $conn->prepare("UPDATE tenaga_kependidikan SET nama=?, jabatan=?, divisi=?, foto=?, email=?, telepon=? WHERE id=?");
                $stmt->bind_param("ssssssi", $nama, $jabatan, $divisi, $finalFoto, $email, $telepon, $tendik_id);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    if ($fotoBaru && $oldFoto) {
                        $oldPath = "../assets/img/" . $oldFoto;
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                    header("Location: tendik.php?msg=updated");
                    exit;
                } else {
                    $error_message = "Gagal update data: " . $conn->error;
                }
            }
        } catch (RuntimeException $e) {
            $error_message = $e->getMessage();
        }
    }
}

// Handle delete
if ($action === 'delete' && $tendik_id) {
    $q = $conn->prepare("SELECT foto FROM tenaga_kependidikan WHERE id = ?");
    $q->bind_param("i", $tendik_id);
    $q->execute();
    $res = $q->get_result();
    $row = $res->fetch_assoc();
    $fotoToRemove = $row['foto'] ?? null;
    $q->close();

    $del = $conn->prepare("DELETE FROM tenaga_kependidikan WHERE id = ?");
    $del->bind_param("i", $tendik_id);
    if ($del->execute()) {
        if ($fotoToRemove) {
            $p = "../assets/img/" . $fotoToRemove;
            if (file_exists($p)) @unlink($p);
        }
        $del->close();
        header("Location: tendik.php?msg=deleted");
        exit;
    } else {
        $error_message = "Gagal menghapus data: " . $conn->error;
    }
}

// Ambil data untuk list
$search = $_GET['s'] ?? '';
if ($search !== '') {
    $like = '%' . $conn->real_escape_string($search) . '%';
    $sql = "SELECT * FROM tenaga_kependidikan WHERE nama LIKE ? OR jabatan LIKE ? OR divisi LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $tendik_list = $stmt->get_result();
} else {
    $tendik_list = $conn->query("SELECT * FROM tenaga_kependidikan ORDER BY id DESC");
}

// Jika edit -> ambil data current
$current_tendik = null;
if ($action === 'edit' && $tendik_id) {
    $stmt = $conn->prepare("SELECT * FROM tenaga_kependidikan WHERE id = ?");
    $stmt->bind_param("i", $tendik_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current_tendik = $res->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenaga Kependidikan - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for tendik page */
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
        .tendik-photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f0f0f0;
        }
        .tendik-name {
            font-weight: 600;
            color: #000;
            margin-bottom: 5px;
        }
        .tendik-jabatan {
            color: #666;
            font-size: 13px;
        }
        .tendik-divisi {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #e3f2fd;
            color: #2196f3;
        }
        .tendik-contact {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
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
        .form-group select:focus {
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
                    <a href="tendik.php" class="menu-item active">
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
                    <h1>Tenaga Kependidikan</h1>
                    <div class="header-breadcrumb">
                        Home / 
                        <?php if ($action == 'list'): ?>
                            Tenaga Kependidikan
                        <?php elseif ($action == 'add'): ?>
                            Tambah Tenaga Kependidikan
                        <?php elseif ($action == 'edit'): ?>
                            Edit Tenaga Kependidikan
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
                            if ($_GET['msg'] == 'added') echo "Data tenaga kependidikan berhasil ditambahkan!";
                            elseif ($_GET['msg'] == 'updated') echo "Data tenaga kependidikan berhasil diperbarui!";
                            elseif ($_GET['msg'] == 'deleted') echo "Data tenaga kependidikan berhasil dihapus!";
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert-error">
                        <span>✗</span>
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($action == 'list'): ?>
                    <!-- List View -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Data Tenaga Kependidikan</h2>
                            <p style="color: #999; font-size: 14px;">Kelola data tenaga kependidikan sekolah</p>
                        </div>
                        <a href="?action=add" class="btn-primary">
                            <span>+</span>
                            Tambah Tenaga Kependidikan
                        </a>
                    </div>

                    <div class="data-table">
                        <div class="table-header">
                            <h3 style="font-size: 16px;">Total: <?php echo $tendik_list->num_rows; ?> Tenaga Kependidikan</h3>
                            <form method="GET" class="search-box">
                                <span class="search-icon">🔍</span>
                                <input type="text" name="s" placeholder="Cari nama, jabatan, divisi..." value="<?php echo htmlspecialchars($search); ?>">
                            </form>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama & Jabatan</th>
                                    <th>Divisi</th>
                                    <th>Kontak</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($tendik_list->num_rows > 0): ?>
                                    <?php foreach ($tendik_list as $tendik): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($tendik['foto'])): ?>
                                                    <img src="../assets/img/<?php echo htmlspecialchars($tendik['foto']); ?>" 
                                                         alt="<?php echo htmlspecialchars($tendik['nama']); ?>" 
                                                         class="tendik-photo">
                                                <?php else: ?>
                                                    <div class="tendik-photo" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 20px;">
                                                        <?php echo strtoupper(substr($tendik['nama'], 0, 1)); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="tendik-name"><?php echo htmlspecialchars($tendik['nama']); ?></div>
                                                <div class="tendik-jabatan"><?php echo htmlspecialchars($tendik['jabatan']); ?></div>
                                            </td>
                                            <td>
                                                <?php if (!empty($tendik['divisi'])): ?>
                                                    <span class="tendik-divisi"><?php echo htmlspecialchars($tendik['divisi']); ?></span>
                                                <?php else: ?>
                                                    <span style="color: #999; font-size: 12px;">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="tendik-contact">
                                                    <?php if (!empty($tendik['email'])): ?>
                                                        📧 <?php echo htmlspecialchars($tendik['email']); ?><br>
                                                    <?php endif; ?>
                                                    <?php if (!empty($tendik['telepon'])): ?>
                                                        📞 <?php echo htmlspecialchars($tendik['telepon']); ?>
                                                    <?php endif; ?>
                                                    <?php if (empty($tendik['email']) && empty($tendik['telepon'])): ?>
                                                        <span style="color: #999;">-</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="?action=edit&id=<?php echo $tendik['id']; ?>" class="btn-icon btn-edit" title="Edit">✏️</a>
                                                    <button onclick="confirmDelete(<?php echo $tendik['id']; ?>)" class="btn-icon btn-delete" title="Hapus">🗑️</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                            Tidak ada data tenaga kependidikan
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
                                <?php echo $action == 'add' ? 'Tambah Tenaga Kependidikan' : 'Edit Tenaga Kependidikan'; ?>
                            </h2>
                            <p style="color: #999; font-size: 14px;">
                                <?php echo $action == 'add' ? 'Isi form di bawah untuk menambah data baru' : 'Perbarui informasi tenaga kependidikan'; ?>
                            </p>
                        </div>
                        <a href="?action=list" class="btn-secondary">
                            <span>←</span>
                            Kembali
                        </a>
                    </div>

                    <div class="form-card">
                        <form method="POST" enctype="multipart/form-data">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap *</label>
                                    <input type="text" id="nama" name="nama" 
                                           value="<?php echo htmlspecialchars($current_tendik['nama'] ?? ''); ?>" 
                                           placeholder="Masukkan nama lengkap" required>
                                </div>

                                <div class="form-group">
                                    <label for="jabatan">Jabatan *</label>
                                    <input type="text" id="jabatan" name="jabatan" 
                                           value="<?php echo htmlspecialchars($current_tendik['jabatan'] ?? ''); ?>" 
                                           placeholder="Contoh: Kepala Tata Usaha" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="divisi">Divisi</label>
                                <input type="text" id="divisi" name="divisi" 
                                       value="<?php echo htmlspecialchars($current_tendik['divisi'] ?? ''); ?>" 
                                       placeholder="Contoh: Administrasi, Keuangan, Perpustakaan">
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($current_tendik['email'] ?? ''); ?>" 
                                           placeholder="email@example.com">
                                </div>

                                <div class="form-group">
                                    <label for="telepon">Nomor Telepon</label>
                                    <input type="tel" id="telepon" name="telepon" 
                                           value="<?php echo htmlspecialchars($current_tendik['telepon'] ?? ''); ?>" 
                                           placeholder="08xxxxxxxxxx">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Foto Profil</label>
                                <label for="foto" class="file-upload">
                                    <input type="file" id="foto" name="foto" accept="image/*">
                                    <div class="upload-icon">📷</div>
                                    <div style="font-weight: 600; margin-bottom: 5px;">Klik untuk upload foto</div>
                                    <div style="font-size: 12px; color: #999;">PNG, JPG, GIF (Max. 2MB)</div>
                                </label>
                                <?php if (!empty($current_tendik['foto'])): ?>
                                    <div style="margin-top: 15px; text-align: center;">
                                        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">Foto saat ini:</p>
                                        <img src="../assets/img/<?php echo htmlspecialchars($current_tendik['foto']); ?>" 
                                             style="max-width: 150px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <button type="submit" class="btn-primary">
                                    <span>💾</span>
                                    <?php echo $action == 'add' ? 'Simpan Data' : 'Update Data'; ?>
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
            if (confirm('Apakah Anda yakin ingin menghapus data tenaga kependidikan ini?')) {
                window.location.href = '?action=delete&id=' + id;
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

        // Search form auto submit (optional)
        const searchInput = document.querySelector('.search-box input[name="s"]');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.form.submit();
                }, 500);
            });
        }
    </script>
</body>
</html>