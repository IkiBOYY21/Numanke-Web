<?php
require_once __DIR__ . '/content_manager.php';
$site_settings = get_site_settings();
$wa_num = $site_settings['wa_order'] ?? '62882006236802';
$wa_display = $site_settings['wa_order_display'] ?? '+62 882-0062-36802';

// Cek Jam Operasional Otomatis (WIB: 10.00 – 21.00 WIB)
date_default_timezone_set('Asia/Jakarta');
$jam_sekarang = (int)date('G');
$menit_sekarang = (int)date('i');
$total_menit = ($jam_sekarang * 60) + $menit_sekarang;

// Jam operasional default 10:00 s/d 21:00 WIB
$buka_jam = 10;
$tutup_jam = 21;
$hours_setting = $site_settings['open_hours'] ?? ($site_settings['operational_hours'] ?? '');
if (!empty($hours_setting)) {
    if (preg_match('/(\d{1,2})[:.](\d{2})\s*[-–]\s*(\d{1,2})[:.](\d{2})/i', $hours_setting, $m_jam)) {
        $buka_jam = (int)$m_jam[1];
        $tutup_jam = (int)$m_jam[3];
    }
}
$is_open = ($total_menit >= ($buka_jam * 60) && $total_menit < ($tutup_jam * 60));

// Konfigurasi SEO Dinamis per Halaman
$current_script = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$seo_map = [
    'index.php' => [
        'title' => 'Numanke - Spesial Ayam Brongot & Geprek Sekaran UNNES Semarang',
        'desc' => 'Nikmati Ayam Brongot marinasi 12 jam dibakar arang batok, Ayam Geprek, Krispi Lava & Rongot Freeze di Sekaran, dekat UNNES Semarang. Pesan online sekarang!',
        'canonical' => 'https://numanke.id/',
        'robots' => 'index, follow'
    ],
    'order.php' => [
        'title' => 'Menu & Pesan Online - Numanke Spesial Ayam Brongot Semarang',
        'desc' => 'Daftar menu lengkap Numanke: Geprek Series, Ayam Brongot, Dewata Series, Krispi Lava Series, Rongot Freeze, Frozen & Minuman. Pilih level pedas 1-5 dan pesan via WhatsApp.',
        'canonical' => 'https://numanke.id/order.php',
        'robots' => 'index, follow'
    ],
    'about.php' => [
        'title' => 'Cerita Kami & Filosofi Dapur - Numanke Ayam Brongot Semarang',
        'desc' => 'Kisah perjalanan dan filosofi Srawung di balik racikan bumbu rempah 12 jam Ayam Brongot Numanke di Sekaran, Gunungpati, Semarang.',
        'canonical' => 'https://numanke.id/about.php',
        'robots' => 'index, follow'
    ],
    'contact.php' => [
        'title' => 'Lokasi, Jam Buka & Kontak WhatsApp - Numanke Sekaran Semarang',
        'desc' => 'Kunjungi Resto Numanke di Jl. Pete Sel. No.18, Sekaran, Gunungpati, Semarang (dekat UNNES). Buka setiap hari 10.00 - 21.00 WIB. Hubungi via WhatsApp untuk pesan antar & kritik saran.',
        'canonical' => 'https://numanke.id/contact.php',
        'robots' => 'index, follow'
    ],
    'checkout.php' => [
        'title' => 'Checkout Pesanan - Numanke',
        'desc' => 'Selesaikan pemesanan online Numanke.',
        'canonical' => 'https://numanke.id/order.php',
        'robots' => 'noindex, nofollow'
    ]
];

