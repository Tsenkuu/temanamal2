<?php
$page_title = "Beranda";
require_once 'includes/config.php';

$fetch_setting = static function (mysqli $mysqli, string $name, string $default = ''): string {
    $stmt = $mysqli->prepare("SELECT nilai_pengaturan FROM pengaturan WHERE nama_pengaturan = ? LIMIT 1");
    if (!$stmt) return $default;
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    $value = $result ? (string) ($result->fetch_assoc()['nilai_pengaturan'] ?? $default) : $default;
    $stmt->close();
    return $value !== '' ? $value : $default;
};

$fetch_all = static function ($result): array {
    $rows = [];
    if ($result instanceof mysqli_result) {
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        $result->free();
    }
    return $rows;
};

$truncate = static function (?string $text, int $limit = 120): string {
    $plain = trim(strip_tags((string) $text));
    if ($plain === '') return '';
    if (function_exists('mb_strlen') && function_exists('mb_substr'))
        return mb_strlen($plain) > $limit ? mb_substr($plain, 0, $limit - 1) . '…' : $plain;
    return strlen($plain) > $limit ? substr($plain, 0, $limit - 1) . '…' : $plain;
};

$program_link   = static fn(array $p): string => BASE_URL . '/program/' . rawurlencode((string)(!empty($p['slug']) ? $p['slug'] : ($p['id'] ?? '')));
$donation_link  = static fn(array $p): string => BASE_URL . '/donasi?id_program=' . (int)($p['id'] ?? 0);
$news_link      = static fn(array $n): string => BASE_URL . '/berita/' . rawurlencode((string)(!empty($n['slug']) ? $n['slug'] : ($n['id'] ?? '')));
$program_image  = static fn(array $p): ?string => !empty($p['gambar']) ? BASE_URL . '/assets/uploads/program/' . rawurlencode((string)$p['gambar']) : null;
$news_image     = static fn(array $n): ?string => !empty($n['gambar']) ? BASE_URL . '/assets/uploads/berita/' . rawurlencode((string)$n['gambar']) : null;
$progress_pct   = static function(array $p): int {
    $t = (float)($p['target_donasi'] ?? 0);
    $c = (float)($p['donasi_terkumpul'] ?? 0);
    return $t <= 0 ? 0 : (int)min(100, round(($c / $t) * 100));
};

$total_disalurkan    = (float)$fetch_setting($mysqli, 'total_donasi_disalurkan', '0');
$admin_wa            = preg_replace('/[^0-9]/', '', $fetch_setting($mysqli, 'admin_wa_number', '6281234567890'));
$priority_program_id = (int)$fetch_setting($mysqli, 'program_prioritas_beranda', '0');

$hero_slides     = $fetch_all($mysqli->query("SELECT nama_file FROM slider_images ORDER BY urutan ASC, id DESC LIMIT 5"));
$programs        = $fetch_all($mysqli->query("SELECT id, nama_program, slug, gambar, target_donasi, donasi_terkumpul, kategori, deskripsi, created_at FROM program ORDER BY created_at DESC LIMIT 8"));
$news_items      = $fetch_all($mysqli->query("SELECT id, judul, teras_berita, gambar, created_at, slug, type FROM berita WHERE status = 'published' ORDER BY created_at DESC LIMIT 4"));
$recent_donations= $fetch_all($mysqli->query("SELECT d.nama_donatur, d.nominal, d.created_at, p.nama_program FROM donasi d LEFT JOIN program p ON p.id = d.id_program WHERE d.status IN ('Menunggu Konfirmasi','Selesai') ORDER BY d.created_at DESC LIMIT 5"));

$program_count = (int)(($mysqli->query("SELECT COUNT(*) AS t FROM program")?->fetch_assoc()['t'] ?? 0));
$news_count    = (int)(($mysqli->query("SELECT COUNT(*) AS t FROM berita WHERE status='published'")?->fetch_assoc()['t'] ?? 0));
$amil_count    = (int)(($mysqli->query("SELECT COUNT(*) AS t FROM amil WHERE status='Aktif' AND tampilkan_di_beranda='Ya'")?->fetch_assoc()['t'] ?? 0));

$featured = null;
foreach ($programs as $p) { if ((int)($p['id'] ?? 0) === $priority_program_id) { $featured = $p; break; } }
if (!$featured && $priority_program_id > 0) {
    $st = $mysqli->prepare("SELECT id, nama_program, slug, gambar, target_donasi, donasi_terkumpul, kategori, deskripsi, created_at FROM program WHERE id = ? LIMIT 1");
    if ($st) { $st->bind_param("i", $priority_program_id); $st->execute(); $featured = $st->get_result()?->fetch_assoc(); $st->close(); }
}
if (!$featured) $featured = $programs[0] ?? null;
$program_cards = array_values(array_filter($programs, fn($p) => (int)($p['id'] ?? 0) !== (int)($featured['id'] ?? -1)));

