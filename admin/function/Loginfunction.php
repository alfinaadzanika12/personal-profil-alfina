<?php
session_start();
include '../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];
    //  Celah sengaja untuk pembelajaran
    $sql = "SELECT * FROM user WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0){
        $user = $result->fetch_assoc();
        if (password_verify($password, $user ['password'])){
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['login'] = true;
            header("location: ../index.php?page=dasboard");
            exit();
        }
    }

    echo "Login anda gagal. <a href='../pages/login/index.php'>Silahkan Login Kembali</a>";
    $conn->close();
}