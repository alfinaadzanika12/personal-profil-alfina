<?php
include 'database/connection.php';

// Proses Tambah Data About
function tambah($data)
{
    global $conn;

    // Ambil dan amankan data teks dari form
    $judul = mysqli_real_escape_string($conn, $data['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);

    // Panggil fungsi upload gambar/file
    $gambar = uploadGambar();
    if (!$gambar) {
        return false;
    }

    // Masukkan data ke dalam tabel database
    $query = "INSERT INTO about_section (judul, deskripsi, gambar)
              VALUES ('$judul', '$deskripsi', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// Fungsi untuk menangani upload file/gambar
function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Jika tidak ada file yang dipilih (error 4)
    if ($error === 4) {
        echo "<script>alert('Pilih file/gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file yang diizinkan
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'pdf'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, PNG, atau PDF!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran file maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file baru yang unik agar tidak ada yang bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder tujuan
    move_uploaded_file($tmpName, 'asset/img/' . $namaFileBaru);

    return $namaFileBaru;
}


function update($about)
{
    global $conn;

    $id = $about['id'];
    $judul = mysqli_real_escape_string($conn, $about['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $about['deskripsi']);
    $gambarLama = htmlspecialchars($about['gambarLama']);

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if (!$gambar) {
            return false;
        }

        // Hapus file fisik gambar lama di folder asset/img/
        $pathGambarLama = __DIR__ . '/../asset/img/' . $gambarLama;
        if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    // Jalankan query update data ke tabel about_section
    $query = "UPDATE about_section SET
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
    $result = mysqli_query($conn, "SELECT * FROM about_section WHERE id = '$id'");
    $about = mysqli_fetch_assoc($result);

    if ($about) {
        $pathGambar = __DIR__ . '/asset/img/' . $about['gambar'];
        if (!empty($hero['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM about_section WHERE id = '$id'");

    return mysqli_affected_rows($conn);
}