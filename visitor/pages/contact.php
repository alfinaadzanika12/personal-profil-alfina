<section id="contact" class="contact section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact</h2>
    <p>
      Necessitatibus eius consequatur ex aliquid fuga eum quidem sint
      consectetur velit
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="info-wrap" data-aos="fade-up" data-aos-delay="200">
      <div class="row gy-5">
        <div class="col-lg-4">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div>
              <h3>Alfina Adzanika</h3>
              <p>Karangtalun, Karangtalun, Imogiri, Bantul, Yogyakarta</p>
            </div>
          </div>
        </div>
        <!-- End Info Item -->

        <div class="col-lg-4">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>Call<br /></h3>
              <p>+62 88980365587</p>
            </div>
          </div>
        </div>
        <!-- End Info Item -->

        <div class="col-lg-4">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email</h3>
              <p>finaadzanika12@gmail.com</p>
            </div>
          </div>
        </div>
        <!-- End Info Item -->
      </div>
    </div>
  <?php
    require_once 'visitor/function/Contactfunction.php';

    if (isset($_POST['submit'])) {
      if (tambah($_POST) > 0) {
        echo "<script>
                alert('Pesan anda berhasil terkirim!');
                document.location.href = 'index.php';
              </script>";
      } else {
        echo "<script>alert('Pesan anda gagal terkirim!');</script>";
      }
    }
    ?>
    <form method="post" class="card form-control">
      <div class="row gy-4">
        <div class="col-md-6">
          <input
            type="text"
            name="nama_pengirim"
            id="nama_pengirim"
            class="form-control"
            placeholder="Your Name"
            required="" />
        </div>

        <div class="col-md-6">
          <input
            type="email"
            class="form-control"
            name="email_pengirim"
            id="email_pengirim"
            placeholder="Your Email"
            required="" />
        </div>

        <div class="col-md-12">
          <input
            type="text"
            class="form-control"
            name="subjek"
            id="subjek"
            placeholder="Subjek"
            required="" />
        </div>

        <div class="col-md-12">
          <textarea
            class="form-control"
            name="pesan"
            id="pesan"
            rows="6"
            placeholder="Message"
            required=""></textarea>
        </div>

        <div class="col-md-12 text-center">
          <button type="submit" name="submit">Send Message</button>
        </div>
      </div>
    </form>