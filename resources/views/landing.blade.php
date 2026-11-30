<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#142e24">
<meta name="description" content="SIAGA K3 — Sistem Inspeksi Alat & Garda Alat K3 menghubungkan inspeksi peralatan dan kesiapan tanggap darurat dalam satu sistem informasi keselamatan kerja.">
<title>SIAGA K3 — Sistem Inspeksi Alat & Garda Aman K3</title>
<link rel="preload" href="/images/landing/hero-illustration.svg?v=3" as="image" fetchpriority="high">
<link rel="preload" href="/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin><link rel="stylesheet" href="/landing.css?v=8">
<script>document.documentElement.classList.add('js-motion')</script><script src="/landing.js?v=4" defer></script>
@include('shared-experience')
<style>
.header-login {
    background: #ffc83d !important;
    color: #17302f !important;
    border-color: #ffc83d !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 16px rgba(255, 200, 61, 0.35);
}
.header-login:hover {
    background: #fbd97c !important;
    color: #102929 !important;
    transform: translateY(-2px);
}
.hero-bottom-custom {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    width: 100%;
}
.hero-bottom-left {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.hero-bottom-left .hero-caption-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #bcd5d5;
    text-transform: uppercase;
}
.hero-bottom-left .hero-caption-desc {
    font-size: 13px;
    color: #ffffff;
    font-weight: 500;
}
.hero-bottom-right {
    display: flex;
    align-items: center;
    gap: 20px;
}
.hero-bottom-right .quiet-link {
    font-size: 12px;
    font-weight: 600;
    color: #ffc83d;
}
</style>
</head>
<body>
@php($workspace=auth()->check()?'/dashboard':'/login')
<a class="skip" href="#tentang">Lewati ke konten</a>
<div class="reading-progress" aria-hidden="true"></div>
<header class="site-header">
<a class="site-brand" href="/" aria-label="SIAGA K3 beranda"><span class="brand-symbol"><x-logo size="44"/></span><span>SIAGA K3<small>SISTEM INSPEKSI ALAT & GARDA AMAN K3</small></span></a>
<nav class="desktop-links" aria-label="Navigasi halaman"><span class="nav-indicator" aria-hidden="true"></span><a href="#tentang">Tentang</a><a href="#kesiapan">Kesiapan K3</a><a href="#fitur">Fitur sistem</a><a href="#cara-kerja">Cara kerja</a></nav>
<div class="header-actions"><a class="header-login" href="{{ $workspace }}">@auth Ruang kerja @else Masuk sistem @endauth <x-icon name="external" size="15"/></a><details class="mobile-navigation"><summary aria-label="Buka navigasi"><x-icon name="menu" size="23"/></summary><nav aria-label="Navigasi ponsel"><a href="#tentang">Tentang SIAGA K3</a><a href="#kesiapan">Kesiapan K3</a><a href="#fitur">Fitur sistem</a><a href="#cara-kerja">Cara kerja</a><a href="{{ $workspace }}">Masuk ruang kerja <x-icon name="arrow" size="17"/></a></nav></details></div>
</header>
<main>
<section class="zoom-hero" aria-labelledby="hero-heading">
<div class="hero-stage">
<div class="hero-visual"><img src="/images/landing/hero-illustration.svg?v=3" alt="Ilustrasi dua petugas K3 dengan helm dan rompi keselamatan meninjau data inspeksi pada tablet di area produksi." width="1600" height="900" fetchpriority="high"><div class="hero-shade"></div></div>
<div class="hero-copy page-width"><div class="eyebrow light"><span class="status-light"></span> SISTEM DIGITALISASI INSPEKSI PROTEKSI TANGGAP DARURAT</div><h1 id="hero-heading">Setiap langkah<br><em style="color:#ffc83d;font-style:italic">aman.</em> Setiap<br>risiko terkendali<span class="lime">.</span></h1><p>Hubungkan kepedulian dengan tindakan.<br>Kelola inspeksi dan jaga kesiapan<br class="desktop-break"> tempat kerja dalam satu ruang digital.</p></div>
<div class="hero-bottom page-width">
    <div class="hero-bottom-custom">
        <div class="hero-bottom-left">
            <span class="hero-caption-title">People first, safety always</span>
            <span class="hero-caption-desc">Kesiapan alat dan kepedulian kita mencegah insiden kerja.</span>
        </div>
        <div class="hero-bottom-right">
            <a href="#tentang" class="quiet-link">Kenali lebih dekat <x-icon name="arrow" size="16" class="down-arrow"/></a>
            <span class="hero-index">01 — 05</span>
        </div>
    </div>
