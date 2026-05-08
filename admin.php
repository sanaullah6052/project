<?php
session_start();

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'quiz@2024');

/* ---- AUTH ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === ADMIN_USER && $_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php'); exit;
    } else { $loginError = "Galat username ya password!"; }
}
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }

/* ---- REQUIRE LOGIN ---- */
if (!isset($_SESSION['admin_logged_in'])) { goto SHOW_LOGIN; }

/* ---- DELETE RESULT ---- */
if (isset($_GET['delete_result'])) {
    $file = 'results.json';
    if (file_exists($file)) {
        $arr = json_decode(file_get_contents($file), true) ?? [];
        $idx = (int)$_GET['delete_result'];
        array_splice($arr, $idx, 1);
        file_put_contents($file, json_encode($arr, JSON_PRETTY_PRINT));
    }
    header('Location: admin.php?tab=results'); exit;
}

/* ---- DELETE USER ---- */
if (isset($_GET['delete_user'])) {
    $file = 'users.json';
    if (file_exists($file)) {
        $arr = json_decode(file_get_contents($file), true) ?? [];
        $uid = $_GET['delete_user'];
        $arr = array_values(array_filter($arr, fn($u) => $u['id'] !== $uid));
        file_put_contents($file, json_encode($arr, JSON_PRETTY_PRINT));
    }
    header('Location: admin.php?tab=users'); exit;
}

