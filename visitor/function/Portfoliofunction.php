<?php
include_once 'visitor/database/connection.php';

$portfolio = mysqli_query($conn, "SELECT * FROM hero_section ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($portfolio);