$seo_active = $seo_map[$current_script] ?? $seo_map['index.php'];
$meta_title = $page_title ?? $seo_active['title'];
$meta_desc = $page_desc ?? $seo_active['desc'];
$meta_canonical = $seo_active['canonical'];
$meta_robots = $seo_active['robots'];
$meta_image = 'https://numanke.id/assets/images/bg-headingweb.png';
$schema_rating = preg_replace('/[^0-9.]/', '', $site_settings['google_rating'] ?? '4.9') ?: '4.9';
$schema_rev_count = preg_replace('/[^0-9]/', '', $site_settings['google_review_count'] ?? '1500') ?: '1500';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($meta_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta name="keywords" content="Numanke, Ayam Brongot, Ayam Geprek Semarang, Kuliner UNNES Sekaran, Ayam Bakar Arang, Krispi Lava Numanke, Rongot Freeze">
    <meta name="robots" content="<?php echo htmlspecialchars($meta_robots); ?>">
    <meta name="theme-color" content="#c92a2a">
    <link rel="canonical" href="<?php echo htmlspecialchars($meta_canonical); ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="64x64" href="favicon.png?v=2">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/images/favicon.png?v=2">
    <link rel="apple-touch-icon" href="assets/images/favicon.png?v=2">

    <!-- Open Graph / WhatsApp / Facebook -->
    <meta property="og:type" content="restaurant">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Numanke - Spesial Ayam Brongot">
    <meta property="og:title" content="<?php echo htmlspecialchars($meta_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($meta_canonical); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($meta_image); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($meta_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($meta_image); ?>">

    <!-- Schema.org JSON-LD (Local SEO Restaurant) -->
    <script type="application/ld+json">
    <?php echo json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Restaurant',
        'name' => 'Numanke - Spesial Ayam Brongot',
        'url' => 'https://numanke.id/',
        'logo' => 'https://numanke.id/assets/images/logo%20numanke.png',
        'image' => $meta_image,
        'description' => $seo_map['index.php']['desc'],
        'telephone' => '+' . preg_replace('/[^0-9]/', '', $wa_num),
        'servesCuisine' => ['Indonesian', 'Ayam Brongot', 'Ayam Geprek', 'Ayam Krispi Lava'],
        'priceRange' => 'Rp 10.000 - Rp 49.000',
        'hasMenu' => 'https://numanke.id/order.php',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Pete Sel. No.18, Sekaran',
            'addressLocality' => 'Kec. Gunungpati, Kota Semarang',
            'addressRegion' => 'Jawa Tengah',
            'postalCode' => '50229',
            'addressCountry' => 'ID'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -7.05051,
            'longitude' => 110.39523
        ],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => sprintf('%02d:00', $buka_jam),
            'closes' => sprintf('%02d:00', $tutup_jam)
        ]],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => $schema_rating,
            'reviewCount' => $schema_rev_count
        ],
        'sameAs' => [
            'https://maps.app.goo.gl/pUsozMPFmmzPKZFHA'
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
    </script>

    <!-- Fonts: Playfair Display (Serif) & Plus Jakarta Sans (Modern Clean) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom Theme Stylesheet (Auto Cache Busting) -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<!-- TOP ANNOUNCEMENT BAR (DENGAN INDIKATOR STATUS BUKA / TUTUP REALTIME - TAMPIL DI MOBILE & DESKTOP) -->
<div class="top-bar-announcement">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-1">
        <div class="d-flex align-items-center gap-2 mx-auto mx-md-0">
            <span class="live-dot-pulse <?php echo $is_open ? 'open' : 'closed'; ?>"></span>
            <?php if ($is_open): ?>
                <span class="badge" style="background: rgba(34, 197, 94, 0.25); color: #4ade80; font-size: 0.72rem; padding: 2px 8px; border-radius: 12px; font-weight: 800; border: 1px solid rgba(74, 222, 128, 0.4); letter-spacing: 0.04em;">BUKA</span>
                <span class="d-inline d-md-none" style="font-size: 0.78rem;">Buka: 10.00 – 21.00 WIB</span>
                <span class="d-none d-md-inline">🔥 Buka Setiap Hari: 10.00 – 21.00 WIB • Menerima Pesanan Partai / Katering Kampus UNNES & Sekitarnya!</span>
            <?php else: ?>
                <span class="badge" style="background: rgba(239, 68, 68, 0.25); color: #f87171; font-size: 0.72rem; padding: 2px 8px; border-radius: 12px; font-weight: 800; border: 1px solid rgba(248, 113, 113, 0.4); letter-spacing: 0.04em;">TUTUP</span>
                <span class="d-inline d-md-none" style="font-size: 0.78rem;">Sedang Tutup (Buka 10.00 – 21.00 WIB)</span>
                <span class="d-none d-md-inline">Resto Sedang Tutup (Jam Operasional: 10.00 – 21.00 WIB) • Pesanan akan diproses saat resto kembali buka</span>
            <?php endif; ?>
        </div>
        <div class="d-none d-md-flex align-items-center gap-3">
            <a href="https://wa.me/<?php echo htmlspecialchars($wa_num); ?>" target="_blank" class="text-white-50 text-decoration-none hover-white" style="transition: color 0.2s;">
                <i class="fa-brands fa-whatsapp text-success me-1"></i> WhatsApp: <?php echo htmlspecialchars($wa_display); ?>
            </a>
        </div>
    </div>
</div>

<!-- ============================================================
     NAVBAR – Simple & Elegant (Red, White, Gold)
     ============================================================ -->
<nav class="navbar navbar-expand-lg navbar-numanke">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand-logo" href="index.php">
            <img src="assets/images/logo numanke.png" alt="Logo Numanke">
            <div class="navbar-brand-title">
                Numanke<span>.</span>
            </div>
        </a>

        <!-- Mobile Action Buttons -->
        <div class="d-flex align-items-center d-lg-none ms-auto gap-2">
            <button type="button" class="btn-nav-cart" onclick="openNavbarCart()" aria-label="Buka Keranjang">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-badge-dot" id="navCartCountMobile" style="display: none;">0</span>
            </button>
            <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <i class="fa-solid fa-bars fs-4 text-dark"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 my-3 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link nav-link-numanke" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-numanke" href="order.php">Menu & Pesan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-numanke" href="about.php">Cerita Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-numanke" href="contact.php">Kontak</a>
                </li>
                
                <!-- Desktop CTA: Pesan Online -->
                <li class="nav-item ms-lg-3">
                    <a href="order.php" class="btn-numanke-primary">
                        <i class="fa-solid fa-utensils"></i> Pesan Online
                    </a>
                </li>

                <!-- Desktop Cart -->
                <li class="nav-item ms-lg-2 d-none d-lg-block">
                    <button type="button" class="btn-nav-cart" onclick="openNavbarCart()" aria-label="Buka Keranjang">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="cart-badge-dot" id="navCartCountDesktop" style="display: none;">0</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Cart Update Script -->
<script>
    function openNavbarCart() {
        const modalEl = document.getElementById('checkoutModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        } else {
            window.location.href = 'order.php?open_cart=1';
        }
    }

    function syncNavbarCartBadge() {
        let keranjang = JSON.parse(localStorage.getItem('numanke_cart')) || [];
        let countDesktop = document.getElementById('navCartCountDesktop');
        let countMobile = document.getElementById('navCartCountMobile');
        let totalQty = keranjang.reduce((sum, item) => sum + item.qty, 0);

        [countDesktop, countMobile].forEach(el => {
            if (!el) return;
            if (totalQty > 0) {
                el.style.display = 'flex';
                el.innerText = totalQty;
            } else {
                el.style.display = 'none';
            }
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        syncNavbarCartBadge();
        window.addEventListener('storage', syncNavbarCartBadge);
    });
</script>

<!-- Bootstrap & AOS Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
