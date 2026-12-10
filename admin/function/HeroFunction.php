<?php
include 'database/connection.php';

// Proses Tambah Data Hero
function tambah($hero)
{
    global $conn;
    // Kirim data nama lengkap ke dalam kolom nama lengkap
    $nama_lengkap = htmlspecialchars($hero['nama_lengkap']);

    // Kirim file gambar lewat function uploadGambar
    $gambar = uploadGambar();

    // Kirim semua data ke dalam tabel dan kolom
    $query = "INSERT INTO hero_section (nama_lengkap,gambar)
    VALUES ('$nama_lengkap','$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah gambar sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file acak agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder 'img/' (pastikan folder ini sudah dibuat)
    move_uploaded_file($tmpName, 'asset/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function update($hero)
{
    global $conn;
    // kirim id-nya ke proses updat data
    $id = $hero['id'];
    $nama_lengkap = htmlspecialchars($hero['nama_lengkap']);
    $gambarLama = htmlspecialchars($hero['gambarLama']);

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        // kalau gambarnya gak ada maka tampilkan gagal
        if (!$gambar) {
            return false;
        }

        // Hapus file fisik gambar lama di folder asset/img/
        $pathGambarLama = __DIR__ . '/asset/img/' . $gambarLama;
        if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    // Jalankan query update data ke mysqlphpmyadmin
    $query = "UPDATE hero_section SET
                nama_lengkap = '$nama_lengkap',
                gambar = '$gambar'
                
            WHERE id = '$id'";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    // Ambil data gambar dari database
    $result = mysqli_query($conn, "SELECT * FROM hero_section WHERE id = '$id'");
    $hero = mysqli_fetch_assoc($result);

    if ($hero) {
        $pathGambar = __DIR__ . '/asset/img/' . $hero['gambar'];
        if (!empty($hero['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM hero_section WHERE id = '$id'");

    return mysqli_affected_rows($conn);
}