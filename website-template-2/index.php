<?php

declare(strict_types=1);

session_start();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Veloria Living | Premium Interior Consultant</title>
    <meta name="description" content="Website resmi Veloria Living untuk layanan interior premium, portofolio, dan konsultasi." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <div class="bg-glow bg-glow-1"></div>
  <div class="bg-glow bg-glow-2"></div>

  <header class="header">
    <div class="container nav-wrap">
      <a href="index.php" class="logo">Veloria<span>Living</span></a>

      <button class="menu-toggle" aria-label="Buka menu">
        <span></span>
        <span></span>
      </button>

      <nav class="nav" id="mainNav">
        <a href="index.php">Home</a>
        <a href="layanan.php">Layanan</a>
        <a href="portfolio.php">Portofolio</a>
        <a href="tentang.php">Tentang</a>
        <a href="konsultasi.php" class="btn btn-sm">Konsultasi</a>
      </nav>
    </div>
  </header>

  <main>
    <?php if ($flash): ?>
      <section class="container flash-wrap">
        <div class="flash <?php echo htmlspecialchars((string) ($flash['type'] ?? 'error'), ENT_QUOTES, 'UTF-8'); ?>">
          <?php echo htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
        </div>
      </section>
    <?php endif; ?>

    <section class="hero container reveal">
      <div class="hero-text">
        <p class="eyebrow">PREMIUM INTERIOR CONSULTANT</p>
        <h1>Ruang Mewah yang Dirancang untuk Meningkatkan Kualitas Hidup</h1>
        <p>
          Veloria Living menghadirkan solusi interior premium yang terukur, rapi, dan siap dipresentasikan ke klien kelas atas.
        </p>
        <div class="hero-actions">
          <a href="konsultasi.php" class="btn">Mulai Proyek</a>
          <a href="layanan.php" class="btn btn-outline">Lihat Layanan</a>
        </div>
      </div>
      <div class="hero-media">
        <img src="assets/images/hero-img.jpg" alt="Hunian modern premium Veloria Living" />
      </div>
    </section>

    <section class="stats container reveal">
      <article>
        <h3>120+</h3>
        <p>Project Luxury Residence</p>
      </article>
      <article>
        <h3>18</h3>
        <p>Kota di Indonesia</p>
      </article>
      <article>
        <h3>4.9/5</h3>
        <p>Rating Kepuasan Klien</p>
      </article>
    </section>

    <section id="layanan" class="section container reveal">
      <div class="section-head">
        <p class="eyebrow">LAYANAN</p>
        <h2>Detail Eksklusif untuk Setiap Sudut</h2>
      </div>
      <div class="grid services">
        <article class="card">
          <img src="assets/images/modern-office.jpg" alt="Konsep desain" />
          <h3>Concept Development</h3>
          <p>Perencanaan visual, material board, hingga mood architecture untuk tampilan premium.</p>
        </article>
        <article class="card">
          <img src="assets/images/penthouse jakarta selatan.jpg" alt="Build management" />
          <h3>Build Supervision</h3>
          <p>Pengawasan pengerjaan agar hasil akhir sesuai standar kualitas desain awal.</p>
        </article>
        <article class="card">
          <img src="assets/images/villa uluwatu.jpg" alt="Styling interior" />
          <h3>Final Styling</h3>
          <p>Penyempurnaan ruang dengan komposisi furnitur, lighting, dan elemen dekoratif.</p>
        </article>
      </div>
    </section>

    <section id="portofolio" class="section section-dark reveal">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">PORTOFOLIO</p>
          <h2>Kurasi Proyek Signature</h2>
        </div>
        <div class="grid portfolio">
          <article class="portfolio-card">
            <img src="assets/images/penthouse jakarta selatan.jpg" alt="Penthouse Jakarta" />
            <div>
              <h3>Penthouse Jakarta Selatan</h3>
              <p>Contemporary warm-luxury residence</p>
            </div>
          </article>
          <article class="portfolio-card">
            <img src="assets/images/villa uluwatu.jpg" alt="Vila Bali" />
            <div>
              <h3>Private Villa Uluwatu</h3>
              <p>Tropical minimal sanctuary</p>
            </div>
          </article>
          <article class="portfolio-card">
            <img src="assets/images/modern-office.jpg" alt="Office premium" />
            <div>
              <h3>Executive Office Surabaya</h3>
              <p>High-end corporate atmosphere</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="tentang" class="section container reveal">
      <div class="about">
        <img src="assets/images/worker.jpg" alt="Tim Veloria Living" />
        <div>
          <p class="eyebrow">TENTANG KAMI</p>
          <h2>Perpaduan Estetika, Fungsionalitas, dan Presisi Eksekusi</h2>
          <p>
            Veloria Living fokus pada desain ruang berkelas yang terasa personal. Setiap proyek kami rancang agar nyaman digunakan, indah dipandang, dan bernilai jangka panjang.
          </p>
          <ul>
            <li>Pendekatan desain menyesuaikan karakter dan kebutuhan Anda.</li>
            <li>Proses kerja rapi dengan komunikasi yang jelas di setiap tahap.</li>
            <li>Hasil akhir elegan, fungsional, dan siap langsung digunakan.</li>
          </ul>
        </div>
      </div>
    </section>

    <section id="kontak" class="section container reveal">
      <div class="contact-box">
        <div>
          <p class="eyebrow">KONSULTASI GRATIS</p>
          <h2>Siap Membantu Proyek Interior Anda dari Konsep hingga Eksekusi</h2>
          <p>Kirim kebutuhan Anda melalui form ini, tim kami akan menindaklanjuti secepatnya.</p>
          <div class="hero-actions">
            <a class="btn btn-outline" href="index.php">Halaman Utama</a>
          </div>
        </div>
        <form action="actions/submit_contact.php" method="post">
          <input type="hidden" name="redirect_to" value="index.php#kontak" />
          <label for="nama">Nama</label>
          <input id="nama" name="name" type="text" placeholder="Nama lengkap" required />

          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="email@contoh.com" required />

          <label for="telepon">Telepon</label>
          <input id="telepon" name="phone" type="text" placeholder="08xxxxxxxxxx" />

          <label for="pesan">Kebutuhan</label>
          <textarea id="pesan" name="message" rows="4" placeholder="Ceritakan kebutuhan proyek Anda..." required></textarea>

          <button type="submit" class="btn">Kirim Permintaan</button>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-row">
      <p>(c) 2026 Veloria Living. All rights reserved.</p>
      <a href="admin/leads.php">Lihat Leads</a>
    </div>
  </footer>

  <script src="assets/js/script.js"></script>
</body>
</html>
