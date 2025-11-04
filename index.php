<?php include 'header.php'; ?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">


<!-- Hero Section Start -->
<section class="bg-light text-dark py-5">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-md-6" data-aos="fade-right">
        <h1 class="display-4 fw-bold text-primary">Your Smile, Our Passion</h1>
        <p class="lead mb-4">
          At Smile Dental Clinic, we care about your oral health. Book an appointment today for a brighter, healthier
          smile.
        </p>
        <a href="appointment.php" class="btn btn-primary btn-lg">Book Appointment</a>
      </div>

      <div class="col-md-6 text-center" data-aos="fade-left">
        <img src="images/Dental_Care.jpg" alt="Dental Care" class="img-fluid" style="max-height: 350px;">
      </div>

    </div>
  </div>
</section>
<!-- Hero Section End -->

<!-- About Preview or Services Preview Section (optional) -->
<section class="py-5">
  <div class="container text-center" data-aos="zoom-in" >
    <h2 class="text-primary mb-4">Why Choose Smile Dental?</h2>
    <div class="row">
      <div class="col-md-4">
        <i class="bi bi-emoji-smile fs-1 text-primary mb-2"></i>
        <h5>Comfortable Care</h5>
        <p>We prioritize your comfort with friendly staff and modern equipment.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-shield-check fs-1 text-primary mb-2"></i>
        <h5>Trusted Professionals</h5>
        <p>Experienced dentists who truly care about your oral health.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-clock-history fs-1 text-primary mb-2"></i>
        <h5>Flexible Hours</h5>
        <p>Easy appointment scheduling with flexible timings to suit your needs.</p>
      </div>
    </div>
  </div>
</section>

<!-- Meet Our Dentist Section -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="text-primary mb-5" data-aos="fade-up">Meet Our Dentists</h2>
    <div class="row justify-content-center gy-4">

      <!-- Dentist Card 1 -->
      <div class="col-6 col-md-3">
        <div class="card dentist-card border-0 shadow-sm  mx-auto p-3">
          <img src="images/dentist01.jpg" class=" img-fluid" alt="Dr. Priya Sharma">
          <div class="mt-3">
            <h5 class="fw-bold mb-1">Dr. Rahul Mehra </h5>
            <small class="text-muted">Cosmetic Specialist</small>
          </div>
        </div>
      </div>

      <!-- Dentist Card 2 -->
      <div class="col-6 col-md-3">
        <div class="card dentist-card border-0 shadow-sm mx-auto p-3">
          <img src="images/dentist02.jpg" class="img-fluid" alt="Dr. Rahul Mehra">
          <div class="mt-3">
            <h5 class="fw-bold mb-1">Dr. Priya Sharma</h5>
            <small class="text-muted">Oral Surgeon</small>
          </div>
        </div>
      </div>

      <!-- Dentist Card 3 -->
      <div class="col-6 col-md-3">
        <div class="card dentist-card border-0 shadow-sm mx-auto p-3">
          <img src="images/dentist04.jpg" class="img-fluid" alt="Dr. Neha Verma">
          <div class="mt-3">
            <h5 class="fw-bold mb-1">Dr. Neha Verma</h5>
            <small class="text-muted">Pediatric Dentist</small>
          </div>
        </div>
      </div>

      <!-- Dentist Card 4 -->
      <div class="col-6 col-md-3">
        <div class="card dentist-card border-0 shadow-sm mx-auto p-3">
          <img src="images/dentist03.jpg" class="img-fluid" alt="Dr. Anil Gupta">
          <div class="mt-3">
            <h5 class="fw-bold mb-1">Dr. Anil Gupta</h5>
            <small class="text-muted">Implant Expert</small>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Appointment Call-to-Action -->
<section class="text-center py-5 bg-primary text-white">
  <div class="container" data-aos="zoom-in">
    <h2 class="mb-3">Ready to Smile Brighter?</h2>
    <p class="mb-4">Book your appointment now and take the first step toward a healthier, happier smile.</p>
    <a href="appointment.php" class="btn btn-light btn-lg" data-aos="fade-up" >Book Appointment</a>
  </div>
</section>

<!-- Visit Our Clinic Section -->
<section class="py-5 text-center">
  <div class="container" data-aos="fade-up">
    <h2 class="text-primary mb-4">Visit Our Clinic</h2>
    <p class="mb-3">Smile Dental Clinic, 123 Smile Street, Your City</p>
    <div class="ratio ratio-16x9">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24684.115819494913!2d81.28709935437014!3d21.18996875425343!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a293cfc639f23b5%3A0xd34f35cc3e55b6e!2sMohan%20Misthan%20Bhandar!5e1!3m2!1sen!2sin!4v1750532384268!5m2!1sen!2sin"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>


<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
<?php include 'footer.php'; ?>