<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#142e24">
<title>@yield('title') · SIAGA K3</title>
<link rel="stylesheet" href="/app.css?v=14">
<link rel="stylesheet" href="/auth.css?v=13">
@include('shared-experience')
<style>
.auth-story {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.auth-story-body {
    margin-top: 28px;
}
.auth-story-body h1 {
    margin: 14px 0 10px;
}
.auth-story-body p {
    color: #cddcdc;
    font-size: 13.5px;
    line-height: 1.75;
    max-width: 440px;
    margin: 0;
}
.auth-pillars {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin: 24px 0 auto;
}
.auth-pillar-card {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 13px 16px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    backdrop-filter: blur(8px);
}
.auth-pillar-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(244, 180, 26, 0.14);
    border: 1px solid rgba(244, 180, 26, 0.3);
    color: #F4B41A;
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.auth-pillar-text b {
    display: block;
    font-size: 13px;
    color: #ffffff;
    font-weight: 650;
    margin-bottom: 3px;
}
.auth-pillar-text small {
    display: block;
    font-size: 11.5px;
    line-height: 1.5;
    color: #c2d4d4;
}
.auth-mobile-chips {
    display: none;
}
.auth-story-foot {
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
}
@media (max-width: 700px) {
    .auth-story {
        height: auto !important;
        min-height: 0 !important;
        padding: 20px 18px !important;
    }
    .auth-story-body {
        margin-top: 16px;
    }
    .auth-story-body h1 {
        font-size: 26px !important;
        margin: 10px 0 6px !important;
    }
    .auth-story-body p {
        display: block !important;
        font-size: 12px;
        line-height: 1.55;
    }
    .auth-pillars {
        display: none !important;
    }
    .auth-mobile-chips {
        display: flex !important;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 14px;
    }
    .auth-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        font-size: 10.5px;
        font-weight: 600;
        color: #f4f7f7;
        white-space: nowrap;
    }
    .auth-chip svg {
        color: #F4B41A;
    }
}
</style>
</head>
<body class="auth-page">
<div class="auth-shell">
    <aside class="auth-story">
        <div>
            <a class="auth-brand" href="/">
                <x-logo size="46"/>
                <span>SIAGA K3<small>SISTEM INSPEKSI ALAT & GARDA AMAN K3</small></span>
            </a>

            <div class="auth-story-body">
                <span class="auth-kicker">KESELAMATAN DALAM SETIAP LANGKAH</span>
                <h1>Siap sebelum dibutuhkan.</h1>
                <p>SIAGA K3 mendigitalkan inspeksi peralatan proteksi kebakaran dan tanggap darurat agar tempat kerja tetap andal, aman, dan siaga setiap saat.</p>
            </div>

            {{-- Komponen Desktop: 3 Kartu Pilar Fitur (Glassmorphism Mini-Cards) --}}
            <div class="auth-pillars">
                <div class="auth-pillar-card">
                    <div class="auth-pillar-icon"><x-icon name="qr" size="18"/></div>
                    <div class="auth-pillar-text">
                        <b>Inspeksi Proteksi Terjadwal</b>
                        <small>Pemantauan berkala APAR, APAB, Hidran, P3K, dan Emergency Response Cabinet.</small>
                    </div>
                </div>
                <div class="auth-pillar-card">
                    <div class="auth-pillar-icon"><x-icon name="alert" size="18"/></div>
                    <div class="auth-pillar-text">
                        <b>Pelaporan Bahaya Lapangan</b>
                        <small>Pencatatan cepat temuan unsafe action &amp; unsafe condition lengkap dengan bukti foto.</small>
                    </div>
                </div>
                <div class="auth-pillar-card">
                    <div class="auth-pillar-icon"><x-icon name="check" size="18"/></div>
                    <div class="auth-pillar-text">
                        <b>Tindak Lanjut &amp; Rekam Jejak</b>
                        <small>Pantau status penyelesaian temuan hingga tuntas dalam satu dasbor terpusat.</small>
                    </div>
                </div>
            </div>

            {{-- Komponen Mobile: Baris Lencana Fitur Horizontal (Compact Pills) --}}
            <div class="auth-mobile-chips">
                <span class="auth-chip"><x-icon name="qr" size="13"/> Inspeksi QR</span>
                <span class="auth-chip"><x-icon name="alert" size="13"/> Lapor Bahaya</span>
                <span class="auth-chip"><x-icon name="check" size="13"/> Pantau Tindak Lanjut</span>
            </div>
        </div>

        <div class="auth-story-foot">
            <span>01 — KESELAMATAN DALAM SETIAP LANGKAH</span>
            <span>SIAGA K3 © {{ date('Y') }}</span>
        </div>
    </aside>

    <main class="auth-main" id="auth-content">
        <nav class="auth-top">
            <a href="/"><x-icon name="back" size="16"/> Halaman utama</a>
            <span>SIAGA WORKSPACE</span>
        </nav>
        <div class="auth-content">@yield('content')</div>
        <footer class="auth-foot"><x-icon name="shield" size="15"/> Akses sesuai peran. Keselamatan untuk semua.</footer>
    </main>
</div>
<div class="magnetic-ring" aria-hidden="true"></div>
</body>
</html>