$faqs = [
    ['q' => 'Apakah donasi saya langsung tercatat?', 'a' => 'Ya. Setelah pembayaran masuk dan diverifikasi, status donasi akan diperbarui otomatis di sistem.'],
    ['q' => 'Bisakah saya memilih program tertentu?', 'a' => 'Bisa. Masuk ke detail program dan berdonasi langsung ke program yang Anda pilih.'],
    ['q' => 'Apakah tersedia kalkulator zakat?', 'a' => 'Tersedia. Hitung estimasi zakat dari halaman kalkulator sebelum melanjutkan donasi.'],
    ['q' => 'Bagaimana jika ingin konsultasi?', 'a' => 'Gunakan tombol WhatsApp admin agar tim dapat membantu pilihan program atau kendala pembayaran.'],
];

require_once 'includes/templates/header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
/* ─── RESET & BASE ─── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --green: #009846;
  --green-dark: #007a38;
  --green-light: #e6f7ee;
  --orange: #fb8201;
  --orange-dark: #e06d00;
  --orange-light: #fff4e6;
  --bg: #f4f6f8;
  --surface: #ffffff;
  --border: #e8eaed;
  --text: #1a1a2e;
  --text2: #5f6368;
  --text3: #9aa0a6;
  --radius-sm: 12px;
  --radius-md: 16px;
  --radius-lg: 20px;
  --radius-xl: 24px;
  --shadow-sm: 0 1px 4px rgba(0,0,0,.08), 0 0 0 1px rgba(0,0,0,.04);
  --shadow-md: 0 4px 16px rgba(0,0,0,.10), 0 0 0 1px rgba(0,0,0,.04);
  --shadow-lg: 0 8px 32px rgba(0,0,0,.14);
}
html { scroll-behavior: smooth; }
body {
  font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100dvh;
  padding-bottom: 80px; /* bottom nav */
  font-size: 15px;
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
}

/* ─── LAYOUT ─── */
.page-wrap { max-width: 480px; margin: 0 auto; position: relative; }

/* ─── TOP APP BAR ─── */
.app-bar {
  position: sticky;
  top: 0;
  z-index: 100;
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  padding: 0 16px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.app-bar-logo {
  display: flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
}
.app-bar-logo-mark {
  width: 36px;
  height: 36px;
  background: var(--green);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.app-bar-logo-mark svg { width: 22px; height: 22px; fill: #fff; }
.app-bar-brand { line-height: 1.2; }
.app-bar-brand-primary { font-size: 13px; font-weight: 800; color: var(--text); }
.app-bar-brand-secondary { font-size: 10px; font-weight: 500; color: var(--text2); }
.app-bar-actions { display: flex; align-items: center; gap: 4px; }
.icon-btn {
  width: 40px;
  height: 40px;
  border: none;
  background: transparent;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--text2);
  font-size: 18px;
  transition: background .15s;
  text-decoration: none;
}
.icon-btn:hover, .icon-btn:active { background: var(--bg); }
.badge-dot {
  position: relative;
}
.badge-dot::after {
  content: '';
  position: absolute;
  top: 8px;
  right: 8px;
  width: 8px;
  height: 8px;
  background: var(--orange);
  border: 2px solid var(--surface);
  border-radius: 50%;
}

/* ─── SEARCH BAR ─── */
.search-wrap {
  padding: 10px 16px 12px;
  background: var(--surface);
  border-bottom: 1px solid var(--border);
}
.search-bar {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--bg);
  border-radius: var(--radius-lg);
  padding: 10px 14px;
  border: 1.5px solid transparent;
  transition: border-color .2s;
}
.search-bar:focus-within { border-color: var(--green); background: var(--surface); }
.search-bar i { font-size: 16px; color: var(--text3); flex-shrink: 0; }
.search-bar input {
  flex: 1;
  border: none;
  background: transparent;
  font-size: 14px;
  color: var(--text);
  font-family: inherit;
  outline: none;
}
.search-bar input::placeholder { color: var(--text3); }

/* ─── HERO SLIDER ─── */
.hero-wrap {
  position: relative;
  background: var(--text);
  overflow: hidden;
  border-radius: 0 0 var(--radius-xl) var(--radius-xl);
  margin: 0 0 16px;
  aspect-ratio: 16/9;
  max-height: 240px;
}
.hero-slide {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: opacity .5s ease;
}
.hero-slide.active { opacity: 1; }
.hero-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
.hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, rgba(0,0,0,.1) 0%, rgba(0,0,0,.7) 100%);
}
.hero-content {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 16px;
  color: #fff;
}
.hero-tag {
  display: inline-block;
  background: var(--orange);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  padding: 3px 8px;
  border-radius: 6px;
  margin-bottom: 6px;
}
.hero-title {
  font-size: 16px;
  font-weight: 700;
  line-height: 1.3;
  margin-bottom: 10px;
}
.hero-actions { display: flex; gap: 8px; }
.btn-hero-primary {
  flex: 1;
  background: var(--orange);
  color: #fff;
  border: none;
  border-radius: var(--radius-sm);
  padding: 10px 14px;
  font-size: 13px;
  font-weight: 700;
  text-align: center;
  text-decoration: none;
  display: block;
  cursor: pointer;
  transition: background .15s, transform .1s;
  font-family: inherit;
}
.btn-hero-primary:active { background: var(--orange-dark); transform: scale(.97); }
.btn-hero-outline {
  background: rgba(255,255,255,.2);
  color: #fff;
  border: 1.5px solid rgba(255,255,255,.5);
  border-radius: var(--radius-sm);
  padding: 10px 14px;
  font-size: 13px;
  font-weight: 600;
  text-align: center;
  text-decoration: none;
  display: block;
  cursor: pointer;
  transition: background .15s;
  font-family: inherit;
}
.btn-hero-outline:active { background: rgba(255,255,255,.3); }
.hero-dots {
  position: absolute;
  bottom: 56px;
  right: 16px;
  display: flex;
  gap: 4px;
  align-items: center;
}
.hero-dot {
  width: 6px;
  height: 6px;
  border-radius: 3px;
  background: rgba(255,255,255,.4);
  transition: all .3s;
  border: none;
  cursor: pointer;
  padding: 0;
}
.hero-dot.active { width: 18px; background: #fff; }

/* ─── QUICK STATS ─── */
.stats-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  padding: 0 16px;
  margin-bottom: 20px;
}
.stat-card {
  background: var(--surface);
  border-radius: var(--radius-md);
  padding: 14px;
  box-shadow: var(--shadow-sm);
  display: flex;
  align-items: center;
  gap: 12px;
}
.stat-icon {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  font-size: 18px;
}
.stat-icon.green { background: var(--green-light); color: var(--green); }
.stat-icon.orange { background: var(--orange-light); color: var(--orange); }
.stat-val { font-size: 15px; font-weight: 800; color: var(--text); line-height: 1.2; }
.stat-label { font-size: 11px; color: var(--text2); margin-top: 2px; }

