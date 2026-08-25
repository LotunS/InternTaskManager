<?php require 'connection.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin | Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  
  <!-- Bootstrap & AdminLTE -->
  <link rel="stylesheet" href="css/adminlte.css" />
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="hold-transition login-page bg-light">

<div class="login-box">
  <div class="card shadow-sm">
    <div class="card-header text-center bg-primary text-white">
      <h1 class="mb-0"><b>Violet</b>Pro</h1>
    </div>
    <div class="card-body">
      <p class="text-center mb-4">Sign in to start your session</p>

      <div class="mb-3">
        <label for="login_email" class="form-label">Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" id="login_email" class="form-control" placeholder="Email">
        </div>
      </div>

      <div class="mb-3">
        <label for="login_password" class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" id="login_password" class="form-control" placeholder="Password">
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-6 d-flex align-items-center">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="flex_check_default">
            <label class="form-check-label" for="flex_check_default">Remember Me</label>
          </div>
        </div>
        <div class="col-6">
          <button type="button" id="login_btn" class="btn btn-primary w-100">Sign In</button>
        </div>
      </div>

      <p class="text-center mb-0">
        <a href="forgot-password.php">I forgot my password</a>
      </p>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="js/jquery.js"></script>
<script src="js/sweetalert.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/adminlte.js"></script>

<script>
$(document).ready(function() {
  $('#login_btn').on('click', function () {
    let email = $('#login_email').val().trim();
    let password = $('#login_password').val().trim();
    let remember_me = $('#flex_check_default').is(':checked') ? 1 : 0;

    $.ajax({
      url: 'login_action.php',
      type: 'POST',
      data: { email, password, remember_me, action: 'check' },
      success: function(response) {
        if(response === 'valid') {
          window.location.href = "index.php";
        } else if(response === 'invalid') {
          Swal.fire('Invalid', 'Wrong username or password!', 'warning');
        } else {
          Swal.fire('Error', 'An unexpected error occurred.', 'error');
        }
      }
    });
  });
});
</script>

</body>
</html>
