<?php
include_once 'visitor/database/connection.php';

$about = mysqli_query($conn, "SELECT * FROM about_section ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($about);