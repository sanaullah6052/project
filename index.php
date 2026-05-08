<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit;
}
$_SESSION['start_time']   = time();
$_SESSION['easy_score']   = 0;
$_SESSION['medium_score'] = 0;
$_SESSION['hard_score']   = 0;

$qData = json_decode(file_get_contents('questions.json'), true);
$easyQ = json_encode($qData['easy']);
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QuizMaster Pro - Easy Level</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="bg-overlay"></div>
<div class="particles" id="particles"></div>
<div class="user-bar">
  <span class="user-welcome">👋 Salam, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>!</span>
  <a href="logout.php" class="user-logout">🚪 Logout</a>
</div>
<div class="quiz-wrapper">
  <header class="quiz-header">
    <div class="logo">🧠 QuizMaster Pro</div>
    <div class="level-badge easy-badge">⭐ EASY LEVEL</div>
    <div class="timer-box" id="timerBox"><span class="timer-icon">⏱</span><span id="timer">05:00</span></div>
  </header>
  <div class="progress-bar-container">
    <div class="progress-track"><div class="progress-fill easy-fill" id="progressFill" style="width:0%"></div></div>
    <span class="progress-text" id="progressText">Question 1 / 10</span>
  </div>
  <div class="question-card" id="questionCard">
    <div class="question-number" id="qNumber">Q.1</div>
    <div class="question-text" id="questionText"></div>
    <div class="options-grid" id="optionsGrid"></div>
    <div class="feedback" id="feedback"></div>
  </div>
  <div class="nav-buttons">
    <button class="btn-skip" onclick="skipQuestion()">Skip ⏭</button>
    <button class="btn-next" id="nextBtn" onclick="nextQuestion()" disabled>Next ➡</button>
  </div>
  <div class="question-dots" id="questionDots"></div>
</div>
<script src="quiz.js"></script>
<script>
const questions = <?= $easyQ ?>;
const LEVEL = 'easy'; const NEXT_PAGE = 'medium.php'; const TIME_LIMIT = 300;
initQuiz(questions, LEVEL, NEXT_PAGE, TIME_LIMIT);
</script>
</body></html>
