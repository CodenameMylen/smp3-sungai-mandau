<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portofolio | Veloria Living</title>
  <meta name="description" content="Portofolio proyek interior premium Veloria Living." />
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
    <section class="hero page-hero container reveal">
      <div class="hero-text">
        <p class="eyebrow">PORTOFOLIO</p>
        <h1>Kurasi Proyek Signature</h1>
        <p>Beberapa contoh proyek premium kami untuk hunian, villa, dan ruang kerja modern.</p>
        <div class="hero-actions">
          <a href="index.php" class="btn btn-outline">Halaman Utama</a>
          <a href="konsultasi.php" class="btn">Konsultasi</a>
        </div>
      </div>
      <div class="hero-media">
        <img src="assets/images/penthouse jakarta selatan.jpg" alt="Portofolio Veloria Living" />
      </div>
    </section>

    <section class="section section-dark reveal">
      <div class="container">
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
