<?php
session_start();
include "../config.php"; // pastikan path ini benar (admin/berita.php -> config di root)

// Cek login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Action & id
$action = $_GET['action'] ?? 'list';
$berita_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Helper: upload gambar (mengembalikan nama file baru atau null)
function uploadGambar($fieldName, $destFolder = "../assets/img/") {
    if (empty($_FILES[$fieldName]['name'])) return null;

    // cek error upload
    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Error upload file (code: {$_FILES[$fieldName]['error']})");
    }

    // cek ekstensi aman
    $allowed = ['png','jpg','jpeg','gif', 'webp'];
    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new RuntimeException("Format file tidak didukung. Gunakan: png/jpg/jpeg/gif/webp");
    }

    // buat nama unik
    $newName = time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
    // destination path (server)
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
    // Ambil & validasi sederhana
    $judul  = trim($_POST['judul'] ?? '');
    $konten = trim($_POST['konten'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $status = in_array($_POST['status'] ?? 'draft', ['draft','published']) ? $_POST['status'] : 'draft';

    if ($judul === '' || $konten === '') {
        $error_message = "Judul dan konten wajib diisi.";
    } else {
        try {
            // jika tambah
            if ($action === 'add') {
                $gambarNama = uploadGambar('gambar'); // bisa null

                $stmt = $conn->prepare("INSERT INTO berita (judul, konten, gambar, tanggal, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("sssss", $judul, $konten, $gambarNama, $tanggal, $status);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    $success_message = "Berita berhasil ditambahkan.";
                    header("Location: berita.php?msg=added");
                    exit;
                } else {
                    $error_message = "Gagal menyimpan berita: " . $conn->error;
                }
            }

            // jika edit
            elseif ($action === 'edit' && $berita_id) {
                // ambil gambar lama
                $q = $conn->prepare("SELECT gambar FROM berita WHERE id = ?");
                $q->bind_param("i", $berita_id);
                $q->execute();
                $res = $q->get_result();
                $row = $res->fetch_assoc();
                $oldGambar = $row['gambar'] ?? null;
                $q->close();

                // upload gambar baru jika ada
                $gambarBaru = null;
                if (!empty($_FILES['gambar']['name'])) {
                    $gambarBaru = uploadGambar('gambar');
                }

                // jika tidak ada gambar baru, tetap pakai yang lama
                $finalGambar = $gambarBaru ?: $oldGambar;

                $stmt = $conn->prepare("UPDATE berita SET judul=?, konten=?, gambar=?, tanggal=?, status=? WHERE id=?");
                $stmt->bind_param("sssssi", $judul, $konten, $finalGambar, $tanggal, $status, $berita_id);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    // hapus gambar lama jika diganti
                    if ($gambarBaru && $oldGambar) {
                        $oldPath = "../assets/img/" . $oldGambar;
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                    header("Location: berita.php?msg=updated");
                    exit;
                } else {
                    $error_message = "Gagal update berita: " . $conn->error;
                }
            } else {
                $error_message = "Action tidak dikenali.";
            }
        } catch (RuntimeException $e) {
            $error_message = $e->getMessage();
        }
    }
}

// Handle delete
if ($action === 'delete' && $berita_id) {
    // ambil nama gambar
    $q = $conn->prepare("SELECT gambar FROM berita WHERE id = ?");
    $q->bind_param("i", $berita_id);
    $q->execute();
    $res = $q->get_result();
    $row = $res->fetch_assoc();
    $gambarToRemove = $row['gambar'] ?? null;
    $q->close();

    $del = $conn->prepare("DELETE FROM berita WHERE id = ?");
    $del->bind_param("i", $berita_id);
    if ($del->execute()) {
        // hapus file gambar
        if ($gambarToRemove) {
            $p = "../assets/img/" . $gambarToRemove;
            if (file_exists($p)) @unlink($p);
        }
        $del->close();
        header("Location: berita.php?msg=deleted");
        exit;
    } else {
        $error_message = "Gagal menghapus berita: " . $conn->error;
    }
}

// Ambil data untuk list (simple search support)
$search = $_GET['s'] ?? '';
if ($search !== '') {
    $like = '%' . $conn->real_escape_string($search) . '%';
    $sql = "SELECT * FROM berita WHERE judul LIKE ? OR konten LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $berita_list = $stmt->get_result();
} else {
    $berita_list = $conn->query("SELECT * FROM berita ORDER BY id DESC");
}

// Jika edit -> ambil data current
$current_berita = null;
if ($action === 'edit' && $berita_id) {
    $stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->bind_param("i", $berita_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current_berita = $res->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for berita page */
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
        .berita-thumb {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }
        .berita-title {
            font-weight: 600;
            color: #000;
            margin-bottom: 5px;
        }
        .berita-excerpt {
            color: #999;
            font-size: 13px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-published {
            background: #e8f5e9;
            color: #27ae60;
        }
        .status-draft {
            background: #fff3e0;
            color: #f39c12;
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
        .form-group input[type="date"],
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
            min-height: 150px;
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
                    <a href="berita.php" class="menu-item active">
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
                    <h1>Kelola Berita</h1>
                    <div class="header-breadcrumb">
                        Home / 
                        <?php if ($action == 'list'): ?>
                            Berita
                        <?php elseif ($action == 'add'): ?>
                            Tambah Berita
                        <?php elseif ($action == 'edit'): ?>
                            Edit Berita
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
                            <h2 style="font-size: 24px; margin-bottom: 5px;">Daftar Berita</h2>
                            <p style="color: #999; font-size: 14px;">Kelola semua berita dan artikel sekolah</p>
                        </div>
                        <a href="?action=add" class="btn-primary">
                            <span>+</span>
                            Tambah Berita
                        </a>
                    </div>

                    <div class="data-table">
                        <div class="table-header">
                            <h3 style="font-size: 16px;">Total: <?php echo $berita_list->num_rows; ?> Berita</h3>
                            <div class="search-box">
                                <span class="search-icon">🔍</span>
                                <input type="text" placeholder="Cari berita...">
                            </div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Judul & Konten</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($berita_list as $berita): ?>
                                    <tr>
                                        <td>
                                            <img src="../assets/img/<?php echo $berita['gambar']; ?>" 
                                                 alt="<?php echo htmlspecialchars($berita['judul']); ?>" 
                                                 class="berita-thumb">
                                        </td>
                                        <td>
                                            <div class="berita-title"><?php echo htmlspecialchars($berita['judul']); ?></div>
                                            <div class="berita-excerpt"><?php echo htmlspecialchars($berita['konten']); ?></div>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($berita['tanggal'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $berita['status']; ?>">
                                                <?php echo ucfirst($berita['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?action=view&id=<?php echo $berita['id']; ?>" class="btn-icon btn-view" title="Lihat">👁️</a>
                                                <a href="?action=edit&id=<?php echo $berita['id']; ?>" class="btn-icon btn-edit" title="Edit">✏️</a>
                                                <button onclick="confirmDelete(<?php echo $berita['id']; ?>)" class="btn-icon btn-delete" title="Hapus">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php elseif ($action == 'add' || $action == 'edit'): ?>
                    <!-- Add/Edit Form -->
                    <div class="content-header">
                        <div>
                            <h2 style="font-size: 24px; margin-bottom: 5px;">
                                <?php echo $action == 'add' ? 'Tambah Berita Baru' : 'Edit Berita'; ?>
                            </h2>
                            <p style="color: #999; font-size: 14px;">
                                <?php echo $action == 'add' ? 'Isi form di bawah untuk menambah berita baru' : 'Perbarui informasi berita'; ?>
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
                                <label for="judul">Judul Berita *</label>
                                <input type="text" id="judul" name="judul" 
                                       value="<?php echo $current_berita['judul'] ?? ''; ?>" 
                                       placeholder="Masukkan judul berita" required>
                            </div>

                            <div class="form-group">
                                <label for="konten">Konten Berita *</label>
                                <textarea id="konten" name="konten" 
                                          placeholder="Tulis konten berita lengkap di sini..." required><?php echo $current_berita['konten'] ?? ''; ?></textarea>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="form-group">
                                    <label for="tanggal">Tanggal Publikasi *</label>
                                    <input type="date" id="tanggal" name="tanggal" 
                                           value="<?php echo $current_berita['tanggal'] ?? date('Y-m-d'); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select id="status" name="status" required>
                                        <option value="draft" <?php echo ($current_berita['status'] ?? '') == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                        <option value="published" <?php echo ($current_berita['status'] ?? 'published') == 'published' ? 'selected' : ''; ?>>Published</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Gambar Berita</label>
                                <label for="gambar" class="file-upload">
                                    <input type="file" id="gambar" name="gambar" accept="image/*">
                                    <div class="upload-icon">📷</div>
                                    <div style="font-weight: 600; margin-bottom: 5px;">Klik untuk upload gambar</div>
                                    <div style="font-size: 12px; color: #999;">PNG, JPG, GIF (Max. 2MB)</div>
                                </label>
                                <?php if (!empty($current_berita['gambar'])): ?>
                                    <div style="margin-top: 15px;">
                                        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">Gambar saat ini:</p>
                                        <img src="../assets/img/<?php echo $current_berita['gambar']; ?>" 
                                             style="max-width: 200px; border-radius: 8px;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <span>💾</span>
                                    <?php echo $action == 'add' ? 'Simpan Berita' : 'Update Berita'; ?>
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
            if (confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
                // Dalam production, redirect ke URL delete dengan id
                alert('Berita dengan ID ' + id + ' akan dihapus');
                // window.location.href = '?action=delete&id=' + id;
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
    </script>
</body>
</html>