<?php
$page_title       = isset($meta['title']) ? $meta['title'] : 'PaperOn – Thermal Paper Rolls & Labels';
$page_description = isset($meta['description']) ? $meta['description'] : 'Premium 55 GSM and 72 GSM thermal paper rolls, KOT rolls, and barcode labels for retail, hospitality, and logistics businesses across India.';
$page_canonical   = isset($meta['canonical']) ? $meta['canonical'] : base_url();
$og_title         = isset($meta['og_title']) ? $meta['og_title'] : $page_title;
$og_description   = isset($meta['og_description']) ? $meta['og_description'] : $page_description;
$og_image         = isset($meta['og_image']) ? $meta['og_image'] : base_url('assets/images/baner_photo_.webp');
$csrf_name        = $this->security->get_csrf_token_name();
$csrf_hash        = $this->security->get_csrf_hash();
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#F0522A">
        <title><?php echo html_escape($page_title); ?></title>
        <meta name="description" content="<?php echo html_escape($page_description); ?>">
        <link rel="canonical" href="<?php echo html_escape($page_canonical); ?>">

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="PaperOn">
        <meta property="og:title" content="<?php echo html_escape($og_title); ?>">
        <meta property="og:description" content="<?php echo html_escape($og_description); ?>">
        <meta property="og:image" content="<?php echo html_escape($og_image); ?>">
        <meta property="og:url" content="<?php echo html_escape($page_canonical); ?>">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?php echo html_escape($og_title); ?>">
        <meta name="twitter:description" content="<?php echo html_escape($og_description); ?>">
        <meta name="twitter:image" content="<?php echo html_escape($og_image); ?>">

        <meta name="csrf-token-name" content="<?php echo html_escape($csrf_name); ?>">
        <meta name="csrf-token-hash" content="<?php echo html_escape($csrf_hash); ?>">

        <!-- Favicon - PaperOn Logo -->
        <link rel="icon" type="image/svg+xml" href="<?php echo base_url('assets/images/paperon-favicon.svg'); ?>">
        <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url('assets/images/favicon-32x32.png'); ?>">
        <link rel="shortcut icon" href="<?php echo base_url('assets/images/favicon.ico'); ?>">
        <link rel="apple-touch-icon" href="<?php echo base_url('assets/images/paperon-favicon.svg'); ?>">
        <meta name="msapplication-TileColor" content="#ffffff">

        <link rel="preconnect" href="https://cdn-uicons.flaticon.com" crossorigin>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
        <link rel="preload" href="<?php echo base_url('assets/fonts/poppins/Poppins-Regular.ttf'); ?>" as="font" type="font/ttf" crossorigin>
        <link rel="preload" href="<?php echo base_url('assets/fonts/poppins/Poppins-SemiBold.ttf'); ?>" as="font" type="font/ttf" crossorigin>
        <link rel="preload" href="<?php echo base_url('assets/fonts/poppins/Poppins-Bold.ttf'); ?>" as="font" type="font/ttf" crossorigin>
        <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
        <?php $style_css_ver = file_exists(FCPATH . 'assets/css/style.css') ? filemtime(FCPATH . 'assets/css/style.css') : '1'; ?>
        <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css?v=' . $style_css_ver); ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/plugins/owl-carousel/owl.carousel.min.css'); ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/plugins/owl-carousel/owl.theme.default.min.css'); ?>">
        <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
        <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.1.0/uicons-brands/css/uicons-brands.css">
    </head>

    <body>
        <?php $current_uri = strtolower(trim((string) uri_string(), '/')); ?>
        <div class="top-utility-bar" aria-label="PaperOn Business Highlights and Contact">
            <div class="top-utility-shell">
                <div class="top-utility-marquee" aria-label="Business Highlights">
                    <div class="top-utility-track">
                        <div class="top-utility-group">
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">✓</span> Wholesale Pricing</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">✓</span> Pan-India Dispatch</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">✓</span> GST Billing</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">📍</span> Vesu, Surat</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">✓</span> Wholesale Pricing</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">✓</span> Pan-India Dispatch</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">✓</span> GST Billing</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                            <span class="top-utility-item"><span class="top-utility-check" aria-hidden="true">📍</span> Vesu, Surat</span>
                            <span class="top-utility-dot" aria-hidden="true">•</span>
                        </div>
                        <div class="top-utility-group" aria-hidden="true">
                            <span class="top-utility-item"><span class="top-utility-check">✓</span> Wholesale Pricing</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">✓</span> Pan-India Dispatch</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">✓</span> Wholesale Pricing</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">📍</span> Vesu, Surat</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">✓</span> GST Billing</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">✓</span> Pan-India Dispatch</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">✓</span> Wholesale Pricing</span>
                            <span class="top-utility-dot">•</span>
                            <span class="top-utility-item"><span class="top-utility-check">📍</span> Vesu, Surat</span>
                            <span class="top-utility-dot">•</span>
                        </div>
                    </div>
                </div>
                <div class="top-utility-contact">
                    <a href="mailto:paperonindia@gmail.com" class="top-utility-link">paperonindia@gmail.com</a>
                    <span class="top-utility-sep" aria-hidden="true">|</span>
                    <a href="tel:+919695816979" class="top-utility-link">+91 96958 16979</a>
                </div>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg topnav p-0" aria-label="Main navigation">
            <div class="container py-2">
                <a href="<?php echo base_url(); ?>" class="navbar-brand">
                    <img src="<?php echo base_url('assets/images/logo-dark.webp'); ?>" alt="PaperOn Rolls &amp; Labels Logo" class="logo" width="156" height="52">
                </a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="<?php echo base_url('#use_cases'); ?>" class="nav-item nav-link">Use Cases</a>
                        <a href="<?php echo base_url('#categories'); ?>" class="nav-item nav-link">Categories</a>
                        <a href="<?php echo base_url('#products'); ?>" class="nav-item nav-link">Products</a>
                        <a href="<?php echo base_url('#testimonial'); ?>" class="nav-item nav-link">Testimonials</a>
                        <a href="<?php echo base_url('#clients'); ?>" class="nav-item nav-link">Clients</a>
                        <a href="<?php echo base_url('About'); ?>" class="nav-item nav-link<?php echo ($current_uri === 'about') ? ' active' : ''; ?>">About Us</a>
                    </div>
                    <div class="navbar-nav">
                        <a href="<?php echo base_url('Contact'); ?>" class="btn btn-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </nav>
