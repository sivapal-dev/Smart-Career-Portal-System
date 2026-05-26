 <?php

include("load_db_data.php");
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard — BY8LABS AI HR</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="appShell"></div>
<main class="page">
  <header class="page-head">
    <div>
      <p class="eyebrow">Overview</p>
      <h1>Good morning, <span class="js-profile-greeting-name">Nancy</span>.</h1>
      <p class="muted">Here's what's moving in your pipeline today.</p>
    </div>
    <div class="head-actions">
      <button class="btn btn-ghost" onclick="location.href='jobs.php#new'">+ Post job</button>
      <button class="btn btn-primary" onclick="location.href='candidates.php'">Review candidates</button>
    </div>
  </header>

  <section class="kpi-grid">
    <article class="kpi accent">
      <p class="kpi-label">Open roles</p>
      <div class="skeleton" id="kpiJobs" style="height: 36px; width: 60px; margin-top: 6px; border-radius: 4px;"></div>
      <p class="kpi-delta">Active postings</p>
    </article>
    <article class="kpi">
      <p class="kpi-label">New applications</p>
      <div class="skeleton" id="kpiApps" style="height: 36px; width: 60px; margin-top: 6px; border-radius: 4px;"></div>
      <p class="kpi-delta">Total submissions</p>
    </article>
    <article class="kpi">
      <p class="kpi-label">In interview</p>
      <div class="skeleton" id="kpiInt" style="height: 36px; width: 60px; margin-top: 6px; border-radius: 4px;"></div>
      <p class="kpi-delta">Active processes</p>
    </article>
    <article class="kpi">
      <p class="kpi-label">Offers sent</p>
      <div class="skeleton" id="kpiOff" style="height: 36px; width: 60px; margin-top: 6px; border-radius: 4px;"></div>
      <p class="kpi-delta">Pipeline completions</p>
    </article>
  </section>

  <section class="grid-2">
    <div class="card">
      <div class="card-head">
        <h3>Pipeline funnel</h3>
        <span class="chip">Last 30 days</span>
      </div>
      <div class="funnel" id="funnel">
        <div class="funnel-row skeleton" style="height: 12px; width: 100%; border-radius: 4px;"></div>
        <div class="funnel-row skeleton" style="height: 12px; width: 80%; border-radius: 4px;"></div>
        <div class="funnel-row skeleton" style="height: 12px; width: 60%; border-radius: 4px;"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-head">
        <h3>Recent activity</h3>
        <a class="link" href="candidates.php">View all</a>
      </div>
      <ul class="feed" id="feed">
        <li class="skeleton" style="height: 12px; width: 90%; border-radius: 4px; margin-bottom: 8px; list-style: none;"></li>
        <li class="skeleton" style="height: 12px; width: 75%; border-radius: 4px; margin-bottom: 8px; list-style: none;"></li>
        <li class="skeleton" style="height: 12px; width: 85%; border-radius: 4px; list-style: none;"></li>
      </ul>
    </div>
  </section>

  <section class="card">
    <div class="card-head">
      <h3>Hot roles this week</h3>
      <a class="link" href="jobs.php">Manage jobs →</a>
    </div>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Role</th><th>Dept</th><th>Location</th><th>Applicants</th><th>Stage</th><th></th></tr></thead>
        <tbody id="hotJobs">
          <tr><td colspan="6"><div class="skeleton" style="height: 16px; width: 100%; border-radius: 4px; margin: 4px 0;"></div></td></tr>
          <tr><td colspan="6"><div class="skeleton" style="height: 16px; width: 100%; border-radius: 4px; margin: 4px 0;"></div></td></tr>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script>
  window.db_jobs = <?= json_encode($db_jobs) ?>;
  window.db_candidates = <?= json_encode($db_candidates) ?>;
