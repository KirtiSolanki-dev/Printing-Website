<?php
$appConfig = require ROOT_PATH . '/config/app.php';
$extraJs = $extraJs ?? [];
?>
    <!-- ===================================
         FOOTER SECTION
    =================================== -->

    <footer class="footer">

        <div class="container">

            <div class="footer-grid">

                <!-- COMPANY INFO -->
                <div class="footer-column">
                    <h3 class="footer-logo">
                        <img src="assets/logo.png" alt="Indu Printers Logo">
                    </h3>
                    <p>
                        Professional printing solutions for businesses,
                        brands, and individuals. Delivering quality,
                        creativity, and reliability with every project.
                    </p>
                </div>

                <!-- QUICK LINKS -->
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="why-indu-printers.html">Why Indu Printers</a></li>
                        <li><a href="services.html">Services</a></li>
                        <li><a href="portfolio.html">Portfolio</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <!-- SERVICES -->
                <div class="footer-column">
                    <h4>Services</h4>
                    <ul>
                        <li>Business Cards</li>
                        <li>Brochures &amp; Flyers</li>
                        <li>Packaging Solutions</li>
                        <li>Large Format Printing</li>
                        <li>Custom Branding</li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div class="footer-column">
                    <h4>Contact</h4>
                    <ul>
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <?= htmlspecialchars($appConfig['phone']) ?>
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <?= htmlspecialchars($appConfig['email']) ?>
                        </li>
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <?= htmlspecialchars($appConfig['address']) ?>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- FOOTER BOTTOM -->
            <div class="footer-bottom">
                <p>
                    © 2026 Indu Printers. All Rights Reserved.
                </p>
                <div style="display: flex; justify-content: center; gap: 22px; flex-wrap: wrap; margin-top: 10px; font-size: 0.9rem;">
                    <a href="privacy-policy.html" style="color: rgba(255, 255, 255, 0.75); text-decoration: none;">Privacy Policy</a>
                    <a href="terms-and-conditions.html" style="color: rgba(255, 255, 255, 0.75); text-decoration: none;">Terms &amp; Conditions</a>
                </div>
            </div>

        </div>

    </footer>

    <script src="js/main.js?v=2"></script>
<?php foreach ($extraJs as $script): ?>
    <script src="<?= htmlspecialchars($script) ?>"></script>
<?php endforeach; ?>

</body>

</html>
