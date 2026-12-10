<style>
    #portfolio .portfolio-content img {
        width: 100%;
        max-height: 320px;
        height: auto;
        object-fit: contain;
        display: block;
    }

   
    
</style>
<section id="portfolio" class="portfolio section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Dokumentasi Kegiatan</h2>
    </div>

    <div class="container">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                <li data-filter="*" class="filter-active">Semua</li>
                <li data-filter=".filter-kunjungan-industri">Kunjungan Industri</li>
                <li data-filter=".filter-pkl">PKL</li>
                <li data-filter=".filter-ekstra-tari">TARI</li>
                <li data-filter=".filter-dewan-ambalan">Dewan Ambalan</li>
            </ul>

            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
                <?php
                // Gunakan koneksi yang sudah tersedia atau ambil dari file config
                $db = $conn ?? ($koneksi ?? ($db ?? null));

                if (!$db) {
                    foreach (['config/koneksi.php', 'koneksi.php', 'admin/config/koneksi.php', 'config/database.php'] as $cfg) {
                        if (file_exists($cfg)) {
                            include_once $cfg;
                            $db = $conn ?? ($koneksi ?? ($db ?? null));
                            if ($db) break;
                        }
                    }
                }

                // Pemetaan kelompok filter -> kata kunci pencocokan
                $kelompok_map = [
                    'kunjungan-industri' => ['kunjungan industri', 'industri'],
                    'kegiatan-siswa'    => ['kegiatan siswa', 'kegiatan'],
                    'hari-guru'          => ['hari guru', 'guru'],
                    'pkl'                => ['pkl', 'praktik kerja'],
                    'ekstra-tari'        => ['ekstra tari', 'tari'],
                    'dewan-ambalan'      => ['dewan ambalan', 'ambalan', 'pramuka'],
                ];

                $res = $db ? mysqli_query($db, "SELECT * FROM `portfolio_section` ORDER BY `id` DESC") : false;

                if ($res && mysqli_num_rows($res) > 0):
                    while ($row = mysqli_fetch_assoc($res)):
                        $judul     = (string)($row['judul'] ?? 'Dokumentasi');
                        $deskripsi = (string)($row['deskripsi'] ?? '');
                        $kategori  = (string)($row['kategori'] ?? '');
                        $img_file  = (string)($row['gambar'] ?? '');

                        // Gabungkan kategori (jika ada) + judul untuk menentukan kelompok filter
                        $teks_cek = strtolower(trim($kategori . ' ' . $judul));
                        $slug = '';

                        foreach ($kelompok_map as $key_slug => $keywords) {
                            foreach ($keywords as $kw) {
                                if (strpos($teks_cek, $kw) !== false) {
                                    $slug = $key_slug;
                                    break 2;
                                }
                            }
                        }

                        // Fallback slug jika tidak cocok dengan daftar di atas
                        if ($slug === '') {
                            $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($judul)));
                            $slug = trim($slug, '-');
                        }

                        $filter_class = $slug ? 'filter-' . $slug : '';
                        $src = 'admin/asset/img/' . rawurlencode($img_file);
                ?>
                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?= htmlspecialchars($filter_class) ?>">
                            <div class="portfolio-content h-100">
                                <img src="<?= htmlspecialchars($src) ?>" class="img-fluid" alt="<?= htmlspecialchars($judul) ?>" />
                                <div class="portfolio-info">
                                    <h4><?= htmlspecialchars($judul) ?></h4>
                                    <p><?= htmlspecialchars($deskripsi) ?></p>
                                    <a href="<?= htmlspecialchars($src) ?>" title="<?= htmlspecialchars($judul) ?>"
                                        data-gallery="portfolio-gallery" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                else:
                    echo '<p class="text-center">Data pada tabel portfolio_section belum terbaca.</p>';
                endif;
                ?>
            </div>
        </div>
    </div>
</section>