
<?php include 'header.php'; ?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="container py-5">
  <h2 class="text-center mb-4" data-aos="fade-down">Contact Us</h2>

  <?php if (isset($_GET['sent']) && $_GET['sent'] == 'true'): ?>
    <div class="alert alert-success" data-aos="fade-in">Your message has been sent successfully!</div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- Contact Form -->
    <div class="col-lg-6" data-aos="fade-right">
      <form method="POST" action="user_message.php">
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Your Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea name="message" rows="5" class="form-control" required></textarea>
        </div>
        <button type="submit" name="send" class="btn btn-primary px-4">Send Message</button>
      </form>
    </div>

    <!-- Info & Map -->
    <div class="col-lg-6" data-aos="fade-left">
      <div class="mb-4">
        <h5 class="mb-2"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Our Clinic</h5>
        <p>123 Shyam Nagar,<br>Chhattisgarh, Durg City, 490001</p>

        <h5 class="mb-2 mt-4"><i class="bi bi-telephone-fill text-primary me-2"></i> Call Us</h5>
        <p>+91 93020 77029<br>Mon - Sat: 9:00 AM – 6:00 PM</p>
      </div>

      <div class="ratio ratio-16x9 shadow-sm rounded">
          <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24684.115819494913!2d81.28709935437014!3d21.18996875425343!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a293cfc639f23b5%3A0xd34f35cc3e55b6e!2sMohan%20Misthan%20Bhandar!5e1!3m2!1sen!2sin!4v1750532384268!5m2!1sen!2sin"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</div>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
<?php include 'footer.php'; ?>