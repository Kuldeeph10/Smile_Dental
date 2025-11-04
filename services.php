<?php include 'header.php'; ?>
<?php include 'db.php'; ?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="container py-5">
  <h2 class="text-center mb-4" data-aos="fade-down">Our Dental Services</h2>
  <p class="text-center mb-5" data-aos="fade-up">We offer a wide range of dental care services using the latest technology and gentle care.</p>

  <div class="row g-4">
    <?php
    $query = "SELECT * FROM services ORDER BY id ASC";
    $result = $conn->query($query);
    $delay = 100;
    while ($row = $result->fetch_assoc()):
    ?>
    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
      <div class="card h-100 shadow-sm border-0 text-center">
        <div class="card-body">
          <i class="<?= $row['icon'] ?> fs-1 text-primary mb-3"></i>
          <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
          <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
          <div class="text-muted small mt-3">
            <span><i class="bi bi-clock me-1"></i>Duration: <?= $row['duration'] ?></span><br>
            <span><i class="bi bi-currency-rupee me-1"></i>Price: ₹<?= number_format($row['price']) ?></span>
          </div>
        </div>
      </div>
    </div>
    <?php $delay += 100; endwhile; ?>
  </div>

  <div class="text-center mt-5" data-aos="zoom-in">
    <a href="appointment.php" class="btn btn-primary px-4 py-2">Book an Appointment</a>
  </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
<?php include 'footer.php'; ?>
