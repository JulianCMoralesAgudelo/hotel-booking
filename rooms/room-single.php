<?php
// Aseguramos que no haya espacios ni líneas antes de este bloque
require "../includes/header.php";
require "../config/config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consultar la habitación
    $room = $conn->prepare("SELECT * FROM rooms WHERE status = 1 AND id = :id");
    $room->execute([':id' => $id]);
    $singleRoom = $room->fetch(PDO::FETCH_OBJ);

    if (!$singleRoom) {
        echo "<script>window.location.href='" . APPURL . "/404.php'</script>";
        exit;
    }

    // Consultar utilidades
    $utilities = $conn->prepare("SELECT * FROM utilities WHERE room_id = :id");
    $utilities->execute([':id' => $id]);
    $allUtilities = $utilities->fetchAll(PDO::FETCH_OBJ);

    // Procesar reserva
    if (isset($_POST['submit'])) {
        $required = ['email', 'phone_number', 'full_name', 'check_in', 'check_out'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                echo "<script>alert('All fields are required');</script>";
                exit;
            }
        }

        $check_in = date_create($_POST['check_in']);
        $check_out = date_create($_POST['check_out']);
        $email = $_POST['email'];
        $phone_number = $_POST['phone_number'];
        $full_name = $_POST['full_name'];
        $hotel_name = $singleRoom->hotel_name;
        $room_name = $singleRoom->name;
        $user_id = $_SESSION['id'] ?? null;
        $status = "Pending";

        $days = date_diff($check_in, $check_out)->format('%a');
        $_SESSION['price'] = $singleRoom->price * intval($days);

        // Validación de fechas
        if (strtotime($_POST['check_in']) <= strtotime('today')) {
            echo "<script>alert('Check-in must be from tomorrow onwards');</script>";
        } elseif (strtotime($_POST['check_in']) >= strtotime($_POST['check_out'])) {
            echo "<script>alert('Check-out must be after check-in');</script>";
        } else {
            $booking = $conn->prepare("INSERT INTO bookings 
                (check_in, check_out, email, phone_number, full_name, hotel_name, room_name, status, payment, user_id)
                VALUES (:check_in, :check_out, :email, :phone_number, :full_name, :hotel_name, :room_name, :status, :payment, :user_id)");

            $booking->execute([
                ":check_in" => $_POST['check_in'],
                ":check_out" => $_POST['check_out'],
                ":email" => $email,
                ":phone_number" => $phone_number,
                ":full_name" => $full_name,
                ":hotel_name" => $hotel_name,
                ":room_name" => $room_name,
                ":status" => $status,
                ":payment" => $_SESSION['price'],
                ":user_id" => $user_id,
            ]);

            echo "<script>window.location.href='" . APPURL . "/rooms/pay.php'</script>";
        }
    }
} else {
    echo "<script>window.location.href='" . APPURL . "/404.php'</script>";
    exit;
}
?>

<div class="hero-wrap js-fullheight" style="background-image: url('<?php echo ROOMSIMAGES; ?>/<?php echo $singleRoom->image; ?>');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
      <div class="col-md-7 ftco-animate">
        <h2 class="subheading">Welcome to Vacation Rental</h2>
        <h1 class="mb-4"><?php echo htmlspecialchars($singleRoom->name); ?></h1>
      </div>
    </div>
  </div>
</div>

<section class="ftco-section ftco-book ftco-no-pt ftco-no-pb">
  <div class="container">
    <div class="row justify-content-end">
      <div class="col-lg-4">
        <form action="<?php echo APPURL; ?>/rooms/room-single.php?id=<?php echo $id; ?>" method="POST" class="appointment-form" style="margin-top: -568px;">
          <h3 class="mb-3">Book this room</h3>
          <div class="row">
            <div class="col-md-12 mb-2">
              <input type="text" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-12 mb-2">
              <input type="text" name="full_name" class="form-control" placeholder="Full Name">
            </div>
            <div class="col-md-12 mb-2">
              <input type="text" name="phone_number" class="form-control" placeholder="Phone Number">
            </div>
            <div class="col-md-6 mb-2">
              <input type="text" name="check_in" class="form-control appointment_date-check-in" placeholder="Check-In">
            </div>
            <div class="col-md-6 mb-2">
              <input type="text" name="check_out" class="form-control appointment_date-check-out" placeholder="Check-Out">
            </div>

            <?php if (isset($_SESSION['username'])) : ?>
              <div class="col-md-12">
                <input type="submit" name="submit" value="Book and Pay Now" class="btn btn-primary py-3 px-4 w-100">
              </div>
            <?php else : ?>
              <p class="text-danger px-3">Please log in to book this room.</p>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row no-gutters">
      <div class="col-md-6 wrap-about">
        <div class="img img-2 mb-4" style="background-image: url(<?php echo APPURL; ?>/images/image_2.jpg);"></div>
        <h2>The most recommended vacation rental</h2>
        <p>A small river named Duden flows by their place and supplies it with the necessary regelialia...</p>
      </div>
      <div class="col-md-6 wrap-about ftco-animate">
        <div class="heading-section">
          <div class="pl-md-5">
            <h2 class="mb-2">What we offer</h2>
          </div>
        </div>
        <div class="pl-md-5">
          <div class="row">
            <?php foreach ($allUtilities as $utility) : ?>
              <div class="services-2 col-lg-6 d-flex w-100 mb-3">
                <div class="icon d-flex justify-content-center align-items-center">
                  <span class="<?php echo htmlspecialchars($utility->icon); ?>"></span>
                </div>
                <div class="media-body pl-3">
                  <h3 class="heading"><?php echo htmlspecialchars($utility->name); ?></h3>
                  <p><?php echo htmlspecialchars($utility->description); ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ftco-intro" style="background-image: url(<?php echo APPURL; ?>/images/image_2.jpg);" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container text-center">
    <h2>Ready to get started?</h2>
    <p class="mb-4">It’s safe to book online with us! Get your dream stay in clicks or drop us a line with your questions.</p>
    <p><a href="#" class="btn btn-primary px-4 py-3">Learn More</a> <a href="#" class="btn btn-white px-4 py-3">Contact us</a></p>
  </div>
</section>

<?php require "../includes/footer.php"; ?>
