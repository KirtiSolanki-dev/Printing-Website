<?php
$pageTitle = $pageTitle ?? 'Indu Printers';
$pageCss = $pageCss ?? 'css/index.css';
$activePage = $activePage ?? '';
$loadRemixIcon = $loadRemixIcon ?? false;
$showPreloader = $showPreloader ?? false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<?php if ($loadRemixIcon): ?>
    <!-- RemixIcon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
<?php endif; ?>

<?php if (!empty($preconnectMaps)): ?>
    <!-- Preconnect for faster Google Maps loading -->
    <link rel="preconnect" href="https://www.google.com">
    <link rel="preconnect" href="https://maps.googleapis.com">
    <link rel="preconnect" href="https://maps.gstatic.com" crossorigin>
<?php endif; ?>

    <!-- Page CSS -->
    <link rel="stylesheet" href="<?= htmlspecialchars($pageCss) ?>">
</head>

<body>

<?php if ($showPreloader): ?>
    <!-- CMYK PRELOADER -->
    <div id="preloader">
        <div class="loader-content">
            <div class="cmyk-loader">
                <div class="ink cyan"></div>
                <div class="ink magenta"></div>
                <div class="ink yellow"></div>
                <div class="ink black"></div>
            </div>
            <h2 class="brand-name">INDU PRINTERS</h2>
            <p id="loading-text">Preparing Your Print Job...</p>
        </div>
    </div>
<?php endif; ?>

    <header class="site-header">
        <nav class="navbar">

            <!-- LOGO -->
            <a href="index.html" class="logo">
                <img src="assets/logo.png" alt="Indu Printers Logo">
            </a>

            <!-- NAVIGATION LINKS -->
            <ul class="nav-links" id="nav-links">
                <li><a href="index.html" class="<?= $activePage === 'home' ? 'active' : '' ?>">Home</a></li>
                <li><a href="about.html" class="<?= $activePage === 'about' ? 'active' : '' ?>">About</a></li>
                <li><a href="why-indu-printers.html" class="<?= $activePage === 'why-indu-printers' ? 'active' : '' ?>">Why Indu Printers</a></li>
                <li><a href="services.html" class="<?= $activePage === 'services' ? 'active' : '' ?>">Services</a></li>
                <li><a href="portfolio.html" class="<?= $activePage === 'portfolio' ? 'active' : '' ?>">Portfolio</a></li>
                <li><a href="contact.php" class="<?= $activePage === 'contact' ? 'active' : '' ?>">Contact</a></li>
            </ul>

            <!-- QUOTE BUTTON -->
            <a href="contact.php" class="quote-btn">
                Get a Quote
            </a>

            <!-- HAMBURGER -->
            <button class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </nav>
    </header>
