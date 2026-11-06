<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Layanan | Veloria Living</title>
  <meta name="description" content="Layanan interior premium Veloria Living untuk hunian, vila, dan ruang komersial." />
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
        <p class="eyebrow">LAYANAN PREMIUM</p>
        <h1>Paket Layanan Interior yang Fleksibel untuk Setiap Kebutuhan Ruang</h1>
        <p>
          Kami menangani kebutuhan desain dari tahap konsep sampai final styling dengan standar eksekusi yang rapi, terukur, dan profesional.
        </p>
        <div class="hero-actions">
          <a href="index.php" class="btn btn-outline">Halaman Utama</a>
          <a href="konsultasi.php" class="btn">Konsultasi Sekarang</a>
          <a href="portfolio.php" class="btn btn-outline">Lihat Portofolio</a>
        </div>
      </div>
      <div class="hero-media">
        <img src="assets/images/modern-office.jpg" alt="Visual layanan interior premium" />
      </div>
    </section>

    <section class="section container reveal">
      <div class="section-head">
        <p class="eyebrow">DETAIL LAYANAN</p>
        <h2>Scope Kerja yang Jelas dan Transparan</h2>
      </div>
      <div class="grid service-detail-grid">
        <article class="card">
          <img src="assets/images/modern-office.jpg" alt="Konsep desain interior" />
          <h3>Concept Development</h3>
          <p>Layout plan, moodboard, style direction, dan skema material sebagai fondasi visual proyek.</p>
        </article>
        <article class="card">
          <img src="assets/images/penthouse jakarta selatan.jpg" alt="Pengawasan proyek interior" />
          <h3>Build Supervision</h3>
          <p>Koordinasi dan quality check selama proses pengerjaan agar hasil sesuai rencana desain.</p>
        </article>
        <article class="card">
          <img src="assets/images/villa uluwatu.jpg" alt="Final styling ruang" />
          <h3>Final Styling</h3>
          <p>Penataan elemen akhir untuk menguatkan identitas ruang agar tampil premium dan berkarakter.</p>
        </article>
        <article class="card">
          <img src="assets/images/hero-img.jpg" alt="Layanan konsultasi layout" />
          <h3>Space Consultation</h3>
          <p>Review kebutuhan ruang, prioritas budget, dan roadmap implementasi yang paling efisien.</p>
        </article>
      </div>
    </section>

    <section class="section section-dark reveal">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">ALUR KERJA</p>
          <h2>Proses Singkat 3 Tahap</h2>
        </div>
        <div class="grid process-grid">
          <article class="process-card">
            <h3>01. Discovery</h3>
            <p>Diskusi kebutuhan, gaya desain, timeline, dan objektif utama proyek.</p>
          </article>
          <article class="process-card">
            <h3>02. Design & Validate</h3>
            <p>Penyusunan konsep visual, feedback loop, lalu finalisasi detail desain.</p>
          </article>
          <article class="process-card">
            <h3>03. Execute</h3>
            <p>Implementasi lapangan, quality check, dan handover ruang siap pakai.</p>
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
