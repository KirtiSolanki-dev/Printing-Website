<?php require VIEW_PATH . '/layouts/header.php'; ?>
<section class="hero">

        <video class="hero-video" autoplay muted loop playsinline poster="assets/hero-poster.webp.png">
            <source src="assets/hero-vedio.mp4" type="video/mp4">
        </video>

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1>Vibrant <span>Printing Solutions</span>
                <br>
                for Your Business.
            </h1>
            <p>High-quality business cards, marketing materials, and custom packaging. Reliable local printing in
                Bikaner with CMYK precision.</p>
        </div>

        <div class="hero-buttons">
            <a href="#" class="btn-primary">View Products</a>
            <a href="contact.php" class="btn-secondary">Contact Us</a>
        </div>

    </section>

    <!-- ===================================
         CLIENT LIST MARQUEE
    =================================== -->

    <section class="clients-marquee-section">
        <div class="clients-header">
            <span class="clients-badge">TRUSTED BY 20,000+ CLIENTS SINCE 1994</span>
            <h3>Powering Print for Leading Schools, Brands &amp; Businesses</h3>
        </div>

        <div class="clients-marquee">
            <div class="clients-track">
                <?php
                $clientTags = [
                    ['icon' => 'fa-solid fa-graduation-cap', 'label' => 'Schools &amp; Colleges'],
                    ['icon' => 'fa-solid fa-box-open', 'label' => 'Bikaner Sweets &amp; Namkeen Brands'],
                    ['icon' => 'fa-solid fa-newspaper', 'label' => 'Regional Newspapers &amp; Publishers'],
                    ['icon' => 'fa-solid fa-building', 'label' => 'Corporate &amp; Industrial Houses'],
                    ['icon' => 'fa-solid fa-store', 'label' => 'Retail Showrooms &amp; Jewellery'],
                    ['icon' => 'fa-solid fa-book-open', 'label' => 'Coaching &amp; Educational Institutes'],
                    ['icon' => 'fa-solid fa-hotel', 'label' => 'Hotels &amp; Hospitality'],
                    ['icon' => 'fa-solid fa-heart-pulse', 'label' => 'Hospitals &amp; Clinics'],
                    ['icon' => 'fa-solid fa-city', 'label' => 'Real Estate &amp; Builders'],
                    ['icon' => 'fa-solid fa-calendar-check', 'label' => 'Events &amp; Exhibitions'],
                ];
                for ($loop = 0; $loop < 2; $loop++):
                    foreach ($clientTags as $tag):
                ?>
                    <div class="client-tag" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                        <i class="<?= $tag['icon'] ?>"></i>
                        <span><?= $tag['label'] ?></span>
                    </div>
                <?php
                    endforeach;
                endfor;
                ?>
            </div>
        </div>
    </section>

    <!-- about preview -->

    <section class="about">
        <div class="container">

            <div class="about-image reveal-left">
                <img src="assets/Modern Industrial Printing Press Line.webp" alt="Printing Machine">
            </div>

            <div class="about-content reveal-right">
                <span class="section-tag">About Indu Printers</span>

                <h2>
                    Your Trusted Partner for
                    <span>High-Quality Printing Solutions</span>
                </h2>

                <p>
                    Founded in 1994, Indu Printers has been helping businesses bring their ideas to life through
                    premium printing services.
                </p>

                <p>
                    With modern printing technology and a commitment to customer
                    satisfaction, we provide reliable and cost-effective solutions.
                </p>

                <div class="about-features">

                    <div class="feature">
                        <i class="ri-award-line"></i>
                        <h4>Premium Quality</h4>
                    </div>

                    <div class="feature">
                        <i class="ri-time-line"></i>
                        <h4>Fast Turnaround</h4>
                    </div>

                    <div class="feature">
                        <i class="ri-edit-line"></i>
                        <h4>Custom Solutions</h4>
                    </div>

                    <div class="feature">
                        <i class="ri-price-tag-3-line"></i>
                        <h4>Affordable Pricing</h4>
                    </div>

                </div>

                <a href="about.html" class="btn-primary">
                    Learn More
                </a>

            </div>

        </div>
    </section>

    <!-- ===================================
     SERVICES SECTION
