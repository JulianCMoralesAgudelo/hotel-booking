<?php require "includes/header.php"; ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs mb-2">
          <span class="mr-2"><a href="<?php echo APPURL; ?>">Home <i class="fa fa-chevron-right"></i></a></span>
          <span>About Us <i class="fa fa-chevron-right"></i></span>
        </p>
        <h1 class="mb-0 bread">About Us</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row">
      <?php
      $services = [
        ["services-1.jpg", "Map Direction", "Even the all-powerful Pointing has no control about the blind texts; it is an almost unorthographic world."],
        ["services-2.jpg", "Accommodation Services", "Enjoy comfort and convenience with our modern facilities and attentive service."],
        ["image_2.jpg", "Great Experience", "We provide an unforgettable experience combining comfort, beauty, and personalized attention."]
      ];
      foreach ($services as $service): ?>
        <div class="col-md-4 d-flex services align-self-stretch px-4 ftco-animate">
          <div class="d-block services-wrap text-center">
            <div class="img" style="background-image: url('<?php echo APPURL; ?>/images/<?php echo htmlspecialchars($service[0]); ?>');"></div>
            <div class="media-body py-4 px-3">
              <h3 class="heading"><?php echo htmlspecialchars($service[1]); ?></h3>
              <p><?php echo htmlspecialchars($service[2]); ?></p>
              <p><a href="#" class="btn btn-primary">Read more</a></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ftco-section testimony-section bg-light">
  <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <h2>Happy Clients &amp; Feedbacks</h2>
      </div>
    </div>
    <div class="row ftco-animate">
      <div class="col-md-12">
        <div class="carousel-testimony owl-carousel">
          <?php
          $clients = [
            ["person_1.jpg", "Racky Henderson", "Father"],
            ["person_2.jpg", "Henry Dee", "Businesswoman"],
            ["person_3.jpg", "Mark Huff", "Traveler"],
            ["person_4.jpg", "Rodel Golez", "Designer"],
            ["person_1.jpg", "Ken Bosh", "Entrepreneur"]
          ];
          foreach ($clients as $client): ?>
            <div class="item">
              <div class="testimony-wrap d-flex">
                <div class="user-img" style="background-image: url('<?php echo APPURL; ?>/images/<?php echo htmlspecialchars($client[0]); ?>')"></div>
                <div class="text pl-4">
                  <span class="quote d-flex align-items-center justify-content-center">
                    <i class="fa fa-quote-left"></i>
                  </span>
                  <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p>
                  <p class="name"><?php echo htmlspecialchars($client[1]); ?></p>
                  <span class="position"><?php echo htmlspecialchars($client[2]); ?></span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row no-gutters">
      <div class="col-md-6 wrap-about">
        <div class="img img-2 mb-4" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');"></div>
        <h2>The most recommended vacation rental</h2>
        <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.
        It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p>
      </div>

      <div class="col-md-6 wrap-about ftco-animate">
        <div class="heading-section">
          <div class="pl-md-5">
            <h2 class="mb-2">What we offer</h2>
          </div>
        </div>
        <div class="pl-md-5">
          <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
          <div class="row">
            <?php
            $offers = [
              ["flaticon-diet", "Tea Coffee"],
              ["flaticon-workout", "Hot Showers"],
              ["flaticon-diet-1", "Laundry"],
              ["flaticon-first", "Air Conditioning"],
              ["flaticon-wifi", "Free Wifi"],
              ["flaticon-kitchen", "Kitchen"],
              ["flaticon-iron", "Ironing"],
              ["flaticon-locker", "Lockers"]
            ];
            foreach ($offers as $item): ?>
              <div class="services-2 col-lg-6 d-flex w-100">
                <div class="icon d-flex justify-content-center align-items-center">
                  <span class="<?php echo htmlspecialchars($item[0]); ?>"></span>
                </div>
                <div class="media-body pl-3">
                  <h3 class="heading"><?php echo htmlspecialchars($item[1]); ?></h3>
                  <p>A small river named Duden flows by their place and supplies it with the necessary.</p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require "includes/footer.php"; ?>
