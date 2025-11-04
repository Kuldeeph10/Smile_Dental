<?php include 'header.php'; ?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="container py-5">
    <h2 class="text-center mb-4" data-aos="fade-down">About Our Clinic</h2>

    <div class="row align-items-center mb-5">
        <div class="col-md-6" data-aos="fade-right">
            <img src="images/clinic_interior.jpg" alt="Clinic Interior" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6" data-aos="fade-left">
            <h4>Welcome to DentCare Clinic</h4>
            <p>
                At DentCare, our mission is to provide world-class dental care in a friendly and modern environment.
                With a team of expert dentists and the latest technology, we make sure your smile is healthy and
                confident.
            </p>
            <ul>
                <li>✔ Modern Equipment & Technology</li>
                <li>✔ Trusted & Experienced Professionals</li>
                <li>✔ Personalized & Gentle Care</li>
            </ul>
        </div>
    </div>

    <div class="row align-items-center flex-md-row-reverse mb-5">
        <div class="col-md-6" data-aos="fade-left">
            <img src="images/Dental_Team.jpg" alt="Dental Team" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6" data-aos="fade-right">
            <h4>Why Patients Choose Us</h4>
            <p>
                We’ve built our reputation through years of patient satisfaction, transparency, and long-term care.
                Whether it’s a routine checkup or a complete smile makeover, we’ve got you covered.
            </p>
            <p>
                We believe dental visits should be painless, informative, and leave you feeling empowered about your
                oral health.
            </p>
        </div>
    </div>

    <div class="text-center my-5" data-aos="zoom-in">
        <h4 class="mb-3">Watch Our Clinic in Action</h4>
        <div class="ratio ratio-16x9 shadow rounded">
            <iframe width="560" height="315" src="https://www.youtube.com/embed/LYhrGYTN3U8?si=kGMKC_NNMuPEPhG7"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <!--  for own video -->
            <!-- <video class="shadow rounded" width="100%" controls>
           <source src="assets/videos/clinic-intro.mp4" type="video/mp4">
           Your browser does not support the video tag.
         </video> -->
        </div>
    </div>
<!--  for rating -->
    <section class="bg-light py-5">
  <div class="container text-center">
    <h4 class="mb-4" data-aos="fade-up">Trusted by Thousands of Smiling Patients</h4>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
        <i class="bi bi-people-fill text-primary fs-1 mb-2"></i>
        <h2 class="counter" data-target="1500">0</h2>
        <p>Happy Patients</p>
      </div>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
        <i class="bi bi-star-fill text-warning fs-1 mb-2"></i>
        <h2 class="counter" data-target="4.9">0</h2>
        <p>Avg. Rating</p>
      </div>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
        <i class="bi bi-calendar-check-fill text-success fs-1 mb-2"></i>
        <h2 class="counter" data-target="12000">0</h2>
        <p>Appointments Done</p>
      </div>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
        <i class="bi bi-emoji-smile-fill text-danger fs-1 mb-2"></i>
        <h2 class="counter" data-target="25">0</h2>
        <p>Years of Experience</p>
      </div>
    </div>
  </div>
</section>



    <div class="text-center mt-5" data-aos="zoom-in">
        <a href="appointment.php" class="btn btn-primary px-4 py-2">Book Your Appointment</a>
    </div>
</div>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
<?php include 'footer.php'; ?>