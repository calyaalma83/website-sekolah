<?php
include "config.php";

// === AMBIL INPUTAN FORM ===
$nama_lengkap      = $_POST['nama_lengkap'];
$nisn              = $_POST['nisn'];
$nik               = $_POST['nik'];
$tempat_lahir      = $_POST['tempat_lahir'];
$tanggal_lahir     = $_POST['tanggal_lahir'];
$jenis_kelamin     = $_POST['jenis_kelamin'];
$agama             = $_POST['agama'];
$alamat            = $_POST['alamat'];
$asal_sekolah      = $_POST['asal_sekolah'];
$no_hp             = $_POST['no_hp'];
$email             = $_POST['email'];

$nama_ayah         = $_POST['nama_ayah'];
$pekerjaan_ayah    = $_POST['pekerjaan_ayah'];
$nama_ibu          = $_POST['nama_ibu'];
$pekerjaan_ibu     = $_POST['pekerjaan_ibu'];
$no_hp_ortu        = $_POST['no_hp_ortu'];
$penghasilan       = $_POST['penghasilan'];
$alamat_ortu       = $_POST['alamat_ortu'];

$jurusan_1         = $_POST['jurusan_1'];
$jurusan_2         = $_POST['jurusan_2'];
$alasan            = $_POST['alasan'];

// === FOLDER UPLOAD ===
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// === FUNGSI UPLOAD FILE ===
function uploadFile($fieldName, $uploadDir)
{
    // Kalau tidak ada file yang dikirim
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== 0) {
        die("Error upload $fieldName (error code: " . $_FILES[$fieldName]['error'] . ")");
    }

    // Ambil ekstensi
    $ext = pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION);

    // Bikin nama aman + unik
    $newName = time() . "_" . uniqid() . "." . $ext;
    $targetPath = $uploadDir . $newName;

    // Pindahkan file
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        die("GAGAL PINDAHKAN FILE $fieldName ke: $targetPath");
    }

    return $targetPath;
}

// === UPLOAD FILE2 ===
$foto   = uploadFile("foto", $uploadDir);
$ijazah = uploadFile("ijazah", $uploadDir);
$kk     = uploadFile("kk", $uploadDir);
$akta   = uploadFile("akta", $uploadDir);

// === SIMPAN KE DATABASE ===
$query = "INSERT INTO ppdb (
    nama_lengkap, nisn, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, agama,
    alamat, asal_sekolah, no_hp, email,
    nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, no_hp_ortu, penghasilan, alamat_ortu,
    jurusan_1, jurusan_2, alasan,
    foto, ijazah, kk, akta,
    created_at
) VALUES (
    '$nama_lengkap', '$nisn', '$nik', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama',
    '$alamat', '$asal_sekolah', '$no_hp', '$email',
    '$nama_ayah', '$pekerjaan_ayah', '$nama_ibu', '$pekerjaan_ibu', '$no_hp_ortu', '$penghasilan', '$alamat_ortu',
    '$jurusan_1', '$jurusan_2', '$alasan',
    '$foto', '$ijazah', '$kk', '$akta',
    NOW()
)";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Pendaftaran Berhasil!'); window.location='index.php#ppdb';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

?>