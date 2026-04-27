<?php
session_start();
require "db_conn.php";

$error_message = "";

if (isset($_POST["login"])) {
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {

        // ✅ Table name: users (confirmed from DB screenshot)
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        if ($user) {
            // ✅ Support BOTH plain text (existing accounts) AND hashed passwords (new accounts)
            $passwordMatch = false;

            if (password_verify($password, $user['password'])) {
                // New accounts created with password_hash()
                $passwordMatch = true;
            } elseif ($password === $user['password']) {
                // Existing plain-text passwords (e.g. admin / 1234)
                $passwordMatch = true;

                // Auto-upgrade plain text to hashed on successful login
                $hashed     = password_hash($password, PASSWORD_DEFAULT);
                $upd        = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $upd->bind_param("si", $hashed, $user['id']);
                $upd->execute();
                $upd->close();
            }

            if ($passwordMatch) {
                session_regenerate_id(true);
                $_SESSION['email']    = $user['email'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];
                $_SESSION['id']       = $user['id'];

                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: student_dashboard.php");
                }
                exit();
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgriQuiz – Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
<div class="login-wrap">
  <div class="brand-header">
    <div class="brand-logo"><i class="fas fa-seedling"></i></div>
    <div class="brand-name">AgriQuiz</div>
    <div class="brand-sub">Agricultural Learning Platform</div>
  </div>
  <div class="login-card">
    <div class="card-title">Sign in to your account</div>

    <?php if ($error_message): ?>
      <div class="alert-error">
        <i class="fas fa-circle-exclamation"></i>
        <?= htmlspecialchars($error_message) ?>
      </div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
      <div class="field">
        <label for="email">Email address</label>
        <div class="input-wrap">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" id="email" name="email" class="form-control"
            placeholder="you@example.com"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required autocomplete="email">
        </div>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" id="password" name="password" class="form-control"
            placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" class="toggle-pw" onclick="togglePassword()">
            <i class="fas fa-eye" id="toggleIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" name="login" class="btn-login">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
      <a href="getstarted.php" class="btn-cancel">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </form>
  </div>
</div>
<script>
function togglePassword() {
  const pw   = document.getElementById('password');
  const icon = document.getElementById('toggleIcon');
  const show = pw.type === 'password';
  pw.type        = show ? 'text' : 'password';
  icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
}
</script>
</body>
</html>