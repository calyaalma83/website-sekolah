<?php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - HYBE Vocational School</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/ppdb.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Header -->
    <header>
        <div class="header-main">
            <div class="logo-section">
                <a href="index.php" style="display: flex; align-items: center; gap: 15px; text-decoration: none;">
                    <div class="logo">HYBE</div>
                    <div class="school-name">
                        <h1>HYBE Vocational School</h1>
                        <p>Unggul dalam Prestasi, Berkarakter Mulia</p>
                    </div>
                </a>
            </div>
            
            <nav class="desktop-nav">
                <ul>
                    <li><a href="index.php">← Kembali ke Beranda</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- PPDB Hero Section -->
    <section class="ppdb-hero">
        <div class="ppdb-hero-content">
            <span class="ppdb-badge">PPDB 2025/2026</span>
            <h1>Pendaftaran Peserta Didik Baru</h1>
            <p>Wujudkan masa depan cemerlangmu bersama HYBE Vocational School</p>
        </div>
        <div class="ppdb-hero-decoration">
            <div class="circle c1"></div>
            <div class="circle c2"></div>
            <div class="circle c3"></div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="ppdb-timeline">
        <div class="container">
            <h2 class="ppdb-section-title">Jadwal Pendaftaran</h2>
            <div class="timeline-wrapper">
                <div class="timeline-item active">
                    <div class="timeline-icon">1</div>
                    <div class="timeline-content">
                        <h3>Pendaftaran Online</h3>
                        <p class="timeline-date">1 Jan - 30 Mar 2026</p>
                        <p>Isi formulir pendaftaran secara online</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">2</div>
                    <div class="timeline-content">
                        <h3>Verifikasi Berkas</h3>
                        <p class="timeline-date">1 - 15 Apr 2026</p>
                        <p>Verifikasi dokumen di sekolah</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">3</div>
                    <div class="timeline-content">
                        <h3>Tes Seleksi</h3>
                        <p class="timeline-date">20 - 25 Apr 2026</p>
                        <p>Tes akademik dan wawancara</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">4</div>
                    <div class="timeline-content">
                        <h3>Pengumuman</h3>
                        <p class="timeline-date">1 Mei 2026</p>
                        <p>Pengumuman hasil seleksi</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">5</div>
                    <div class="timeline-content">
                        <h3>Daftar Ulang</h3>
                        <p class="timeline-date">5 - 15 Mei 2026</p>
                        <p>Pendaftaran ulang siswa yang diterima</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements Section -->
    <section class="ppdb-requirements">
        <div class="container">
            <h2 class="ppdb-section-title">Persyaratan Pendaftaran</h2>
            <div class="requirements-grid">
                <div class="requirement-card">
                    <div class="req-icon">📄</div>
                    <h3>Dokumen Pribadi</h3>
                    <ul>
                        <li>Fotokopi Akta Kelahiran</li>
                        <li>Fotokopi Kartu Keluarga</li>
                        <li>Fotokopi KTP Orang Tua</li>
                        <li>Pas Foto 3x4 (4 lembar)</li>
                    </ul>
                </div>
                <div class="requirement-card">
                    <div class="req-icon">🎓</div>
                    <h3>Dokumen Akademik</h3>
                    <ul>
                        <li>Fotokopi Ijazah SMP/MTs</li>
                        <li>Fotokopi SKHUN</li>
                        <li>Fotokopi Rapor Semester 1-5</li>
                        <li>Surat Keterangan Lulus (jika ada)</li>
                    </ul>
                </div>
                <div class="requirement-card">
                    <div class="req-icon">📋</div>
                    <h3>Dokumen Tambahan</h3>
                    <ul>
                        <li>Surat Keterangan Sehat</li>
                        <li>Surat Keterangan Berkelakuan Baik</li>
                        <li>Fotokopi Kartu NISN</li>
                        <li>Piagam Prestasi (jika ada)</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Registration Form Section -->
    <section class="ppdb-form-section">
        <div class="container">
            <h2 class="ppdb-section-title">Formulir Pendaftaran</h2>
            <div class="form-wrapper">
                <form id="ppdbForm" class="ppdb-form" action="process_ppdb.php" method="POST" enctype="multipart/form-data">
                    <!-- Progress Steps -->
                    <div class="form-progress">
                        <div class="progress-step active" data-step="1">
                            <span class="step-number">1</span>
                            <span class="step-label">Data Pribadi</span>
                        </div>
                        <div class="progress-step" data-step="2">
                            <span class="step-number">2</span>
                            <span class="step-label">Data Orang Tua</span>
                        </div>
                        <div class="progress-step" data-step="3">
                            <span class="step-number">3</span>
                            <span class="step-label">Pilihan Jurusan</span>
                        </div>
                        <div class="progress-step" data-step="4">
                            <span class="step-number">4</span>
                            <span class="step-label">Upload Dokumen</span>
                        </div>
                    </div>

                    <!-- Step 1: Data Pribadi -->
                    <div class="form-step active" id="step1">
                        <h3>Data Pribadi Calon Siswa</h3>
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="nama_lengkap">Nama Lengkap *</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap sesuai akta">
                            </div>
                            <div class="form-group">
                                <label for="nisn">NISN *</label>
                                <input type="text" id="nisn" name="nisn" required placeholder="10 digit NISN">
                            </div>
                            <div class="form-group">
                                <label for="nik">NIK *</label>
                                <input type="text" id="nik" name="nik" required placeholder="16 digit NIK">
                            </div>
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir *</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" required placeholder="Kota kelahiran">
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir *</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin *</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="agama">Agama *</label>
                                <select id="agama" name="agama" required>
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label for="alamat">Alamat Lengkap *</label>
                                <textarea id="alamat" name="alamat" required placeholder="Masukkan alamat lengkap"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="no_hp">No. HP/WhatsApp *</label>
                                <input type="tel" id="no_hp" name="no_hp" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required placeholder="email@example.com">
                            </div>
                            <div class="form-group full-width">
                                <label for="asal_sekolah">Asal Sekolah (SMP/MTs) *</label>
                                <input type="text" id="asal_sekolah" name="asal_sekolah" required placeholder="Nama SMP/MTs asal">
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="btn-next" onclick="nextStep(2)">Selanjutnya →</button>
                        </div>
                    </div>

                    <!-- Step 2: Data Orang Tua -->
                    <div class="form-step" id="step2">
                        <h3>Data Orang Tua / Wali</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nama_ayah">Nama Ayah *</label>
                                <input type="text" id="nama_ayah" name="nama_ayah" required placeholder="Nama lengkap ayah">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ayah">Pekerjaan Ayah *</label>
                                <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" required placeholder="Pekerjaan ayah">
                            </div>
                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu *</label>
                                <input type="text" id="nama_ibu" name="nama_ibu" required placeholder="Nama lengkap ibu">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ibu">Pekerjaan Ibu *</label>
                                <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" required placeholder="Pekerjaan ibu">
                            </div>
                            <div class="form-group">
                                <label for="no_hp_ortu">No. HP Orang Tua *</label>
                                <input type="tel" id="no_hp_ortu" name="no_hp_ortu" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="form-group">
                                <label for="penghasilan">Penghasilan Orang Tua *</label>
                                <select id="penghasilan" name="penghasilan" required>
                                    <option value="">Pilih Range Penghasilan</option>
                                    <option value="< 1jt">< Rp 1.000.000</option>
                                    <option value="1-3jt">Rp 1.000.000 - Rp 3.000.000</option>
                                    <option value="3-5jt">Rp 3.000.000 - Rp 5.000.000</option>
                                    <option value="5-10jt">Rp 5.000.000 - Rp 10.000.000</option>
                                    <option value="> 10jt">> Rp 10.000.000</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label for="alamat_ortu">Alamat Orang Tua *</label>
                                <textarea id="alamat_ortu" name="alamat_ortu" required placeholder="Masukkan alamat lengkap orang tua"></textarea>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="btn-prev" onclick="prevStep(1)">← Sebelumnya</button>
                            <button type="button" class="btn-next" onclick="nextStep(3)">Selanjutnya →</button>
                        </div>
                    </div>

                    <!-- Step 3: Pilihan Jurusan -->
                    <div class="form-step" id="step3">
                        <h3>Pilihan Program Keahlian</h3>
                        <p class="form-info">Pilih jurusan sesuai minat dan bakatmu. Kamu dapat memilih hingga 2 jurusan.</p>
                        
                        <div class="jurusan-selection">
                            <div class="jurusan-option">
                                <input type="radio" id="rpl" name="jurusan_1" value="RPL" required>
                                <label for="rpl" class="jurusan-label">
                                    <span class="jurusan-icon">💻</span>
                                    <span class="jurusan-name">Rekayasa Perangkat Lunak (RPL)</span>
                                    <span class="jurusan-desc">Web, Mobile, Database, UI/UX</span>
                                </label>
                            </div>
                            <div class="jurusan-option">
                                <input type="radio" id="tkj" name="jurusan_1" value="TKJ">
                                <label for="tkj" class="jurusan-label">
                                    <span class="jurusan-icon">🌐</span>
                                    <span class="jurusan-name">Teknik Komputer dan Jaringan (TKJ)</span>
                                    <span class="jurusan-desc">Networking, Server, Cyber Security</span>
                                </label>
                            </div>
                            <div class="jurusan-option">
                                <input type="radio" id="mm" name="jurusan_1" value="MM">
                                <label for="mm" class="jurusan-label">
                                    <span class="jurusan-icon">🎨</span>
                                    <span class="jurusan-name">Multimedia</span>
                                    <span class="jurusan-desc">Desain Grafis, Video, Animasi</span>
                                </label>
                            </div>
                            <div class="jurusan-option">
                                <input type="radio" id="musik" name="jurusan_1" value="MUSIK">
                                <label for="musik" class="jurusan-label">
                                    <span class="jurusan-icon">🎵</span>
                                    <span class="jurusan-name">Seni Musik</span>
                                    <span class="jurusan-desc">Music Production, DAW, Recording</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 30px;">
                            <label for="jurusan_2">Pilihan Jurusan Cadangan (Opsional)</label>
                            <select id="jurusan_2" name="jurusan_2">
                                <option value="">Tidak ada pilihan cadangan</option>
                                <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                                <option value="TKJ">Teknik Komputer dan Jaringan (TKJ)</option>
                                <option value="MM">Multimedia</option>
                                <option value="MUSIK">Seni Musik</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-top: 20px;">
                            <label for="alasan">Alasan Memilih Jurusan *</label>
                            <textarea id="alasan" name="alasan" required placeholder="Jelaskan alasan kamu memilih jurusan tersebut..."></textarea>
                        </div>

                        <div class="form-buttons">
                            <button type="button" class="btn-prev" onclick="prevStep(2)">← Sebelumnya</button>
                            <button type="button" class="btn-next" onclick="nextStep(4)">Selanjutnya →</button>
                        </div>
                    </div>

                    <!-- Step 4: Upload Dokumen -->
                    <div class="form-step" id="step4">
                        <h3>Upload Dokumen</h3>
                        <p class="form-info">Upload dokumen dalam format PDF atau JPG/PNG (Maks. 2MB per file)</p>
                        
                        <div class="upload-grid">
                            <div class="upload-item">
                                <label for="foto">Pas Foto 3x4 *</label>
                                <div class="upload-box">
                                    <input type="file" id="foto" name="foto" accept="image/*" required>
                                    <div class="upload-placeholder">
                                        <span class="upload-icon">📷</span>
                                        <span>Klik untuk upload</span>
                                    </div>
                                </div>
                            </div>
                            <div class="upload-item">
                                <label for="ijazah">Ijazah/SKL *</label>
                                <div class="upload-box">
                                    <input type="file" id="ijazah" name="ijazah" accept=".pdf,image/*" required>
                                    <div class="upload-placeholder">
                                        <span class="upload-icon">📄</span>
                                        <span>Klik untuk upload</span>
                                    </div>
                                </div>
                            </div>
                            <div class="upload-item">
                                <label for="kk">Kartu Keluarga *</label>
                                <div class="upload-box">
                                    <input type="file" id="kk" name="kk" accept=".pdf,image/*" required>
                                    <div class="upload-placeholder">
                                        <span class="upload-icon">📄</span>
                                        <span>Klik untuk upload</span>
                                    </div>
                                </div>
                            </div>
                            <div class="upload-item">
                                <label for="akta">Akta Kelahiran *</label>
                                <div class="upload-box">
                                    <input type="file" id="akta" name="akta" accept=".pdf,image/*" required>
                                    <div class="upload-placeholder">
                                        <span class="upload-icon">📄</span>
                                        <span>Klik untuk upload</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 30px;">
                            <label class="checkbox-label">
                                <input type="checkbox" id="agreement" name="agreement" required>
                                <span>Saya menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan. *</span>
                            </label>
                        </div>

                        <div class="form-buttons">
                            <button type="button" class="btn-prev" onclick="prevStep(3)">← Sebelumnya</button>
                            <button type="submit" class="btn-submit">Daftar Sekarang</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="ppdb-contact">
        <div class="container">
            <h2 class="ppdb-section-title">Butuh Bantuan?</h2>
            <div class="contact-grid">
                <div class="contact-item">
                    <span class="contact-icon">📞</span>
                    <h3>Telepon</h3>
                    <p>(021) 1234-5678</p>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">💬</span>
                    <h3>WhatsApp</h3>
                    <p>0812-3456-7890</p>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">✉️</span>
                    <h3>Email</h3>
                    <p>ppdb@hybeschool.id</p>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📍</span>
                    <h3>Alamat</h3>
                    <p>Jl. Pendidikan No. 123, Surakarta</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2025 HYBE Vocational School. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="assets/js/ppdb.js"></script>
</body>
</html>