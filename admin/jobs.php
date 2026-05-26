 <?php

include("load_db_data.php");
?>
 
 
 <!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Jobs — BY8LABS AI HR</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css?v=1.2" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
  .ql-toolbar.ql-snow {
    border-radius: 12px 12px 0 0;
    border-color: var(--panel-border) !important;
    background: var(--bg-secondary) !important;
  }
  .ql-container.ql-snow {
    border-radius: 0 0 12px 12px;
    border-color: var(--panel-border) !important;
    min-height: 120px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    background: var(--bg-tertiary);
  }
  .ql-editor {
    min-height: 120px;
    color: var(--text-primary);
  }
  .ql-editor.ql-blank::before {
    color: var(--text-muted) !important;
    font-style: normal !important;
  }
  /* Force toolbar icon visibility */
  .ql-snow .ql-stroke {
    stroke: var(--text-secondary) !important;
  }
  .ql-snow .ql-fill,
  .ql-snow .ql-stroke.ql-fill {
    fill: var(--text-secondary) !important;
  }
  .ql-snow .ql-picker {
    color: var(--text-secondary) !important;
  }
  .ql-snow .ql-picker-label {
    color: var(--text-secondary) !important;
  }
  .ql-snow .ql-picker-label::before {
    color: var(--text-secondary) !important;
  }
  .ql-snow .ql-picker-options {
    background: var(--bg-tertiary) !important;
    border-color: var(--panel-border) !important;
    border-radius: 8px;
    box-shadow: var(--shadow-md);
  }
  .ql-snow .ql-picker-item {
    color: var(--text-primary) !important;
  }
  /* Active / hover states */
  .ql-snow button:hover .ql-stroke,
  .ql-snow .ql-picker-label:hover .ql-stroke,
  .ql-snow button.ql-active .ql-stroke {
    stroke: var(--accent-blue) !important;
  }
  .ql-snow button:hover .ql-fill,
  .ql-snow .ql-picker-label:hover .ql-fill,
  .ql-snow button.ql-active .ql-fill {
    fill: var(--accent-blue) !important;
  }
  .ql-snow button:hover,
  .ql-snow button.ql-active,
  .ql-snow .ql-picker-label:hover,
  .ql-snow .ql-picker-label.ql-active {
    color: var(--accent-blue) !important;
  }
  .ql-snow .ql-picker-label.ql-active::before {
    color: var(--accent-blue) !important;
  }
  .field .quill-wrap { margin-top: 8px; }
  /* Ensure toolbar icons don't get hidden by global * transition */
  .ql-toolbar.ql-snow button,
  .ql-toolbar.ql-snow .ql-picker {
    transition: none !important;
  }
</style>
</head>
<body>
<div id="appShell"></div>
<main class="page">
  <header class="page-head">
    <div>
      <p class="eyebrow">Jobs</p>
      <h1>Manage job listings</h1>
      <p class="muted">Post, edit, archive — control everything that's hiring right now.</p>
    </div>
    <div class="head-actions">
      <button class="btn btn-primary" onclick="openJobModal()">+ Post new job</button>
    </div>
  </header>

  <div class="toolbar" style="margin-bottom: 24px;">
    <input class="search" id="jobSearch" placeholder="Search role, dept, location..." />
    <select id="jobFilter" class="select">
      <option value="all">All status</option>
      <option value="open">Open</option>
      <option value="paused">Paused</option>
      <option value="closed">Closed</option>
    </select>
  </div>

  <section class="job-wrap">
    <div class="table-wrap card">
      <table class="data selectable">
        <thead>
          <tr>
            <th>Job Title</th>
            <th>Department</th>
            <th>Location</th>
            <th>Type</th>
            <th>Experience</th>
            <th>Salary / CTC</th>
            <th>Applicants</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="jobGrid"></tbody>
      </table>
    </div>
  </section>
  <div class="pagination" id="jobPagination"></div>
</main>

