<?php require VIEW_PATH . '/layouts/header.php'; ?>
<!-- ===================================
         SERVICES HERO
    =================================== -->

    <section class="services-hero">

        <div class="hero-overlay"></div>

        <div class="hero-container">

            <div class="hero-text">

                <span class="section-tag-dark">
                    OUR SERVICES
                </span>

                <h1>
                    Professional Printing
                    <br>
                    Solutions For
                    <span>Every Business.</span>
                </h1>

                <p>
                    We provide high-quality printing solutions
                    designed to help businesses create a strong
                    and memorable brand presence.
                </p>

            </div>

        </div>

    </section>

    <!-- ===================================
         SERVICES GRID
    =================================== -->

    <section class="services-list ">

        <div class="container">

            <div class="section-heading reveal">

                <span class="section-tag-light">
                    WHAT WE OFFER
                </span>

                <h2>
                    Complete Printing Solutions
                </h2>

            </div>

            <div class="services-grid">
                <?php
                // Render services from database when available, with static fallback
                $displayServices = !empty($services) ? $services : [
                    [
                        'icon_class' => 'fa-solid fa-id-card',
                        'title' => 'Business Cards',
                        'description' => 'Premium quality cards that leave a lasting impression.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-file-lines',
                        'title' => 'Brochures & Flyers',
                        'description' => 'Professional marketing materials for your campaigns.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-book-bookmark',
                        'title' => 'School Diaries & Magazines',
                        'description' => 'Custom school diaries, planners, and institutional magazines with durable binding.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-book-open',
                        'title' => 'Publishing Solutions',
                        'description' => 'High-quality printing for Books, Magazines, and Newspapers.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-panorama',
                        'title' => 'Posters & Banners',
                        'description' => 'Large-format prints for events and promotions.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-box-open',
                        'title' => 'Packaging & Custom Branding',
                        'description' => 'Custom packaging boxes, labels, and complete branding materials that stand out.',
                    ],
                ];
                foreach ($displayServices as $serviceItem):
                ?>
                <div class="service-card reveal">
                    <i class="<?= htmlspecialchars($serviceItem['icon_class']) ?>"></i>
                    <h3><?= htmlspecialchars($serviceItem['title']) ?></h3>
                    <p><?= htmlspecialchars($serviceItem['description']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>

        </div>

    </section>

    <!-- ===================================
         PRINTING SOLUTIONS
    =================================== -->

    <section class="printing-solutions reveal">

        <div class="container solutions-grid">

            <div class="solutions-image reveal-left">

                <img src="assets/Screenshot 2026-08-30 010623.png" alt="Printing Services">

            </div>

            <div class="solutions-content  ">
                
                <span class="section-tag-light reveal-right">
                    QUALITY PRINTING
                </span>

                <h2>
                    Advanced Printing
                    <span>Technology</span>
                </h2>

                <p>
                    We use modern printing equipment and
                    premium materials to deliver exceptional
                    quality on every project.
                </p>

                <p>
                    Whether you need marketing materials,
                    packaging, or commercial printing,
                    our team ensures consistent results.
                </p>

                <ul class="solutions-features reveal">
                    <li><i class="fa-solid fa-check"></i> Premium Printing Materials</li>
                    <li><i class="fa-solid fa-check"></i> Advanced Printing Technology</li>
                    <li><i class="fa-solid fa-check"></i> Accurate Color Matching</li>
                    <li><i class="fa-solid fa-check"></i> Fast Production Turnaround</li>
                </ul>


            </div>

        </div>

    </section>

    <!-- ===================================
         BENEFITS
    =================================== -->

    <section class="service-benefits reveal ">

        <div class="container">

            <div class="section-heading reveal">

                <span class="section-tag-light">
                    WHY CHOOSE US
                </span>

                <h2>
                    Why Businesses Trust Indu Printers
                </h2>

            </div>

            <div class="benefits-grid">

                <div class="benefit-card reveal">
                    <i class="fa-solid fa-award"></i>
                    <h3>Premium Quality</h3>
                </div>

                <div class="benefit-card reveal">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    <h3>Affordable Pricing</h3>
                </div>

                <div class="benefit-card reveal">
                    <i class="fa-solid fa-truck-fast"></i>
                    <h3>Fast Delivery</h3>
                </div>

                <div class="benefit-card reveal">
                    <i class="fa-solid fa-headset"></i>
                    <h3>Dedicated Support</h3>
                </div>

            </div>

        </div>

    </section>

    <!-- ===================================
         PROCESS
    =================================== -->

    <section class="process-section reveal">

        <div class="container">

            <div class="section-heading reveal">

                <span class="section-tag-light reveal">
                    OUR PROCESS
                </span>

                <h2>
                    How We Work
                </h2>

            </div>

            <div class="process-grid">

                <div class="process-card reveal">
                    <span>01</span>
                    <h3>Consultation</h3>
                </div>

                <div class="process-card reveal">
                    <span>02</span>
                    <h3>Design Review</h3>
                </div>

                <div class="process-card reveal">
                    <span>03</span>
                    <h3>Printing</h3>
                </div>

                <div class="process-card reveal">
                    <span>04</span>
                    <h3>Delivery</h3>
                </div>

            </div>

        </div>

    </section>

    <!-- ===================================
         STATS
    =================================== -->

    <section class="service-stats reveal">

        <div class="container stats-grid">

            <div class="stat-card reveal">
                <h2>100,000+</h2>
                <p>Printing Jobs Completed</p>
            </div>

            <div class="stat-card reveal">
                <h2>20,000+</h2>
                <p>Clients</p>
            </div>

            <div class="stat-card reveal">
                <h2>25+</h2>
                <p>Years of Experience</p>
            </div>

            <div class="stat-card reveal">
                <h2>24/7</h2>
                <p>Support</p>
            </div>

        </div>

    </section>

    <!-- ===================================
         CTA
    =================================== -->
<div class="reveal">
    <section class="cta-section reveal">

        <div class="container cta-grid">

           

            <div class="cta-content reveal">

                <span class="section-tag-light reveal">
                    READY TO GET STARTED?
                </span>

                <h2>
                    Need Premium
                    <span>Printing Solutions?</span>
                </h2>

                <p>
                    Let's discuss your next printing project
                    and create something exceptional together.
                </p>

                <a href="contact.php" class="cta-btn">
                    Get a Quote
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </section>

   <!-- ===================================
     FOOTER SECTION
=================================== -->
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
