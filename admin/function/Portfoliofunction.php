<?php
include 'database/connection.php';

// Proses Tambah Data Portfolio
function tambah($portfolio)
{
    global $conn;

    // Ambil data judul dan deskripsi dari form
    $judul = htmlspecialchars($portfolio['judul'] ?? '');
    $deskripsi = htmlspecialchars($portfolio['deskripsi'] ?? '');

    // Kirim file gambar lewat function uploadGambar
    $gambar = uploadGambar();
    if (!$gambar) {
        return 0;
    }

    // Kirim semua data ke dalam tabel dan kolom
    $query = "INSERT INTO portfolio_section (judul, deskripsi, gambar)
              VALUES ('$judul', '$deskripsi', '$gambar')";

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

function update($portfolio)
{
    global $conn;
    // kirim id-nya ke proses update data
    $id = $portfolio['id'];
    $judul = htmlspecialchars($portfolio['judul']);
    $deskripsi = htmlspecialchars($portfolio['deskripsi']);
    $gambarLama = htmlspecialchars($portfolio['gambarLama']);

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        // kalau gambarnya gak ada maka tampilkan gagal
        if (!$gambar) {
            return false;
        }

        // Hapus file fisik gambar lama di folder asset/img/
        $pathGambarLama = __DIR__ . '/../../asset/img/' . $gambarLama;
        if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    // Jalankan query update data ke database portofolio_section
    $query = "UPDATE portfolio_section SET
                judul = '$judul',
                deskripsi = '$deskripsi',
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
    $result = mysqli_query($conn, "SELECT * FROM portfolio_section WHERE id = '$id'");
    $portfolio = mysqli_fetch_assoc($result);

    if ($portfolio) {
        $pathGambar = __DIR__ . '/asset/img/' . $portfolio['gambar'];
        if (!empty($portfolio['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM portfolio_section WHERE id = '$id'");

    return mysqli_affected_rows($conn);
}
