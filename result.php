<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit; }
if (!isset($_SESSION['easy_score']))     { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['score'])) {
    $_SESSION['hard_score'] = (int)$_POST['score'];
}

$easy    = (int)($_SESSION['easy_score']   ?? 0);
$medium  = (int)($_SESSION['medium_score'] ?? 0);
$hard    = (int)($_SESSION['hard_score']   ?? 0);
$total   = $easy + $medium + $hard;
$percent = round(($total / 30) * 100);
$uname   = $_SESSION['user_name'];
$uemail  = $_SESSION['user_email'] ?? '';

// Save result
$result_data = [
    'name'    => $uname,
    'email'   => $uemail,
    'easy'    => $easy,
    'medium'  => $medium,
    'hard'    => $hard,
    'total'   => $total,
    'percent' => $percent,
    'date'    => date('Y-m-d H:i:s')
];
$file    = 'results.json';
$results = file_exists($file) ? (json_decode(file_get_contents($file), true) ?? []) : [];
$results[] = $result_data;
file_put_contents($file, json_encode($results, JSON_PRETTY_PRINT));

// Clear quiz session but keep user session
unset($_SESSION['easy_score'], $_SESSION['medium_score'], $_SESSION['hard_score'], $_SESSION['start_time']);

if ($percent >= 80)      $grade = ['A+', '🏆', 'Zabardast! Aap genius hain!',     'grade-gold'];
elseif ($percent >= 60)  $grade = ['B',  '🥈', 'Bohat acha! Mehnat rang layi!',    'grade-silver'];
elseif ($percent >= 40)  $grade = ['C',  '🥉', 'Theek hai, mazeed practice karo!', 'grade-bronze'];
else                     $grade = ['D',  '😔', 'Himmat mat haro, dobara koshish!',  'grade-poor'];
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QuizMaster Pro - Aapka Result</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="bg-overlay result-bg"></div>
<div class="confetti-container" id="confetti"></div>
<div class="user-bar">
  <span class="user-welcome">👋 <strong><?= htmlspecialchars($uname) ?></strong></span>
  <a href="logout.php" class="user-logout">🚪 Logout</a>
</div>
<div class="result-wrapper">
  <div class="result-card">
    <div class="result-header">
      <div class="trophy-icon"><?= $grade[1] ?></div>
      <h1 class="result-title">Quiz Mukammal!</h1>
      <p class="result-name">Shahbaash, <?= htmlspecialchars($uname) ?>!</p>
    </div>
    <div class="score-circle <?= $grade[3] ?>">
      <div class="score-inner">
        <span class="score-percent"><?= $percent ?>%</span>
        <span class="score-grade"><?= $grade[0] ?></span>
      </div>
    </div>
    <p class="grade-message"><?= $grade[2] ?></p>
    <div class="score-breakdown">
      <div class="score-item">
        <span class="score-label">⭐ Easy</span>
        <div class="score-bar-wrap"><div class="score-bar" style="width:<?= ($easy/10)*100 ?>%"></div></div>
        <span class="score-val"><?= $easy ?>/10</span>
      </div>
      <div class="score-item">
        <span class="score-label">⚡ Medium</span>
        <div class="score-bar-wrap"><div class="score-bar medium-bar" style="width:<?= ($medium/10)*100 ?>%"></div></div>
        <span class="score-val"><?= $medium ?>/10</span>
      </div>
      <div class="score-item">
        <span class="score-label">🔥 Hard</span>
        <div class="score-bar-wrap"><div class="score-bar hard-bar" style="width:<?= ($hard/10)*100 ?>%"></div></div>
        <span class="score-val"><?= $hard ?>/10</span>
      </div>
    </div>
    <div class="total-score">Total Score: <strong><?= $total ?>/30</strong></div>
    <div class="result-actions">
      <a href="index.php" class="btn-restart">🔄 Dobara Khelo</a>
    </div>
  </div>
</div>
<script>
<?php if ($percent >= 40): ?>
const confettiContainer = document.getElementById('confetti');
const colors = ['#FFD700','#FF6B6B','#4ECDC4','#45B7D1','#96CEB4','#FFEAA7'];
for (let i = 0; i < 80; i++) {
  setTimeout(() => {
    const c = document.createElement('div');
    c.className = 'confetti-piece';
    c.style.left = Math.random()*100+'vw';
    c.style.backgroundColor = colors[Math.floor(Math.random()*colors.length)];
    c.style.animationDuration = (Math.random()*2+2)+'s';
    c.style.animationDelay = Math.random()*2+'s';
    c.style.width = c.style.height = (Math.random()*10+6)+'px';
    confettiContainer.appendChild(c);
    setTimeout(()=>c.remove(),4000);
  }, i*50);
}
<?php endif; ?>
</script>
</body></html>
