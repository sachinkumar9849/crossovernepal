<?php include 'include/header.php'?>

<!-- Hero Slider Section -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-ride="carousel" data-interval="5000"
    data-pause="hover">
    <ol class="carousel-indicators">
        <li data-target="#heroCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#heroCarousel" data-slide-to="1"></li>
        <li data-target="#heroCarousel" data-slide-to="2"></li>
    </ol>

    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div class="hero-item"
                style="background-image: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1920&q=80');">
                <div class="container">
                    <div class="hero-content">
                        <h1>नेपालको Leading Software Development Company</h1>
                        <p>We deliver innovative software solutions tailored to your business needs. Empowering
                            digital transformation across Nepal.</p>
                        <div class="hero-btns">
                            <a href="#" class="btn btn-hero btn-hero-primary">Our Services</a>
                            <a href="#" class="btn btn-hero btn-hero-outline">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="hero-item"
                style="background-image: url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1920&q=80');">
                <div class="container">
                    <div class="hero-content">
                        <h1>Innovative IT Solutions for Modern Businesses</h1>
                        <p>From custom software to digital marketing, we provide comprehensive technology services
                            to help you stay ahead.</p>
                        <div class="hero-btns">
                            <a href="#" class="btn btn-hero btn-hero-primary">View Portfolio</a>
                            <a href="#" class="btn btn-hero btn-hero-outline">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <div class="hero-item"
                style="background-image: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1920&q=80');">
                <div class="container">
                    <div class="hero-content">
                        <h1>Building the Digital Future Together</h1>
                        <p>Our team of expert developers and designers are committed to excellence and your success
                            in the digital era.</p>
                        <div class="hero-btns">
                            <a href="#" class="btn btn-hero btn-hero-primary">Start a Project</a>
                            <a href="#" class="btn btn-hero btn-hero-outline">Our Team</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Carousel Controls -->
    <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left: Image -->
            <div class="col-lg-6 reveal">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80"
                        alt="About Crossover Nepal">
                    <div class="experience-badge">
                        <h2>18+</h2>
                        <p>Years Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="col-lg-6 reveal">
                <div class="about-content pl-lg-5">
                    <span class="about-tagline">About Our Company</span>
                    <h2>Experts in <span>Digital Transformation</span> Since 2006</h2>
                    <p class="about-desc">
                        Crossover Nepal is a leading software development company dedicated to providing innovative
                        and scalable digital solutions. With nearly two decades of experience, we help businesses
                        navigate the complex technological landscape with ease and efficiency.
                    </p>
                    <ul class="about-features">
                        <li><i class="fas fa-check"></i> Scalable & Secure Software Solutions</li>
                        <li><i class="fas fa-check"></i> Expert Team of Developers & Designers</li>
                        <li><i class="fas fa-check"></i> Modern & User-Friendly Design Approach</li>
                        <li><i class="fas fa-check"></i> On-Time Project Delivery</li>
                    </ul>
                    <div class="about-btns">
                        <a href="#" class="btn btn-hero btn-hero-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Counter -->
        <div class="row stats-counter mt-5 reveal">
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="counter-item text-center">
                    <h3 class="count" data-target="1600">0</h3>
                    <p>Happy Clients</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="counter-item text-center">
                    <h3 class="count" data-target="250">0</h3>
                    <p>Projects Done</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="counter-item text-center">
                    <h3 class="count" data-target="150">0</h3>
                    <p>Expert Team</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-item text-center">
                    <h3 class="count" data-target="18">0</h3>
                    <p>Years in Business</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="services-section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">We provide high-quality software development services to help your business
                grow and succeed in the digital world.</p>
        </div>

        <div class="row">
            <!-- Service 1: Web Development -->
            <div class="col-lg-4 col-md-6 mb-4 reveal">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Web Development</h3>
                    <p>Custom websites and web applications built with the latest technologies for performance and
                        scalability.</p>
                    <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 2: Software Development -->
            <div class="col-lg-4 col-md-6 mb-4 reveal">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Software Development</h3>
                    <p>End-to-end software solutions designed to solve complex business challenges and improve
                        efficiency.</p>
                    <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 3: Mobile App Development -->
            <div class="col-lg-4 col-md-6 mb-4 reveal">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobile App Development</h3>
                    <p>Native and cross-platform mobile apps that provide a seamless user experience on iOS and
                        Android.</p>
                    <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 4: Enterprise Solutions -->
            <div class="col-lg-4 col-md-6 mb-4 reveal">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>Enterprise Solutions</h3>
                    <p>Robust enterprise-grade systems including ERP, CRM, and custom business management tools.</p>
                    <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 5: SEO & SEM -->
            <div class="col-lg-4 col-md-6 mb-4 reveal">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>SEO & SEM</h3>
                    <p>Increase your online visibility and drive more traffic with our expert search engine
                        optimization and marketing.</p>
                    <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 6: Offshore Outsourcing -->
            <div class="col-lg-4 col-md-6 mb-4 reveal">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3>Offshore Outsourcing</h3>
                    <p>Access top-tier talent and reduce costs with our reliable offshore software development and
                        IT services.</p>
                    <a href="#" class="btn-read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="products" class="products-section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Our Solutions</h2>
            <p class="section-subtitle">Discover our range of specialized software products designed to streamline
                your business operations and enhance productivity.</p>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-group reveal">
            <button class="filter-btn active" data-filter="all">All Solutions</button>
            <button class="filter-btn" data-filter="hotel">Hotel & Hospitality</button>
            <button class="filter-btn" data-filter="restaurant">Restaurant & Cafe</button>
            <button class="filter-btn" data-filter="business">Business Software</button>
        </div>

        <div class="row product-grid">
            <!-- Product 1: Hotel Management (Featured) -->
            <div class="col-lg-4 col-md-6 mb-4 product-item hotel reveal">
                <div class="product-card featured">
                    <div class="product-img">
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80"
                            alt="Hotel Management System">
                        <div class="product-overlay">
                            <a href="#" class="btn btn-hero btn-hero-primary">View Details</a>
                        </div>
                    </div>
                    <div class="product-content">
                        <span class="product-badge">Hospitality</span>
                        <h3>Grand Hotel System</h3>
                        <p class="product-desc">A comprehensive 360-degree solution for hotels to manage bookings,
                            front desk, and room services.</p>
                        <ul class="product-features-list">
                            <li><i class="fas fa-circle"></i> Real-time Online Booking</li>
                            <li><i class="fas fa-circle"></i> Inventory & Housekeeping</li>
                            <li><i class="fas fa-circle"></i> Advanced Billing & Reports</li>
                        </ul>
                        <a href="#" class="btn btn-block btn-outline-primary">Request Demo</a>
                    </div>
                </div>
            </div>

            <!-- Product 2: Restaurant Management -->
            <div class="col-lg-4 col-md-6 mb-4 product-item restaurant reveal">
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80"
                            alt="Restaurant Management System">
                        <div class="product-overlay">
                            <a href="#" class="btn btn-hero btn-hero-primary">View Details</a>
                        </div>
                    </div>
                    <div class="product-content">
                        <span class="product-badge">Food & Beverage</span>
                        <h3>Smart Dine POS</h3>
                        <p class="product-desc">Efficient point-of-sale and kitchen management system for
                            restaurants, bars, and cafes.</p>
                        <ul class="product-features-list">
                            <li><i class="fas fa-circle"></i> Table & Order Management</li>
                            <li><i class="fas fa-circle"></i> KOT & Kitchen Display</li>
                            <li><i class="fas fa-circle"></i> Digital Menu & QR Ordering</li>
                        </ul>
                        <a href="#" class="btn btn-block btn-outline-primary">Request Demo</a>
                    </div>
                </div>
            </div>

            <!-- Product 3: Inventory System -->
            <div class="col-lg-4 col-md-6 mb-4 product-item business reveal">
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://images.unsplash.com/photo-1586769852044-692d6e3703a0?auto=format&fit=crop&w=800&q=80"
                            alt="Inventory Management System">
                        <div class="product-overlay">
                            <a href="#" class="btn btn-hero btn-hero-primary">View Details</a>
                        </div>
                    </div>
                    <div class="product-content">
                        <span class="product-badge">Enterprise</span>
                        <h3>Stock Master ERP</h3>
                        <p class="product-desc">Powerful inventory and warehouse management system for wholesalers
                            and retailers.</p>
                        <ul class="product-features-list">
                            <li><i class="fas fa-circle"></i> Multi-location Tracking</li>
                            <li><i class="fas fa-circle"></i> Low Stock Alerts</li>
                            <li><i class="fas fa-circle"></i> Purchase & Sales Logic</li>
                        </ul>
                        <a href="#" class="btn btn-block btn-outline-primary">Request Demo</a>
                    </div>
                </div>
            </div>

            <!-- Product 4: Accounting Software -->
            <div class="col-lg-4 col-md-6 mb-4 product-item business reveal">
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=800&q=80"
                            alt="Accounting Software">
                        <div class="product-overlay">
                            <a href="#" class="btn btn-hero btn-hero-primary">View Details</a>
                        </div>
                    </div>
                    <div class="product-content">
                        <span class="product-badge">Finance</span>
                        <h3>AccuCount Pro</h3>
                        <p class="product-desc">Advanced accounting and financial reporting software for small to
                            large enterprises.</p>
                        <ul class="product-features-list">
                            <li><i class="fas fa-circle"></i> Ledger & Cash Flow</li>
                            <li><i class="fas fa-circle"></i> Tax & Compliance Ready</li>
                            <li><i class="fas fa-circle"></i> Invoice & Expense Tracking</li>
                        </ul>
                        <a href="#" class="btn btn-block btn-outline-primary">Request Demo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="testimonials-section">
    <!-- Background Decorative Elements -->
    <div class="testimonial-blob blob-1"></div>
    <div class="testimonial-blob blob-2"></div>
    <div class="testimonial-blob blob-3"></div>
    <div class="floating-quote fq-1"><i class="fas fa-quote-left"></i></div>
    <div class="floating-quote fq-2"><i class="fas fa-quote-right"></i></div>
    <div class="floating-quote fq-3"><i class="fas fa-quote-left"></i></div>
    <div class="floating-quote fq-4"><i class="fas fa-quote-right"></i></div>

    <div class="container">
        <div class="section-header reveal">
            <span class="testimonial-tagline">Testimonials</span>
            <h2 class="testimonial-main-title">What Our <span>Clients</span> Say</h2>
            <p class="section-subtitle">Trusted by businesses worldwide for delivering reliable and scalable digital solutions.</p>
        </div>

        <!-- Testimonial Slider -->
        <div class="testimonial-slider reveal">
            <!-- Card 1 -->
            <div class="testimonial-slide">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Crossover Nepal transformed our outdated systems into a modern, scalable platform. Their team's technical expertise and dedication to quality is truly unmatched."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="assets/images/testimonials/client1.png" alt="Rajesh Sharma">
                        </div>
                        <div class="author-info">
                            <h4>Rajesh Sharma</h4>
                            <span>CEO, TechVentures Nepal</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="testimonial-slide">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Working with Crossover Nepal has been a game-changer for our business. They delivered a seamless e-commerce platform that increased our online revenue by 200%."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="assets/images/testimonials/client2.png" alt="Sarah Mitchell">
                        </div>
                        <div class="author-info">
                            <h4>Sarah Mitchell</h4>
                            <span>CTO, GreenLeaf Solutions</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="testimonial-slide">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Their mobile app development team delivered a polished, feature-rich application ahead of schedule. The quality of their code and attention to UX is exceptional."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="assets/images/testimonials/client3.png" alt="Anil Poudel">
                        </div>
                        <div class="author-info">
                            <h4>Anil Poudel</h4>
                            <span>Founder, UrbanServe App</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="testimonial-slide">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="testimonial-text">"From ERP implementation to ongoing support, Crossover Nepal has been an invaluable partner. Their solutions streamlined our entire supply chain management."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=200&q=80" alt="Priya Thapa">
                        </div>
                        <div class="author-info">
                            <h4>Priya Thapa</h4>
                            <span>Director, Himalayan Trading Co.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="testimonial-slide">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Outstanding hotel management system! Crossover Nepal built us a 360° solution that automated our booking, billing, and housekeeping — all in one elegant dashboard."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=200&q=80" alt="Ahmed Khan">
                        </div>
                        <div class="author-info">
                            <h4>Ahmed Khan</h4>
                            <span>GM, Royal Palace Hotels</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slider Navigation -->
        <div class="testimonial-nav reveal">
            <button class="test-prev" aria-label="Previous testimonial">
                <i class="fas fa-arrow-left"></i>
            </button>
            <button class="test-next" aria-label="Next testimonial">
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>

        <!-- CTA Button -->
        <div class="testimonial-cta reveal">
            <a href="#" class="btn-view-reviews">View More Reviews <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="clients section-padding">
    <div class="container">
        <div class="section-header reveal active">
            <h2 class="section-title">Our Valued Clients</h2>
            <p class="section-subtitle">Over the years, we’ve empowered numerous enterprises globally by providing
                best-in-class customized software solutions. We cater to businesses irrespective of their location and
                size, including start-ups, small or mid-size businesses, and Fortune 500 companies.</p>
        </div>
        <div class="client-wrapper">
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-01.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-02.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-03.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-04.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-05.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-06.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-07.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-08.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-09.png" alt="">
            </div>
            <div class="client-box">
                <img src="https://www.fingent.com/wp-content/uploads/val-clients-01.png" alt="">
            </div>
        </div>
    </div>
</section>




<?php include 'include/footer.php'?>