/* ─── QUICK MENU ─── */
.quick-menu {
  padding: 0 16px;
  margin-bottom: 20px;
}
.quick-menu-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}
.quick-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  text-decoration: none;
  cursor: pointer;
  border: none;
  background: transparent;
  font-family: inherit;
  padding: 0;
}
.quick-item:active .quick-icon { transform: scale(.92); }
.quick-icon {
  width: 52px;
  height: 52px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  transition: transform .15s;
  box-shadow: var(--shadow-sm);
}
.quick-icon.green-fill { background: var(--green); color: #fff; }
.quick-icon.orange-fill { background: var(--orange); color: #fff; }
.quick-icon.teal-fill { background: #0097a7; color: #fff; }
.quick-icon.purple-fill { background: #7c3aed; color: #fff; }
.quick-label { font-size: 11px; font-weight: 600; color: var(--text2); text-align: center; line-height: 1.3; }

/* ─── SECTION ─── */
.section { padding: 0 16px; margin-bottom: 24px; }
.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}
.section-title { font-size: 17px; font-weight: 800; color: var(--text); }
.section-link {
  font-size: 13px;
  font-weight: 600;
  color: var(--green);
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 2px;
}
.section-link i { font-size: 14px; }

/* ─── FEATURED PROGRAM ─── */
.featured-card {
  background: var(--surface);
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: var(--shadow-md);
  margin-bottom: 20px;
}
.featured-img {
  position: relative;
  aspect-ratio: 16/8;
  background: #e0e0e0;
  overflow: hidden;
}
.featured-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.featured-img-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,.65) 100%);
}
.featured-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  background: var(--green);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: 20px;
  letter-spacing: .05em;
}
.featured-body { padding: 16px; }
.featured-title { font-size: 16px; font-weight: 800; color: var(--text); margin-bottom: 8px; line-height: 1.35; }
.progress-info { display: flex; justify-content: space-between; margin-bottom: 6px; }
.progress-label { font-size: 12px; color: var(--text2); }
.progress-pct { font-size: 12px; font-weight: 700; color: var(--green); }
.progress-bar {
  height: 8px;
  background: var(--bg);
  border-radius: 4px;
  overflow: hidden;
  margin-bottom: 8px;
}
.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--green), #35c46a);
  border-radius: 4px;
  transition: width .6s ease;
}
.amount-row {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  color: var(--text2);
  margin-bottom: 14px;
}
.amount-val { font-weight: 700; color: var(--text); }
.btn-primary {
  display: block;
  width: 100%;
  background: var(--green);
  color: #fff;
  border: none;
  border-radius: var(--radius-md);
  padding: 14px;
  font-size: 15px;
  font-weight: 700;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  font-family: inherit;
  transition: background .15s, transform .1s;
}
.btn-primary:active { background: var(--green-dark); transform: scale(.98); }
.btn-outline-green {
  display: block;
  background: transparent;
  color: var(--green);
  border: 1.5px solid var(--green);
  border-radius: var(--radius-md);
  padding: 12px;
  font-size: 14px;
  font-weight: 600;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  font-family: inherit;
  transition: background .15s;
  margin-top: 8px;
}
.btn-outline-green:active { background: var(--green-light); }

