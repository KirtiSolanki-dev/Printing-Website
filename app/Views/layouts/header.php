<?php
$pageTitle = $pageTitle ?? 'Indu Printers';
$pageCss = $pageCss ?? 'css/index.css';
$activePage = $activePage ?? '';
$loadRemixIcon = $loadRemixIcon ?? false;
$showPreloader = $showPreloader ?? true;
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
<?php if ($showPreloader): ?>
    <!-- Preloader CSS & Zero-Flicker Session Check -->
    <link rel="stylesheet" href="css/preloader.css?v=3">
    <script>
        if (sessionStorage.getItem('preloaderShown')) {
            document.documentElement.classList.add('preloader-skip');
        } else {
            document.documentElement.classList.add('preloader-active');
        }
    </script>
<?php endif; ?>
</head>

<body>

<?php if ($showPreloader): ?>
    <!-- INDU PRINTERS PRELOADER -->
    <div id="preloader" role="status" aria-live="polite" aria-label="Loading Indu Printers">
        <div class="loader-ambient-bg" aria-hidden="true"></div>
        <div class="loader-stage">
            <img src="assets/indu-printers-loader.png" alt="Indu Printers — A House of Quality Printing" class="loader-bg-img">
            <div class="loader-progress-overlay">
                <div class="loader-progress-track">
                    <div class="loader-progress-fill" id="loader-progress-fill"></div>
                </div>
                <p id="loading-text">Loading... <span id="loading-percent">0</span>%</p>
            </div>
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
