<?php
session_start();
require "config/db.php";

$error = "";
$name = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $error = "Please fill in every field.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "That email address doesn't look right.";
    } elseif (strlen($password) < 6) {
        $error = "Your password needs at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "The two passwords don't match.";
    } else {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "An account with this email already exists. Try logging in.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $name, $email, $hash);
            $ins->execute();
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create account · Taskora</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
  <main class="auth-card">
    <h1 class="brand">Taskora</h1>
    <p class="tagline">A little organization, a lot of ambition.</p>

    <h2>Create your account</h2>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <label for="name">Your name</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <label for="confirm">Confirm password</label>
      <input type="password" id="confirm" name="confirm" required>

      <button type="submit" class="btn">Create account</button>
    </form>

    <p class="switch">Already have an account? <a href="login.php">Log in</a></p>
  </main>
</body>
</html>
