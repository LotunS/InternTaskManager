<?php
session_start();

$_SESSION = [];
session_unset();
session_destroy();

// Redirect to login page
echo '<script>window.location.href="login.php"</script>';
exit;
