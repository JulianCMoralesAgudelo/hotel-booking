<?php
ob_start(); // evita errores de "headers already sent"

require "../includes/header.php";
require "../config/config.php";

// 🚀 Si ya hay sesión activa, redirige al inicio
if (isset($_SESSION['username'])) {
    header("Location: " . APPURL);
    exit;
}

// 🧠 Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo "<script>alert('⚠️ One or more fields are empty');</script>";
    } else {
        try {
            // consulta protegida
            $stmt = $conn->prepare("SELECT id, username, mypassword FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // verificación segura
            if ($user && password_verify($password, $user['mypassword'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['id'] = $user['id'];

                header("Location: " . APPURL);
                exit;
            } else {
                echo "<script>alert('❌ Incorrect email or password');</script>";
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            echo "<script>alert('Database error. Please try again later.');</script>";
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
        <h1 class="text-white mb-3">Welcome Back</h1>
        <p class="lead text-white">Log in to continue your booking experience</p>
      </div>
    </div>
  </div>
</div>

<!-- 🧾 Formulario de Login -->
<section class="ftco-section ftco-book ftco-no-pt ftco-no-pb">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 mt-5">
        <form action="login.php" method="POST" class="appointment-form shadow-lg p-5 rounded bg-white">
          <h3 class="mb-4 text-center">🔐 Login</h3>

          <div class="form-group mb-3">
            <label for="email">Email address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>

          <div class="form-group mb-4">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>

          <div class="form-group text-center">
            <input type="submit" name="submit" value="Login" class="btn btn-primary py-3 px-5">
          </div>

          <div class="text-center mt-3">
            <small>Don’t have an account? <a href="<?php echo APPURL; ?>/auth/register.php">Register here</a></small>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require "../includes/footer.php"; ?>