<!-- Job modal -->
<div class="modal" id="jobModal">
  <div class="modal-card">
    <div class="modal-head">
      <h3 id="jobModalTitle">Post new job</h3>
      <button type="button" class="icon-btn modal-close-btn" id="modalCloseX" aria-label="Close">&times;</button>
    </div>
    <form id="jobForm" class="form" novalidate>

  <input type="hidden" id="jobId" />

  <div class="grid-2-sm">

    <!-- Job Title -->
    <label class="field">
      <span>Job Title</span>
      <input 
        id="jTitle" 
        required 
        placeholder="Senior Frontend Engineer" 
      />
    </label>

    <!-- Department -->
    <label class="field">
      <span>Department</span>
      <input 
        id="jDept" 
        required 
        placeholder="Engineering" 
      />
    </label>

    <!-- Job Location -->
    <label class="field">
      <span>Job Location</span>
      <input 
        id="jLoc" 
        required 
        placeholder="Remote / Bengaluru" 
      />
    </label>

    <!-- Job Type -->
    <label class="field">
      <span>Job Type</span>
      <select id="jType" required>
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
        <option value="Contract">Contract</option>
        <option value="Internship">Internship</option>
      </select>
    </label>

    <!-- Experience -->
    <label class="field">
      <span>Experience Required</span>
      <input 
        id="jExp" 
        type="number" 
        min="0" 
        required 
        placeholder="3 Years" 
      />
    </label>

    <!-- Salary -->
    <label class="field">
      <span>Salary / CTC Range</span>
      <input 
        id="jCtc" 
        required 
        placeholder="5 - 8 LPA" 
      />
    </label>

    <!-- Openings -->
    <label class="field">
      <span>Number of Openings</span>
      <input 
        id="jOpenings" 
        type="number" 
        min="1" 
        required 
        placeholder="5" 
      />
    </label>

    <!-- Skills -->
    <label class="field">
      <span>Required Skills</span>
      <input 
        id="jSkills" 
        required 
        placeholder="Java, Spring Boot, MySQL" 
      />
    </label>

    <!-- Education -->
    <label class="field">
      <span>Education Qualification</span>
      <input 
        id="jEducation" 
        required 
        placeholder="B.E / MCA / B.Sc CS" 
      />
    </label>

    <!-- Notice Period -->
    <label class="field">
      <span>Notice Period</span>
      <select id="jNotice" required>
        <option value="">Select</option>
        <option>Immediate</option>
        <option>15 Days</option>
        <option>30 Days</option>
        <option>60 Days</option>
      </select>
    </label>

    <!-- Deadline -->
    <label class="field">
      <span>Application Deadline</span>
      <input 
        id="jDeadline" 
        type="date" 
        required 
      />
    </label>

    <!-- Status -->
    <label class="field">
      <span>Status</span>
      <select id="jStatus" required>
        <option value="open">Open</option>
        <option value="closed">Closed</option>
        <option value="draft">Draft</option>
      </select>
    </label>

    <!-- Resume Upload -->
    <label class="field">
      <span>Resume Upload Enabled</span>
      <select id="jResume" required>
        <option value="Yes">Yes</option>
        <option value="No">No</option>
      </select>
    </label>

  </div>

  <!-- Job Description -->
  <div class="field">
    <span>Job Description</span>
    <div class="quill-wrap">
      <div id="jDescEditor"></div>
    </div>
    <input type="hidden" id="jDesc" />
  </div>

  <!-- Roles -->
  <div class="field">
    <span>Roles & Responsibilities</span>
    <div class="quill-wrap">
      <div id="jRolesEditor"></div>
    </div>
    <input type="hidden" id="jRoles" />
  </div>

  <!-- Buttons -->
  <div class="row-end">
    <button 
      type="button" 
      class="btn btn-ghost" 
      id="modalCancelBtn"
    >
      Cancel
    </button>

    <button 
      type="submit" 
      class="btn btn-primary"
    >
      Save Job
    </button>
  </div>

</form>
  </div>
</div>

<script>
  window.db_jobs = <?= json_encode($db_jobs) ?>;
  window.db_candidates = <?= json_encode($db_candidates) ?>;
