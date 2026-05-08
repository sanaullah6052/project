<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit; }
if (!isset($_SESSION['easy_score'])) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['score'])) {
    $_SESSION['medium_score'] = (int)$_POST['score'];
}
$qData  = json_decode(file_get_contents('questions.json'), true);
$hardQ  = json_encode($qData['hard']);
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QuizMaster Pro - Hard Level</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="bg-overlay hard-bg"></div>
<div class="particles" id="particles"></div>
<div class="user-bar">
  <span class="user-welcome">👋 <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> — Medium Score: <?= $_SESSION['medium_score'] ?>/10</span>
  <a href="logout.php" class="user-logout">🚪 Logout</a>
</div>
<div class="quiz-wrapper">
  <header class="quiz-header">
    <div class="logo">🧠 QuizMaster Pro</div>
    <div class="level-badge hard-badge">🔥 HARD LEVEL</div>
    <div class="timer-box hard-timer" id="timerBox"><span class="timer-icon">⏱</span><span id="timer">03:00</span></div>
  </header>
  <div class="progress-bar-container">
    <div class="progress-track"><div class="progress-fill hard-fill" id="progressFill" style="width:0%"></div></div>
    <span class="progress-text" id="progressText">Question 1 / 10</span>
  </div>
  <div class="question-card hard-card" id="questionCard">
    <div class="question-number hard-num" id="qNumber">Q.1</div>
    <div class="question-text" id="questionText"></div>
    <div class="options-grid" id="optionsGrid"></div>
    <div class="feedback" id="feedback"></div>
  </div>
  <div class="nav-buttons">
    <button class="btn-skip" onclick="skipQuestion()">Skip ⏭</button>
    <button class="btn-next hard-next" id="nextBtn" onclick="nextQuestion()" disabled>Next ➡</button>
  </div>
  <div class="question-dots" id="questionDots"></div>
</div>
<script src="quiz.js"></script>
<script>
const questions = <?= $hardQ ?>;
const LEVEL = 'hard'; const NEXT_PAGE = 'result.php'; const TIME_LIMIT = 180;
initQuiz(questions, LEVEL, NEXT_PAGE, TIME_LIMIT);
</script>
</body></html>
