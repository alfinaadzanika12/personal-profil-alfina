<?php
include __DIR__ . '/../../database/connection.php';
?>
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Data</p>
        <h1 class="h3 mb-1">Contact</h1>
        <p class="text-muted mb-0">Pesan yang masuk dari pengunjung website</p>
      </div>
    </div>
  </div>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>NO</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Subjek</th>
            <th>Pesan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $data = mysqli_query($conn, "SELECT * FROM contact_section ORDER BY id DESC");
          while ($row = mysqli_fetch_assoc($data)) {
          ?>
            <tr>
              <td><?= $i++; ?></td>
              <td><?= $row['nama_pengirim'] ?></td>
              <td><?= $row['email_pengirim'] ?></td>
              <td><?= $row['subjek'] ?></td>
              <td><?= $row['pesan'] ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</div>