/* ---- SAVE MCQs ---- */
$mcqMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_mcqs'])) {
    $level = $_POST['level'];
    $qData = json_decode(file_get_contents('questions.json'), true);
    $newQs = [];
    foreach ($_POST['q'] as $i => $qtext) {
        if (trim($qtext) === '') continue;
        $opts = [
            $_POST['o0'][$i] ?? '',
            $_POST['o1'][$i] ?? '',
            $_POST['o2'][$i] ?? '',
            $_POST['o3'][$i] ?? ''
        ];
        $ans = (int)($_POST['ans'][$i] ?? 0);
        $newQs[] = ['q' => trim($qtext), 'opts' => $opts, 'ans' => $ans];
    }
    $qData[$level] = $newQs;
    file_put_contents('questions.json', json_encode($qData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $mcqMsg = "✅ Questions save ho gaaye!";
}

/* ---- LOAD DATA ---- */
$results  = file_exists('results.json') ? (json_decode(file_get_contents('results.json'), true) ?? []) : [];
$users    = file_exists('users.json')   ? (json_decode(file_get_contents('users.json'),   true) ?? []) : [];
$qData    = json_decode(file_get_contents('questions.json'), true);
$tab      = $_GET['tab'] ?? 'dashboard';

$totalStudents = count($results);
$avgScore      = $totalStudents > 0 ? round(array_sum(array_column($results,'percent'))/$totalStudents) : 0;
$topScore      = $totalStudents > 0 ? max(array_column($results,'total')) : 0;
$passCount     = count(array_filter($results, fn($r) => $r['percent'] >= 40));

SHOW_LOGIN:
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - QuizMaster Pro</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-bg"></div>

<?php if (!isset($_SESSION['admin_logged_in'])): ?>
<!-- =================== LOGIN =================== -->
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">🛡️</div>
    <h2 class="auth-title">Admin Panel</h2>
    <p class="auth-sub">QuizMaster Pro</p>
    <?php if (isset($loginError)): ?><div class="alert alert-error">❌ <?= $loginError ?></div><?php endif; ?>
    <form method="POST" class="auth-form">
      <div class="input-group"><label>Username</label><input type="text" name="username" placeholder="admin" required></div>
      <div class="input-group"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
      <button type="submit" name="login" class="auth-btn">🔐 Login Karein</button>
    </form>
    <p class="auth-switch" style="margin-top:16px;color:rgba(255,255,255,0.3);font-size:.8rem">Default: admin / quiz@2024</p>
  </div>
</div>

<?php else: ?>
<!-- =================== DASHBOARD =================== -->
<div class="admin-wrapper">
  <!-- SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="sidebar-logo">🧠 Admin</div>
    <nav class="sidebar-nav">
      <a href="admin.php?tab=dashboard" class="nav-item <?= $tab==='dashboard'?'active':'' ?>">📊 Dashboard</a>
      <a href="admin.php?tab=results"   class="nav-item <?= $tab==='results'  ?'active':'' ?>">📋 Results</a>
      <a href="admin.php?tab=users"     class="nav-item <?= $tab==='users'    ?'active':'' ?>">👥 Users</a>
      <a href="admin.php?tab=mcq_easy"  class="nav-item <?= $tab==='mcq_easy' ?'active':'' ?>">⭐ Easy MCQs</a>
      <a href="admin.php?tab=mcq_medium" class="nav-item <?= $tab==='mcq_medium'?'active':'' ?>">⚡ Medium MCQs</a>
      <a href="admin.php?tab=mcq_hard"  class="nav-item <?= $tab==='mcq_hard' ?'active':'' ?>">🔥 Hard MCQs</a>
      <a href="index.php" class="nav-item" target="_blank">🎮 Quiz Dekho</a>
      <a href="admin.php?logout=1" class="nav-item logout-item">🚪 Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <h1 class="admin-page-title">
        <?php
        $titles=['dashboard'=>'📊 Dashboard','results'=>'📋 Student Results','users'=>'👥 Registered Users',
                 'mcq_easy'=>'⭐ Easy Level MCQs','mcq_medium'=>'⚡ Medium Level MCQs','mcq_hard'=>'🔥 Hard Level MCQs'];
        echo $titles[$tab] ?? '📊 Dashboard';
        ?>
      </h1>
      <span class="admin-date"><?= date('d M Y, H:i') ?></span>
    </div>

    <?php if ($mcqMsg): ?>
      <div class="alert alert-success" style="margin-bottom:20px"><?= $mcqMsg ?></div>
    <?php endif; ?>

    <!-- ===== DASHBOARD ===== -->
    <?php if ($tab === 'dashboard'): ?>
    <div class="stats-grid">
      <div class="stat-card stat-blue"><div class="stat-icon">👥</div><div class="stat-info"><div class="stat-num"><?= count($users) ?></div><div class="stat-label">Registered Users</div></div></div>
      <div class="stat-card stat-green"><div class="stat-icon">📈</div><div class="stat-info"><div class="stat-num"><?= $avgScore ?>%</div><div class="stat-label">Average Score</div></div></div>
      <div class="stat-card stat-gold"><div class="stat-icon">🏆</div><div class="stat-info"><div class="stat-num"><?= $topScore ?>/30</div><div class="stat-label">Top Score</div></div></div>
      <div class="stat-card stat-purple"><div class="stat-icon">✅</div><div class="stat-info"><div class="stat-num"><?= $passCount ?></div><div class="stat-label">Pass (≥40%)</div></div></div>
    </div>
    <div class="results-section" style="margin-top:24px">
      <p style="color:var(--subtext);line-height:1.8">
        📝 Total Results: <strong style="color:white"><?= $totalStudents ?></strong> &nbsp;|&nbsp;
        👥 Total Users: <strong style="color:white"><?= count($users) ?></strong> &nbsp;|&nbsp;
        ⭐ Easy Questions: <strong style="color:white"><?= count($qData['easy']) ?></strong> &nbsp;|&nbsp;
        ⚡ Medium Questions: <strong style="color:white"><?= count($qData['medium']) ?></strong> &nbsp;|&nbsp;
        🔥 Hard Questions: <strong style="color:white"><?= count($qData['hard']) ?></strong>
      </p>
    </div>

    <!-- ===== RESULTS ===== -->
    <?php elseif ($tab === 'results'): ?>
    <div class="results-section">
      <?php if (empty($results)): ?>
        <div class="empty-state"><p>😴 Abhi koi result nahi.</p><a href="index.php" class="btn-play">🎮 Quiz Start</a></div>
      <?php else: ?>
      <div class="table-wrap">
        <table class="results-table">
          <thead><tr><th>#</th><th>Naam</th><th>Email</th><th>⭐</th><th>⚡</th><th>🔥</th><th>Total</th><th>%</th><th>Grade</th><th>Tarikh</th><th>Del</th></tr></thead>
          <tbody>
          <?php foreach (array_reverse($results,true) as $i => $r):
            $g = $r['percent']>=80?['A+','grade-a']:($r['percent']>=60?['B','grade-b']:($r['percent']>=40?['C','grade-c']:['D','grade-d']));
          ?>
          <tr>
            <td><?=$i+1?></td>
            <td class="name-cell"><?=htmlspecialchars($r['name'])?></td>
            <td style="font-size:.8rem;color:var(--subtext)"><?=htmlspecialchars($r['email']??'')?></td>
            <td><?=$r['easy']?>/10</td><td><?=$r['medium']?>/10</td><td><?=$r['hard']?>/10</td>
            <td><strong><?=$r['total']?>/30</strong></td>
            <td><?=$r['percent']?>%</td>
            <td><span class="grade-badge <?=$g[1]?>"><?=$g[0]?></span></td>
            <td class="date-cell"><?=$r['date']?></td>
            <td><a href="admin.php?delete_result=<?=$i?>&tab=results" onclick="return confirm('Delete?')" class="btn-delete">🗑️</a></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <!-- ===== USERS ===== -->
    <?php elseif ($tab === 'users'): ?>
    <div class="results-section">
      <?php if (empty($users)): ?>
        <div class="empty-state"><p>😴 Koi user register nahi hua abhi.</p></div>
      <?php else: ?>
      <div class="table-wrap">
        <table class="results-table">
          <thead><tr><th>#</th><th>Naam</th><th>Email</th><th>Joined</th><th>Del</th></tr></thead>
          <tbody>
          <?php foreach ($users as $i => $u): ?>
          <tr>
            <td><?=$i+1?></td>
            <td class="name-cell"><?=htmlspecialchars($u['name'])?></td>
            <td><?=htmlspecialchars($u['email'])?></td>
            <td class="date-cell"><?=$u['joined']?></td>
            <td><a href="admin.php?delete_user=<?=$u['id']?>&tab=users" onclick="return confirm('User delete karein?')" class="btn-delete">🗑️</a></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <!-- ===== MCQ EDITOR ===== -->
    <?php elseif (in_array($tab, ['mcq_easy','mcq_medium','mcq_hard'])): 
      $lvl  = str_replace('mcq_','', $tab);
      $qs   = $qData[$lvl];
      $badge = ['easy'=>'easy-badge ⭐','medium'=>'medium-badge ⚡','hard'=>'hard-badge 🔥'][$lvl];
    ?>
    <div class="mcq-editor">
      <div class="mcq-info">
        <span class="level-badge <?= str_replace(' ⭐','',$badge) ?> <?= str_replace(' ⚡','',$badge) ?> <?= str_replace(' 🔥','',$badge) ?>">
          <?= strtoupper($lvl) ?> LEVEL — <?= count($qs) ?> Questions
        </span>
        <p style="color:var(--subtext);margin-top:8px;font-size:.9rem">Koi bhi question, option, ya sahi jawab change kar saktay hain. "Save" dabao.</p>
      </div>

      <form method="POST" class="mcq-form">
        <input type="hidden" name="save_mcqs" value="1">
        <input type="hidden" name="level" value="<?= $lvl ?>">

        <?php foreach ($qs as $i => $q): ?>
        <div class="mcq-card">
          <div class="mcq-card-header">
            <span class="mcq-num">Q.<?= $i+1 ?></span>
            <button type="button" class="mcq-remove-btn" onclick="removeQuestion(this)">✖ Hataao</button>
          </div>

          <div class="input-group">
            <label>Sawal</label>
            <input type="text" name="q[]" value="<?= htmlspecialchars($q['q']) ?>" placeholder="Question yahan likhein..." required>
          </div>

          <div class="options-editor">
            <?php foreach ($q['opts'] as $oi => $opt): ?>
            <div class="opt-edit-row">
              <span class="opt-edit-label"><?= ['A','B','C','D'][$oi] ?></span>
              <input type="text" name="o<?=$oi?>[]" value="<?= htmlspecialchars($opt) ?>" placeholder="Option <?= ['A','B','C','D'][$oi] ?>" required>
              <label class="radio-wrap">
                <input type="radio" name="ans[<?=$i?>]" value="<?=$oi?>" <?= $q['ans']===$oi?'checked':'' ?>>
                <span class="radio-label">Sahi</span>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>

        <div class="mcq-actions">
          <button type="button" class="btn-add-q" onclick="addQuestion()">➕ Naya Sawal Add Karein</button>
          <button type="submit" class="btn-save-mcq">💾 Save Karein</button>
        </div>
      </form>
    </div>

    <script>
    let qCount = <?= count($qs) ?>;

    function removeQuestion(btn) {
      if (document.querySelectorAll('.mcq-card').length <= 1) {
        alert('Kam az kam ek sawal hona chahiye!'); return;
      }
      btn.closest('.mcq-card').remove();
      renumberQuestions();
    }

    function renumberQuestions() {
      document.querySelectorAll('.mcq-card').forEach((card,i) => {
        card.querySelector('.mcq-num').textContent = 'Q.'+(i+1);
        card.querySelectorAll('.radio-wrap input[type=radio]').forEach(r => r.name = 'ans['+i+']');
      });
    }

    function addQuestion() {
      const container = document.querySelector('.mcq-form');
      const actionsDiv = container.querySelector('.mcq-actions');
      const idx = document.querySelectorAll('.mcq-card').length;
      const card = document.createElement('div');
      card.className = 'mcq-card';
      card.innerHTML = `
        <div class="mcq-card-header">
          <span class="mcq-num">Q.${idx+1}</span>
          <button type="button" class="mcq-remove-btn" onclick="removeQuestion(this)">✖ Hataao</button>
        </div>
        <div class="input-group">
          <label>Sawal</label>
          <input type="text" name="q[]" placeholder="Naya sawal likhein..." required>
        </div>
        <div class="options-editor">
          ${['A','B','C','D'].map((l,oi)=>`
          <div class="opt-edit-row">
            <span class="opt-edit-label">${l}</span>
            <input type="text" name="o${oi}[]" placeholder="Option ${l}" required>
            <label class="radio-wrap">
              <input type="radio" name="ans[${idx}]" value="${oi}" ${oi===0?'checked':''}>
              <span class="radio-label">Sahi</span>
            </label>
          </div>`).join('')}
        </div>`;
      container.insertBefore(card, actionsDiv);
      card.scrollIntoView({behavior:'smooth', block:'center'});
    }
    </script>
    <?php endif; ?>

  </main>
</div>
<?php endif; ?>
</body>
</html>
