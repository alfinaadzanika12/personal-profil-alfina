<?php
include_once 'visitor/database/connection.php';

function tambah($contact)
{
    global $conn;

// Kirim data nama lengkap ke dalam kolom nama lengkap
    $nama_pengirim = mysqli_real_escape_string($conn, htmlspecialchars($contact['nama_pengirim']));
    $email_pengirim = mysqli_real_escape_string($conn, htmlspecialchars($contact['email_pengirim']));
    $subjek = mysqli_real_escape_string($conn, htmlspecialchars($contact['subjek']));
    $pesan = mysqli_real_escape_string($conn, htmlspecialchars($contact['pesan']));
    
    // Kirim semua data ke dalam tabel dan kolom
    $query = "INSERT INTO contact_section (nama_pengirim, email_pengirim, subjek, pesan)
              VALUES ('$nama_pengirim', '$email_pengirim', '$subjek', '$pesan')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}