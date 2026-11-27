<?php require VIEW_PATH . '/layouts/header.php'; ?>
<!-- ===================================
         CONTACT HERO
    =================================== -->

    <section class="contact-hero  ">

        <div class="container">

            <div class="hero-content">

                <span class="section-tag-light">
                    CONTACT US
                </span>

                <h1>
                    Let's Discuss Your
                    <span>Next Printing Project</span>
                </h1>

                <p>
                    Have questions about our printing services?
                    Need a custom quote? Our team is ready to help
                    bring your ideas to life.
                </p>

            </div>

        </div>

    </section>

    <!-- ===================================
         CONTACT INFO
    =================================== -->

    <section class="contact-info">

        <div class="container">

            <div class="info-grid">

                <!-- CARD -->

                <div class="info-card reveal">

                    <div class="info-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <h3>Visit Us</h3>

                    <p>
                        Near Head Post Office, Old Gajner Road / MG Road,<br>
                        Bikaner, Rajasthan 334001
                    </p>

                </div>

                <!-- CARD -->

                <div class="info-card reveal">

                    <div class="info-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <h3>Call Us</h3>

                    <p>
                        +91 98285 79704
                    </p>

                </div>

                <!-- CARD -->

                <div class="info-card reveal">

                    <div class="info-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <h3>Email Us</h3>

                    <p>
                        indu.printersbkn@gmail.com
                    </p>

                </div>

            </div>

        </div>

    </section>

   <!-- ===================================
     CONTACT FORM
=================================== -->

<section class="contact-form-section">

    <div class="container">

        <div class="contact-grid">

            <!-- LEFT -->

            <div class="contact-content reveal">

                <span class="section-tag-light">
                    GET IN TOUCH
                </span>

                <h2>
                    We'd Love To Hear
                    From You
                </h2>

                <p>
                    Whether you need business cards,
                    brochures, packaging, banners,
                    catalogs, or custom printing solutions,
                    our team is here to help.
                </p>

                <div class="contact-feature">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Fast Response Time</span>
                </div>

                <div class="contact-feature">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Custom Printing Solutions</span>
                </div>

                <div class="contact-feature">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Affordable Pricing</span>
                </div>

            </div>

            <!-- RIGHT -->

            <div class="contact-form reveal">

          

                <form id="contactForm" action="contact.php" method="POST">

                    <div class="input-group">
                        <input
                            id="name"
                            name="name"
                            type="text"
                            pattern="[A-Za-z ]{3,50}"
                            title="Name should contain only letters and spaces (3-50 characters)"
                            placeholder="Your Name"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="Email Address"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            pattern="[6-9][0-9]{9}"
                            title="Enter a valid 10-digit Indian mobile number"
                            placeholder="Phone Number"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <input
                            id="service"
                            name="service"
                            type="text"
                            list="service-options"
                            placeholder="Select or Type Printing Service"
                            required
                        >
                        <datalist id="service-options">
                            <?php if (!empty($services)): ?>
                                <?php foreach ($services as $svc): ?>
                                    <option value="<?= htmlspecialchars($svc['title']) ?>">
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="Business Cards">
                                <option value="Brochures &amp; Flyers">
                                <option value="School Diaries &amp; Magazines">
                                <option value="Publishing Solutions">
                                <option value="Large Format Printing">
                                <option value="Packaging &amp; Custom Branding">
                            <?php endif; ?>
                        </datalist>
                    </div>

                    <div class="input-group">
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="Your Message"
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        Send Message
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>

                    <p id="form-message"></p>

                </form>

                

            </div>

        </div>

    </div>

</section>

    <!-- ===================================
         MAP SECTION
    =================================== -->

    <section class="map-section reveal">

        <div class="container">

            <div class="section-heading">

                <span class="section-tag-light">
                    OUR LOCATION
                </span>

                <h2>
                    Find Us Easily
                </h2>

            </div>

            <div class="map-container">

                <div class="map-header-bar">
                    <div class="map-address-info">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <h4>Indu Printers, Bikaner</h4>
                            <p>Near Head Post Office, Old Gajner Road / MG Road, Bikaner, Rajasthan 334001</p>
                        </div>
                    </div>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=Bikaner+Head+Post+Office,+Bikaner,+Rajasthan+334001"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="map-directions-btn">
                        Get Directions
                        <i class="fa-solid fa-diamond-turn-right"></i>
                    </a>
                </div>

                <div class="map-frame-wrap">
                    <div class="map-loader">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Loading Bikaner Head Post Office Map...</span>
                    </div>
                    <iframe
                        src="https://www.google.com/maps?q=Bikaner+Head+Post+Office,+Bikaner,+Rajasthan+334001&ll=28.0215,73.3158&t=&z=16&ie=UTF8&iwloc=B&output=embed"
                        allowfullscreen=""
                        referrerpolicy="no-referrer-when-downgrade"
                        onload="this.parentElement.classList.add('loaded')"
                        title="Bikaner Head Post Office, Bikaner, Rajasthan 334001">
                    </iframe>
                </div>

            </div>

        </div>

    </section>

    <!-- ===================================
         CTA SECTION
    =================================== -->
    <div class="reveal">
        <section class="cta-section reveal">

            <div class="container cta-grid">

                <div class="cta-content">

                    <span class="section-tag-light">
                        READY TO START?
                    </span>

                    <h2>
                        Let's Create Something
                        Amazing Together
                    </h2>

                    <p>
                        Contact us today and get a quote
                        for your printing requirements.
                    </p>

                    <a href="#" class="cta-btn">

                        Get a Quote

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

                <div class="cta-image">

                    <img src="assets/why-hero-products.png" alt="Indu Printers Printing Services">

                </div>

            </div>

        </section>

        <!-- ===================================
     FOOTER SECTION
=================================== -->
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
