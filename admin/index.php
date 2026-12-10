<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
  <div class="admin-shell">
    <!-- sidebar start -->
    <?php include('components/sidebar.php') ?>
    <!-- sidebar end -->

   <div class="admin-main">

    <!-- header start -->
    <?php include('components/header.php') ?>
    <!-- header end -->

    <main class="dashboard-content">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";

        switch ($page) {
            case 'dashboard':
                include 'pages/dashboard.php';
                break;

            case 'about':
                include 'pages/about/about.php';
                break;

            case 'about-tambah':
                include 'pages/about/tambah.php';
                break;

            case 'about-update':
                include 'pages/about/update.php';
                break;

            case 'hero':
                include 'pages/hero/hero.php';
                break;

            case 'hero-tambah':
                include 'pages/hero/tambah.php';
                break;

            case 'hero-update':
                include 'pages/hero/update.php';
                break;

            case 'portfolio':
            case 'portofolio':
                include 'pages/portfolio/portfolio.php';
                break;

            case 'portfolio-tambah':
            case 'portofolio-tambah':
                include 'pages/portfolio/tambah.php';
                break;

            case 'portfolio-update':
            case 'portofolio-update':
                include 'pages/portfolio/update.php';
                break;

            case 'contact':
                include 'pages/contact/contact.php';
                break;
        }
        ?>
    </main>

    <!-- footer start -->
    <?php include('components/footer.php') ?>
    <!-- footer end -->
</div>
</div>
  <!-- script start -->
  <?php include('partials/script.php') ?>
  <!-- script end -->
</body>
</html>