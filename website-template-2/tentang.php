<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami | Veloria Living</title>
  <meta name="description" content="Profil tim dan pendekatan kerja Veloria Living." />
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
    <section class="section container reveal">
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
          <div class="hero-actions">
            <a class="btn btn-outline" href="index.php">Halaman Utama</a>
            <a class="btn" href="konsultasi.php">Konsultasi</a>
          </div>
        </div>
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
