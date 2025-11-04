<?php include 'header.php'; ?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="container py-5">
    <h2 class="text-center mb-4" data-aos="fade-down">Our Dental Services</h2>
    <p class="text-center mb-5" data-aos="fade-up">We offer a wide range of dental care services using the latest
        technology and gentle care.</p>

    <div class="row g-4">
        <!-- Service 1 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body"> 
                  <i class="bi bi-shield-plus fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Preventive Care</h5>
                    <p class="card-text">Regular checkups, cleanings, and preventive treatments.</p>

                    <div class="text-muted small mt-3">
                        <span><i class="bi bi-clock me-1"></i>Duration: 30 mins</span><br>
                        <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹500</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- Service 2 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-stars fs-1 text-warning mb-3"></i>
                    <h5 class="card-title">Cosmetic Dentistry</h5>
                    <p class="card-text">Teeth whitening, veneers, and smile makeovers for a confident, beautiful smile.
                    </p>

                    <div class="text-muted small mt-3">
                        <span><i class="bi bi-clock me-1"></i>Duration: 45 mins</span><br>
                        <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹2000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service 3 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-gear-wide-connected fs-1 text-danger mb-3"></i>
                    <h5 class="card-title">Restorative Dentistry</h5>
                    <p class="card-text">Fillings, crowns, bridges, and implants to restore function and appearance.</p>

                    <div class="text-muted small mt-3">
                        <span><i class="bi bi-clock me-1"></i>Duration: 1 hr</span><br>
                        <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹5000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service 4 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-braces fs-1 text-success mb-3"></i>
                    <h5 class="card-title">Orthodontics</h5>
                    <p class="card-text">Braces and aligners to straighten teeth and improve bite and jaw alignment.</p>

                    <div class="text-muted small mt-3">
                        <span><i class="bi bi-clock me-1"></i>Duration: Per Visit</span><br>
                        <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹1500</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service 5 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-person-hearts fs-1 text-info mb-3"></i>
                    <h5 class="card-title">Pediatric Dentistry</h5>
                    <p class="card-text">Gentle dental care tailored for kids in a fun, stress-free environment.</p>

                    <div class="text-muted small mt-3">
                        <span><i class="bi bi-clock me-1"></i>Duration: 30 mins</span><br>
                        <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹800</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service 6 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-capsule-pill fs-1 text-secondary mb-3"></i>
                    <h5 class="card-title">Oral Surgery</h5>
                    <p class="card-text">Tooth extractions, wisdom teeth, and minor surgical procedures by specialists.
                    </p>

                    <div class="text-muted small mt-3">
                        <span><i class="bi bi-clock me-1"></i>Duration: 1.5 hr</span><br>
                        <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹5000</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5" data-aos="zoom-in">
        <a href="appointment.php" class="btn btn-primary px-4 py-2">Book an Appointment</a>
    </div>
</div>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
<?php include 'footer.php'; ?>