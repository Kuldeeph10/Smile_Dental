<?php
include 'header.php';
?>

<!-- vvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvv -->

<div class="container py-5">
  <h2 class="text-center text-primary mb-4">Book an Appointment</h2>

  <form id="appointmentForm" class="mx-auto" style="max-width: 600px;">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Phone</label>
      <input type="tel" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Time</label>
      <input type="time" name="time" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Message</label>
      <textarea name="message" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary w-100">Submit</button>
    <div id="formMessage" class="mt-3 text-center"></div>
  </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $("#appointmentForm").submit(function (e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "process_appointment.php",
      data: $(this).serialize(),
      success: function (response) {
        $("#formMessage").html(response);
        $("#appointmentForm")[0].reset();
      },
      error: function () {
        $("#formMessage").html('<div class="alert alert-danger">Something went wrong. Try again.</div>');
      }
    });
  });
</script>

<?php include 'footer.php'; ?>