<?php
$message ="";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Login</title>
</head>
<body>

    <div class="LoginForm">
        <h1>Login</h1>
        <?php if ($message): ?>
      <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input type="email" name="email" placeholder="Email" required><br><br>
      <input type="password" name="password" placeholder="Password" required><br><br>

      <button type="submit" name="login">Login</button>
    </form>

    <p>Don’t have an account? <a href="register.php">Register</a></p>
  </div>

</body>
</html>