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
$ekskul_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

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
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '') {
        $error_message = "Nama ekstrakurikuler wajib diisi.";
    } else {
        try {
            // Tambah data baru
            if ($action === 'add') {
                $fotoNama = uploadFoto('foto');

                $stmt = $conn->prepare("INSERT INTO ekstrakurikuler (nama, foto, deskripsi, created_at) VALUES (?, ?, ?, NOW())");
                $stmt->bind_param("sss", $nama, $fotoNama, $deskripsi);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    header("Location: ekskul.php?msg=added");
                    exit;
                } else {
                    $error_message = "Gagal menyimpan data: " . $conn->error;
                }
            }

            // Edit data
            elseif ($action === 'edit' && $ekskul_id) {
                // Ambil foto lama
                $q = $conn->prepare("SELECT foto FROM ekstrakurikuler WHERE id = ?");
                $q->bind_param("i", $ekskul_id);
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

                $stmt = $conn->prepare("UPDATE ekstrakurikuler SET nama=?, foto=?, deskripsi=? WHERE id=?");
                $stmt->bind_param("sssi", $nama, $finalFoto, $deskripsi, $ekskul_id);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    if ($fotoBaru && $oldFoto) {
                        $oldPath = "../assets/img/" . $oldFoto;
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                    header("Location: ekskul.php?msg=updated");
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
if ($action === 'delete' && $ekskul_id) {
    $q = $conn->prepare("SELECT foto FROM ekstrakurikuler WHERE id = ?");
    $q->bind_param("i", $ekskul_id);
    $q->execute();
    $res = $q->get_result();
    $row = $res->fetch_assoc();
    $fotoToRemove = $row['foto'] ?? null;
    $q->close();

    $del = $conn->prepare("DELETE FROM ekstrakurikuler WHERE id = ?");
    $del->bind_param("i", $ekskul_id);
    if ($del->execute()) {
        if ($fotoToRemove) {
            $p = "../assets/img/" . $fotoToRemove;
            if (file_exists($p)) @unlink($p);
        }
        $del->close();
        header("Location: ekskul.php?msg=deleted");
        exit;
    } else {
        $error_message = "Gagal menghapus data: " . $conn->error;
    }
}

// Ambil data untuk list
$search = $_GET['s'] ?? '';
if ($search !== '') {
    $like = '%' . $conn->real_escape_string($search) . '%';
    $sql = "SELECT * FROM ekstrakurikuler WHERE nama LIKE ? OR deskripsi LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $ekskul_list = $stmt->get_result();
} else {
    $ekskul_list = $conn->query("SELECT * FROM ekstrakurikuler ORDER BY id DESC");
}

// Jika edit -> ambil data current
$current_ekskul = null;
if ($action === 'edit' && $ekskul_id) {
    $stmt = $conn->prepare("SELECT * FROM ekstrakurikuler WHERE id = ?");
    $stmt->bind_param("i", $ekskul_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current_ekskul = $res->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekstrakurikuler - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for ekskul page */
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
        
        /* Grid Cards Layout */
        .ekskul-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        .ekskul-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .ekskul-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .ekskul-card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .ekskul-card-body {
            padding: 20px;
        }
        .ekskul-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #000;
            margin-bottom: 10px;
        }
        .ekskul-card-description {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .ekskul-card-actions {
            display: flex;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        
        .search-header {
            background: #fff;
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .search-box {
            position: relative;
            width: 350px;
        }
        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
        }
        .search-box input:focus {
            outline: none;
            border-color: #FFE100;
        }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #999;
        }
        
        .btn-icon {
            padding: 8px 16px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            flex: 1;
            justify-content: center;
        }
        .btn-edit { 
            background: #fff3e0; 
            color: #ff9800; 
        }
        .btn-delete { 
            background: #ffebee; 
            color: #f44336; 
        }
        .btn-edit:hover { 
            background: #ff9800; 
            color: #fff; 
        }
        .btn-delete:hover { 
            background: #f44336; 
            color: #fff; 
        }
        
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
            min-height: 150px;
            resize: vertical;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #FFE100;
            box-shadow: 0 0 0 4px rgba(255,225,0,0.1);
        }
        .file-upload {
            border: 2px dashed #e0e0e0;
            border-radius: 10px;
            padding: 40px;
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
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .empty-state h3 {
            font-size: 20px;
            color: #333;
            margin-bottom: 10px;
        }
        .empty-state p {
            color: #999;
            font-size: 14px;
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
                    <a href="ekskul.php" class="menu-item active">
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
                    <h1>Ekstrakurikuler</h1>
                    <div class="header-breadcrumb">
                        Home / 
                        <?php if ($action == 'list'): ?>
                            Ekstrakurikuler
                        <?php elseif ($action == 'add'): ?>
                            Tambah Ekstrakurikuler
                        <?php elseif ($action == 'edit'): ?>
                            Edit Ekstrakurikuler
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
                            if ($_GET['msg'] == 'added') echo "Ekstrakurikuler berhasil ditambahkan!";
                            elseif ($_GET['msg'] == 'updated') echo "Ekstrakurikuler berhasil diperbarui!";
                            elseif ($_GET['msg'] == 'deleted') echo "Ekstrakurikuler berhasil dihapus!";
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
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Daftar Ekstrakurikuler</h2>
                            <p style="color: #999; font-size: 14px;">Kelola kegiatan ekstrakurikuler sekolah</p>
                        </div>
                        <a href="?action=add" class="btn-primary">
                            <span>+</span>
                            Tambah Ekstrakurikuler
                        </a>
                    </div>

                    <div class="search-header">
                        <h3 style="font-size: 16px;">Total: <?php echo $ekskul_list->num_rows; ?> Ekstrakurikuler</h3>
                        <form method="GET" class="search-box">
                            <span class="search-icon">🔍</span>
                            <input type="text" name="s" placeholder="Cari ekstrakurikuler..." value="<?php echo htmlspecialchars($search); ?>">
                        </form>
                    </div>

                    <?php if ($ekskul_list->num_rows > 0): ?>
                        <div class="ekskul-grid">
                            <?php foreach ($ekskul_list as $ekskul): ?>
                                <div class="ekskul-card">
                                    <?php if (!empty($ekskul['foto'])): ?>
                                        <img src="../assets/img/<?php echo htmlspecialchars($ekskul['foto']); ?>" 
                                             alt="<?php echo htmlspecialchars($ekskul['nama']); ?>" 
                                             class="ekskul-card-image">
                                    <?php else: ?>
                                        <div class="ekskul-card-image" style="display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">
                                            🎯
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="ekskul-card-body">
                                        <h3 class="ekskul-card-title"><?php echo htmlspecialchars($ekskul['nama']); ?></h3>
                                        <p class="ekskul-card-description">
                                            <?php echo !empty($ekskul['deskripsi']) ? htmlspecialchars($ekskul['deskripsi']) : 'Tidak ada deskripsi'; ?>
                                        </p>
                                        
                                        <div class="ekskul-card-actions">
                                            <a href="?action=edit&id=<?php echo $ekskul['id']; ?>" class="btn-icon btn-edit">
                                                ✏️ Edit
                                            </a>
                                            <button onclick="confirmDelete(<?php echo $ekskul['id']; ?>)" class="btn-icon btn-delete">
                                                🗑️ Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">🎯</div>
                            <h3>Belum Ada Ekstrakurikuler</h3>
                            <p>Mulai tambahkan ekstrakurikuler dengan klik tombol "Tambah Ekstrakurikuler" di atas</p>
                        </div>
                    <?php endif; ?>

                <?php elseif ($action == 'add' || $action == 'edit'): ?>
                    <!-- Add/Edit Form -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">
                                <?php echo $action == 'add' ? 'Tambah Ekstrakurikuler' : 'Edit Ekstrakurikuler'; ?>
                            </h2>
                            <p style="color: #999; font-size: 14px;">
                                <?php echo $action == 'add' ? 'Isi form di bawah untuk menambah ekstrakurikuler baru' : 'Perbarui informasi ekstrakurikuler'; ?>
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
                                <label for="nama">Nama Ekstrakurikuler *</label>
                                <input type="text" id="nama" name="nama" 
                                       value="<?php echo htmlspecialchars($current_ekskul['nama'] ?? ''); ?>" 
                                       placeholder="Contoh: Basket, Pramuka, Robotik, dll" required>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Deskripsi</label>
                                <textarea id="deskripsi" name="deskripsi" 
                                          placeholder="Tulis deskripsi lengkap tentang ekstrakurikuler ini..."><?php echo htmlspecialchars($current_ekskul['deskripsi'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Foto Ekstrakurikuler</label>
                                <label for="foto" class="file-upload">
                                    <input type="file" id="foto" name="foto" accept="image/*">
                                    <div class="upload-icon">📷</div>
                                    <div style="font-weight: 600; margin-bottom: 5px;">Klik untuk upload foto</div>
                                    <div style="font-size: 12px; color: #999;">PNG, JPG, GIF (Max. 2MB)</div>
                                </label>
                                <?php if (!empty($current_ekskul['foto'])): ?>
                                    <div style="margin-top: 15px; text-align: center;">
                                        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">Foto saat ini:</p>
                                        <img src="../assets/img/<?php echo htmlspecialchars($current_ekskul['foto']); ?>" 
                                             style="max-width: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-actions">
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
            if (confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler ini?')) {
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

        // Search form auto submit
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