<!-- footer.php -->
<!-- Footer Start -->
<footer class="bg-light text-dark mt-5 pt-4 shadow-sm">
  <div class="container">
    <div class="row">

      <!-- Clinic Info -->
      <div class="col-md-4 mb-3">
        <h5 class="text-primary">Smile Dental</h5>
        <p>Your smile, our priority. We provide trusted dental care with compassion and excellence.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-dark text-decoration-none">Home</a></li>
          <li><a href="about.php" class="text-dark text-decoration-none">About</a></li>
          <li><a href="services.php" class="text-dark text-decoration-none">Services</a></li>
          <li><a href="appointment.php" class="text-dark text-decoration-none">Appointment</a></li>
          <li><a href="contact.php" class="text-dark text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-4 mb-3">
        <h5>Contact Us</h5>
        <p><i class="bi bi-geo-alt"></i> 123 Sham Nagar, Durg</p>
        <p><i class="bi bi-telephone"></i> +91-9302077029</p>
        <p><i class="bi bi-envelope"></i> kuldeephawladar14@gmail.com</p>
        <div>
          <a href="#" class="text-dark me-2"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-dark me-2"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-dark me-2"><i class="bi bi-twitter"></i></a>
        </div>
      </div>

    </div>

    <hr>
    <p class="text-center small mb-0">&copy; <?php echo date("Y"); ?> Smile Dental Clinic. All rights reserved.</p>
  </div>
</footer>
<!-- Footer End -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- for rating  -->
<script>
  const counters = document.querySelectorAll('.counter');

  counters.forEach(counter => {
    const animate = () => {
      const target = +counter.getAttribute('data-target');
      const count = +counter.innerText;

      const increment = target / 100;

      if (count < target) {
        counter.innerText = Math.ceil(count + increment);
        setTimeout(animate, 20);
      } else {
        counter.innerText = target;
      }
    };
    animate();
  });
</script>

</body>

</html>