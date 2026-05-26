 <?php

include("load_db_data.php");
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Candidates — BY8LABS AI HR</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css?v=1.2" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="appShell"></div>
<main class="page">
  <header class="page-head">
    <div>
      <p class="eyebrow">Candidates</p>
      <h1>Applications</h1>
      <p class="muted">Search, filter, shortlist, and move people through the pipeline.</p>
    </div>
    <div class="head-actions">
      <button class="btn btn-ghost" onclick="bulkEmail()">✉ Bulk email</button>
    </div>
  </header>

  <div class="toolbar toolbar-row" style="margin-bottom: 24px;">
    <input id="cSearch" class="search" placeholder="Search name, role, skill..." />
    <button class="btn btn-ghost" id="filterToggleBtn" style="display:flex; align-items:center; gap:8px;">
      <span>🎛</span><span>Filters</span><span class="badge" id="filterBadge" style="display:none; background:var(--accent-orange); color:#ffffff; font-size:10px; padding:2px 6px; border-radius:10px; margin-left:4px;">0</span>
    </button>
  </div>

  <!-- Active Job Filter Banner -->
  <div id="jobFilterBanner" class="card" style="display:none; align-items:center; justify-content:space-between; border:1px solid rgba(255, 107, 0, 0.2); background:rgba(255, 107, 0, 0.05); border-radius:16px; padding:12px 20px; margin-bottom:24px;">
    <div style="display:flex; align-items:center; gap:8px;">
      <span style="color:var(--accent-orange); font-weight:600;">🎯 Active Filter:</span>
      <span id="jobFilterName" style="color:white; font-weight:500;"></span>
    </div>
    <button class="btn btn-ghost sm" onclick="clearJobFilter()" style="padding:4px 12px; font-size:12px; color:var(--accent-orange); border-color:rgba(255,107,0,0.3); background:transparent;">✕ Clear Filter</button>
  </div>

  <section class="cand-wrap">
    <div class="table-wrap card">
      <table class="data selectable">
        <thead><tr>
          <th><input type="checkbox" id="selAll" /></th>
          <th>Candidate</th><th>Role</th><th>Exp</th>
          <th>Current</th><th>Expected</th><th>Notice</th>
          <th>Status</th><th></th>
        </tr></thead>
        <tbody id="cTable"></tbody>
      </table>
    </div>
    <div class="pagination" id="candPagination"></div>
  </section>
</main>

<!-- Candidate detail drawer -->
<aside class="drawer" id="drawer">
  <div class="drawer-card" id="drawerCard">
    <div id="dBody" style="display: flex; flex-direction: column; height: 100%;"></div>
  </div>
</aside>

<!-- Filter drawer -->
<aside class="drawer" id="filterDrawer">
  <div class="drawer-card">
    <div class="drawer-header">
      <h3>Filters</h3>
      <button type="button" class="icon-btn drawer-close" id="filterCloseBtn" aria-label="Close" style="position:static;">&times;</button>
    </div>
    
    <div class="drawer-body">
      <!-- Date Filter -->
      <div class="field">
        <span>Applied Date</span>
        <select id="dateFilter">
          <option value="all">Anytime</option>
          <option value="today">Today</option>
          <option value="week">Past 7 days</option>
          <option value="month">Past 30 days</option>
        </select>
      </div>
      
      <!-- Experience Slider -->
      <div class="range-field">
        <div class="range-label">
          <span>Experience</span>
          <b id="expLbl">0–20y</b>
        </div>
        <div class="dual-range-container">
          <div class="slider-track"></div>
          <div class="slider-range" id="expRange"></div>
          <input type="range" id="expMin" min="0" max="20" value="0" />
          <input type="range" id="expMax" min="0" max="20" value="20" />
        </div>
      </div>
      
      <!-- Current CTC Slider -->
      <div class="range-field">
        <div class="range-label">
          <span>Current CTC</span>
          <b id="cctcLbl">0–80 LPA</b>
        </div>
        <div class="dual-range-container">
          <div class="slider-track"></div>
          <div class="slider-range" id="cctcRange"></div>
          <input type="range" id="cctcMin" min="0" max="80" value="0" />
          <input type="range" id="cctcMax" min="0" max="80" value="80" />
        </div>
      </div>
      
      <!-- Expected CTC Slider -->
      <div class="range-field">
        <div class="range-label">
          <span>Expected CTC</span>
          <b id="ectcLbl">0–120 LPA</b>
        </div>
        <div class="dual-range-container">
          <div class="slider-track"></div>
          <div class="slider-range" id="ectcRange"></div>
          <input type="range" id="ectcMin" min="0" max="120" value="0" />
          <input type="range" id="ectcMax" min="0" max="120" value="120" />
        </div>
      </div>
      
      <!-- Notice Period -->
      <div class="field">
        <span>Notice period</span>
        <select id="notice">
          <option value="all">Any</option>
          <option>Immediate</option>
          <option>15 days</option>
          <option>30 days</option>
          <option>60 days</option>
          <option>90 days</option>
        </select>
      </div>
      
      <!-- Status -->
      <div class="field">
        <span>Status</span>
        <select id="statusF">
          <option value="all">All</option>
          <option>Applied</option>
          <option>Shortlisted</option>
          <option>Interview</option>
          <option>Offer</option>
          <option>Hired</option>
          <option>Rejected</option>
        </select>
      </div>
    </div>
    
    <div class="drawer-footer">
      <button class="btn btn-ghost" id="filterResetBtn" style="flex:1;">Reset All</button>
      <button class="btn btn-primary" id="filterApplyBtn" style="flex:1;">Apply</button>
    </div>
  </div>
