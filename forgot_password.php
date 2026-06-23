<?php
require('database.php');
if (isset($_POST['email'])) {
$email = mysqli_real_escape_string($con, $_POST['email']);
$check_user = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($check_user) > 0) {
$token = bin2hex(random_bytes(50));
mysqli_query($con, "INSERT INTO password_resets (email, token) VALUES ('$email', '$token')");
echo "<p>Password reset link: <a href='reset_password.php?token=$token'>Reset Password</a></p>";
} else {
echo "<p>Email not found.</p>";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Forgot Password</title>
</head>
<body>
<div class="form">
<h1>Forgot Password</h1>
<form action="" method="post" name="submit">
<input type="text" name="email" placeholder="Email" required />
<input name="submit" type="submit" value="submit" />
</form>
<p>Back to <a href='login.php'>Login</a></p>
</div>
</body>
</html>