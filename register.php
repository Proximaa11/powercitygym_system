<?php
include "includes/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {
    $fullname = $_POST["fullname"] ?? "";
    $email    = $_POST["email"] ?? "";
    $role     = $_POST["role"] ?? "";
    $passwordRaw = $_POST["password"] ?? "";

    // hash the password
    $password = password_hash($passwordRaw, PASSWORD_DEFAULT);

    // basic check
    $check = mysqli_query($conn, "SELECT 1 FROM users WHERE email='$email' LIMIT 1");

    if ($check && mysqli_num_rows($check) > 0) {
        $message = "Email already exists!";
    } else {
        $query = "INSERT INTO users (fullname, email, password, role)
                  VALUES ('$fullname', '$email', '$password', '$role')";

        if (mysqli_query($conn, $query)) {
            $message = "Registered successfully";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Register</title>
</head>
<body>

    <div class="RegisterForm">
        <h1>Register</h1>

        <?php if ($message): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="fullname" placeholder="Full Name" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="trainer">Trainer</option>
                <option value="user">Member</option>
            </select>
            <br><br>

            <button type="submit" name="register">Register</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
    
</body>
</html>