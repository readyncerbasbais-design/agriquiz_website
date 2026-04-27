<?php
session_start();
if (!isset($_SESSION['email'])) { header('Location: login.php'); exit; }
$student_email = $_SESSION['email'];
$initial = strtoupper(substr($student_email, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Performance – AgriQuiz</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
  <link rel="stylesheet" href="css/student_analytics.css">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
<div class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fas fa-seedling"></i></div>
    <h4>AgriQuiz</h4>
  </div>
  <nav>
    <a href="student_dashboard.php"><i class="fas fa-home"></i> Home</a>
    <a href="review_quiz.php"><i class="fas fa-book"></i> Review &amp; Quiz</a>
    <a href="student_analytics.php" class="active"><i class="fas fa-chart-line"></i> Performance</a>
  </nav>
</div>

<div class="topbar">
  <div class="topbar-left">
    <button class="btn-hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><i class="fas fa-chart-line"></i> My Performance</div>
  </div>
  <div class="topbar-right">
    <button class="btn-refresh" id="refreshBtn" onclick="refreshAll(true)" title="Refresh data">
      <i class="fas fa-sync-alt"></i><span class="btn-label"> Refresh</span>
    </button>
    <a href="profile.php" class="btn-profile"><i class="fas fa-user-circle"></i><span class="btn-label"> Profile</span></a>
    <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i><span class="btn-label"> Logout</span></a>
  </div>
</div>

<div class="content">

  <div class="page-header">
    <div class="page-header-text">
      <h1><i class="fas fa-chart-line" style="margin-right:8px;opacity:.85"></i> My Performance Analytics</h1>
      <p>Track your progress across all agricultural learning fields</p>
      <div class="last-updated" id="lastUpdated"></div>
    </div>
  </div>

  <!-- LEGEND -->
  <div class="legend-row">
    <div class="legend-item"><div class="legend-dot red"></div> Below 50% — Needs improvement</div>
    <div class="legend-item"><div class="legend-dot orange"></div> 50–79% — Keep practicing</div>
    <div class="legend-item"><div class="legend-dot green"></div> 80–100% — Excellent!</div>
  </div>

  <!-- STAT CARDS -->
  <div class="stats-row" id="statsRow">
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-pen"></i></div><div class="stat-value" id="s-attempts">—</div><div class="stat-label">Quizzes Taken</div></div>
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-chart-line"></i></div><div class="stat-value" id="s-avg">—</div><div class="stat-label">Overall Average</div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-trophy"></i></div><div class="stat-value" id="s-best">—</div><div class="stat-label">Best Score</div></div>
    <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-layer-group"></i></div><div class="stat-value" id="s-fields">—</div><div class="stat-label">Fields Attempted</div></div>
  </div>

  <!-- FIELD PERFORMANCE CARDS -->
  <div id="fieldsGrid" class="fields-grid">
    <div style="grid-column:1/-1"><div class="spinner-wrap"><div class="spinner"></div><p>Loading your performance…</p></div></div>
  </div>

  <!-- HISTORY TABLE -->
  <div class="page-box">
    <div class="section-title">Quiz History</div>
    <div id="historyContainer">
      <div class="spinner-wrap"><div class="spinner"></div></div>
    </div>
  </div>

</div>

<script>
const ANALYTICS_API = 'api/analytics_api.php';
const STUDENT_EMAIL = <?= json_encode($student_email) ?>;

// Track latest attempt ID to highlight new rows
let latestAttemptId = 0;
let lastRefreshTimestamp = 0;

function toggleSidebar(){ document.getElementById('sidebar').classList.toggle('open'); document.getElementById('sidebarOverlay').classList.toggle('show'); }
function closeSidebar(){ document.getElementById('sidebar').classList.remove('open'); document.getElementById('sidebarOverlay').classList.remove('show'); }

function scoreColor(pct){ return pct < 50 ? 'red' : pct < 80 ? 'orange' : 'green'; }
function scoreLabel(pct){ return pct < 50 ? '⚠ Needs Improvement' : pct < 80 ? '📈 Keep Practicing' : '🎉 Excellent!'; }
function scoreAdvice(pct, field){
  if(pct < 50)  return `Your average in <strong>${field}</strong> is critically low. Re-read the reviewer and retake the quiz to improve.`;
  if(pct < 80)  return `You're making progress in <strong>${field}</strong>! Focus on weak areas and try the quiz again.`;
  return `Great job in <strong>${field}</strong>! Keep it up and aim for a perfect score.`;
}

async function apiFetch(action, params={}){
  const qs = new URLSearchParams({action,...params}).toString();
  const res = await fetch(`${ANALYTICS_API}?${qs}`);
  return res.json();
}

// ── REFRESH ALL ───────────────────────────────────────────────────────────────
async function refreshAll(showToast = false){
  const btn = document.getElementById('refreshBtn');
  btn.classList.add('spinning');
  lastRefreshTimestamp = Date.now();

  await Promise.all([loadSummary(), loadFieldPerf(), loadHistory(showToast)]);

  btn.classList.remove('spinning');
  const now = new Date();
  document.getElementById('lastUpdated').textContent =
    `Last updated: ${now.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',second:'2-digit'})}`;

  if(showToast) showLiveToast('✓ Performance data refreshed!');
}

// ── LIVE TOAST ────────────────────────────────────────────────────────────────
function showLiveToast(msg){
  const existing = document.querySelector('.live-toast');
  if(existing) existing.remove();
  const toast = document.createElement('div');
  toast.className = 'live-toast';
  toast.innerHTML = `<i class="fas fa-check-circle"></i> ${msg}`;
  document.body.appendChild(toast);
  setTimeout(() => {
    toast.classList.add('hide');
    setTimeout(() => toast.remove(), 400);
  }, 3000);
}

// ── LOAD SUMMARY ──────────────────────────────────────────────────────────────
async function loadSummary(){
  const r = await apiFetch('student_summary', {email: STUDENT_EMAIL});
  if(r.success && r.data){
    const d = r.data;
    const avg  = parseFloat(d.overall_avg||0);
    const best = parseFloat(d.best_score||0);

    animateValue('s-attempts', parseInt(d.total_attempts||0));
    document.getElementById('s-avg').innerHTML   = `<span style="color:var(--clr-${scoreColor(avg)})">${avg.toFixed(1)}%</span>`;
    document.getElementById('s-best').innerHTML  = `<span style="color:var(--clr-${scoreColor(best)})">${best.toFixed(1)}%</span>`;
    animateValue('s-fields', parseInt(d.fields_attempted||0));
  }
}

function animateValue(id, newVal){
  const el = document.getElementById(id);
  const oldVal = parseInt(el.textContent) || 0;
  if(oldVal !== newVal){
    el.closest('.stat-card').classList.add('updating');
    setTimeout(() => el.closest('.stat-card').classList.remove('updating'), 800);
  }
  el.textContent = newVal;
}

// ── LOAD FIELD PERFORMANCE ────────────────────────────────────────────────────
async function loadFieldPerf(){
  const grid = document.getElementById('fieldsGrid');
  const r = await apiFetch('student_field_performance', {email: STUDENT_EMAIL});

  if(!r.success || !r.data?.length){
    grid.innerHTML = `
      <div style="grid-column:1/-1">
        <div class="empty-state">
          <i class="fas fa-seedling"></i>
          <p>You haven't taken any quizzes yet.<br>Go to <a href="review_quiz.php" style="color:var(--green-primary);font-weight:700">Review &amp; Quiz</a> to get started!</p>
        </div>
      </div>`;
    return;
  }

  grid.innerHTML = r.data.map((row, idx) => {
    const avg  = parseFloat(row.avg_pct||0);
    const best = parseFloat(row.best_pct||0);
    const cl   = scoreColor(avg);
    const pct  = Math.min(avg, 100);

    const r56 = 56, cx = 28, cy = 28, rad = 22;
    const circ = 2 * Math.PI * rad;
    const dash = (pct / 100) * circ;
    const clrMap = { red: 'var(--clr-red)', orange: 'var(--clr-orange)', green: 'var(--clr-green)' };
    const ringClr = clrMap[cl];

    return `
      <div class="field-card" style="animation-delay:${idx*0.07}s">
        <div class="field-card-top">
          <div class="score-ring">
            <svg width="56" height="56" viewBox="0 0 56 56">
              <circle cx="${cx}" cy="${cy}" r="${rad}" fill="none" stroke="var(--green-pale)" stroke-width="6"/>
              <circle cx="${cx}" cy="${cy}" r="${rad}" fill="none" stroke="${ringClr}" stroke-width="6"
                stroke-dasharray="${dash.toFixed(2)} ${(circ-dash).toFixed(2)}" stroke-linecap="round"
                class="ring-arc" data-dash="${dash.toFixed(2)}" data-total="${circ.toFixed(2)}" style="stroke-dasharray:0 ${circ.toFixed(2)}"/>
            </svg>
            <span class="score-ring-val ${cl}">${avg.toFixed(0)}%</span>
          </div>
          <div class="field-card-info">
            <div class="field-card-name">${row.field}</div>
            <div class="field-card-meta">${row.attempts} attempt${row.attempts!=1?'s':''} · Last: ${new Date(row.last_taken).toLocaleDateString('en-PH',{month:'short',day:'numeric'})}</div>
            <div class="status-badge ${cl}">${scoreLabel(avg)}</div>
          </div>
        </div>

        <div class="prog-label"><span>Average Score</span><span>${avg.toFixed(1)}%</span></div>
        <div class="prog-track"><div class="prog-fill ${cl}" style="width:0%" data-pct="${pct}"></div></div>

        <div class="field-mini-stats">
          <div class="field-mini-stat"><strong>${avg.toFixed(1)}%</strong>Average</div>
          <div class="field-mini-stat"><strong>${best.toFixed(1)}%</strong>Best</div>
          <div class="field-mini-stat"><strong>${row.attempts}</strong>Attempts</div>
          <div class="field-mini-stat"><strong>${row.total_correct}/${row.total_questions}</strong>Correct</div>
        </div>

        <div class="advice-box ${cl}">
          <i class="fas fa-${cl==='red'?'exclamation-triangle':cl==='orange'?'lightbulb':'check-circle'}"></i>
          <span>${scoreAdvice(avg, row.field)}</span>
        </div>
      </div>`;
  }).join('');

  setTimeout(() => {
    document.querySelectorAll('.prog-fill').forEach(el => el.style.width = el.dataset.pct + '%');
    document.querySelectorAll('.ring-arc').forEach(arc => {
      const d = arc.dataset.dash, t = arc.dataset.total;
      arc.style.transition = 'stroke-dasharray 1.1s cubic-bezier(.4,0,.2,1)';
      arc.style.strokeDasharray = `${d} ${t - d}`;
    });
  }, 100);
}

// ── LOAD HISTORY ──────────────────────────────────────────────────────────────
async function loadHistory(highlightNew = false){
  const container = document.getElementById('historyContainer');
  const r = await apiFetch('student_recent', {email: STUDENT_EMAIL, limit: 20});

  if(!r.success || !r.data?.length){
    container.innerHTML = `<div class="empty-state"><i class="fas fa-history"></i><p>No quiz history yet.</p></div>`;
    return;
  }

  // Find new rows (IDs higher than what we've seen)
  const newIds = new Set();
  if(highlightNew && latestAttemptId > 0){
    r.data.forEach(row => { if(parseInt(row.id) > latestAttemptId) newIds.add(row.id); });
  }
  // Update the latest ID we've seen
  if(r.data.length > 0){
    latestAttemptId = Math.max(...r.data.map(row => parseInt(row.id)||0));
  }

  container.innerHTML = `
    <div style="overflow-x:auto">
    <table class="history-table">
      <thead>
        <tr>
          <th>Field</th>
          <th>Quiz</th>
          <th>Date</th>
          <th>Score</th>
          <th>Result</th>
        </tr>
      </thead>
      <tbody>
        ${r.data.map(row => {
          const pct = Math.round(row.score / row.total * 100);
          const cl  = scoreColor(pct);
          const dt  = new Date(row.taken_at);
          const dateStr = dt.toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric'});
          const timeStr = dt.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit'});
          const isNew = newIds.has(row.id);
          return `<tr${isNew?' class="new-row"':''}>
            <td><div class="table-field">${row.field}</div></td>
            <td>${row.quiz_title||'Quiz'}</td>
            <td><div class="table-time">${dateStr}<br>${timeStr}</div></td>
            <td>${row.score}/${row.total}</td>
            <td><span class="score-pill ${cl}"><i class="fas fa-${cl==='green'?'check':'times'}"></i> ${pct}%</span></td>
          </tr>`;
        }).join('')}
      </tbody>
    </table>
    </div>`;
}

// ── LISTEN FOR QUIZ COMPLETION (cross-tab via localStorage) ───────────────────
let lastStorageRefresh = localStorage.getItem('agriquiz_analytics_refresh') || '0';

window.addEventListener('storage', function(e){
  if(e.key === 'agriquiz_analytics_refresh' && e.newValue !== lastStorageRefresh){
    lastStorageRefresh = e.newValue;
    // Small delay to let the DB write settle
    setTimeout(() => {
      refreshAll(false);
      showLiveToast('📊 New quiz result detected — data updated!');
    }, 1200);
  }
});

// Also check when this tab gains focus (handles same-tab navigation)
window.addEventListener('focus', function(){
  const stored = localStorage.getItem('agriquiz_analytics_refresh') || '0';
  if(stored !== lastStorageRefresh){
    lastStorageRefresh = stored;
    setTimeout(() => {
      refreshAll(false);
      showLiveToast('📊 New quiz result detected — data updated!');
    }, 800);
  }
});

// -- BOOT --
// Initial load
(async function init(){
  // Set lastStorageRefresh before loading so future changes are detected
  lastStorageRefresh = localStorage.getItem('agriquiz_analytics_refresh') || '0';

  await refreshAll(false);

})();
</script>
</body>
</html>