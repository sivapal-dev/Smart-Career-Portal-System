<?php
include("config/db_config.php");

// Fetch counts
$all_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs WHERE status='open'"))['total'];
$sr_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs WHERE status='open' AND exp >= 5"))['total'];
$mid_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs WHERE status='open' AND exp >= 3 AND exp < 5"))['total'];
$fresh_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs WHERE status='open' AND exp < 3"))['total'];

// Filter from query params
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$dept = isset($_GET['dept']) ? $_GET['dept'] : 'All Departments';
$job_types = isset($_GET['type']) ? $_GET['type'] : []; // Array of job types
$experience = isset($_GET['experience']) ? $_GET['experience'] : []; // Array of experience levels

$sql = "SELECT * FROM jobs WHERE status='open'";

if ($category === 'senior') {
    $sql .= " AND exp >= 5";
} elseif ($category === 'mid') {
    $sql .= " AND exp >= 3 AND exp < 5";
} elseif ($category === 'fresher') {
    $sql .= " AND exp < 3";
}

if ($search !== '') {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (title LIKE '%$search_esc%' OR description LIKE '%$search_esc%' OR skills LIKE '%$search_esc%')";
}

if ($dept !== 'All Departments') {
    $dept_esc = mysqli_real_escape_string($conn, $dept);
    $sql .= " AND dept = '$dept_esc'";
}

if (!empty($job_types)) {
    $types = array_map(function($t) use ($conn) { return "'" . mysqli_real_escape_string($conn, $t) . "'"; }, $job_types);
    $sql .= " AND type IN (" . implode(',', $types) . ")";
}

if (!empty($experience)) {
    $exp_queries = [];
    foreach ($experience as $e) {
        if ($e === '0-1') $exp_queries[] = "exp BETWEEN 0 AND 1";
        elseif ($e === '1-3') $exp_queries[] = "exp BETWEEN 1 AND 3";
        elseif ($e === '3-5') $exp_queries[] = "exp BETWEEN 3 AND 5";
        elseif ($e === '5+') $exp_queries[] = "exp >= 5";
    }
    if (!empty($exp_queries)) {
        $sql .= " AND (" . implode(' OR ', $exp_queries) . ")";
    }
}

$sql .= " ORDER BY created_at DESC";
$jobs_result = mysqli_query($conn, $sql);