=================================== -->

    <section class="services">

        <div class="container">

            <!-- SECTION HEADING -->

            <span class="section-tag reveal">
                OUR SERVICES
            </span>

            <h2 class="services-title reveal">
                High Quality Printing Services
                <span>Tailored To Your Needs</span>
            </h2>

            <p class="services-subtitle reveal">
                From business essentials to large format printing,
                we provide end-to-end solutions to help your brand
                stand out and leave a lasting impression.
            </p>


            <!-- SERVICES GRID -->
            <div class="services-grid">
                <?php
                // Render services from database when available, with static fallback
                $displayServices = !empty($services) ? $services : [
                    [
                        'icon_class' => 'fa-solid fa-address-card',
                        'title' => 'Business Cards',
                        'description' => 'Premium business cards printed with sharp colors, professional finishes, and durable materials.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-file-lines',
                        'title' => 'Brochures & Flyers',
                        'description' => 'Eye-catching brochures and flyers designed to promote your business effectively.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-book-bookmark',
                        'title' => 'School Diaries & Magazines',
                        'description' => 'Custom-printed school diaries, academic planners, yearbooks, and institutional magazines with durable binding.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-book-open',
                        'title' => 'Publishing Solutions',
                        'description' => 'High-quality commercial printing and precision binding for Books, Magazines, and Newspapers.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-panorama',
                        'title' => 'Large Format Printing',
                        'description' => 'Posters, banners, signage, and exhibition graphics for maximum visibility.',
                    ],
                    [
                        'icon_class' => 'fa-solid fa-box-open',
                        'title' => 'Packaging & Custom Branding',
                        'description' => 'Custom printed packaging boxes, labels, and complete branding solutions tailored to your business identity.',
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


            <!-- CTA BOX -->

            <div class="services-cta reveal">

                <div class="cta-text">

                    <h3>
                        Need Something Custom Printed?
                    </h3>

                    <p>
                        Let us know your requirements and we'll
                        create the perfect printing solution for
                        your business.
                    </p>

                </div>

                <a href="services.html" class="service-btn">
                    View All Services
                </a>

            </div>

        </div>

    </section>

    <!-- ===================================
     PORTFOLIO PREVIEW SECTION
=================================== -->

    <section class="portfolio-preview">

        <div class="container">

            <!-- SECTION HEADING -->

            <span class="section-tag reveal">
                Our Portfolio
            </span>

            <h2 class="portfolio-title reveal">
                Recent Printing Projects
                <span>That Showcase Our Quality</span>
            </h2>

            <p class="portfolio-subtitle reveal">
                Explore some of our latest printing work, from business
                branding materials to large-format promotional products.
            </p>

            <!-- PORTFOLIO GRID -->
            <div class="portfolio-grid">
                <?php foreach (($recentProjects ?? []) as $project): ?>
                <div class="portfolio-card reveal">
                    <img src="<?= htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['alt']) ?>">

                    <div class="portfolio-content">
                        <span><?= htmlspecialchars($project['category']) ?></span>
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA -->

            <div class="portfolio-btn-wrapper reveal">
                <a href="portfolio.html" class="btn-primary">
                    View Full Portfolio
                </a>
            </div>

        </div>

    </section>

    <!-- ===================================
     CONTACT PREVIEW SECTION
=================================== -->

    <section class="contact-preview">

        <div class="container">

            <!-- SECTION HEADING -->

            <span class="section-tag reveal">
                Contact Us
            </span>

            <h2 class="contact-title reveal">
                Ready To Start Your
                <span>Next Printing Project?</span>
            </h2>

            <p class="contact-subtitle reveal">
                From business cards and brochures to packaging and large-format
                printing, we're here to turn your ideas into premium printed products.
            </p>

            <!-- CONTACT GRID -->

            <div class="contact-grid">

                <!-- PHONE -->

                <div class="contact-card reveal">

                    <div class="contact-icon">
                        <i class="ri-phone-line"></i>
                    </div>

                    <h3>Call Us</h3>

                    <p>
                        Speak with our team and get expert guidance
                        for your printing requirements.
                    </p>

                    <a href="tel:+919828579704">
                        +91 98285 79704
                    </a>

                </div>

                <!-- EMAIL -->

                <div class="contact-card reveal">

                    <div class="contact-icon">
                        <i class="ri-mail-line"></i>
                    </div>

                    <h3>Email Us</h3>

                    <p>
                        Send us your project details and receive
                        a quick quotation.
                    </p>

                    <a href="mailto:indu.printersbkn@gmail.com">
                        indu.printersbkn@gmail.com
                    </a>

                </div>

                <!-- LOCATION -->

                <div class="contact-card reveal">

                    <div class="contact-icon">
                        <i class="ri-map-pin-line"></i>
                    </div>

                    <h3>Visit Us</h3>

                    <p>
                        Meet our team and explore professional
                        printing solutions in person.
                    </p>

                    <span>
                        Near Head Post Office, Old Gajner Road / MG Road, Bikaner, Rajasthan 334001
                    </span>

                </div>

            </div>

            <!-- CTA BUTTON -->

            <div class="contact-btn-wrapper reveal">

                <a href="contact.php" class="btn-primary">
                    Get a Quote
                </a>

            </div>

        </div>

    </section>

    <!-- ===================================
     CTA BANNER SECTION
=================================== -->

    <section class="cta-banner">

        <div class="container">

            <div class="cta-content reveal">

                <span class="section-tag">
                    Get Started Today
                </span>

                <h2>
                    Need Premium
                    <span>Printing Solutions?</span>
                </h2>

                <p>
                    From business cards and brochures to packaging and
                    large-format printing, we deliver exceptional quality
                    that helps your brand stand out.
                </p>

                <div class="cta-buttons">

                    <a href="contact.php" class="btn-primary">
                        Get a Quote
                    </a>

                    <a href="services.html" class="btn-secondary">
                        Explore Services
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- ===================================
     FOOTER SECTION
=================================== -->

    
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
