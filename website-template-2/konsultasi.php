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
  <title>Konsultasi | Veloria Living</title>
  <meta name="description" content="Konsultasi interior premium Veloria Living dengan form langsung terhubung database." />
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

    <section class="hero page-hero container reveal">
      <div class="hero-text">
        <p class="eyebrow">KONSULTASI</p>
        <h1>Diskusikan Kebutuhan Ruang Anda Bersama Tim Kami</h1>
        <p>
          Halaman ini khusus untuk konsultasi. Isi form, dan data Anda akan langsung tersimpan ke dashboard leads admin.
        </p>
        <div class="hero-actions">
          <a href="index.php" class="btn btn-outline">Halaman Utama</a>
          <a href="layanan.php" class="btn">Lihat Layanan</a>
        </div>
      </div>
      <div class="hero-media">
        <img src="assets/images/modern-office.jpg" alt="Tim konsultasi interior" />
      </div>
    </section>

    <section id="form" class="section container reveal">
      <div class="contact-highlight">
        <h2>Website ini adalah Company Profile Interior Premium</h2>
        <p>Fungsi utamanya untuk menampilkan layanan, portofolio, dan menangkap leads konsultasi melalui form.</p>
      </div>
      <div class="contact-box">
        <div>
          <p class="eyebrow">FORM KONSULTASI</p>
          <h2>Kami Respon Secepatnya</h2>
          <p>Masukkan data Anda agar tim kami dapat menghubungi Anda kembali.</p>
        </div>
        <form action="actions/submit_contact.php" method="post">
          <input type="hidden" name="redirect_to" value="konsultasi.php#form" />
          <label for="nama">Nama</label>
          <input id="nama" name="name" type="text" placeholder="Nama lengkap" required />

          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="email@contoh.com" required />

          <label for="telepon">Telepon</label>
          <input id="telepon" name="phone" type="text" placeholder="08xxxxxxxxxx" />

          <label for="pesan">Kebutuhan</label>
          <textarea id="pesan" name="message" rows="4" placeholder="Ceritakan kebutuhan proyek Anda..." required></textarea>

          <button type="submit" class="btn">Kirim Konsultasi</button>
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