</aside>

<!-- Email modal -->
<div class="modal" id="emailModal">
  <div class="modal-card">
    <div class="modal-head">
      <h3 id="emailTitle">Send email</h3>
      <button type="button" class="icon-btn modal-close-btn" id="emailCloseX" aria-label="Close">&times;</button>
    </div>
    <form id="emailForm" class="form">
      <label class="field"><span>Template</span>
        <select id="tpl">
          <option value="reply">Custom reply</option>
          <option value="interview">Interview schedule</option>
          <option value="shortlist">Shortlist</option>
          <option value="reject">Rejection</option>
          <option value="offer">Offer letter</option>
        </select>
      </label>
      <label class="field"><span>To</span><input id="eTo" readonly /></label>
      <label class="field"><span>Subject</span><input id="eSub" required /></label>
      <label class="field"><span>Message</span><textarea id="eMsg" rows="8" required></textarea></label>
      <div class="row-end">
        <button type="button" class="btn btn-ghost" id="emailCancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary">Send</button>
      </div>
    </form>
  </div>
</div>

<script>
  window.db_jobs = <?= json_encode($db_jobs) ?>;
  window.db_candidates = <?= json_encode($db_candidates) ?>;
</script>
<script src="js/data.js?v=1.3"></script>
<script src="js/app.js?v=1.4"></script>
<script>
  requireAuth(); renderShell('candidates');

  const $ = id => document.getElementById(id);

  function format12HrTime(timeStr) {
    if (!timeStr) return '';
    const parts = timeStr.split(':');
    const hoursStr = parts[0];
    const minutesStr = parts[1];
    let hours = parseInt(hoursStr, 10);
    const minutes = minutesStr;
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // Hour '0' should be '12'
    const formattedHours = hours;
    return `${formattedHours}:${minutes} ${ampm}`;
  }
  window.format12HrTime = format12HrTime;

  // Declare DOM elements explicitly to avoid implicit global failures on strict browsers
  const cSearch = $('cSearch');
  const expMin = $('expMin');
  const expMax = $('expMax');
  const expRange = $('expRange');
  const cctcMin = $('cctcMin');
  const cctcMax = $('cctcMax');
  const cctcRange = $('cctcRange');
  const ectcMin = $('ectcMin');
  const ectcMax = $('ectcMax');
  const ectcRange = $('ectcRange');
  const notice = $('notice');
  const statusF = $('statusF');
  const dateFilter = $('dateFilter');
  const cTable = $('cTable');
  const selAll = $('selAll');
  const dBody = $('dBody');
  const tpl = $('tpl');
  const eTo = $('eTo');
  const eSub = $('eSub');
  const eMsg = $('eMsg');
  const emailForm = $('emailForm');

  const qs = new URLSearchParams(location.search);
  let jobFilter = qs.get('job');

  // Handle active job filter display
  if (jobFilter) {
    const job = HP.getJobs().find(j => j.id === jobFilter);
    if (job) {
      $('jobFilterName').textContent = job.title;
      $('jobFilterBanner').style.display = 'flex';
    }
  }

  // Clear Job Filter dynamically
  window.clearJobFilter = function() {
    const url = new URL(location.href);
    url.searchParams.delete('job');
    history.replaceState(null, '', url.pathname + url.search);
    
    jobFilter = null;
    $('jobFilterBanner').style.display = 'none';
    currentPage = 1;
    triggerPaint();
    HP.toast('✓ Job filter cleared', 'info');
  };
  
  // Dynamic Slider maximum boundaries
  const dbCands = HP.getCandidates();
  const maxLimitExp = Math.max(20, ...dbCands.map(c => Math.ceil(c.exp || 0)));
  const maxLimitCCTC = Math.max(80, ...dbCands.map(c => Math.ceil(c.cctc || 0)));
  const maxLimitECTC = Math.max(120, ...dbCands.map(c => Math.ceil(c.ectc || 0)));

  // Apply maximum boundaries to elements dynamically
  expMin.max = maxLimitExp;
  expMax.max = maxLimitExp;
  expMax.value = maxLimitExp;

  cctcMin.max = maxLimitCCTC;
  cctcMax.max = maxLimitCCTC;
  cctcMax.value = maxLimitCCTC;

  ectcMin.max = maxLimitECTC;
  ectcMax.max = maxLimitECTC;
  ectcMax.value = maxLimitECTC;
  
  let currentPage = 1;
  const pageSize = 8;

  const filters = ['cSearch','expMin','expMax','cctcMin','cctcMax','ectcMin','ectcMax','notice','statusF','dateFilter'];
  filters.forEach(id => $(id).addEventListener('input', () => {
    currentPage = 1;
    if (['expMin','expMax','cctcMin','cctcMax','ectcMin','ectcMax'].includes(id)) {
      updateSliderUIInstantly(id);
    }
    triggerPaint();
    updateFilterBadge();
  }));

  // Dynamically manage overlapping range inputs z-index
  const sliders = [
    ['expMin', 'expMax'],
    ['cctcMin', 'cctcMax'],
    ['ectcMin', 'ectcMax']
  ];
  sliders.forEach(([minId, maxId]) => {
    [minId, maxId].forEach(id => {
      const el = $(id);
      const updateZ = () => {
        $(minId).style.zIndex = id === minId ? '4' : '3';
        $(maxId).style.zIndex = id === maxId ? '4' : '3';
      };
      el.addEventListener('input', updateZ);
      el.addEventListener('mousedown', updateZ);
      el.addEventListener('touchstart', updateZ);
    });
  });

  function updateSliderUIInstantly(activeId) {
    // Experience track
    const expMinVal = +expMin.value;
    const expMaxVal = +expMax.value;
    if (activeId === 'expMin' && expMinVal > expMaxVal) { expMin.value = expMaxVal; }
    if (activeId === 'expMax' && expMaxVal < expMinVal) { expMax.value = expMinVal; }
    const expMinPercent = (expMin.value / maxLimitExp) * 100;
    const expMaxPercent = (expMax.value / maxLimitExp) * 100;
    expRange.style.left = expMinPercent + '%';
    expRange.style.width = (expMaxPercent - expMinPercent) + '%';
    $('expLbl').textContent = `${expMin.value}–${expMax.value}y`;
    
    // Current CTC track
    const cctcMinVal = +cctcMin.value;
    const cctcMaxVal = +cctcMax.value;
    if (activeId === 'cctcMin' && cctcMinVal > cctcMaxVal) { cctcMin.value = cctcMaxVal; }
    if (activeId === 'cctcMax' && cctcMaxVal < cctcMinVal) { cctcMax.value = cctcMinVal; }
    const cctcMinPercent = (cctcMin.value / maxLimitCCTC) * 100;
    const cctcMaxPercent = (cctcMax.value / maxLimitCCTC) * 100;
    cctcRange.style.left = cctcMinPercent + '%';
    cctcRange.style.width = (cctcMaxPercent - cctcMinPercent) + '%';
    $('cctcLbl').textContent = `${cctcMin.value}–${cctcMax.value} LPA`;
    
    // Expected CTC track
    const ectcMinVal = +ectcMin.value;
    const ectcMaxVal = +ectcMax.value;
    if (activeId === 'ectcMin' && ectcMinVal > ectcMaxVal) { ectcMin.value = ectcMaxVal; }
    if (activeId === 'ectcMax' && ectcMaxVal < ectcMinVal) { ectcMax.value = ectcMinVal; }
    const ectcMinPercent = (ectcMin.value / maxLimitECTC) * 100;
    const ectcMaxPercent = (ectcMax.value / maxLimitECTC) * 100;
    ectcRange.style.left = ectcMinPercent + '%';
    ectcRange.style.width = (ectcMaxPercent - ectcMinPercent) + '%';
    $('ectcLbl').textContent = `${ectcMin.value}–${ectcMax.value} LPA`;
  }

  function paint(){
    updateSliderUIInstantly();
    const q = cSearch.value.toLowerCase();
    const jobs = HP.getJobs();
    let list = HP.getCandidates();
    if (jobFilter) list = list.filter(c=>c.jobId===jobFilter);
    list = list.filter(c=>{
      const job = jobs.find(j=>j.id===c.jobId);
      const hay = (c.name + (job?.title||'') + c.skills.join(' ')).toLowerCase();
      if (!hay.includes(q)) return false;
      if (c.exp < +expMin.value || c.exp > +expMax.value) return false;
      if (c.cctc < +cctcMin.value || c.cctc > +cctcMax.value) return false;
      if (c.ectc < +ectcMin.value || c.ectc > +ectcMax.value) return false;
      
      // Case-insensitive, flexible Notice Period matching
      if (notice.value !== 'all') {
        const cleanVal = notice.value.toLowerCase().replace(/\s+/g, '');
        const cleanCandVal = (c.notice || '').toLowerCase().replace(/\s+/g, '');
        if (cleanCandVal !== cleanVal && !cleanCandVal.includes(cleanVal) && !cleanVal.includes(cleanCandVal)) {
          return false;
        }
      }
      
      if (statusF.value !== 'all' && c.status !== statusF.value) return false;
      
      // Applied Date filter
      if (dateFilter.value === 'today') {
        const past24h = Date.now() - 24 * 60 * 60 * 1000;
        if (c.appliedAt < past24h) return false;
      } else if (dateFilter.value === 'week') {
        const pastWeek = Date.now() - 7 * 24 * 60 * 60 * 1000;
        if (c.appliedAt < pastWeek) return false;
      } else if (dateFilter.value === 'month') {
        const pastMonth = Date.now() - 30 * 24 * 60 * 60 * 1000;
        if (c.appliedAt < pastMonth) return false;
      }
      
      return true;
    });

    const pag = document.getElementById('candPagination');
    if (!list.length) {
      cTable.innerHTML = `<tr><td colspan="9" class="muted" style="text-align:center;padding:32px">No candidates match.</td></tr>`;
      if (pag) pag.innerHTML = '';
      return;
    }

    // Pagination math
    const totalPages = Math.ceil(list.length / pageSize) || 1;
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const slicedList = list.slice((currentPage - 1) * pageSize, currentPage * pageSize);

    cTable.innerHTML = slicedList.map(c=>{
      const job = jobs.find(j=>j.id===c.jobId);
      return `<tr>
        <td><input type="checkbox" class="sel" data-id="${c.id}" /></td>
        <td><div class="who"><span class="avatar">${c.name.split(' ').map(n=>n[0]).join('').slice(0,2)}</span>
          <div><strong>${c.name}</strong><small>${c.email}</small></div></div></td>
        <td>${job?.title || '—'}</td>
        <td>${c.exp}y</td>
        <td>${c.cctc} LPA</td>
        <td>${c.ectc} LPA</td>
        <td>${c.notice}</td>
        <td><span class="status ${c.status.toLowerCase()}">${c.status}</span></td>
        <td>
          <div class="cand-actions">
            <button class="icon-btn" title="View" onclick="openDrawer('${c.id}')">👁</button>
            <button class="icon-btn" title="Resume" onclick="dlResume('${c.id}')">⬇</button>
            <button class="icon-btn" title="Email" onclick="emailOne('${c.id}')">✉</button>
          </div>
        </td>
      </tr>`;
    }).join('');

    // Render pagination controls
    if (pag) {
      pag.innerHTML = `
        <button class="page-btn" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>← Prev</button>
        ${Array.from({length: totalPages}, (_, idx) => {
          const pageNum = idx + 1;
          return `<button class="page-btn ${pageNum === currentPage ? 'active' : ''}" onclick="changePage(${pageNum})">${pageNum}</button>`;
        }).join('')}
        <button class="page-btn" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>Next →</button>
      `;
    }

    // Uncheck select all header
    document.getElementById('selAll').checked = false;
  }

  function changePage(num) {
    currentPage = num;
    triggerPaint();
  }

  // Simulated Skeleton Loader inside table during search/filter operation
  let paintTimeout;
  function triggerPaint() {
    cTable.innerHTML = Array.from({length: 5}, () => `
      <tr>
        <td><div class="skeleton" style="height: 16px; width: 16px; border-radius: 4px;"></div></td>
        <td>
          <div style="display: flex; align-items: center; gap: 8px;">
            <div class="skeleton skeleton-avatar"></div>
            <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
              <div class="skeleton skeleton-text" style="height: 12px; width: 80px; margin-bottom: 0;"></div>
              <div class="skeleton skeleton-text" style="height: 10px; width: 120px; margin-bottom: 0;"></div>
            </div>
          </div>
        </td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 100px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 30px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 50px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 50px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 60px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton" style="height: 20px; width: 70px; border-radius: 9999px;"></div></td>
        <td><div class="skeleton" style="height: 28px; width: 80px; border-radius: 6px;"></div></td>
      </tr>
    `).join('');

    clearTimeout(paintTimeout);
    paintTimeout = setTimeout(() => {
      paint();
    }, 280);
  }

  function updateFilterBadge() {
    let activeCount = 0;
    if (+expMin.value > 0 || +expMax.value < maxLimitExp) activeCount++;
    if (+cctcMin.value > 0 || +cctcMax.value < maxLimitCCTC) activeCount++;
    if (+ectcMin.value > 0 || +ectcMax.value < maxLimitECTC) activeCount++;
    if (notice.value !== 'all') activeCount++;
    if (statusF.value !== 'all') activeCount++;
    if (dateFilter.value !== 'all') activeCount++;

    const badge = $('filterBadge');
    if (activeCount > 0) {
      badge.textContent = activeCount;
      badge.style.display = 'inline-block';
    } else {
      badge.style.display = 'none';
    }
  }

  selAll.addEventListener('change', e=>{
    document.querySelectorAll('.sel').forEach(c=>c.checked = e.target.checked);
  });

  const drawer = $('drawer');
  const emailModal = $('emailModal');
  const emailCloseX = $('emailCloseX');
  const emailCancelBtn = $('emailCancelBtn');

  // Filter Drawer selectors
  const filterDrawer = $('filterDrawer');
  const filterToggleBtn = $('filterToggleBtn');
  const filterCloseBtn = $('filterCloseBtn');
  const filterResetBtn = $('filterResetBtn');
  const filterApplyBtn = $('filterApplyBtn');

  filterToggleBtn.addEventListener('click', () => {
    filterDrawer.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  function closeFilterDrawer() {
    filterDrawer.classList.remove('active');
    if (!drawer.classList.contains('active')) {
      document.body.style.overflow = '';
    }
  }

  filterCloseBtn.addEventListener('click', closeFilterDrawer);
  filterApplyBtn.addEventListener('click', () => {
    closeFilterDrawer();
    HP.toast('✓ Filters applied successfully', 'success');
  });

  filterResetBtn.addEventListener('click', () => {
    expMin.value = 0;
    expMax.value = maxLimitExp;
    cctcMin.value = 0;
    cctcMax.value = maxLimitCCTC;
    ectcMin.value = 0;
    ectcMax.value = maxLimitECTC;
    notice.value = 'all';
    statusF.value = 'all';
    dateFilter.value = 'all';
    currentPage = 1;
    triggerPaint();
    updateFilterBadge();
    HP.toast('✓ Filters reset', 'info');
  });

  filterDrawer.addEventListener('click', e => {
    if (e.target === filterDrawer) closeFilterDrawer();
  });

  function openDrawer(id){
    const c = HP.getCandidates().find(x=>x.id===id);
    const job = HP.getJobs().find(j=>j.id===c.jobId);
    drawer.classList.add('active');
    document.body.style.overflow = 'hidden';
    dBody.innerHTML = `
      <div class="drawer-header">
        <div>
          <p class="eyebrow" style="margin-bottom:2px;">Candidate Profile</p>
          <h3 style="margin: 0; font-size: 18px;">${c.name}</h3>
        </div>
        <button type="button" class="icon-btn drawer-close" onclick="closeDrawer()" aria-label="Close" style="position:static;">&times;</button>
      </div>
      
      <div class="drawer-body">
        <div class="who big" style="display:flex; align-items:center; gap:16px;">
          <span class="avatar lg">${c.name.split(' ').map(n=>n[0]).join('').slice(0,2)}</span>
          <div>
            <h2 style="font-size:22px; margin:0;">${c.name}</h2>
            <p class="muted" style="margin-top:4px;">${job?.title || '—'} · ${c.location}</p>
          </div>
        </div>
        
        <div class="kv">
          <div><span>Email</span><b>${c.email}</b></div>
          <div><span>Phone</span><b>${c.phone}</b></div>
          <div><span>Experience</span><b>${c.exp} yrs</b></div>
          <div><span>Current CTC</span><b>${c.cctc} LPA</b></div>
          <div><span>Expected CTC</span><b>${c.ectc} LPA</b></div>
          <div><span>Notice</span><b>${c.notice}</b></div>
          ${c.interview_date && c.interview_time ? `
            <div style="grid-column: span 2; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.15); border-radius: 12px; padding: 12px 14px; margin-top: 6px; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid var(--accent-color);">
              <div>
                <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">📅 Scheduled Interview</span>
                <div style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 4px;">
                  ${new Date(c.interview_date).toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'})} at ${format12HrTime(c.interview_time)}
                </div>
              </div>
              <span style="font-size: 20px;">🗓️</span>
            </div>
          ` : ''}
        </div>
        
        <div style="margin-top: 10px;">
          <h4 style="margin-top:0;">Skills</h4>
          <div class="tag-row" style="margin-top: 8px;">
            ${c.skills.map(s=>`<span class="chip">${s}</span>`).join('')}
          </div>
        </div>
        
        <div>
          <h4>Summary</h4>
          <p class="muted" style="margin-top: 6px; line-height: 1.6;">${c.summary}</p>
        </div>
        
        <div>
          <h4>Application status</h4>
          <div class="status-row" style="margin-top: 8px;">
            ${['Applied','Shortlisted','Interview','Offer','Hired','Rejected'].map(s=>{
              const flow = ['Applied', 'Shortlisted', 'Interview', 'Offer', 'Hired'];
              const curIdx = flow.indexOf(c.status);
              const stepIdx = flow.indexOf(s);
              const isDisabled = (c.status === 'Rejected' && s !== 'Rejected') || (curIdx !== -1 && stepIdx !== -1 && stepIdx < curIdx);
              return `<button class="status-pick ${c.status===s?'on':''}" ${isDisabled?'disabled':''} onclick="setStatus('${c.id}','${s}')">${s}</button>`;
            }).join('')}
          </div>
        </div>
      </div>
      
      <div class="drawer-footer">
        <button class="btn btn-ghost" onclick="dlResume('${c.id}')" style="flex:1;">⬇ Resume</button>
        <button class="btn btn-primary" onclick="emailOne('${c.id}')" style="flex:1;">✉ Email</button>
      </div>
    `;
  }
  function closeDrawer(){
    drawer.classList.remove('active');
    if (!filterDrawer.classList.contains('active')) {
      document.body.style.overflow = '';
    }
  }

  // Drawer Backdrop click close
  drawer.addEventListener('click', function(e){
    if (e.target === drawer) {
      closeDrawer();
    }
  });

  function setStatus(id, s, prevDate = null, prevHour = null, prevMinute = null, prevAmpm = null){
    const c = HP.getCandidates().find(x=>x.id===id);
    if (!c) return;

    if (s === 'Interview') {
      const tomorrow = new Date();
      tomorrow.setDate(tomorrow.getDate() + 1);
      const tomorrowStr = tomorrow.toISOString().split('T')[0];

      // Hours options: 1 to 12
      const hoursOptions = Array.from({length: 12}, (_, i) => {
        const val = i + 1;
        const isSelected = (prevHour !== null && parseInt(prevHour, 10) === val) ? 'selected' : '';
        return `<option value="${val}" ${isSelected}>${val}</option>`;
      }).join('');
      // Minutes options: 00 to 59
      const minutesOptions = Array.from({length: 60}, (_, i) => {
        const val = i < 10 ? '0' + i : String(i);
        const isSelected = (prevMinute !== null && String(prevMinute) === val) ? 'selected' : '';
        return `<option value="${val}" ${isSelected}>${val}</option>`;
      }).join('');

      // AM/PM options selection
      const amSelected = (prevAmpm === 'AM') ? 'selected' : '';
      const pmSelected = (prevAmpm === 'PM' || (!prevAmpm && true)) ? 'selected' : '';

      Swal.fire({
        title: 'Schedule Interview',
        html: `
          <div style="text-align: left; display: flex; flex-direction: column; gap: 14px; margin-top: 15px;">
            <p class="muted" style="font-size: 13px; line-height: 1.5; color: var(--text-muted);">Please specify the date and time to schedule the interview with <strong>${c.name}</strong>. An email notification will be dispatched dynamically with these details.</p>
            
            <label style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: var(--text-muted);">Interview Date *</label>
            <input type="date" id="swalInterviewDate" class="swal2-input" style="margin: 0; width: 100%; border-radius: 10px; background: var(--input-bg); border-color: var(--panel-border); color: var(--text-primary);" required min="${tomorrowStr}" value="${prevDate || ''}" />
            <span id="dateInputError" style="color: #ef4444; font-size: 12px; font-weight: 500; display: none; margin-top: 4px;">⚠️ Date must be tomorrow or a future date only.</span>
            
            <label style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: var(--text-muted);">Interview Time (12-Hour AM/PM) *</label>
            <div style="display: flex; gap: 8px; align-items: center;">
              <select id="swalHour" class="swal2-input" style="margin: 0; flex: 1; border-radius: 10px; background: var(--input-bg); border-color: var(--panel-border); color: var(--text-primary); font-size: 14px; height: 45px; padding: 0 10px;">
                ${hoursOptions}
              </select>
              <span style="font-weight: 700; font-size: 18px; color: var(--text-muted);">:</span>
              <select id="swalMinute" class="swal2-input" style="margin: 0; flex: 1; border-radius: 10px; background: var(--input-bg); border-color: var(--panel-border); color: var(--text-primary); font-size: 14px; height: 45px; padding: 0 10px;">
                ${minutesOptions}
              </select>
              <select id="swalAmpm" class="swal2-input" style="margin: 0; width: 85px; border-radius: 10px; background: var(--input-bg); border-color: var(--panel-border); color: var(--text-primary); font-size: 14px; height: 45px; padding: 0 10px;">
                <option value="AM" ${amSelected}>AM</option>
                <option value="PM" ${pmSelected}>PM</option>
              </select>
            </div>
          </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '📅 Schedule & Send Email',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#4F46E5',
        cancelButtonColor: '#ef4444',
        didOpen: () => {
          const dateInput = document.getElementById('swalInterviewDate');
          const errSpan = document.getElementById('dateInputError');
          
          const validateInstantly = () => {
            const date = dateInput.value;
            if (!date) {
              dateInput.style.borderColor = '';
              dateInput.style.boxShadow = '';
              errSpan.style.display = 'none';
              return;
            }
            
            const tomorrowVal = new Date();
            tomorrowVal.setDate(tomorrowVal.getDate() + 1);
            tomorrowVal.setHours(0,0,0,0);
            
            const selectedDateVal = new Date(date);
            selectedDateVal.setHours(0,0,0,0);
            
            if (isNaN(selectedDateVal.getTime()) || selectedDateVal < tomorrowVal) {
              dateInput.style.borderColor = '#ef4444';
              dateInput.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.2)';
              errSpan.style.display = 'block';
            } else {
              dateInput.style.borderColor = '#22c55e';
              dateInput.style.boxShadow = '0 0 0 3px rgba(34, 197, 94, 0.2)';
              errSpan.style.display = 'none';
            }
          };
          
          dateInput.addEventListener('input', validateInstantly);
          dateInput.addEventListener('change', validateInstantly);

          if (dateInput.value) {
            validateInstantly();
          }
        },
        preConfirm: () => {
          const date = document.getElementById('swalInterviewDate').value;
          
          const hour = document.getElementById('swalHour').value;
          const minute = document.getElementById('swalMinute').value;
          const ampm = document.getElementById('swalAmpm').value;
          
          if (!date) {
            Swal.showValidationMessage('Please select a date for the interview');
            return false;
          }
          
          // Strict manual entry date validation
          const tomorrow = new Date();
          tomorrow.setDate(tomorrow.getDate() + 1);
          tomorrow.setHours(0,0,0,0);
          
          const selectedDate = new Date(date);
          selectedDate.setHours(0,0,0,0);
          
          if (selectedDate < tomorrow) {
            Swal.showValidationMessage('Interviews must be scheduled for tomorrow or a future date only');
            return false;
          }
          
          // Convert to 24-hour HH:MM format for database storage consistency
          let hr = parseInt(hour, 10);
          if (ampm === 'PM' && hr < 12) hr += 12;
          if (ampm === 'AM' && hr === 12) hr = 0;
          const formattedHr = hr < 10 ? '0' + hr : hr;
          const time = `${formattedHr}:${minute}:00`;
          
          return { date, time, hour, minute, ampm };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          const { date, time, hour, minute, ampm } = result.value;
          
          // Format date and time elegantly for the confirmation report
          const formattedDate = new Date(date).toLocaleDateString('en-US', {weekday: 'long', month: 'long', day: 'numeric', year: 'numeric'});
          
          // Convert 24hr string to 12hr AM/PM for preview
          const formattedTime = format12HrTime(time);

          Swal.fire({
            title: 'Confirm Interview Details',
            html: `
              <div style="text-align: left; padding: 10px 0; line-height: 1.6;">
                <p style="margin-bottom: 16px; color: var(--text-muted); font-size: 13.5px;">Please review the interview schedule report below before finalizing the booking and dispatching the candidate email notification.</p>
                
                <div style="background: var(--panel-bg-hover); border: 1px solid var(--panel-border); border-radius: 12px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                  <div>
                    <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block;">👤 Candidate</span>
                    <strong style="font-size: 15px; color: var(--text-primary);">${c.name}</strong>
                  </div>
                  
                  <div>
                    <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block;">✉️ Candidate Email</span>
                    <span style="font-size: 14px; color: var(--text-primary);">${c.email}</span>
                  </div>
                  
                  <div style="border-top: 1px dashed var(--panel-border); padding-top: 12px; display: flex; gap: 20px;">
                    <div style="flex: 1;">
                      <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block;">📅 Date</span>
                      <strong style="font-size: 14px; color: #1e3a8a; font-weight: 700;">${formattedDate}</strong>
                    </div>
                    <div style="flex: 1;">
                      <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block;">🕒 Time</span>
                      <strong style="font-size: 14px; color: #1e3a8a; font-weight: 700;">${formattedTime}</strong>
                    </div>
                  </div>
                </div>
                
                <p style="margin-top: 16px; font-size: 12px; color: var(--text-muted); text-align: center;">💡 <em>Confirming will save these details to the database and send the SMTP email invite.</em></p>
              </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '🚀 Yes, Confirm & Send',
            cancelButtonText: '← Back to Edit',
            confirmButtonColor: '#22c55e',
            cancelButtonColor: '#4b5563',
            allowOutsideClick: false,
            allowEscapeKey: false
          }).then((confirmResult) => {
            if (confirmResult.isConfirmed) {
              performStatusUpdate(id, s, true, c.name, date, time);
            } else {
              // Re-launch picker modal for seamless edit loop on cancel/close
              setStatus(id, s, date, hour, minute, ampm);
            }
          });
        }
      });
      return;
    }

    Swal.fire({
      title: 'Update Candidate Status',
      html: `Are you sure you want to change <strong>${c.name}</strong>'s status to <span class="status ${s.toLowerCase()}">${s}</span>?<br><br>Would you like to send an automated status email notification?`,
      icon: 'question',
      showDenyButton: true,
      showCancelButton: true,
      confirmButtonText: '✉ Yes, Send Email',
      denyButtonText: 'Change Status Only',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#4F46E5', // Indigo
      denyButtonColor: '#4b5563', // Gray
      cancelButtonColor: '#ef4444' // Red
    }).then((result) => {
      if (result.isConfirmed) {
        performStatusUpdate(id, s, true, c.name);
      } else if (result.isDenied) {
        performStatusUpdate(id, s, false, c.name);
      }
    });
  }

  function performStatusUpdate(id, s, sendEmail, name, interviewDate = null, interviewTime = null) {
    Swal.fire({
      title: 'Updating Status...',
      html: sendEmail ? 'Sending email notification via SMTP...' : 'Updating database record...',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    const patch = { status: s };
    if (interviewDate && interviewTime) {
      patch.interview_date = interviewDate;
      patch.interview_time = interviewTime;
    }

    HP.updateCandidate(id, patch, sendEmail)
      .then(res => {
        Swal.close();
        if (res.success) {
          openDrawer(id);
          triggerPaint();
          
          if (sendEmail) {
            if (res.email_sent) {
              Swal.fire('Success!', `Candidate status updated to <strong>${s}</strong> and notification email sent successfully!`, 'success');
            } else {
              Swal.fire('Status Updated', `Status updated to <strong>${s}</strong>, but the email failed to send.<br><small style="color:var(--danger)">Error: ${res.email_error}</small>`, 'warning');
            }
          } else {
            HP.toast(`✓ Candidate status updated to ${s}`, 'success');
          }
        } else {
          Swal.fire('Error', 'Failed to update candidate status: ' + (res.error || 'Unknown error'), 'error');
        }
      })
      .catch(err => {
        Swal.close();
        Swal.fire('Error', 'A network error occurred while updating status.', 'error');
      });
  }

  function dlResume(id){
    const c = HP.getCandidates().find(x=>x.id===id);
    if (!c) return;

    // Use the candidate's actual uploaded resume file
    if (!c.uploadFile || c.uploadFile.trim() === '') {
      HP.toast('⚠️ No resume file was uploaded by this candidate.', 'warning');
      return;
    }

    // Trigger download via the secure PHP endpoint
    const downloadUrl = `download_resume.php?file=${encodeURIComponent(c.uploadFile)}`;
    const link = document.createElement('a');
    link.href = downloadUrl;
    link.download = c.uploadFile;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    HP.toast(`⬇ Downloading resume for ${c.name}...`, 'success');
  }

  // Email
  let emailTargets = [];
  function emailOne(id){
    const c = HP.getCandidates().find(x=>x.id===id);
    emailTargets = [c];
    eTo.value = c.email;
    emailModal.classList.add('active');
    document.body.style.overflow = 'hidden';
    tpl.value = 'reply'; applyTpl();
  }
  function bulkEmail(){
    const ids = [...document.querySelectorAll('.sel:checked')].map(c=>c.dataset.id);
    if (!ids.length) return HP.toast('⚠️ Please select at least one candidate first.', 'warning');
    emailTargets = HP.getCandidates().filter(c=>ids.includes(c.id));
    eTo.value = `${emailTargets.length} recipients`;
    emailModal.classList.add('active');
    document.body.style.overflow = 'hidden';
    tpl.value = 'reply'; applyTpl();
  }
  function closeEmail(){
    emailModal.classList.remove('active');
    if (!drawer.classList.contains('active') && !filterDrawer.classList.contains('active')) {
      document.body.style.overflow = '';
    }
  }

  // Email modal buttons click listeners
  emailCloseX.addEventListener('click', function(e){
    e.preventDefault();
    closeEmail();
  });
  emailCancelBtn.addEventListener('click', function(e){
    e.preventDefault();
    closeEmail();
  });

  // Modal Backdrop click close
  emailModal.addEventListener('click', function(e){
    if (e.target === emailModal) {
      closeEmail();
    }
  });

  // Escape key closes Drawer, filterDrawer and Modal
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') {
      if (emailModal.classList.contains('active')) {
        closeEmail();
      } else if (filterDrawer.classList.contains('active')) {
        closeFilterDrawer();
      } else if (drawer.classList.contains('active')) {
        closeDrawer();
      }
    }
  });
  tpl.addEventListener('change', applyTpl);
  function applyTpl(){
    const name = emailTargets.length===1 ? emailTargets[0].name.split(' ')[0] : 'there';
    const tpls = {
      reply:     ['Following up on your application', `Hi ${name},\n\nThanks for reaching out. ...\n\n— Nancy, BY8LABS AI`],
      interview: ['Interview invitation', `Hi ${name},\n\nWe'd love to chat. Please pick a slot here: <link>\n\n— Nancy`],
      shortlist: ["Good news — you're shortlisted", `Hi ${name},\n\nYou've been shortlisted for the role. Next steps incoming.\n\n— Nancy`],
      reject:    ['Update on your application', `Hi ${name},\n\nAfter careful review we won't move forward. We wish you the best.\n\n— Nancy`],
      offer:     ['Your offer from BY8LABS AI', `Hi ${name},\n\nWe're thrilled to extend an offer. Details attached.\n\n— Nancy`],
    };
    const [s,m] = tpls[tpl.value];
    eSub.value = s; eMsg.value = m;
  }
  
  emailForm.addEventListener('submit', e=>{
    e.preventDefault();
    const form = e.target;
    if (!form.checkValidity()) {
      form.reportValidity();
      HP.toast('❌ Please fill in all required fields.', 'error');
      form.querySelectorAll('input:invalid, textarea:invalid').forEach(el => {
        el.style.borderColor = 'var(--danger)';
      });
      return;
    }
    
    const subject = $('eSub').value;
    const message = $('eMsg').value;
    const ids = emailTargets.map(c => c.id);
    
    closeEmail();
    
    // Show sending progress spinner
    Swal.fire({
      title: 'Sending Email...',
      html: `Dispatching customized email to ${ids.length} recipient(s)...`,
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });
    
    HP.sendBulkEmail(ids, subject, message)
      .then(res => {
        Swal.close();
        if (res.success) {
          const sent = res.sent_count;
          const failed = res.failed_recipients.length;
          
          if (failed === 0) {
            Swal.fire({
              title: 'Success!',
              text: `Successfully sent ${sent} email(s) via SMTP!`,
              icon: 'success',
              confirmButtonColor: '#4F46E5'
            });
          } else {
            let errorHtml = `<p>Successfully sent: <strong>${sent}</strong></p><p>Failed: <strong>${failed}</strong></p><div style="text-align:left; max-height:150px; overflow-y:auto; background:#f3f4f6; padding:10px; border-radius:6px; font-size:12px;">`;
            res.failed_recipients.forEach(f => {
              errorHtml += `<div><strong>${f.name}</strong> (${f.email}): ${f.error}</div>`;
            });
            errorHtml += `</div>`;
            
            Swal.fire({
              title: 'Email Summary',
              html: errorHtml,
              icon: 'warning',
              confirmButtonColor: '#4F46E5'
            });
          }
        } else {
          Swal.fire('Error', 'Failed to dispatch emails: ' + (res.error || 'Unknown error'), 'error');
        }
      })
      .catch(err => {
        Swal.close();
        Swal.fire('Error', 'A network error occurred while sending emails.', 'error');
      });
  });

  // Re-style form elements back to focus borders on input
  document.getElementById('emailForm').querySelectorAll('input, textarea').forEach(input => {
    input.addEventListener('input', () => {
      input.style.borderColor = '';
    });
  });

  triggerPaint();
</script>
</body>
</html>