</div>
</div>
</section>
<section class="intro-section" id="tentang">
<div class="page-width">
<div class="section-topline"><span class="eyebrow">01 / KEPEDULIAN YANG TERHUBUNG</span><span class="section-caption">Dirancang untuk ritme kerja di lapangan.</span></div>
<div class="manifesto"><div class="manifesto-label"><span class="orbit-symbol"><x-icon name="shield" size="40"/></span><p>Keselamatan adalah<br>tanggung jawab bersama.</p></div><div><h2 class="highlight-text" data-highlight>Lingkungan kerja yang aman dimulai dari kepedulian, diperkuat oleh kesiapan proteksi, dan dijaga melalui tindakan.</h2><p class="intro-description">SIAGA K3 membantu tim HSE, inspektor, dan penanggung jawab area mengelola informasi keselamatan secara terstruktur. Agar setiap pemeriksaan tercatat dan setiap temuan mendapat perhatian.</p></div></div>
<div class="scope-strip"><div><strong>08<span> kategori</span></strong><p>Peralatan & fasilitas tanggap darurat</p></div><div><strong>04<span> peran</span></strong><p>Kolaborasi dengan akses yang terarah</p></div><div><strong><x-icon name="qr" size="36"/> QR<span> akses</span></strong><p>Informasi peralatan dari lapangan</p></div><a href="#fitur" class="round-link" aria-label="Lihat fitur sistem"><x-icon name="arrow" size="23"/></a></div>
</div>
</section>
<section class="readiness-photo parallax-section" id="kesiapan" aria-labelledby="readiness-title">
<div class="parallax-image" data-parallax="0.16"><img src="/images/landing/inspection-illustration.svg?v=3" alt="Ilustrasi inspektor K3 memeriksa manometer alat pemadam api ringan di koridor." loading="lazy" decoding="async" width="1600" height="900"></div><div class="photo-shade"></div>
<div class="photo-layout page-width"><div class="photo-tag"><span>02 / KESIAPAN TANGGAP DARURAT</span><x-icon name="shield" size="20"/></div><div class="photo-copy"><span class="eyebrow light">DETAIL KECIL. PERAN BESAR.</span><h2 id="readiness-title">Siap sebelum<br><em>dibutuhkan.</em></h2><p>Kondisi perangkat proteksi kebakaran, perlengkapan regu pemadam, hingga fasilitas P3K perlu dipastikan kelayakannya sebelum keadaan darurat terjadi.</p></div><div class="photo-caption"><span>INSPEKSI RUTIN / PROTEKSI KEBAKARAN</span><span>Periksa. Catat. Tindak lanjuti.</span></div></div>
</section>
<section class="features-section" id="fitur">
<div class="page-width">
<div class="section-topline"><span class="eyebrow">03 / SATU SISTEM, SALING TERHUBUNG</span><span class="section-caption">Dari pemeriksaan hingga tindak lanjut.</span></div>
<div class="features-layout">
<div class="features-intro"><h2>Lebih dekat<br>dengan kondisi<br><em>di lapangan.</em></h2><p>Informasi yang jelas membantu tim menentukan langkah berikutnya.</p><figure class="feature-photo parallax-section"><div class="parallax-image" data-parallax="0.1"><img src="/images/landing/qr-illustration.svg?v=3" alt="Ilustrasi pemindaian QR pada kotak P3K menggunakan ponsel." loading="lazy" decoding="async" width="1450" height="1000"></div><figcaption><x-icon name="shield" size="17"/> TERHUBUNG UNTUK LEBIH SIAP</figcaption></figure></div>
<div class="feature-stories">
<article class="feature-story" data-scroll-feature><div class="story-heading"><span>01</span><x-icon name="clipboard" size="24"/></div><h3>Inspeksi yang<br>terdokumentasi.</h3><p>Checklist untuk APAR & APAB, Hidran, Kotak P3K, Ruang P3K, Emergency exit, Emergency response cabinet, Safety shower, Eyewash. Simpan hasil pemeriksaan dan temukan kembali riwayatnya.</p><details><summary>Jelajahi inspeksi <x-icon name="plus" size="17"/></summary><div>Identitas inventaris, jadwal pemeriksaan, dokumentasi pendukung, dan hasil inspeksi tersimpan dalam satu sistem. Akses pengisian mengikuti peran petugas.</div></details></article>
<article class="feature-story" data-scroll-feature><div class="story-heading"><span>02</span><x-icon name="medical" size="24"/></div><h3>Persediaan yang<br>terpantau.</h3><p>Catat stok masuk dan keluar P3K, lihat ketersediaan, dan perhatikan tanggal kedaluwarsa. Setiap mutasi memiliki riwayat yang dapat ditelusuri.</p><details><summary>Lihat pengelolaan P3K <x-icon name="plus" size="17"/></summary><div>Pengambilan dicatat melalui akses QR kotak P3K. HSE dapat mengelola mutasi persediaan.</div></details></article>
<article class="feature-story" data-scroll-feature><div class="story-heading"><span>03</span><x-icon name="folder" size="24"/></div><h3>Informasi yang<br>mudah diakses.</h3><p>Dashboard pemantauan dan dokumen SOP membantu seluruh peran bekerja dari informasi yang terpusat.</p><details><summary>Kenali akses pengguna <x-icon name="plus" size="17"/></summary><div>HSE mengelola sistem, inspektor melakukan pemeriksaan, head area menindaklanjuti temuan, dan manajemen memantau kinerja K3.</div></details></article>
</div>
</div></div>
</section>
<section class="workflow-section" id="cara-kerja"><div class="page-width">
<div class="section-topline"><span class="eyebrow">04 / SEDERHANA UNTUK DIGUNAKAN</span><x-icon name="qr" size="25"/></div>
<div class="workflow-title"><h2>Dari lapangan,<br><em>ke tindakan.</em></h2><p>Tiga langkah untuk menghubungkan kondisi nyata dengan informasi yang bisa ditindaklanjuti.</p></div>
<div class="workflow-grid">
<article><div class="step-top"><span>01</span><x-icon name="qr" size="28"/></div><h3>Pindai & kenali.</h3><p>Scan QR pada peralatan untuk membuka identitas, lokasi, dan status inspeksi.</p></article>
<article><div class="step-top"><span>02</span><x-icon name="clipboard" size="28"/></div><h3>Periksa & catat.</h3><p>Isi inspeksi melalui akun petugas atau periksa kondisi kesiapan peralatan di lapangan.</p></article>
<article><div class="step-top"><span>03</span><x-icon name="check" size="28"/></div><h3>Pantau & tindak lanjuti.</h3><p>Tinjau laporan dan dokumentasikan tindakan bersama penanggung jawab area.</p></article>
</div></div></section>
<section class="closing-section" id="mulai"><div class="page-width"><div class="closing-top"><span class="eyebrow light">05 / MULAI DARI SEKARANG</span><span class="closing-star" aria-hidden="true">✳</span></div><h2>Satu pemeriksaan.<br>Satu tindakan.<br><em>Satu waktu</em></h2><div class="closing-bottom"><p>Bangun kebiasaan baik di setiap area kerja. Pastikan proteksi selalu siap dan setiap temuan segera tertangani.</p><a href="{{ $workspace }}" class="pill-button">Masuk SIAGA K3 <span><x-icon name="arrow" size="22"/></span></a></div></div></section>
</main>
<footer class="site-footer"><div class="page-width"><div class="footer-main"><a class="site-brand" href="/"><span class="brand-symbol"><x-logo size="42"/></span><span>SIAGA K3<small>SISTEM INSPEKSI ALAT & GARDA AMAN K3</small></span></a><p>Sistem digitalisasi inspeksi proteksi tanggap darurat.</p><div><a href="{{ $workspace }}">Ruang kerja <x-icon name="external" size="13"/></a><a href="#tentang">Kembali ke atas <x-icon name="arrow" size="13" class="up-arrow"/></a></div></div><div class="footer-bottom"><span>&copy; {{ date('Y') }} SIAGA K3 · Prototipe penelitian</span><span>Sistem Inspeksi Alat & Garda Aman K3.</span></div></div></footer>
</body></html>
