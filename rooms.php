<?php
require "includes/header.php";
?>

<!-- HERO SECTION -->
<section class="hero-wrap hero-wrap-2" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs mb-2">
          <span class="mr-2"><a href="<?php echo APPURL; ?>">Home <i class="fa fa-chevron-right"></i></a></span>
          <span>Services <i class="fa fa-chevron-right"></i></span>
        </p>
        <h1 class="mb-0 bread">Our Services</h1>
      </div>
    </div>
  </div>
</section>

<!-- MAIN SERVICES -->
<section class="ftco-section bg-light">
  <div class="container">
    <div class="row">
      <?php
      $services = [
        ["services-1.jpg", "Map Direction", "Find your way easily with our smart map integration."],
        ["services-2.jpg", "Accommodation Services", "Enjoy comfort and convenience with our modern facilities and attentive service."],
        ["image_2.jpg", "Great Experience", "We provide an unforgettable experience combining comfort, beauty, and personalized attention."]
      ];

      foreach ($services as $srv): ?>
        <div class="col-md-4 d-flex services align-self-stretch px-4 ftco-animate">
          <div class="d-block services-wrap text-center">
            <div class="img" style="background-image: url('<?php echo APPURL; ?>/images/<?php echo $srv[0]; ?>');"></div>
            <div class="media-body py-4 px-3">
              <h3 class="heading"><?php echo htmlspecialchars($srv[1]); ?></h3>
              <p><?php echo htmlspecialchars($srv[2]); ?></p>
              <p><a href="#" class="btn btn-primary">Read more</a></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- AMENITIES -->
<section class="ftco-section bg-light ftco-no-pt">
  <div class="container">
    <div class="row no-gutters justify-content-center pb-5 mb-3">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <h2>Our Amenities</h2>
      </div>
    </div>

    <div class="row">
      <?php
      $amenities = [
        ["flaticon-diet", "Tea & Coffee"],
        ["flaticon-workout", "Hot Showers"],
        ["flaticon-diet-1", "Laundry"],
        ["flaticon-first", "Air Conditioning"],
        ["flaticon-wifi", "Free Wifi"],
        ["flaticon-kitchen", "Kitchen"],
        ["flaticon-iron", "Ironing"],
        ["flaticon-locker", "Lockers"]
      ];

      foreach ($amenities as $item): ?>
        <div class="services-2 col-md-3 d-flex w-100 ftco-animate">
          <div class="icon d-flex justify-content-center align-items-center">
            <span class="<?php echo $item[0]; ?>"></span>
          </div>
          <div class="media-body pl-3">
            <h3 class="heading"><?php echo htmlspecialchars($item[1]); ?></h3>
            <p>A small river named Duden flows by their place and supplies it with the necessary.</p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require "includes/footer.php"; ?>
