<?php
$alert = ""; // default message
$db_success = null;
$mail_success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include 'data_sending.php';
  include 'mail.php';

  if ($db_success && $mail_success) {
    header("Location: thank-you.php");
    exit();
  } else {
    if (!$db_success) {
      $alert = "<div class='alert alert-danger'>Invalid email address or database error.</div>";
    } elseif (!$mail_success) {
      $alert = "<div class='alert alert-danger'>Failed to send email. Try again later.</div>";
    }
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Contact Us</h2>
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <form action="" method="POST" enctype="multipart/form-data">
            <div class="row g-3">

              <!-- Name -->
              <div class="col-md-6">
                <label for="name" class="form-label">Your Name</label>
                <input name="name" type="text" class="form-control" id="name" placeholder="Enter your name" required>
              </div>

              <!-- Email -->
              <div class="col-md-6">
                <label for="email" class="form-label">Your Email</label>
                <input name="email" type="email" class="form-control" id="email" placeholder="Enter your email" required>
              </div>

              <!-- Subject -->
              <div class="col-12">
                <label for="subject" class="form-label">Subject</label>
                <input name="subject" type="text" class="form-control" id="subject" placeholder="Enter subject" required>
              </div>

              <!-- Message -->
              <div class="col-12">
                <label for="message" class="form-label">Message</label>
                <textarea name="message" class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
              </div>
              <div class="col-12">
                <input name="attachment" type="file" class="form-control" id="attachment"
                  accept="application/pdf" required>
              </div>
              <div class="col-12">
                <?php if (!empty($alert)) echo $alert; ?>
              </div>
              

              <!-- Submit Button -->
              <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary px-5" name="submit">Send Message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>