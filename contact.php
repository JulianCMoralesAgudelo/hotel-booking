<?php require "includes/header.php"; ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs mb-2">
          <span class="mr-2"><a href="<?php echo APPURL; ?>">Home <i class="fa fa-chevron-right"></i></a></span>
          <span>Contact <i class="fa fa-chevron-right"></i></span>
        </p>
        <h1 class="mb-0 bread">Contact Us</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row no-gutters">

      <!-- 🗺️ Bloque del mapa -->
      <div class="col-md-8">
        <div id="map" class="map" style="min-height: 450px;">
          <noscript>
            <div class="p-5 text-center bg-light border rounded">
              <h4 class="mb-3">📍 Map preview unavailable</h4>
              <p class="text-muted mb-0">Please enable scripts or check your Google Maps API key in <code>footer.php</code>.</p>
            </div>
          </noscript>
        </div>
      </div>

      <!-- 📝 Bloque lateral -->
      <div class="col-md-4 p-4 p-md-5 bg-white">
        <h2 class="font-weight-bold mb-4">Let's get started</h2>
        <p>
          Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
          there live the blind texts. Separated they live in Bookmarksgrove right at the coast of
          the Semantics, a large language ocean.
        </p>
        <p><a href="<?php echo APPURL; ?>/rooms.php" class="btn btn-primary">Book Apartment Now</a></p>
      </div>

      <!-- 📬 Formulario de contacto -->
      <div class="col-md-12">
        <div class="wrapper">
          <div class="row no-gutters">
            <div class="col-lg-8 col-md-7 d-flex align-items-stretch">
              <div class="contact-wrap w-100 p-md-5 p-4">

                <?php
                // Procesamiento del formulario
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = trim($_POST['name'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $subject = trim($_POST['subject'] ?? '');
                    $message = trim($_POST['message'] ?? '');

                    if ($name && $email && $subject && $message) {
                        echo "<div class='alert alert-success'>✅ Your message has been sent successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>⚠️ Please fill out all required fields.</div>";
                    }
                }
                ?>

                <h3 class="mb-4">Get in touch</h3>
                <form method="POST" id="contactForm" name="contactForm" class="contactForm">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="name">Full Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="label" for="email">Email Address</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="label" for="subject">Subject</label>
                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="label" for="message">Message</label>
                        <textarea name="message" class="form-control" id="message" cols="30" rows="4" placeholder="Message" required></textarea>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <input type="submit" value="Send Message" class="btn btn-primary">
                      </div>
                    </div>
                  </div>
                </form>

              </div>
            </div>

            <!-- 📞 Información de contacto -->
            <div class="col-lg-4 col-md-5 d-flex align-items-stretch">
              <div class="info-wrap bg-primary w-100 p-md-5 p-4 text-white">
                <h3>Let's get in touch</h3>
                <p class="mb-4">We're open for any suggestion or just to have a chat</p>

                <div class="dbox w-100 d-flex align-items-start mb-3">
                  <div class="icon d-flex align-items-center justify-content-center">
                    <span class="fa fa-map-marker"></span>
                  </div>
                  <div class="text pl-3">
                    <p><span>Address:</span> 198 West 21th Street, Suite 721, New York NY 10016</p>
                  </div>
                </div>

                <div class="dbox w-100 d-flex align-items-center mb-3">
                  <div class="icon d-flex align-items-center justify-content-center">
                    <span class="fa fa-phone"></span>
                  </div>
                  <div class="text pl-3">
                    <p><span>Phone:</span> <a href="tel://1234567920" class="text-white">+1 235 2355 98</a></p>
                  </div>
                </div>

                <div class="dbox w-100 d-flex align-items-center mb-3">
                  <div class="icon d-flex align-items-center justify-content-center">
                    <span class="fa fa-paper-plane"></span>
                  </div>
                  <div class="text pl-3">
                    <p><span>Email:</span> <a href="mailto:info@yoursite.com" class="text-white">info@yoursite.com</a></p>
                  </div>
                </div>

                <div class="dbox w-100 d-flex align-items-center">
                  <div class="icon d-flex align-items-center justify-content-center">
                    <span class="fa fa-globe"></span>
                  </div>
                  <div class="text pl-3">
                    <p><span>Website:</span> <a href="#" class="text-white">yoursite.com</a></p>
                  </div>
                </div>
              </div>
            </div>
          </div> <!-- row -->
        </div> <!-- wrapper -->
      </div>
    </div>
  </div>
</section>

<?php require "includes/footer.php"; ?>