</script>
<script src="js/data.js?v=1.3"></script>
<script src="js/app.js?v=1.4"></script>
<script>
  requireAuth(); renderShell('dashboard');
  document.querySelector('.js-profile-greeting-name').textContent = (localStorage.getItem('hp_name') || 'Nancy').split(' ')[0];

  // Defer rendering by 300ms to show simulated skeleton loaders
  setTimeout(() => {
    const jobs = HP.getJobs(), cands = HP.getCandidates();
    
    // KPI values
    const kpiJobs = document.getElementById('kpiJobs');
    kpiJobs.outerHTML = `<p class="kpi-val" id="kpiJobs">${jobs.filter(j=>j.status==='open').length}</p>`;
    
    const kpiApps = document.getElementById('kpiApps');
    kpiApps.outerHTML = `<p class="kpi-val" id="kpiApps">${cands.length}</p>`;
    
    const kpiInt = document.getElementById('kpiInt');
    kpiInt.outerHTML = `<p class="kpi-val" id="kpiInt">${cands.filter(c=>c.status==='Interview').length}</p>`;
    
    const kpiOff = document.getElementById('kpiOff');
    kpiOff.outerHTML = `<p class="kpi-val" id="kpiOff">${cands.filter(c=>c.status==='Offer').length}</p>`;

    // funnel
    const stages = ['Applied','Shortlisted','Interview','Offer','Hired'];
    const fn = document.getElementById('funnel');
    fn.innerHTML = ''; // Clear skeletons
    const max = cands.length || 1;
    stages.forEach((s,i)=>{
      const count = s==='Applied' ? cands.length : cands.filter(c=>c.status===s).length;
      const w = Math.max(8, (count/max)*100);
      fn.insertAdjacentHTML('beforeend', `
        <div class="funnel-row">
          <span class="funnel-label">${s}</span>
          <div class="funnel-bar"><div style="width:0%" class="funnel-fill" data-width="${w}"></div></div>
          <span class="funnel-num">${count}</span>
        </div>`);
    });

    // Animate funnel bars growing on load
    setTimeout(() => {
      document.querySelectorAll('.funnel-fill').forEach(el => {
        el.style.width = el.dataset.width + '%';
      });
    }, 50);

    // feed
    const acts = cands.slice(0, 5).map(c => {
      const date = new Date(c.appliedAt);
      const timeStr = date.toLocaleDateString();
      const jobTitle = c.jobId ? (jobs.find(j => j.id === c.jobId)?.title || 'Open Position') : 'Open Position';
      return [c.name, 'applied to', jobTitle, timeStr];
    });

    if (acts.length === 0) {
      document.getElementById('feed').innerHTML = '<li style="list-style: none; color: var(--color-muted, #a1a1aa);">No recent candidate activity.</li>';
    } else {
      document.getElementById('feed').innerHTML = acts.map(a=>`
        <li><span class="dot"></span><div><p><strong>${a[0]}</strong> ${a[1]} <strong>${a[2]}</strong></p><small>${a[3]}</small></div></li>`).join('');
    }

    // hot jobs
    const hot_jobs_el = document.getElementById('hotJobs');
    if (jobs.length === 0) {
      hot_jobs_el.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--color-muted, #a1a1aa); padding: 24px;">No active job openings found. <a href="jobs.php#new" class="link">Post one now →</a></td></tr>`;
    } else {
      hot_jobs_el.innerHTML = jobs.slice(0,5).map(j=>`
        <tr>
          <td><strong>${j.title}</strong></td>
          <td>${j.dept}</td>
          <td>${j.location}</td>
          <td><span class="pill">${cands.filter(c=>c.jobId===j.id).length}</span></td>
          <td><span class="status ${j.status}">${j.status}</span></td>
          <td><a class="link" href="candidates.php?job=${j.id}" onclick="HP.toast('Opening candidate review...', 'info')">Review →</a></td>
        </tr>`).join('');
    }
      
    HP.toast('Dashboard data loaded', 'info');
  }, 350);
</script>
</body>
</html>
