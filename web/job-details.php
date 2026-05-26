<?php
// web/job-details.php — Dedicated Job Details Page
include("../config/db_config.php");

// Fetch the job ID securely
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($job_id <= 0) {
    header("Location: home.php");
    exit;
}

// Fetch job from database securely
$stmt = mysqli_prepare($conn, "SELECT * FROM jobs WHERE id = ? AND status = 'open'");
mysqli_stmt_bind_param($stmt, "i", $job_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$job = mysqli_fetch_assoc($result);

if (!$job) {
    header("Location: home.php");
    exit;
}

// Set badge based on experience
$badge = 'ENTRY LEVEL';
if ($job['exp'] >= 5) $badge = 'SENIOR LEVEL';
elseif ($job['exp'] >= 3) $badge = 'MID LEVEL';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <script>
    (function() {
      const saved = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', saved);
    })();
  </script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($job['title']) ?> - Careers Details</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg-primary:     #f8fafc;
      --card-bg:        #ffffff;
      --card-border:    rgba(15, 23, 42, 0.06);
      --text-main:      #0f172a;
      --text-muted:     #64748b;
      --accent-color:   #3b82f6;
      --accent-color-hover: #1e40af;
      --filter-btn-bg:  #f3f4f6;
      --shadow-sm:      0 10px 25px rgba(0,0,0,0.04);
      --input-bg:       #f9fafb;
    }
    
    [data-theme="dark"] {
      --bg-primary:     #0f172a;
      --card-bg:        #1e293b;
      --card-border:    rgba(255, 255, 255, 0.08);
      --text-main:      #f8fafc;
      --text-muted:     #94a3b8;
      --accent-color:   #3b82f6;
      --accent-color-hover: #2563eb;
      --filter-btn-bg:  rgba(255, 255, 255, 0.05);
      --shadow-sm:      0 10px 25px rgba(0,0,0,0.35);
      --input-bg:       rgba(20, 20, 20, 0.6);
    }

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Poppins', system-ui, sans-serif;
    }

    body{
      background: var(--bg-primary);
      color: var(--text-main);
      padding: 20px 10px;
      transition: background-color 0.4s ease, color 0.4s ease;
      min-height: 100vh;
    }

    .container{
      max-width:1100px;
      margin:auto;
    }

    /* HEADER BAR */
    .header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      color: var(--text-main);
      padding: 10px 20px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      transition: 0.3s;
      box-shadow: var(--shadow-sm);
    }

    .back-btn:hover {
      transform: translateX(-4px);
      border-color: var(--accent-color);
      color: var(--accent-color);
    }

    .theme-toggle-btn {
      background: var(--filter-btn-bg);
      border: 1px dashed var(--card-border);
      color: var(--text-muted);
      padding: 10px 20px;
      border-radius: 12px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      transition: 0.3s;
    }

    .theme-toggle-btn:hover {
      background: var(--accent-color);
      color: #ffffff;
      border-color: var(--accent-color);
    }

    /* DETAILS LAYOUT */
    .details-wrapper {
      display: flex;
      gap: 30px;
      align-items: flex-start;
    }

    .details-main {
      flex: 2;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 22px;
      padding: 35px;
      box-shadow: var(--shadow-sm);
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .details-sidebar {
      flex: 1;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 22px;
      padding: 30px;
      box-shadow: var(--shadow-sm);
      position: sticky;
      top: 20px;
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .badge {
      display: inline-block;
      background: #eff6ff;
      color: #1d4ed8;
      font-size: 11px;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 30px;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 32px;
      font-weight: 700;
      color: var(--text-main);
      margin-bottom: 25px;
      line-height: 1.3;
    }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 15px;
      padding-bottom: 8px;
      border-bottom: 2px solid var(--card-border);
    }

    /* Description Formatting */
    .job-desc {
      color: var(--text-muted);
      font-size: 15px;
      line-height: 1.8;
    }

    .job-desc p {
      margin-bottom: 16px;
    }

    .job-desc h1, .job-desc h2, .job-desc h3 {
      color: var(--text-main);
      font-size: 18px;
      margin-top: 25px;
      margin-bottom: 12px;
      font-weight: 600;
    }

    .job-desc ul, .job-desc ol {
      padding-left: 22px;
      margin-bottom: 18px;
    }

    .job-desc li {
      margin-bottom: 8px;
    }

    .job-desc strong, .job-desc b {
      color: var(--text-main);
      font-weight: 600;
    }

    .job-desc a {
      color: var(--accent-color);
      text-decoration: underline;
    }

    /* SIDEBAR INFO ITEMS */
    .info-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
      margin-bottom: 25px;
    }

    .info-item {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .info-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .info-value {
      font-size: 15px;
      font-weight: 500;
      color: var(--text-main);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Skills Row */
    .skills-section {
      margin-top: 5px;
      margin-bottom: 25px;
    }

    .skills-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .skill-tag {
      display: inline-block;
      background: linear-gradient(135deg, rgba(59,130,246,0.08), rgba(59,130,246,0.04));
      color: var(--accent-color);
      font-size: 12px;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 8px;
      border: 1px solid rgba(59,130,246,0.15);
    }

    .apply-btn {
      display: block;
      width: 100%;
      background: var(--accent-color);
      color: #ffffff;
      border: none;
      padding: 14px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 15px;
      text-align: center;
      text-decoration: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .apply-btn:hover {
      background: var(--accent-color-hover);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    }

    /* RESPONSIVE */
    @media (max-width: 868px) {
      .details-wrapper {
        flex-direction: column;
      }

      .details-sidebar {
        position: static;
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header-bar">
      <a href="home.php" class="back-btn">← Back to Careers</a>
      <button type="button" id="themeToggle" class="theme-toggle-btn">
        <span>🌓 Theme: </span><span id="themeStatus">Light</span>
      </button>
    </div>

    <div class="details-wrapper">
      <!-- Main Content -->
      <main class="details-main">
        <span class="badge"><?= $badge ?></span>
        <h1><?= htmlspecialchars($job['title']) ?></h1>

        <h2 class="section-title">Job Description</h2>
        <div class="job-desc">
          <?= $job['description'] ?>
        </div>
      </main>

      <!-- Sidebar Metadata -->
      <aside class="details-sidebar">
        <h2 class="section-title">Job Details</h2>
        
        <div class="info-list">
          <div class="info-item">
            <div class="info-label">📍 Location</div>
            <div class="info-value"><?= htmlspecialchars($job['location']) ?></div>
          </div>

          <div class="info-item">
            <div class="info-label">💼 Job Type</div>
            <div class="info-value"><?= htmlspecialchars($job['type']) ?></div>
          </div>

          <div class="info-item">
            <div class="info-label">🕒 Notice Period</div>
            <div class="info-value"><?= htmlspecialchars($job['notice'] === 'Immediate' ? 'Immediate Join' : $job['notice'] . ' Notice') ?></div>
          </div>

          <div class="info-item">
            <div class="info-label">💰 Salary / CTC</div>
            <div class="info-value"><?= htmlspecialchars($job['ctc']) ?></div>
          </div>
        </div>

        <?php if (!empty($job['skills'])): ?>
        <div class="skills-section">
          <div class="info-label" style="margin-bottom: 10px;">Required Skills</div>
          <div class="skills-row">
            <?php 
              $skills_arr = array_map('trim', explode(',', $job['skills']));
              foreach($skills_arr as $skill): 
                if($skill !== ''):
            ?>
              <span class="skill-tag"><?= htmlspecialchars($skill) ?></span>
            <?php 
                endif;
              endforeach; 
            ?>
          </div>
        </div>
        <?php endif; ?>

        <a href="../form.php?job_id=<?= urlencode($job['id']) ?>" class="apply-btn">Apply Now</a>
      </aside>
    </div>
  </div>

  <script>
    /* --- Theme Toggle --- */
    const html   = document.documentElement;
    const toggle = document.getElementById('themeToggle');
    const status = document.getElementById('themeStatus');

    function updateStatusLabel(theme) {
      if (status) {
        status.textContent = theme === 'dark' ? 'Dark' : 'Light';
      }
    }

    updateStatusLabel(html.getAttribute('data-theme') || 'light');

    toggle.addEventListener('click', () => {
      const current = html.getAttribute('data-theme');
      const next    = current === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', next);
      localStorage.setItem('theme', next);
      updateStatusLabel(next);
    });
  </script>
</body>
</html>
