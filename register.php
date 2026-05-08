<?php
session_start();
if (isset($_SESSION['user_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password || !$confirm) {
        $error = "Tamam fields bharna zaroori hain!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email sahi nahi hai!";
    } elseif (strlen($password) < 6) {
        $error = "Password kam az kam 6 characters ka hona chahiye!";
    } elseif ($password !== $confirm) {
        $error = "Dono passwords match nahi kartay!";
    } else {
        $users = [];
        if (file_exists('users.json')) {
            $users = json_decode(file_get_contents('users.json'), true) ?? [];
        }
        // Check duplicate email
        foreach ($users as $u) {
            if ($u['email'] === $email) {
                $error = "Yeh email pehle se registered hai!";
                break;
            }
        }
        if (!$error) {
            $users[] = [
                'id'       => uniqid(),
                'name'     => htmlspecialchars($name),
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'joined'   => date('Y-m-d H:i:s')
            ];
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            $success = "Account ban gaya! Ab login karein.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - QuizMaster Pro</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="bg-overlay"></div>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">🧠</div>
    <h2 class="auth-title">Register Karein</h2>
    <p class="auth-sub">QuizMaster Pro mein khushamdeed!</p>

    <?php if ($error): ?>
      <div class="alert alert-error">❌ <?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success">✅ <?= $success ?> <a href="login.php">Login →</a></div>
    <?php endif; ?>

    <form method="POST" class="auth-form">
      <div class="input-group">
        <label>👤 Aapka Naam</label>
        <input type="text" name="name" placeholder="Jaise: Ali Ahmed" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>
      <div class="input-group">
        <label>📧 Email Address</label>
        <input type="email" name="email" placeholder="ali@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="input-group">
        <label>🔒 Password</label>
        <input type="password" name="password" placeholder="Kam az kam 6 characters" required>
      </div>
      <div class="input-group">
        <label>🔒 Password Confirm Karein</label>
        <input type="password" name="confirm" placeholder="Wahi password dobara likhein" required>
      </div>
      <button type="submit" class="auth-btn">✅ Account Banayein</button>
    </form>
    <p class="auth-switch">Pehle se account hai? <a href="login.php">Login Karein →</a></p>
  </div>
</div>
</body>
</html>