</script>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script src="js/data.js?v=1.3"></script>
<script src="js/app.js?v=1.4"></script>
<script>
  requireAuth(); renderShell('jobs');

  // Initialize Quill editors
  const quillToolbar = [
    [{ 'header': [1, 2, 3, false] }],
    ['bold', 'italic', 'underline'],
    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
    ['link'],
    ['clean']
  ];

  const quillDesc = new Quill('#jDescEditor', {
    theme: 'snow',
    modules: { toolbar: quillToolbar },
    placeholder: 'Enter complete job description...'
  });

  const quillRoles = new Quill('#jRolesEditor', {
    theme: 'snow',
    modules: { toolbar: quillToolbar },
    placeholder: 'Enter roles and responsibilities...'
  });

  let currentPage = 1;
  const pageSize = 8;

  function paint() {
    const q = document.getElementById('jobSearch').value.toLowerCase();
    const f = document.getElementById('jobFilter').value;
    const list = HP.getJobs().filter(j =>
      (f==='all' || j.status===f) &&
      (j.title+j.dept+j.location).toLowerCase().includes(q)
    );
    const grid = document.getElementById('jobGrid');
    const pag = document.getElementById('jobPagination');

    if (!list.length) { 
      grid.innerHTML = `<tr><td colspan="9" class="muted" style="text-align: center; padding: 32px;">No jobs match.</td></tr>`; 
      pag.innerHTML = '';
      return; 
    }

    // Pagination math
    const totalPages = Math.ceil(list.length / pageSize) || 1;
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const slicedList = list.slice((currentPage - 1) * pageSize, currentPage * pageSize);

    grid.innerHTML = slicedList.map(j => `
      <tr>
        <td><strong>${j.title}</strong></td>
        <td>${j.dept}</td>
        <td>${j.location}</td>
        <td><span class="chip" style="margin:0;">${j.type}</span></td>
        <td>${j.exp}y+</td>
        <td>${j.ctc} LPA</td>
        <td>
          <a href="candidates.php?job=${j.id}" class="link" onclick="HP.toast('Reviewing role candidates...', 'info')" style="font-weight:600;">
            ${HP.getCandidates().filter(c=>c.jobId===j.id).length} candidates
          </a>
        </td>
        <td><span class="status ${j.status.toLowerCase()}">${j.status}</span></td>
        <td>
          <div class="cand-actions">
            <button class="icon-btn" onclick="editJob('${j.id}')" title="Edit">✎</button>
            <button class="icon-btn danger" onclick="delJob('${j.id}')" title="Delete">🗑</button>
          </div>
        </td>
      </tr>`).join('');

    // Render pagination controls
    pag.innerHTML = `
      <button class="page-btn" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>← Prev</button>
      ${Array.from({length: totalPages}, (_, idx) => {
        const pageNum = idx + 1;
        return `<button class="page-btn ${pageNum === currentPage ? 'active' : ''}" onclick="changePage(${pageNum})">${pageNum}</button>`;
      }).join('')}
      <button class="page-btn" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>Next →</button>
    `;
  }

  function changePage(num) {
    currentPage = num;
    triggerPaint();
  }

  // Simulated Skeleton Loader during search/filter operation
  let paintTimeout;
  function triggerPaint() {
    const grid = document.getElementById('jobGrid');
    grid.innerHTML = Array.from({length: 5}, () => `
      <tr>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 140px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 80px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 100px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton" style="height: 20px; width: 60px; border-radius: 6px;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 30px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 65px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton skeleton-text" style="height: 12px; width: 80px; margin-bottom: 0;"></div></td>
        <td><div class="skeleton" style="height: 20px; width: 70px; border-radius: 9999px;"></div></td>
        <td><div class="skeleton" style="height: 28px; width: 60px; border-radius: 6px;"></div></td>
      </tr>
    `).join('');

    clearTimeout(paintTimeout);
    paintTimeout = setTimeout(() => {
      paint();
    }, 280);
  }

  const jobModal = document.getElementById('jobModal');
  const modalCloseX = document.getElementById('modalCloseX');
  const modalCancelBtn = document.getElementById('modalCancelBtn');

  function openJobModal(job) {
    document.getElementById('jobModalTitle').textContent = job ? 'Edit job' : 'Post new job';
    document.getElementById('jobId').value = job?.id || '';
    document.getElementById('jTitle').value = job?.title || '';
    document.getElementById('jDept').value = job?.dept || '';
    document.getElementById('jLoc').value = job?.location || '';
    document.getElementById('jType').value = job?.type || 'Full-time';
    document.getElementById('jExp').value = job?.exp ?? 3;
    document.getElementById('jCtc').value = job?.ctc || '';
    document.getElementById('jOpenings').value = job?.openings ?? 1;
    document.getElementById('jSkills').value = job?.skills || '';
    document.getElementById('jEducation').value = job?.education || '';
    document.getElementById('jNotice').value = job?.notice || '';
    document.getElementById('jDeadline').value = job?.deadline || '';
    document.getElementById('jResume').value = job?.resume_upload || 'Yes';
    var descHtml = job?.description || job?.desc || '';
    var rolesHtml = job?.roles || '';
    quillDesc.root.innerHTML = descHtml;
    quillRoles.root.innerHTML = rolesHtml;
    document.getElementById('jStatus').value = job?.status || 'open';
    jobModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeJobModal(){
    jobModal.classList.remove('active');
    document.body.style.overflow = '';
  }

  modalCloseX.addEventListener('click', closeJobModal);
  modalCancelBtn.addEventListener('click', closeJobModal);

  jobModal.addEventListener('click', e => {
    if (e.target === jobModal) closeJobModal();
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && jobModal.classList.contains('active')) closeJobModal();
  });

  function editJob(id){ openJobModal(HP.getJobs().find(j=>j.id===id)); }
  function delJob(id){
    if(!confirm('Delete this job?')) return;
    HP.deleteJob(id); 
    HP.toast('✓ Job listing deleted successfully', 'warning');
    currentPage = 1;
    triggerPaint();
  }

  // Optimized Validation UI inside jobForm submit
  document.getElementById('jobForm').addEventListener('submit', e=>{
    e.preventDefault();
    const form = e.target;
    
    // Custom validity style check
    if (!form.checkValidity()) {
      form.reportValidity();
      HP.toast('❌ Please fill in all required fields correctly.', 'error');
      
      // Highlight invalid items
      form.querySelectorAll('input:invalid, select:invalid, textarea:invalid').forEach(el => {
        el.style.borderColor = 'var(--danger)';
      });
      return;
    }

    // Sync Quill content to hidden inputs before reading
    var descContent = quillDesc.root.innerHTML.trim();
    var rolesContent = quillRoles.root.innerHTML.trim();
    // Treat empty Quill as empty (Quill leaves <p><br></p> when empty)
    if (descContent === '<p><br></p>') descContent = '';
    if (rolesContent === '<p><br></p>') rolesContent = '';

    if (!descContent) {
      HP.toast('❌ Please enter a Job Description.', 'error');
      return;
    }
    if (!rolesContent) {
      HP.toast('❌ Please enter Roles & Responsibilities.', 'error');
      return;
    }

    const isEdit = !!document.getElementById('jobId').value;
    const job = {
      id: document.getElementById('jobId').value || ('j'+Date.now()),
      title: document.getElementById('jTitle').value,
      dept: document.getElementById('jDept').value,
      location: document.getElementById('jLoc').value,
      type: document.getElementById('jType').value,
      exp: +document.getElementById('jExp').value,
      ctc: document.getElementById('jCtc').value,
      openings: +document.getElementById('jOpenings').value,
      skills: document.getElementById('jSkills').value,
      education: document.getElementById('jEducation').value,
      notice: document.getElementById('jNotice').value,
      deadline: document.getElementById('jDeadline').value,
      resume_upload: document.getElementById('jResume').value,
      desc: descContent,
      description: descContent,
      roles: rolesContent,
      status: document.getElementById('jStatus').value
    };
    
    HP.saveJob(job); 
    closeJobModal(); 
    HP.toast(isEdit ? '✓ Job details updated' : '✓ New job post created successfully', 'success');
    triggerPaint();
  });

  // Re-style form elements back to focus borders on input
  document.getElementById('jobForm').querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('input', () => {
      input.style.borderColor = '';
    });
  });

  document.getElementById('jobSearch').addEventListener('input', () => {
    currentPage = 1;
    triggerPaint();
  });
  
  document.getElementById('jobFilter').addEventListener('change', () => {
    currentPage = 1;
    triggerPaint();
  });

  if (location.hash === '#new') openJobModal();
  triggerPaint();
</script>
</body>
</html>

