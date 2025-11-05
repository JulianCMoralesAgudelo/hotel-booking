<?php
ob_start(); // previene errores de "headers already sent"

require "../includes/header.php";
require "../config/config.php";

// 🚫 Si el usuario ya está logueado → redirigir
if (isset($_SESSION['username'])) {
    header("Location: " . APPURL);
    exit;
}

// 🧾 Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('⚠️ One or more fields are empty');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('❌ Invalid email format');</script>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            // consulta protegida
            $stmt = $conn->prepare("
                INSERT INTO users (username, email, mypassword)
                VALUES (:username, :email, :mypassword)
            ");
            $stmt->execute([
                ":username" => $username,
                ":email" => $email,
                ":mypassword" => $hashedPassword,
            ]);

            echo "<script>alert('✅ Registration successful! You can now log in.');</script>";
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo "<script>alert('⚠️ This email is already registered. Please log in instead.');</script>";
            } else {
                error_log('Registration error: ' . $e->getMessage());
                echo "<script>alert('❌ Unexpected error during registration. Please try again later.');</script>";
            }
        }
    }
}

ob_end_flush();
?>

<!-- 🌅 Hero -->
<div class="hero-wrap js-fullheight" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
      <div class="col-md-8 text-center ftco-animate">
        <h1 class="text-white mb-3">Create Your Account</h1>
        <p class="lead text-white">Join us and start booking your next stay</p>
      </div>
    </div>
  </div>
</div>

<!-- 🧾 Registro -->
<section class="ftco-section ftco-book ftco-no-pt ftco-no-pb">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 mt-5">
        <form action="register.php" method="POST" class="appointment-form shadow-lg p-5 rounded bg-white">
          <h3 class="mb-4 text-center">📝 Register</h3>

          <div class="form-group mb-3">
            <label for="username">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
          </div>

          <div class="form-group mb-3">
            <label for="email">Email address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>

          <div class="form-group mb-4">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter a secure password" required>
          </div>

          <div class="form-group text-center">
            <input type="submit" name="submit" value="Register" class="btn btn-primary py-3 px-5">
          </div>

          <div class="text-center mt-3">
            <small>Already have an account? <a href="<?php echo APPURL; ?>/auth/login.php">Login here</a></small>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require "../includes/footer.php"; ?>