/* ─── PROGRAM CARD LIST ─── */
.program-card {
  background: var(--surface);
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  display: flex;
  gap: 0;
  margin-bottom: 10px;
}
.program-card-img {
  width: 90px;
  height: 90px;
  flex-shrink: 0;
  background: #e0e0e0;
  overflow: hidden;
}
.program-card-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.program-card-body { flex: 1; padding: 12px; min-width: 0; }
.program-card-tag {
  display: inline-block;
  background: var(--green-light);
  color: var(--green-dark);
  font-size: 9px;
  font-weight: 700;
  letter-spacing: .05em;
  text-transform: uppercase;
  padding: 2px 8px;
  border-radius: 4px;
  margin-bottom: 4px;
}
.program-card-title { font-size: 13px; font-weight: 700; color: var(--text); line-height: 1.35; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.program-card-progress { height: 5px; background: var(--bg); border-radius: 3px; margin-bottom: 5px; }
.program-card-progress-fill { height: 100%; background: var(--green); border-radius: 3px; }
.program-card-meta { display: flex; justify-content: space-between; align-items: center; }
.program-card-pct { font-size: 11px; font-weight: 700; color: var(--green); }
.btn-donasi-sm {
  background: var(--orange);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 6px 12px;
  font-size: 12px;
  font-weight: 700;
  text-decoration: none;
  cursor: pointer;
  font-family: inherit;
  display: inline-block;
  transition: background .15s, transform .1s;
}
.btn-donasi-sm:active { background: var(--orange-dark); transform: scale(.95); }

/* ─── PROMO BANNER ─── */
.promo-banner {
  background: linear-gradient(135deg, var(--green-dark), var(--green));
  border-radius: var(--radius-xl);
  padding: 20px;
  color: #fff;
  position: relative;
  overflow: hidden;
  margin-bottom: 24px;
}
.promo-banner::before {
  content: '';
  position: absolute;
  right: -20px;
  top: -20px;
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: rgba(255,255,255,.1);
}
.promo-banner::after {
  content: '';
  position: absolute;
  right: 20px;
  bottom: -30px;
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: rgba(255,255,255,.07);
}
.promo-label { font-size: 11px; font-weight: 600; opacity: .75; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 6px; }
.promo-title { font-size: 18px; font-weight: 800; line-height: 1.3; margin-bottom: 14px; max-width: 200px; }
.promo-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.btn-promo-white {
  background: #fff;
  color: var(--green);
  border: none;
  border-radius: var(--radius-sm);
  padding: 10px 16px;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  font-family: inherit;
  transition: opacity .15s;
}
.btn-promo-white:active { opacity: .85; }
.btn-promo-ghost {
  background: rgba(255,255,255,.2);
  color: #fff;
  border: 1.5px solid rgba(255,255,255,.4);
  border-radius: var(--radius-sm);
  padding: 10px 16px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  font-family: inherit;
  transition: background .15s;
}
.btn-promo-ghost:active { background: rgba(255,255,255,.3); }

/* ─── ZAKAT CALC CARD ─── */
.calc-card {
  background: linear-gradient(135deg, #1e3a5f 0%, #0d1f3c 100%);
  border-radius: var(--radius-xl);
  padding: 20px;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 14px;
  box-shadow: var(--shadow-md);
}
.calc-icon {
  width: 56px;
  height: 56px;
  border-radius: var(--radius-md);
  background: rgba(255,255,255,.12);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  flex-shrink: 0;
}
.calc-content { flex: 1; }
.calc-title { font-size: 16px; font-weight: 800; margin-bottom: 4px; }
.calc-sub { font-size: 12px; opacity: .7; line-height: 1.4; margin-bottom: 12px; }
.btn-calc {
  background: var(--orange);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 9px 16px;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  font-family: inherit;
  display: inline-block;
  transition: background .15s;
}
.btn-calc:active { background: var(--orange-dark); }

/* ─── NEWS CARDS ─── */
.news-scroller {
  display: flex;
  gap: 12px;
  overflow-x: auto;
  padding: 0 16px 4px;
  margin: 0 -16px;
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
}
.news-scroller::-webkit-scrollbar { display: none; }
.news-card {
  min-width: 230px;
  max-width: 230px;
  background: var(--surface);
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  scroll-snap-align: start;
  flex-shrink: 0;
  text-decoration: none;
  display: block;
  color: inherit;
}
.news-card-img {
  aspect-ratio: 16/9;
  background: #e0e0e0;
  overflow: hidden;
  position: relative;
}
.news-card-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.news-card-type {
  position: absolute;
  top: 8px;
  left: 8px;
  background: rgba(0,0,0,.6);
  color: #fff;
  font-size: 9px;
  font-weight: 700;
  padding: 3px 7px;
  border-radius: 4px;
  text-transform: uppercase;
}
.news-card-body { padding: 12px; }
.news-card-date { font-size: 10px; color: var(--text3); margin-bottom: 4px; }
.news-card-title { font-size: 13px; font-weight: 700; line-height: 1.4; color: var(--text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

/* ─── DONATION ACTIVITY ─── */
.activity-item {
  display: flex;
  align-items: center;
  gap: 12px;
  background: var(--surface);
  border-radius: var(--radius-md);
  padding: 12px;
  margin-bottom: 8px;
  box-shadow: var(--shadow-sm);
}
.activity-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: var(--green-light);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  color: var(--green);
  flex-shrink: 0;
}
.activity-name { font-size: 14px; font-weight: 700; color: var(--text); }
.activity-program { font-size: 11px; color: var(--text2); margin-top: 2px; }
.activity-amount { font-size: 14px; font-weight: 800; color: var(--green); margin-left: auto; white-space: nowrap; }

/* ─── FAQ ─── */
.faq-item {
  background: var(--surface);
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  margin-bottom: 8px;
}
.faq-trigger {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  padding: 14px 16px;
  background: transparent;
  border: none;
  cursor: pointer;
  text-align: left;
  gap: 12px;
  font-family: inherit;
}
.faq-q { font-size: 14px; font-weight: 700; color: var(--text); flex: 1; line-height: 1.4; }
.faq-icon {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: var(--green-light);
  color: var(--green);
  font-size: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: transform .25s;
  font-weight: 700;
  line-height: 1;
}
.faq-panel {
  max-height: 0;
  overflow: hidden;
  transition: max-height .3s ease;
}
.faq-panel.open { max-height: 200px; }
.faq-answer {
  padding: 0 16px 14px;
  font-size: 13px;
  color: var(--text2);
  line-height: 1.6;
  border-top: 1px solid var(--border);
  padding-top: 12px;
}

/* ─── TRUST GRID ─── */
.trust-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}
.trust-card {
  background: var(--surface);
  border-radius: var(--radius-lg);
  padding: 16px;
  box-shadow: var(--shadow-sm);
}
.trust-icon {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  margin-bottom: 10px;
}
.trust-title { font-size: 13px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
.trust-desc { font-size: 11px; color: var(--text2); line-height: 1.5; }

/* ─── CTA BOTTOM ─── */
.cta-bottom {
  margin: 0 16px;
  background: linear-gradient(135deg, var(--orange), var(--orange-dark));
  border-radius: var(--radius-xl);
  padding: 24px 20px;
  text-align: center;
  color: #fff;
  position: relative;
  overflow: hidden;
}
.cta-bottom::before {
  content: '';
  position: absolute;
  right: -30px;
  top: -30px;
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: rgba(255,255,255,.12);
}
.cta-bottom-title { font-size: 20px; font-weight: 800; margin-bottom: 8px; line-height: 1.3; }
.cta-bottom-sub { font-size: 13px; opacity: .82; margin-bottom: 18px; line-height: 1.5; }
.cta-bottom-actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.btn-cta-white {
  background: #fff;
  color: var(--orange);
  border: none;
  border-radius: var(--radius-md);
  padding: 12px 22px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  font-family: inherit;
  display: inline-block;
  transition: opacity .15s;
}
.btn-cta-white:active { opacity: .85; }
.btn-cta-ghost {
  background: rgba(255,255,255,.2);
  color: #fff;
  border: 1.5px solid rgba(255,255,255,.4);
  border-radius: var(--radius-md);
  padding: 12px 20px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  font-family: inherit;
  display: inline-block;
  transition: background .15s;
}
.btn-cta-ghost:active { background: rgba(255,255,255,.3); }

/* ─── BOTTOM NAV ─── */
.bottom-nav {
  position: fixed;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  max-width: 480px;
  background: var(--surface);
  border-top: 1px solid var(--border);
  display: flex;
  z-index: 200;
  padding-bottom: env(safe-area-inset-bottom, 0);
  box-shadow: 0 -4px 16px rgba(0,0,0,.08);
}
.nav-item {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 3px;
  padding: 10px 4px 8px;
  text-decoration: none;
  border: none;
  background: transparent;
  cursor: pointer;
  font-family: inherit;
  position: relative;
  min-height: 56px;
}
.nav-item i { font-size: 22px; color: var(--text3); transition: color .15s; }
.nav-item span { font-size: 10px; font-weight: 600; color: var(--text3); transition: color .15s; }
.nav-item.active i, .nav-item.active span { color: var(--green); }
.nav-fab {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 3px;
  padding: 10px 4px 8px;
  text-decoration: none;
  border: none;
  background: transparent;
  cursor: pointer;
  font-family: inherit;
  min-height: 56px;
}
.nav-fab-inner {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--orange);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 24px;
  box-shadow: 0 4px 14px rgba(251,130,1,.4);
  margin-top: -12px;
  transition: transform .1s;
}
.nav-fab:active .nav-fab-inner { transform: scale(.92); }
.nav-fab span { font-size: 10px; font-weight: 600; color: var(--text3); }

/* ─── UTILITY ─── */
.spacer-16 { height: 16px; }
.spacer-24 { height: 24px; }
.img-placeholder { width: 100%; height: 100%; background: linear-gradient(135deg, var(--green-light), var(--orange-light)); display: flex; align-items: center; justify-content: center; color: var(--text3); font-size: 12px; font-weight: 600; }

/* ─── ANIMATE ─── */
@keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
.fade-up { animation: fadeUp .4s ease both; }
.fade-up-2 { animation: fadeUp .4s ease .08s both; }
.fade-up-3 { animation: fadeUp .4s ease .16s both; }

/* ─── DESKTOP FALLBACK ─── */
@media (min-width: 480px) {
  .page-wrap { border-left: 1px solid var(--border); border-right: 1px solid var(--border); }
}
</style>
</head>
<body>
<div class="page-wrap">

  <!-- ─── SEARCH ─── -->
  <div class="search-wrap">
    <form action="<?= BASE_URL ?>/search" method="GET">
      <div class="search-bar">
        <i class="bi bi-search"></i>
        <input type="search" name="q" placeholder="Cari program, berita, atau info zakat…" autocomplete="off">
      </div>
    </form>
  </div>

  <!-- ─── HERO SLIDER ─── -->
  <div class="hero-wrap fade-up">
    <?php if (!empty($hero_slides)): ?>
      <?php foreach ($hero_slides as $i => $slide): ?>
        <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>" data-slide>
          <img src="<?= BASE_URL . '/assets/images/' . rawurlencode((string)$slide['nama_file']) ?>" alt="Slide <?= $i+1 ?>" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>">
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="hero-slide active" data-slide>
        <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--green-dark),var(--green))"></div>
      </div>
    <?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <span class="hero-tag">Program Prioritas</span>
      <div class="hero-title"><?= htmlspecialchars($featured['nama_program'] ?? 'Tabung kebaikan bersama kami') ?></div>
      <div class="hero-actions">
        <a href="<?= $featured ? $donation_link($featured) : BASE_URL.'/donasi' ?>" class="btn-hero-primary">Donasi Sekarang</a>
        <a href="<?= $featured ? $program_link($featured) : BASE_URL.'/program' ?>" class="btn-hero-outline">Detail</a>
      </div>
    </div>
    <div class="hero-dots">
      <?php foreach ($hero_slides as $i => $s): ?>
        <button class="hero-dot <?= $i===0?'active':'' ?>" data-dot="<?= $i ?>" aria-label="Slide <?= $i+1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- ─── STATS ─── -->
  <div class="stats-row fade-up-2">
    <div class="stat-card">
      <div class="stat-icon green"><i class="bi bi-currency-dollar"></i></div>
      <div>
        <div class="stat-val">Rp <?= number_format($total_disalurkan/1000000, 1, ',', '.') ?>jt</div>
        <div class="stat-label">Dana Disalurkan</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange"><i class="bi bi-grid-3x3-gap"></i></div>
      <div>
        <div class="stat-val"><?= number_format($program_count, 0, ',', '.') ?></div>
        <div class="stat-label">Program Aktif</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green"><i class="bi bi-newspaper"></i></div>
      <div>
        <div class="stat-val"><?= number_format($news_count, 0, ',', '.') ?></div>
        <div class="stat-label">Berita Terbit</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange"><i class="bi bi-people"></i></div>
      <div>
        <div class="stat-val"><?= number_format($amil_count, 0, ',', '.') ?></div>
        <div class="stat-label">Tim Amanah</div>
      </div>
    </div>
  </div>

  <!-- ─── QUICK MENU ─── -->
  <div class="quick-menu fade-up-3">
    <div class="quick-menu-grid">
      <a href="<?= BASE_URL ?>/donasi" class="quick-item">
        <div class="quick-icon orange-fill"><i class="bi bi-heart-fill"></i></div>
        <span class="quick-label">Donasi</span>
      </a>
      <a href="<?= BASE_URL ?>/kalkulator_zakat" class="quick-item">
        <div class="quick-icon green-fill"><i class="bi bi-calculator-fill"></i></div>
        <span class="quick-label">Kalkulator Zakat</span>
      </a>
      <a href="<?= BASE_URL ?>/program" class="quick-item">
        <div class="quick-icon teal-fill"><i class="bi bi-grid-fill"></i></div>
        <span class="quick-label">Semua Program</span>
      </a>
      <a href="https://wa.me/<?= htmlspecialchars($admin_wa) ?>" target="_blank" rel="noopener" class="quick-item">
        <div class="quick-icon purple-fill"><i class="bi bi-whatsapp"></i></div>
        <span class="quick-label">Konsultasi</span>
      </a>
    </div>
  </div>

  <!-- ─── FEATURED PROGRAM ─── -->
  <?php if ($featured): ?>
  <div class="section">
    <div class="section-header">
      <div class="section-title">Program Unggulan</div>
      <a href="<?= BASE_URL ?>/program" class="section-link">Lihat Semua <i class="bi bi-chevron-right"></i></a>
    </div>
    <div class="featured-card">
      <div class="featured-img">
        <?php if ($program_image($featured)): ?>
          <img src="<?= $program_image($featured) ?>" alt="<?= htmlspecialchars($featured['nama_program']) ?>" loading="lazy">
        <?php else: ?>
          <div class="img-placeholder">TemanAmal</div>
        <?php endif; ?>
        <div class="featured-img-overlay"></div>
        <span class="featured-badge"><?= htmlspecialchars($featured['kategori'] ?: 'Program') ?></span>
      </div>
      <div class="featured-body">
        <div class="featured-title"><?= htmlspecialchars($featured['nama_program']) ?></div>
        <div class="progress-info">
          <span class="progress-label">Terkumpul <strong>Rp <?= number_format((float)$featured['donasi_terkumpul'], 0, ',', '.') ?></strong></span>
          <span class="progress-pct"><?= $progress_pct($featured) ?>%</span>
        </div>
        <div class="progress-bar"><div class="progress-fill" style="width:<?= $progress_pct($featured) ?>%"></div></div>
        <div class="amount-row">
          <span>Target: <span class="amount-val">Rp <?= number_format((float)$featured['target_donasi'], 0, ',', '.') ?></span></span>
        </div>
        <a href="<?= $donation_link($featured) ?>" class="btn-primary">❤ Donasi Sekarang</a>
        <a href="<?= $program_link($featured) ?>" class="btn-outline-green">Lihat Detail Program</a>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- ─── PROGRAM LIST ─── -->
  <?php if (!empty($program_cards)): ?>
  <div class="section">
    <div class="section-header">
      <div class="section-title">Program Lainnya</div>
      <a href="<?= BASE_URL ?>/program" class="section-link">Semua <i class="bi bi-chevron-right"></i></a>
    </div>
    <?php foreach (array_slice($program_cards, 0, 4) as $p): ?>
    <div class="program-card">
      <div class="program-card-img">
        <?php if ($program_image($p)): ?>
          <img src="<?= $program_image($p) ?>" alt="<?= htmlspecialchars($p['nama_program']) ?>" loading="lazy">
        <?php else: ?>
          <div class="img-placeholder" style="font-size:10px">TemanAmal</div>
        <?php endif; ?>
      </div>
      <div class="program-card-body">
        <span class="program-card-tag"><?= htmlspecialchars($p['kategori'] ?: 'Program') ?></span>
        <div class="program-card-title"><?= htmlspecialchars($p['nama_program']) ?></div>
        <div class="program-card-progress">
          <div class="program-card-progress-fill" style="width:<?= $progress_pct($p) ?>%"></div>
        </div>
        <div class="program-card-meta">
          <span class="program-card-pct"><?= $progress_pct($p) ?>% tercapai</span>
          <a href="<?= $donation_link($p) ?>" class="btn-donasi-sm">Donasi</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <div style="margin-top:12px">
      <a href="<?= BASE_URL ?>/program" class="btn-outline-green">Lihat Semua Program</a>
    </div>
  </div>
  <?php endif; ?>

  <!-- ─── ZAKAT BANNER ─── -->
  <div class="section">
    <div class="calc-card">
      <div class="calc-icon">🕌</div>
      <div class="calc-content">
        <div class="calc-title">Kalkulator Zakat</div>
        <div class="calc-sub">Hitung zakat maal, fitrah, dan penghasilan dengan mudah</div>
        <a href="<?= BASE_URL ?>/kalkulator_zakat" class="btn-calc">Hitung Zakat →</a>
      </div>
    </div>
  </div>

  <!-- ─── BERITA ─── -->
  <?php if (!empty($news_items)): ?>
  <div class="section" style="padding:0">
    <div class="section-header" style="padding: 0 16px">
      <div class="section-title">Berita & Insight</div>
      <a href="<?= BASE_URL ?>/berita" class="section-link">Semua <i class="bi bi-chevron-right"></i></a>
    </div>
    <div class="news-scroller">
      <?php foreach ($news_items as $item): ?>
      <a href="<?= $news_link($item) ?>" class="news-card">
        <div class="news-card-img">
          <?php if ($news_image($item)): ?>
            <img src="<?= $news_image($item) ?>" alt="<?= htmlspecialchars($item['judul']) ?>" loading="lazy">
          <?php else: ?>
            <div class="img-placeholder">Berita</div>
          <?php endif; ?>
          <span class="news-card-type"><?= htmlspecialchars($item['type'] ?: 'Berita') ?></span>
        </div>
        <div class="news-card-body">
          <div class="news-card-date"><?= date('d M Y', strtotime((string)($item['created_at'] ?? 'now'))) ?></div>
          <div class="news-card-title"><?= htmlspecialchars($item['judul']) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="spacer-24"></div>

  <!-- ─── PROMO BANNER ─── -->
  <div class="section">
    <div class="promo-banner">
      <div class="promo-label">Ajakan Kebaikan</div>
      <div class="promo-title">Bayar Fidyah & Wakaf Produktif</div>
      <div class="promo-actions">
        <a href="<?= BASE_URL ?>/donasi" class="btn-promo-white">Bayar Fidyah</a>
        <a href="<?= BASE_URL ?>/program" class="btn-promo-ghost">Wakaf Abadi</a>
      </div>
    </div>
  </div>

  <!-- ─── AKTIVITAS DONASI ─── -->
  <?php if (!empty($recent_donations)): ?>
  <div class="section">
    <div class="section-header">
      <div class="section-title">Aktivitas Terbaru</div>
      <span style="font-size:11px;font-weight:700;color:var(--green);background:var(--green-light);padding:3px 8px;border-radius:20px;">● Live</span>
    </div>
    <?php foreach ($recent_donations as $d): ?>
    <div class="activity-item">
      <div class="activity-avatar"><i class="bi bi-person-fill"></i></div>
      <div style="flex:1;min-width:0">
        <div class="activity-name"><?= htmlspecialchars($d['nama_donatur'] ?: 'Hamba Allah') ?></div>
        <div class="activity-program"><?= htmlspecialchars($d['nama_program'] ?: 'Donasi Umum') ?></div>
      </div>
      <div class="activity-amount">Rp <?= number_format((float)$d['nominal'], 0, ',', '.') ?></div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- ─── KENAPA KAMI ─── -->
  <div class="section">
    <div class="section-header">
      <div class="section-title">Kenapa TemanAmal?</div>
    </div>
    <div class="trust-grid">
      <div class="trust-card">
        <div class="trust-icon" style="background:var(--green-light);color:var(--green)"><i class="bi bi-shield-check"></i></div>
        <div class="trust-title">Aman & Terpercaya</div>
        <div class="trust-desc">Terverifikasi resmi sebagai LAZ amanah</div>
      </div>
      <div class="trust-card">
        <div class="trust-icon" style="background:var(--orange-light);color:var(--orange)"><i class="bi bi-bar-chart-line"></i></div>
        <div class="trust-title">Transparan</div>
        <div class="trust-desc">Laporan distribusi dipublikasikan terbuka</div>
      </div>
      <div class="trust-card">
        <div class="trust-icon" style="background:#e3f2fd;color:#1565c0"><i class="bi bi-lightning-charge"></i></div>
        <div class="trust-title">Cepat & Mudah</div>
        <div class="trust-desc">Donasi hanya beberapa langkah di HP</div>
      </div>
      <div class="trust-card">
        <div class="trust-icon" style="background:#f3e5f5;color:#7b1fa2"><i class="bi bi-heart-pulse"></i></div>
        <div class="trust-title">Berdampak Nyata</div>
        <div class="trust-desc">Langsung menyentuh penerima manfaat</div>
      </div>
    </div>
  </div>

  <!-- ─── FAQ ─── -->
  <div class="section">
    <div class="section-header">
      <div class="section-title">Pertanyaan Umum</div>
    </div>
    <?php foreach ($faqs as $faq): ?>
    <div class="faq-item">
      <button class="faq-trigger" data-faq>
        <span class="faq-q"><?= htmlspecialchars($faq['q']) ?></span>
        <span class="faq-icon">+</span>
      </button>
      <div class="faq-panel" data-faq-panel>
        <div class="faq-answer"><?= htmlspecialchars($faq['a']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ─── CTA BOTTOM ─── -->
  <div class="spacer-16"></div>
  <div class="cta-bottom">
    <div class="cta-bottom-title">Satu Donasi Bisa Membuka Jalan Harapan</div>
    <div class="cta-bottom-sub">Bergabung bersama ribuan donatur yang sudah mempercayakan sedekah mereka kepada kami.</div>
    <div class="cta-bottom-actions">
      <a href="<?= BASE_URL ?>/donasi" class="btn-cta-white">Donasi Sekarang</a>
      <a href="https://wa.me/<?= htmlspecialchars($admin_wa) ?>" target="_blank" rel="noopener" class="btn-cta-ghost">Hubungi Admin</a>
    </div>
  </div>
  <div class="spacer-24"></div>

  <!-- ─── BOTTOM NAV ─── -->
  <nav class="bottom-nav">
    <a href="<?= BASE_URL ?>/" class="nav-item active">
      <i class="bi bi-house-fill"></i>
      <span>Beranda</span>
    </a>
    <a href="<?= BASE_URL ?>/program" class="nav-item">
      <i class="bi bi-grid"></i>
      <span>Program</span>
    </a>
    <a href="<?= BASE_URL ?>/donasi" class="nav-fab">
      <div class="nav-fab-inner"><i class="bi bi-heart"></i></div>
      <span>Donasi</span>
    </a>
    <a href="<?= BASE_URL ?>/berita" class="nav-item">
      <i class="bi bi-newspaper"></i>
      <span>Berita</span>
    </a>
    <a href="<?= BASE_URL ?>/profil" class="nav-item">
      <i class="bi bi-person"></i>
      <span>Profil</span>
    </a>
  </nav>

</div><!-- /page-wrap -->

<script>
(function(){
  // ─── HERO SLIDER ───
  const slides = document.querySelectorAll('[data-slide]');
  const dots   = document.querySelectorAll('[data-dot]');
  let idx = 0, timer;

  function goTo(n){
    slides[idx].classList.remove('active');
    dots[idx]?.classList.remove('active');
    idx = (n + slides.length) % slides.length;
    slides[idx].classList.add('active');
    dots[idx]?.classList.add('active');
  }

  dots.forEach(dot => {
    dot.addEventListener('click', () => {
      clearInterval(timer);
      goTo(+dot.dataset.dot);
      timer = setInterval(() => goTo(idx + 1), 4500);
    });
  });

  if (slides.length > 1) {
    timer = setInterval(() => goTo(idx + 1), 4500);
  }

  // ─── FAQ ───
  document.querySelectorAll('[data-faq]').forEach(btn => {
    btn.addEventListener('click', () => {
      const panel = btn.parentElement.querySelector('[data-faq-panel]');
      const icon  = btn.querySelector('.faq-icon');
      const open  = panel.classList.contains('open');

      document.querySelectorAll('[data-faq-panel].open').forEach(p => {
        p.classList.remove('open');
        p.previousElementSibling?.querySelector('.faq-icon') && (p.previousElementSibling.querySelector('.faq-icon').textContent = '+');
      });

      if (!open) {
        panel.classList.add('open');
        icon.textContent = '−';
      }
    });
  });

  // ─── HIGHLIGHT ACTIVE NAV ───
  const path = window.location.pathname;
  document.querySelectorAll('.nav-item, .nav-fab').forEach(item => {
    const href = item.getAttribute('href') || '';
    if (href !== '<?= BASE_URL ?>/' && path.startsWith(href.replace('<?= BASE_URL ?>', ''))) {
      document.querySelectorAll('.nav-item.active').forEach(a => a.classList.remove('active'));
      item.classList.add('active');
    }
  });
})();
</script>
</body>
</html>