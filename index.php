<?php
require "config/config.php";
require "includes/header.php";

// ===========================
// 🏨 Consultar hoteles activos
// ===========================
$hotelsStmt = $conn->query("SELECT * FROM hotels WHERE status = 1");
$hotelsStmt->execute();
$allHotels = $hotelsStmt->fetchAll(PDO::FETCH_OBJ);

// ===========================
// 🛏️ Consultar habitaciones activas
// ===========================
$roomsStmt = $conn->query("SELECT * FROM rooms WHERE status = 1");
$roomsStmt->execute();
$allRooms = $roomsStmt->fetchAll(PDO::FETCH_OBJ);
?>

<!-- HERO SECTION -->
<div class="hero-wrap js-fullheight" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
      <div class="col-md-7 ftco-animate">
        <h2 class="subheading">Welcome to Vacation Rental</h2>
        <h1 class="mb-4">Rent an apartment for your vacation</h1>
        <p>
          <a href="<?php echo APPURL; ?>/about.php" class="btn btn-primary">Learn more</a>
          <a href="<?php echo APPURL; ?>/contact.php" class="btn btn-white">Contact us</a>
        </p>
      </div>
    </div>
  </div>
</div>

<!-- HOTELS SECTION -->
<section class="ftco-section ftco-services">
  <div class="container">
    <div class="row">
      <?php foreach ($allHotels as $hotel): ?>
        <div class="col-md-4 d-flex services align-self-stretch px-4 ftco-animate">
          <div class="d-block services-wrap text-center">
            <div class="img" style="background-image: url('<?php echo HOTELSIMAGES . '/' . htmlspecialchars($hotel->image); ?>');"></div>
            <div class="media-body py-4 px-3">
              <h3 class="heading"><?php echo htmlspecialchars($hotel->name); ?></h3>
              <p><?php echo htmlspecialchars($hotel->description); ?></p>
              <p>Location: <?php echo htmlspecialchars($hotel->location); ?></p>
              <p><a href="<?php echo APPURL; ?>/rooms.php?id=<?php echo $hotel->id; ?>" class="btn btn-primary">View rooms</a></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ROOMS SECTION -->
<section class="ftco-section bg-light">
  <div class="container-fluid px-md-0">
    <div class="row no-gutters justify-content-center pb-5 mb-3">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <h2>Apartment Rooms</h2>
      </div>
    </div>
    <div class="row no-gutters">
      <?php foreach ($allRooms as $room): ?>
        <div class="col-lg-6">
          <div class="room-wrap d-md-flex">
            <a href="<?php echo APPURL; ?>/rooms/room-single.php?id=<?php echo $room->id; ?>" class="img" style="background-image: url('<?php echo ROOMSIMAGES . '/' . htmlspecialchars($room->image); ?>');"></a>
            <div class="half left-arrow d-flex align-items-center">
              <div class="text p-4 p-xl-5 text-center">
                <p class="star mb-0">
                  <span class="fa fa-star"></span><span class="fa fa-star"></span>
                  <span class="fa fa-star"></span><span class="fa fa-star"></span>
                  <span class="fa fa-star"></span>
                </p>
                <h3 class="mb-3">
                  <a href="<?php echo APPURL; ?>/rooms/room-single.php?id=<?php echo $room->id; ?>">
                    <?php echo htmlspecialchars($room->name); ?>
                  </a>
                </h3>
                <ul class="list-accomodation">
                  <li><span>Max:</span> <?php echo (int)$room->num_persons; ?> Persons</li>
                  <li><span>Size:</span> <?php echo htmlspecialchars($room->size); ?> m²</li>
                  <li><span>View:</span> <?php echo htmlspecialchars($room->view); ?></li>
                  <li><span>Bed:</span> <?php echo htmlspecialchars($room->num_beds); ?></li>
                  <li><span>Price per Night:</span> $<?php echo number_format($room->price, 2); ?></li>
                </ul>
                <p class="pt-1">
                  <a href="<?php echo APPURL; ?>/rooms/room-single.php?id=<?php echo $room->id; ?>" class="btn-custom px-3 py-2">
                    View Room Details <span class="icon-long-arrow-right"></span>
                  </a>
                </p>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURES SECTION -->
<section class="ftco-section bg-light">
  <div class="container">
    <div class="row no-gutters">
      <div class="col-md-6 wrap-about">
        <div class="img img-2 mb-4" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');"></div>
        <h2>The most recommended vacation rental</h2>
        <p>
          A small river named Duden flows by their place and supplies it with the necessary regelialia.
          It is a paradisematic country, in which roasted parts of sentences fly into your mouth.
        </p>
      </div>

      <div class="col-md-6 wrap-about ftco-animate">
        <div class="heading-section">
          <div class="pl-md-5">
            <h2 class="mb-2">What we offer</h2>
          </div>
        </div>
        <div class="pl-md-5">
          <p>
            Enjoy an unforgettable experience with our premium amenities and services designed for your comfort.
          </p>
          <div class="row">
            <?php
            $services = [
              ["flaticon-diet", "Tea & Coffee"],
              ["flaticon-workout", "Hot Showers"],
              ["flaticon-diet-1", "Laundry"],
              ["flaticon-first", "Air Conditioning"],
              ["flaticon-wifi", "Free Wifi"],
              ["flaticon-kitchen", "Kitchen"],
              ["flaticon-iron", "Ironing"],
              ["flaticon-locker", "Lockers"]
            ];
            foreach ($services as $s):
            ?>
              <div class="services-2 col-lg-6 d-flex w-100">
                <div class="icon d-flex justify-content-center align-items-center">
                  <span class="<?php echo $s[0]; ?>"></span>
                </div>
                <div class="media-body pl-3">
                  <h3 class="heading"><?php echo $s[1]; ?></h3>
                  <p>Available for all our guests during their stay.</p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA SECTION -->
<section class="ftco-intro" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-9 text-center">
        <h2>Ready to get started?</h2>
        <p class="mb-4">It’s safe to book online with us! Get your dream stay in just a few clicks.</p>
        <p class="mb-0">
          <a href="<?php echo APPURL; ?>/about.php" class="btn btn-primary px-4 py-3">Learn More</a>
          <a href="<?php echo APPURL; ?>/contact.php" class="btn btn-white px-4 py-3">Contact Us</a>
        </p>
      </div>
    </div>
  </div>
</section>

<?php require "includes/footer.php"; ?>