// Fetch all distinct departments for dropdown
$depts_result = mysqli_query($conn, "SELECT DISTINCT dept FROM jobs WHERE status='open'");
$departments = [];
while($d_row = mysqli_fetch_assoc($depts_result)) {
    $departments[] = $d_row['dept'];
}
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
  <title>Careers Hub | BY8LABS AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-blue:   #3b82f6;
      --primary-orange: #1e40af;
      --bg-dark:        #f8fafc;
      --card-bg:        #ffffff;
      --card-border:    rgba(15, 23, 42, 0.06);
      --text-main:      #0f172a;
      --text-muted:     #64748b;
      
      --accent-gradient: linear-gradient(135deg, var(--primary-blue) 0%, #1d4ed8 100%);
      --accent-gradient-hover: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
      
      --radius-lg:      24px;
      --radius-md:      16px;
      --transition:     0.4s cubic-bezier(0.16, 1, 0.3, 1);
      
      --neon-glow-blue: 0 0 25px rgba(59, 130, 246, 0.1);
      --neon-glow-orange: 0 0 25px rgba(30, 58, 138, 0.06);

      --mesh-opacity:   0.05;
      --logo-gradient:  linear-gradient(90deg, var(--primary-blue) 0%, #1e40af 100%);
      --shadow-navbar:  0 10px 30px rgba(0, 0, 0, 0.04);
      --shadow-card:    0 15px 35px rgba(0, 0, 0, 0.04);
      --filter-btn-bg:  rgba(0, 0, 0, 0.02);
      --filter-btn-border: rgba(0, 0, 0, 0.06);
      --text-hover:     #0f172a;
      --select-opt-bg:  #ffffff;
      --select-opt-color: #0f172a;
      --input-bg:       #ffffff;
      --input-border:   rgba(0, 0, 0, 0.12);
      
      --job-card-bg:    #ffffff;
      --job-card-hover: #f1f5f9;
      --job-card-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
      --job-card-border-hover: rgba(15, 23, 42, 0.12);
    }

    [data-theme="dark"] {
      --bg-dark:        #0f172a;
      --card-bg:        rgba(30, 41, 59, 0.9);
      --card-border:    rgba(255, 255, 255, 0.08);
      --text-main:      #f8fafc;
      --text-muted:     #94a3b8;
      
      --neon-glow-blue: 0 0 25px rgba(59, 130, 246, 0.2);
      --neon-glow-orange: 0 0 25px rgba(30, 58, 138, 0.15);

      --mesh-opacity:   0.15;
      --logo-gradient:  linear-gradient(90deg, #ffffff 0%, #3b82f6 100%);
      --shadow-navbar:  0 10px 40px rgba(0, 0, 0, 0.4);
      --shadow-card:    0 10px 40px rgba(0, 0, 0, 0.4);
      --filter-btn-bg:  rgba(255, 255, 255, 0.02);
      --filter-btn-border: rgba(255, 255, 255, 0.05);
      --text-hover:     #f8fafc;
      --select-opt-bg:  #0f0f0f;
      --select-opt-color: #ffffff;
      --input-bg:       rgba(20, 20, 20, 0.6);
      --input-border:   rgba(255, 255, 255, 0.1);
      
      --job-card-bg:    rgba(255, 255, 255, 0.01);
      --job-card-hover: rgba(255, 255, 255, 0.03);
      --job-card-shadow: none;
      --job-card-border-hover: rgba(255, 255, 255, 0.15);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', system-ui, sans-serif;
    }

    body {
      background-color: var(--bg-dark);
      color: var(--text-main);
      padding: 40px 20px;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
      letter-spacing: -0.01em;
      transition: background-color 0.4s ease, color 0.4s ease;
    }

    /* Ambient Background Glows */
    body::before,
    body::after {
      content: '';
      position: fixed;
      border-radius: 50%;
      filter: blur(140px);
      opacity: var(--mesh-opacity);
      pointer-events: none;
      z-index: -1;
      animation: pulseMesh 15s ease-in-out infinite alternate;
      transition: opacity 0.4s ease;
    }
    body::before {
      width: 700px; height: 700px;
      background: radial-gradient(circle, var(--primary-blue), transparent 70%);
      top: -200px; left: -100px;
    }
    body::after {
      width: 600px; height: 600px;
      background: radial-gradient(circle, var(--primary-orange), transparent 70%);
      bottom: -200px; right: -100px;
      animation-delay: -7s;
    }

    @keyframes pulseMesh {
      0%   { transform: translate(0, 0) scale(1); }
      100% { transform: translate(80px, 50px) scale(1.12); }
    }

    .container {
      max-width: 1300px;
      margin: auto;
    }

    .career-wrapper {
      display: flex;
      gap: 30px;
      align-items: flex-start;
    }

    /* PREMIUM NAVBAR */
    .navbar {
      width: 100%;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      border-radius: var(--radius-lg);
      padding: 20px 40px;
      margin-bottom: 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: var(--shadow-navbar);
    }

    .logo-section {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .logo-section img {
      width: 52px;
      height: 52px;
      object-fit: contain;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.95);
      padding: 6px;
    }

    .logo-section h2 {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: var(--primary-blue);
      background: var(--logo-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 40px;
      list-style: none;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text-main);
      font-size: 15px;
      font-weight: 600;
      transition: var(--transition);
      position: relative;
    }

    .nav-links a:hover {
      color: var(--primary-orange);
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -6px;
      width: 0%;
      height: 2.5px;
      background: var(--primary-orange);
      transition: var(--transition);
      border-radius: 4px;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    /* PREMIUM SIDEBAR FILTER */
    .sidebar {
      width: 300px;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      border-radius: var(--radius-lg);
      padding: 30px;
      position: sticky;
      top: 30px;
      box-shadow: var(--shadow-card);
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .sidebar h3 {
      font-size: 19px;
      margin-bottom: 24px;
      color: var(--text-main);
      font-weight: 700;
      letter-spacing: -0.02em;
    }

    .filter-group {
      margin-bottom: 32px;
    }

    .filter-title {
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 14px;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    .filter-btn {
      width: 100%;
      border: none;
      background: var(--filter-btn-bg);
      border: 1px solid var(--filter-btn-border);
      padding: 14px 18px;
      border-radius: var(--radius-md);
      margin-bottom: 12px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: var(--transition);
      font-size: 14px;
      font-weight: 600;
      color: var(--text-muted);
      text-decoration: none;
    }

    .filter-btn:hover {
      background: rgba(255, 255, 255, 0.05);
      border-color: rgba(255, 255, 255, 0.15);
      color: var(--text-hover);
    }

    .filter-btn.active {
      background: var(--accent-gradient);
      color: #fff;
      border-color: transparent;
      box-shadow: var(--neon-glow-blue);
    }

    .count {
      background: rgba(255, 255, 255, 0.06);
      color: var(--text-muted);
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      transition: var(--transition);
    }

    .filter-btn.active .count {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
    }

    .checkbox-group {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .checkbox-item {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 14px;
      font-weight: 500;
      color: var(--text-muted);
      cursor: pointer;
      transition: color var(--transition);
    }

    .checkbox-item:hover {
      color: var(--text-hover);
    }

    .checkbox-item input {
      accent-color: var(--primary-orange);
      width: 18px;
      height: 18px;
      cursor: pointer;
      border-radius: 4px;
      background: var(--input-bg);
      border: 1px solid var(--input-border);
    }

    /* MAIN CONTENT */
    .main-content {
      flex: 1;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      border-radius: var(--radius-lg);
      padding: 36px;
      box-shadow: var(--shadow-card);
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .top-section {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 36px;
      gap: 20px;
      flex-wrap: wrap;
    }

    .title-box h1 {
      font-size: 36px;
      color: var(--text-main);
      margin-bottom: 6px;
      font-weight: 800;
      letter-spacing: -0.03em;
    }

    .title-box p {
      color: var(--text-muted);
      font-size: 14px;
      font-weight: 500;
    }

    .search-box {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
    }

    .search-box input,
    .search-box select {
      border: 1.5px solid var(--input-border);
      background: var(--input-bg);
      padding: 14px 18px;
      border-radius: var(--radius-md);
      outline: none;
      min-width: 220px;
      font-size: 14px;
      font-weight: 500;
      color: var(--text-main);
      transition: var(--transition);
      font-family: 'Poppins', system-ui, sans-serif;
    }

    .search-box input::placeholder {
      color: rgba(148, 163, 184, 0.5);
    }

    .search-box input:focus,
    .search-box select:focus {
      border-color: var(--primary-blue);
      background: rgba(33, 70, 255, 0.05);
      box-shadow: var(--neon-glow-blue);
    }

    .search-box select option {
      background: var(--select-opt-bg);
      color: var(--select-opt-color);
    }

    .search-btn {
      background: var(--accent-gradient);
      color: #fff;
      border: none;
      padding: 14px 28px;
      border-radius: var(--radius-md);
      cursor: pointer;
      font-weight: 700;
      letter-spacing: 0.05em;
      transition: var(--transition);
      box-shadow: var(--neon-glow-blue);
    }

    .search-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(33, 70, 255, 0.35), var(--neon-glow-blue);
    }

    /* JOB LISTING CARDS */
    .job-list {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .job-card {
      border: 1px solid var(--card-border);
      background: var(--job-card-bg);
      border-radius: var(--radius-lg);
      padding: 30px;
      box-shadow: var(--job-card-shadow);
      transition: var(--transition);
    }

    .job-card:hover {
      transform: translateY(-4px);
      background: var(--job-card-hover);
      border-color: var(--job-card-border-hover);
      box-shadow: var(--shadow-card), var(--neon-glow-orange);
    }

    .job-badge {
      display: inline-block;
      background: rgba(33, 70, 255, 0.1);
      color: var(--primary-blue);
      font-size: 11px;
      font-weight: 700;
      padding: 6px 14px;
      border-radius: 30px;
      margin-bottom: 18px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      border: 1px solid rgba(33, 70, 255, 0.2);
    }

    .job-card h2 {
      font-size: 24px;
      margin-bottom: 14px;
      color: var(--text-main);
      font-weight: 700;
      letter-spacing: -0.02em;
    }

    .job-card p {
      color: var(--text-muted);
      font-size: 14px;
      line-height: 1.8;
      margin-bottom: 20px;
    }

    .job-info {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 20px;
    }

    .job-info span {
      font-size: 13px;
      font-weight: 600;
      color: var(--text-muted);
      background: var(--filter-btn-bg);
      padding: 8px 16px;
      border-radius: 30px;
      border: 1px solid var(--card-border);
    }

    .job-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
      border-top: 1px solid var(--card-border);
      padding-top: 20px;
    }

    .salary {
      font-weight: 800;
      color: var(--primary-orange);
      font-size: 20px;
      letter-spacing: -0.02em;
    }

    .apply-btn {
      background: var(--accent-gradient);
      color: #fff;
      border: none;
      padding: 12px 24px;
      border-radius: var(--radius-md);
      font-weight: 700;
      letter-spacing: 0.05em;
      cursor: pointer;
      transition: var(--transition);
      text-decoration: none;
      display: inline-block;
      box-shadow: var(--neon-glow-blue);
    }

    .apply-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(33, 70, 255, 0.3), var(--neon-glow-blue);
    }

    /* Keyframe Animations */
    @keyframes slideInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(30px); }
      to   { opacity: 1; transform: translateX(0); }
    }

    /* ======================================================
       THEME TOGGLE BUTTON
       ====================================================== */
    .theme-toggle {
      position: fixed;
      top: 24px;
      right: 24px;
      z-index: 9999;
      width: 52px;
      height: 52px;
      border-radius: 50%;
      border: 1.5px solid var(--card-border);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--card-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow: var(--job-card-shadow, var(--shadow-card));
      outline: none;
      overflow: hidden;
      transition: var(--transition);
    }
    .theme-toggle:hover {
      transform: scale(1.1) rotate(15deg);
      border-color: rgba(255, 255, 255, 0.2);
      box-shadow: var(--neon-glow-blue);
    }
    .theme-toggle:active { 
      transform: scale(0.95); 
    }

    .theme-toggle .t-icon {
      position: absolute;
      font-size: 1.35rem;
      line-height: 1;
      transition: opacity 0.35s ease, transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .theme-toggle .t-sun  { opacity: 0; transform: rotate(-90deg) scale(0.4); }
    .theme-toggle .t-moon { opacity: 1; transform: rotate(0deg)   scale(1);   }

    html[data-theme="light"] .theme-toggle .t-sun  { opacity: 1; transform: rotate(0deg)  scale(1);   }
    html[data-theme="light"] .theme-toggle .t-moon { opacity: 0; transform: rotate(90deg) scale(0.4); }

    .theme-toggle::after {
      content: attr(data-tooltip);
      position: absolute;
      right: calc(100% + 12px);
      top: 50%;
      transform: translateY(-50%);
      background: rgba(10, 10, 10, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.08);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.04em;
      white-space: nowrap;
      padding: 6px 12px;
      border-radius: 8px;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.2s ease;
    }
    .theme-toggle:hover::after { 
      opacity: 1; 
    }

    .theme-toggle .ripple-el {
      position: absolute;
      width: 52px; height: 52px;
      border-radius: 50%;
      background: rgba(33, 70, 255, 0.2);
      pointer-events: none;
      animation: ripple 0.55s ease-out forwards;
    }

    @keyframes ripple {
      0%   { transform: scale(0);   opacity: 0.5; }
      100% { transform: scale(3.5); opacity: 0; }
    }

    /* RESPONSIVE DESIGN */
    @media(max-width: 992px) {
      .career-wrapper {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        position: relative;
        top: 0;
      }

      .top-section {
        flex-direction: column;
        align-items: flex-start;
      }

      .search-box {
        width: 100%;
      }

      .search-box input,
      .search-box select {
        width: 100%;
      }
    }

    @media(max-width: 768px) {
      .navbar {
        flex-direction: column;
        gap: 20px;
        padding: 20px;
      }

      .nav-links {
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
      }

      .logo-section h2 {
        font-size: 20px;
      }
    }

    @media(max-width: 600px) {
      .main-content {
        padding: 24px;
      }

      .title-box h1 {
        font-size: 28px;
      }

      .job-card h2 {
        font-size: 20px;
      }
    }

  </style>
</head>

<body>

  <div class="container">
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo-section">
            <img src="assets/by8labs_logo.png" alt="BY8LABS AI Logo" onerror="this.src='logo.png'">
            <h2>BY8LABS AI</h2>
        </div>
        <ul class="nav-links">
            <li><a href="web.php">Home</a></li>
            <li><a href="web.php">Career</a></li>
            <li><a href="form.php">Apply Now</a></li>
        </ul>
    </nav>

    <!-- FORM WRAPPER FOR FILTERS -->
    <form method="GET" action="web.php" id="filterForm">
      <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>" id="categoryInput">
      
      <div class="career-wrapper">
        <!-- SIDEBAR -->
        <div class="sidebar">

          <div class="filter-group">
            <h3>Categories</h3>

            <a href="javascript:void(0)" onclick="setCategory('all')" class="filter-btn <?= $category === 'all' ? 'active' : '' ?>">
              All Positions
              <span class="count"><?= $all_count ?></span>
            </a>

            <a href="javascript:void(0)" onclick="setCategory('senior')" class="filter-btn <?= $category === 'senior' ? 'active' : '' ?>">
              Senior Level
              <span class="count"><?= $sr_count ?></span>
            </a>

            <a href="javascript:void(0)" onclick="setCategory('mid')" class="filter-btn <?= $category === 'mid' ? 'active' : '' ?>">
              Mid Level
              <span class="count"><?= $mid_count ?></span>
            </a>

            <a href="javascript:void(0)" onclick="setCategory('fresher')" class="filter-btn <?= $category === 'fresher' ? 'active' : '' ?>">
              Fresher / Intern
              <span class="count"><?= $fresh_count ?></span>
            </a>

            <!-- Theme Toggle button inside Categories sidebar list -->
            <button type="button" id="themeToggle" class="filter-btn" style="margin-top: 15px; border: 1px dashed var(--card-border); background: var(--filter-btn-bg); width: 100%;">
              <span>🌓 Toggle Theme</span>
              <span id="themeStatus" class="count" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Light</span>
            </button>
          </div>

          <div class="filter-group">
            <div class="filter-title">Job Type</div>
            <div class="checkbox-group">
              <label class="checkbox-item">
                <input type="checkbox" name="type[]" value="Full-time" <?= in_array('Full-time', $job_types) ? 'checked' : '' ?> onchange="this.form.submit()">
                Full Time
              </label>
              <label class="checkbox-item">
                <input type="checkbox" name="type[]" value="Part-time" <?= in_array('Part-time', $job_types) ? 'checked' : '' ?> onchange="this.form.submit()">
                Part Time
              </label>
              <label class="checkbox-item">
                <input type="checkbox" name="type[]" value="Contract" <?= in_array('Contract', $job_types) ? 'checked' : '' ?> onchange="this.form.submit()">
                Contract
              </label>
              <label class="checkbox-item">
                <input type="checkbox" name="type[]" value="Internship" <?= in_array('Internship', $job_types) ? 'checked' : '' ?> onchange="this.form.submit()">
                Internship
              </label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title">Experience</div>
            <div class="checkbox-group">
              <label class="checkbox-item">
                <input type="checkbox" name="experience[]" value="0-1" <?= in_array('0-1', $experience) ? 'checked' : '' ?> onchange="this.form.submit()">
                0 - 1 Years
              </label>
              <label class="checkbox-item">
                <input type="checkbox" name="experience[]" value="1-3" <?= in_array('1-3', $experience) ? 'checked' : '' ?> onchange="this.form.submit()">
                1 - 3 Years
              </label>
              <label class="checkbox-item">
                <input type="checkbox" name="experience[]" value="3-5" <?= in_array('3-5', $experience) ? 'checked' : '' ?> onchange="this.form.submit()">
                3 - 5 Years
              </label>
              <label class="checkbox-item">
                <input type="checkbox" name="experience[]" value="5+" <?= in_array('5+', $experience) ? 'checked' : '' ?> onchange="this.form.submit()">
                5+ Years
              </label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title">Why Join Us?</div>
            <div class="checkbox-group">
              <label class="checkbox-item">🚀 Innovative Projects</label>
              <label class="checkbox-item">🌍 Remote Culture</label>
              <label class="checkbox-item">📚 Learning & Growth</label>
              <label class="checkbox-item">💼 Career Path</label>
            </div>
          </div>

        </div>

        <!-- MAIN -->
        <div class="main-content">

          <div class="top-section">
            <div class="title-box">
              <h1>Open Positions</h1>
              <p>Find your perfect role and start your journey with us.</p>
            </div>

            <div class="search-box">
              <input type="text" name="search" placeholder="Search jobs..." value="<?= htmlspecialchars($search) ?>">

              <select name="dept" onchange="this.form.submit()">
                <option value="All Departments">All Departments</option>
                <?php foreach($departments as $d): ?>
                  <option value="<?= htmlspecialchars($d) ?>" <?= $dept === $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
                <?php endforeach; ?>
              </select>

              <button type="submit" class="search-btn">Search</button>
            </div>
          </div>

          <div class="job-list">
            <?php if (mysqli_num_rows($jobs_result) > 0): ?>
              <?php while($job = mysqli_fetch_assoc($jobs_result)): ?>
                <?php 
                  // Set badge based on experience
                  $jobBadge = 'ENTRY LEVEL';
                  if ($job['exp'] >= 5) $jobBadge = 'SENIOR LEVEL';
                  elseif ($job['exp'] >= 3) $jobBadge = 'MID LEVEL';
                ?>
                <!-- CARD -->
                <div class="job-card">
                  <span class="job-badge"><?= $jobBadge ?></span>
                  <h2><?= htmlspecialchars($job['title']) ?></h2>
                  <p><?= htmlspecialchars($job['description']) ?></p>

                  <div class="job-info">
                    <span>📍 <?= htmlspecialchars($job['location']) ?></span>
                    <span>💼 <?= htmlspecialchars($job['type']) ?></span>
                    <span>🕒 <?= htmlspecialchars($job['notice'] === 'Immediate' ? 'Immediate Join' : $job['notice'] . ' Notice') ?></span>
                  </div>

                  <div class="job-footer">
                    <div class="salary"><?= htmlspecialchars($job['ctc']) ?></div>
                    <a href="form.php?job_id=<?= urlencode($job['id']) ?>" class="apply-btn">Apply Now →</a>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div style="text-align: center; padding: 50px 0; color: var(--text-muted);">
                <p>No open positions match your selected filters.</p>
                <a href="web.php" style="color: var(--primary-orange); text-decoration: none; font-weight: 600; margin-top: 10px; display: inline-block;">Clear All Filters</a>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </form>
  </div>

  <script>
    function setCategory(cat) {
      document.getElementById('categoryInput').value = cat;
      document.getElementById('filterForm').submit();
    }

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
