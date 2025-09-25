<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" type="image/png" href="../assets/img/sms-logo.png" />
  <title>School Management System - Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body 
  class="bg-cover bg-center bg-no-repeat min-h-screen flex items-center justify-center font-sans" 
  style="background-image: linear-gradient(rgba(250, 250, 250, 0.937), rgba(8, 52, 117, 0.942)), url('../assets/img/img.jpg');"
>
  <div class="bg-white bg-opacity-80 rounded-lg shadow-lg max-w-4xl w-full mx-4 flex flex-col md:flex-row overflow-hidden">
    
    <!-- Left panel -->
    <div class="md:w-1/2 p-10 flex flex-col justify-center items-start relative bg-blue-50">
      <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-3">Welcome to</h1>
      <h2 class="text-4xl md:text-5xl font-extrabold text-blue-700 mb-6 leading-tight">CRAD SYSTEM</h2>
      <p class="text-gray-700 mb-8 max-w-md">
        Efficiently manage research proposals, monitor statuses, assign advisers and panels, and explore AI-powered categorization — all in one place.
      </p>
      <a
        href="landing.php"
        class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-md shadow transition duration-300"
      >
        SMS
      </a>
      <div class="absolute right-8 bottom-6 w-32 h-32">
        <img src="../assets/img/logo.png" alt="School Logo" class="w-full h-full object-contain" />
      </div>
    </div>

    <!-- Right panel -->
    <div class="md:w-1/2 bg-white p-10 flex flex-col justify-center">
      <h3 class="text-2xl font-bold text-blue-900 mb-6 text-center">
        Log in to your account
      </h3>
      
      <form id="loginForm" action="php/login.php" method="POST" class="space-y-6">
       <?php if (isset($_SESSION['login_error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['auth_error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['auth_error']; unset($_SESSION['auth_error']); ?></div>
    <?php endif; ?>

        <div>
          <label for="email" class="block text-blue-900 font-semibold mb-1">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          />
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-blue-900 font-semibold mb-1">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          />
        </div>

        <!-- Submit -->
        <div>
        <button
  type="submit"
  class="w-full bg-blue-700 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition duration-300 login-btn"
>
  Login
</button>
        </div>
      </form>

      <p class="mt-6 text-center text-gray-600 text-sm">
        Don’t have an account?
        <a href="register.php" class="text-blue-700 hover:underline">Sign up</a>
      </p>
    </div>
  </div>
  
<!-- AUTHENTICATION MODAL -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="php/verify_code.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="authModalLabel">Verify Your Account</h5>
      </div>
      <div class="modal-body">
        <p>We sent a verification code to your email: <strong><?php echo isset($_SESSION['email_for_verification']) ? $_SESSION['email_for_verification'] : ''; ?></strong></p>
        <div class="mb-3">
          <label for="auth_code" class="form-label">Enter Verification Code</label>
          <input type="text" class="form-control" id="auth_code" name="auth_code" required>
        </div>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="rememberDevice" name="remember_device">
          <label class="form-check-label" for="rememberDevice">Remember this device for 10 days</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Verify</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap + Modal Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($_SESSION['auth_needed']) && $_SESSION['auth_needed'] === true): ?>
<script>
  var authModal = new bootstrap.Modal(document.getElementById('authModal'));
  authModal.show();
</script>
<?php unset($_SESSION['auth_needed']); endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</body>
</html>