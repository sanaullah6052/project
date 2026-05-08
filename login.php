<?php
session_start();
if (isset($_SESSION['user_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Email aur password dono likhein!";
    } else {
        $users = [];
        if (file_exists('users.json')) {
            $users = json_decode(file_get_contents('users.json'), true) ?? [];
        }
        $found = false;
        foreach ($users as $u) {
            if ($u['email'] === $email && password_verify($password, $u['password'])) {
                $found = true;
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id']        = $u['id'];
                $_SESSION['user_name']      = $u['name'];
                $_SESSION['user_email']     = $u['email'];
                header('Location: index.php');
                exit;
            }
        }
        if (!$found) {
            $error = "Email ya password galat hai!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - QuizMaster Pro</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="bg-overlay"></div>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">🧠</div>
    <h2 class="auth-title">Login Karein</h2>
    <p class="auth-sub">QuizMaster Pro mein wapas aagaye!</p>

    <?php if ($error): ?>
      <div class="alert alert-error">❌ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="auth-form">
      <div class="input-group">
        <label>📧 Email Address</label>
        <input type="email" name="email" placeholder="ali@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="input-group">
        <label>🔒 Password</label>
        <input type="password" name="password" placeholder="Aapka password" required>
      </div>
      <button type="submit" class="auth-btn">🚀 Login Karein</button>
    </form>
    <p class="auth-switch">Account nahi hai? <a href="register.php">Register Karein →</a></p>
  </div>
</div>
</body>
</html>
