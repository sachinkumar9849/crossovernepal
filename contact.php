<?php include "include/header.php"?>

<section class="about-hero py-5 py-md-6 d-flex align-items-center justify-content-center position-relative">
    <div class="container text-center position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <h1 class="hero-title mb-4">
                    Contact Us <br>
                </h1>

                <p class="hero-text mb-5">
                    Your story matters to us, and we’re here to amplify it with heart, honesty, and results.
                </p>

                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center align-items-center">

                    <a href=""
                       class="btn btn-hero btn-hero-primary">
                        Start Your Project Today
                    </a>

                    <a href=""
                       class="btn btn-outline-light">
                        Explore our Services
                    </a>

                </div>

            </div>
        </div>
    </div>
</section>

<section class="cotact section-padding">
    <div class="container">
    <div class="row align-items-start">

        <!-- Contact Form -->
        <div class="col-lg-6">
            <div class="card shadow-lg rounded-3 p-4 p-md-5">
                <h2 class="h3 fw-bold mb-4">Send us a Message</h2>

                <form action="/contact-us" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                    
                    <!-- Name -->
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fullName" name="wpforms[fields][1]" placeholder="Your Full Name" required>
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="wpforms[fields][2]" placeholder="Enter your email" required>
                        <div class="invalid-feedback">Please enter a valid email.</div>
                    </div>



                    <!-- Message -->
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="wpforms[fields][4]" rows="5" placeholder="Tell us about your project..."></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-hero btn-hero-primary">Submit</button>
                </form>
            </div>
        </div>

        <!-- Map + Office Info -->
        <div class="col-lg-6">
            <div class="card shadow-lg rounded-3 overflow-hidden">

                <!-- Google Map -->
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.927379399661!2d85.3444696!3d27.6886393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb194db0cc9331%3A0x8a759e701f52576c!2sAbstract%20Infosys%20%7C%20Digital%20Marketing%20%26%20SEO%20Agency!5e0!3m2!1sen!2snp!4v1753629255620!5m2!1sen!2snp" 
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <!-- Office Info -->
                <div class="p-4 p-md-5">
                    <h3 class="h5 fw-bold mb-3">Our Office</h3>

                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-3">
                            <div class="me-3 text-primary">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <p class="mb-1 fw-semibold">Address</p>
                                <p class="mb-0 text-muted">Shantinagar, Kathmandu, Nepal</p>
                            </div>
                        </li>

                        <li class="d-flex mb-3">
                            <div class="me-3 text-primary">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <p class="mb-1 fw-semibold">Email</p>
                                <a href="mailto:info@abstractinfosys.com" class="text-muted">info@abstractinfosys.com</a>
                            </div>
                        </li>

                        <li class="d-flex">
                            <div class="me-3 text-primary">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <p class="mb-1 fw-semibold">Office Hours</p>
                                <p class="mb-0 text-muted">Sun - Fri: 09:00 AM - 6:00 PM</p>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

    </div>
</div>
</section>


<?php include "include/footer.php"?>