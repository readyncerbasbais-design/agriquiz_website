<?php
session_start();
$email   = $_SESSION['email'];
$initial = strtoupper(mb_substr($email, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard – AgriQuiz</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
  <link rel="stylesheet" href="css/student_dashboard.css">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fas fa-seedling"></i></div>
    <h4>AgriQuiz</h4>
  </div>
  <nav>
    <a href="student_dashboard.php" class="active"><i class="fas fa-home"></i> Home</a>
    <a href="review_quiz.php"><i class="fas fa-book"></i> Review &amp; Quiz</a>
    <a href="student_analytics.php"><i class="fas fa-chart-line"></i> Performance</a>
  </nav>
</div>

<div class="topbar">
  <div class="topbar-left">
    <button class="btn-hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><i class="fas fa-home"></i> Dashboard</div>
  </div>
  <div class="topbar-right">
    <a href="profile.php" class="btn-profile"><i class="fas fa-user-circle"></i><span class="btn-label"> Profile</span></a>
    <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i><span class="btn-label"> Logout</span></a>
  </div>
</div>

<div class="content">

  <!-- HERO -->
  <div class="hero-banner">
    <div class="hero-left">
      <h1 id="greetingText">Good morning! 👋</h1>
      <p><?= htmlspecialchars($email) ?></p>
      <div class="hero-quick-btns">
        <a href="review_quiz.php" class="hero-btn"><i class="fas fa-book-open"></i> Start Reviewing</a>
        <a href="student_analytics.php" class="hero-btn"><i class="fas fa-chart-bar"></i> My Performance</a>
      </div>
    </div>
    <div class="hero-avatar"><?= htmlspecialchars($initial) ?></div>
  </div>

  <!-- STAT CARDS -->
  <div class="stats-row" id="statsRow">
    <div class="stat-card">
      <div class="stat-card-top"><div class="stat-icon green"><i class="fas fa-pen"></i></div></div>
      <div class="stat-value" id="s-attempts"><span class="spinner-sm"></span></div>
      <div class="stat-label">Total Quizzes Taken</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-top"><div class="stat-icon blue"><i class="fas fa-chart-line"></i></div></div>
      <div class="stat-value" id="s-avg"><span class="spinner-sm"></span></div>
      <div class="stat-label">Overall Average</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-top"><div class="stat-icon orange"><i class="fas fa-trophy"></i></div></div>
      <div class="stat-value" id="s-best"><span class="spinner-sm"></span></div>
      <div class="stat-label">Best Score</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-top"><div class="stat-icon purple"><i class="fas fa-layer-group"></i></div></div>
      <div class="stat-value" id="s-fields"><span class="spinner-sm"></span></div>
      <div class="stat-label">Fields Attempted</div>
    </div>
  </div>

  <!-- SECTION GRID -->
  <div class="section-grid">

    <!-- FIELD PERFORMANCE -->
    <div class="page-box">
      <div class="section-title">Performance by Field</div>
      <div id="fieldPerfContainer">
        <div class="spinner-wrap"><div class="spinner"></div></div>
      </div>
      <a href="student_analytics.php" class="view-all-link"><i class="fas fa-chart-bar"></i> View Full Analytics</a>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="page-box">
      <div class="section-title">Recent Activity</div>
      <div id="recentContainer">
        <div class="spinner-wrap"><div class="spinner"></div></div>
      </div>
      <a href="student_analytics.php" class="view-all-link"><i class="fas fa-history"></i> View All Attempts</a>
    </div>

  </div>
</div>

<script>
const ANALYTICS_API   = 'api/analytics_api.php';
const STUDENT_EMAIL   = <?= json_encode($email) ?>;

function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('show');
}

// ── FIX 1: Greeting — was a broken string literal ────────────────────────────
(function () {
  const h = new Date().getHours();
  let greet = 'Good evening';
  if (h < 12)      greet = 'Good morning';
  else if (h < 17) greet = 'Good afternoon';
  document.getElementById('greetingText').textContent = greet + '! 👋';
})();

// ── Helpers ──────────────────────────────────────────────────────────────────
function scoreColor(pct) {
  return pct < 50 ? 'red' : pct < 80 ? 'orange' : 'green';
}

// ── FIX 2: scoreColorVar — was inline ternary mess ──────────────────────────
function scoreColorVar(pct) {
  const cl = scoreColor(pct);
  return cl === 'red' ? 'var(--red)' : cl === 'orange' ? 'var(--orange)' : 'var(--green-score)';
}

async function apiFetch(action, params = {}) {
  const qs  = new URLSearchParams({ action, ...params }).toString();
  const res = await fetch(`${ANALYTICS_API}?${qs}`);
  if (!res.ok) throw new Error(`API error ${res.status}`);
  return res.json();
}

// ── Load summary stat cards ──────────────────────────────────────────────────
async function loadSummary() {
  try {
    const r = await apiFetch('student_summary', { email: STUDENT_EMAIL });
    if (r.success && r.data) {
      const d   = r.data;
      const avg  = parseFloat(d.overall_avg || 0).toFixed(1);
      const best = parseFloat(d.best_score  || 0).toFixed(1);

      document.getElementById('s-attempts').textContent = d.total_attempts || 0;
      document.getElementById('s-avg').innerHTML  = `<span style="color:${scoreColorVar(avg)}">${avg}%</span>`;
      document.getElementById('s-best').innerHTML = `<span style="color:${scoreColorVar(best)}">${best}%</span>`;
      document.getElementById('s-fields').textContent = d.fields_attempted || 0;
    } else {
      ['s-attempts', 's-avg', 's-best', 's-fields']
        .forEach(id => document.getElementById(id).textContent = '—');
    }
  } catch (e) {
    console.error('loadSummary:', e);
    ['s-attempts', 's-avg', 's-best', 's-fields']
      .forEach(id => document.getElementById(id).textContent = '—');
  }
}

// ── Load field performance bars ──────────────────────────────────────────────
async function loadFieldPerf() {
  const container = document.getElementById('fieldPerfContainer');
  try {
    const r = await apiFetch('student_field_performance', { email: STUDENT_EMAIL });
    if (!r.success || !r.data?.length) {
      container.innerHTML = `
        <div class="empty-sm">
          <i class="fas fa-seedling"></i>
          No quiz attempts yet.<br>Take a quiz to see your performance!
        </div>`;
      return;
    }
    container.innerHTML = r.data.map(row => {
      const pct        = parseFloat(row.avg_pct || 0);
      const cl         = scoreColor(pct);
      const shortField = row.field
        .replace('Agricultural ', 'Agri. ')
        .replace(' and ', ' & ');
      return `
        <div class="field-row">
          <div class="field-row-top">
            <span class="field-name-sm">${shortField}</span>
            <span class="field-pct-label ${cl}">${pct.toFixed(1)}%</span>
          </div>
          <div class="prog-track">
            <div class="prog-fill ${cl}" style="width:0%" data-pct="${Math.min(pct, 100)}"></div>
          </div>
        </div>`;
    }).join('');

    // Animate bars after paint
    setTimeout(() => {
      document.querySelectorAll('.prog-fill')
        .forEach(el => el.style.width = el.dataset.pct + '%');
    }, 80);

  } catch (e) {
    console.error('loadFieldPerf:', e);
    container.innerHTML = `<div class="empty-sm"><i class="fas fa-exclamation-circle"></i>Could not load field data.</div>`;
  }
}

// ── Load recent attempts ─────────────────────────────────────────────────────
async function loadRecent() {
  const container = document.getElementById('recentContainer');
  try {
    const r = await apiFetch('student_recent', { email: STUDENT_EMAIL, limit: 6 });
    if (!r.success || !r.data?.length) {
      container.innerHTML = `
        <div class="empty-sm">
          <i class="fas fa-history"></i>
          No attempts yet.<br>Complete a quiz to see your history.
        </div>`;
      return;
    }
    container.innerHTML = r.data.map(row => {
      // ── FIX 3: guard against division-by-zero ──────────────────────────
      const total  = parseInt(row.total) || 1;
      const score  = parseInt(row.score) || 0;
      const pct    = Math.round(score / total * 100);
      const cl     = scoreColor(pct);

      const dt      = new Date(row.taken_at);
      const timeStr = dt.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' })
                    + ' '
                    + dt.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit' });

      const shortField = (row.field || '')
        .replace('Agricultural ', 'Agri. ')
        .replace(' and ', ' & ');

      return `
        <div class="attempt-item">
          <div class="attempt-icon ${cl}"><i class="fas fa-pen"></i></div>
          <div class="attempt-info">
            <div class="attempt-field">${shortField}</div>
            <div class="attempt-quiz">${row.quiz_title || 'Quiz'}</div>
            <div class="attempt-time">${timeStr}</div>
          </div>
          <div class="attempt-score ${cl}">${score}/${total}</div>
        </div>`;
    }).join('');

  } catch (e) {
    console.error('loadRecent:', e);
    container.innerHTML = `<div class="empty-sm"><i class="fas fa-exclamation-circle"></i>Could not load recent activity.</div>`;
  }
}

// ── Boot all three in parallel ───────────────────────────────────────────────
Promise.all([loadSummary(), loadFieldPerf(), loadRecent()]);
</script>
</body>
</html>