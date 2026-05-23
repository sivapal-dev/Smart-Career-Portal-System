<?php
// web/home.php — Dynamic Careers Listings Page with unified self-healing connection
include("../config/db_config.php");

// Fetch counts for sidebar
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

// Handle checkbox type filters including 'Remote' mapping
if (!empty($job_types)) {
    $types = [];
    $has_remote_filter = false;
    foreach ($job_types as $t) {
        if ($t === 'Remote') {
            $has_remote_filter = true;
        } else {
            $types[] = "'" . mysqli_real_escape_string($conn, $t) . "'";
        }
    }
    
    $type_conditions = [];
    if (!empty($types)) {
        $type_conditions[] = "type IN (" . implode(',', $types) . ")";
    }
    if ($has_remote_filter) {
        $type_conditions[] = "location = 'Remote'";
    }
    
    if (!empty($type_conditions)) {
        $sql .= " AND (" . implode(' OR ', $type_conditions) . ")";
    }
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
  <title>Careers Page UI</title>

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
      padding:10px 10px;
      transition: background-color 0.4s ease, color 0.4s ease;
    }

    .container{
      max-width:1300px;
      margin:auto;
    }

    .career-wrapper{
      display:flex;
      gap:25px;
      align-items:flex-start;
    }

    /* SIDEBAR */

    .sidebar{
      width:280px;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius:20px;
      padding:25px;
      position:sticky;
      top:20px;
      box-shadow: var(--shadow-sm);
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .sidebar h3{
      font-size:18px;
      margin-bottom:20px;
      color: var(--text-main);
    }

    .filter-group{
      margin-bottom:28px;
    }

    .filter-title{
      font-size:14px;
      font-weight:600;
      margin-bottom:12px;
      color: var(--text-muted);
    }

    .filter-btn{
      width:100%;
      border:none;
      background: var(--filter-btn-bg);
      color: var(--text-muted);
      padding:12px 14px;
      border-radius:12px;
      margin-bottom:10px;
      cursor:pointer;
      display:flex;
      justify-content:space-between;
      align-items:center;
      transition:0.3s;
      font-size:14px;
      font-weight:500;
    }

    .filter-btn:hover,
    .filter-btn.active{
      background: var(--accent-color);
      color:#ffffff;
    }

    .count{
      background: rgba(255, 255, 255, 0.15);
      color: inherit;
      padding:2px 8px;
      border-radius:20px;
      font-size:12px;
    }

    .checkbox-group{
      display:flex;
      flex-direction:column;
      gap:14px;
    }

    .checkbox-item{
      display:flex;
      align-items:center;
      gap:10px;
      font-size:14px;
      color: var(--text-muted);
    }

    .checkbox-item input{
      accent-color: var(--accent-color);
      width:16px;
      height:16px;
    }

    /* MAIN */

    .main-content{
      flex:1;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius:22px;
      padding:30px;
      box-shadow: var(--shadow-sm);
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .top-section{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:30px;
      gap:20px;
      flex-wrap:wrap;
    }

    .title-box h1{
      font-size:34px;
      color: var(--text-main);
      margin-bottom:6px;
    }

    .title-box p{
      color: var(--text-muted);
      font-size:14px;
    }

    .search-box{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
    }

    .search-box input,
    .search-box select{
      border: 1px solid var(--card-border);
      background: var(--input-bg);
      color: var(--text-main);
      padding:14px 16px;
      border-radius:12px;
      outline:none;
      min-width:200px;
      font-size:14px;
    }

    .search-btn{
      background: var(--accent-color);
      border:none;
      padding:14px 26px;
      border-radius:12px;
      cursor:pointer;
      font-weight:600;
      transition:0.3s;
      color:#ffffff;
    }

    .search-btn:hover{
      transform:translateY(-2px);
    }

    /* JOB CARD */

    .job-list{
      display:flex;
      flex-direction:column;
      gap:22px;
    }

    .job-card{
      border:1px solid var(--card-border);
      background: var(--card-bg);
      border-radius:20px;
      padding:24px;
      transition:0.3s;
    }

    .job-card:hover{
      transform:translateY(-4px);
      box-shadow: var(--shadow-sm);
    }

    .badge{
      display:inline-block;
      background:#eff6ff;
      color:#1d4ed8;
      font-size:11px;
      font-weight:600;
      padding:6px 12px;
      border-radius:30px;
      margin-bottom:15px;
    }

    .job-card h2{
      font-size:22px;
      margin-bottom:12px;
      color: var(--text-main);
    }

    .job-card p{
      color: var(--text-muted);
      font-size:14px;
      line-height:1.7;
      margin-bottom:18px;
    }

    .job-info{
      display:flex;
      flex-wrap:wrap;
      gap:20px;
      margin-bottom:18px;
    }

    .job-info span{
      font-size:13px;
      color: var(--text-muted);
      background: var(--filter-btn-bg);
      padding:8px 14px;
      border-radius:30px;
      border: 1px solid var(--card-border);
    }

    .job-footer{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:15px;
    }

    .salary{
      font-weight:600;
      color: var(--text-main);
    }

    .apply-btn{
      background: var(--accent-color);
      border:none;
      padding:12px 22px;
      border-radius:12px;
      font-weight:600;
      cursor:pointer;
      transition:0.3s;
      color:#ffffff;
      text-decoration:none;
      display:inline-block;
    }

    .apply-btn:hover{
      transform:translateY(-2px);
    }

    @media(max-width:992px){

      .career-wrapper{
        flex-direction:column;
      }

      .sidebar{
        width:100%;
        position:relative;
      }

      .top-section{
        flex-direction:column;
        align-items:flex-start;
      }

      .search-box{
        width:100%;
      }

      .search-box input,
      .search-box select{
        width:100%;
      }
    }

    @media(max-width:600px){

      .main-content{
        padding:20px;
      }

      .title-box h1{
        font-size:26px;
      }

      .job-card h2{
        font-size:18px;
      }
    }
    .navbar{
      width:100%;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius:20px;
      padding:18px 35px;
      margin-bottom:10px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      box-shadow: var(--shadow-sm);
    }

    .logo-section{
      display:flex;
      align-items:center;
      gap:14px;
    }

    .logo-section img{
      width:60px;
      height:60px;
      object-fit:contain;
    }

    .logo-section h2{
      font-size:24px;
      font-weight:700;
      color: var(--text-main);
    }

    .nav-links{
      display:flex;
      align-items:center;
      gap:35px;
      list-style:none;
    }

    .nav-links a{
      text-decoration:none;
      color: var(--text-main);
      font-size:15px;
      font-weight:500;
      transition:0.3s;
      position:relative;
    }

    .nav-links a:hover{
      color: var(--accent-color);
    }

    .nav-links a::after{
      content:'';
      position:absolute;
      left:0;
      bottom:-6px;
      width:0%;
      height:2px;
      background: var(--accent-color);
      transition:0.3s;
    }

    .nav-links a:hover::after{
      width:100%;
    }

    @media(max-width:768px){

      .navbar{
        flex-direction:column;
        gap:20px;
        padding:20px;
      }

      .nav-links{
        gap:20px;
        flex-wrap:wrap;
        justify-content:center;
      }

      .logo-section h2{
        font-size:20px;
      }

    }
  </style>
</head>

<body>

  <div class="container">
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo-section">
            <img src="../admin-UI/img/logo.png" alt="BY8LABS AI Logo" onerror="this.src='../admin-UI/img/logo.png'">
            <h2>BY8LABS AI</h2>
        </div>

        <ul class="nav-links">
            <li><a href="https://by8labs.com/">Home</a></li>
            <li><a href="home.php">Career</a></li>
            <li><a href="https://by8labs.com/contact">Contact</a></li>
        </ul>
    </nav>

    <!-- FORM WRAPPER FOR FILTERS -->
    <form method="GET" action="home.php" id="filterForm">
      <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>" id="categoryInput">
      
      <!-- MAIN CONTENT WRAPPER -->
      <div class="career-wrapper">
        <!-- SIDEBAR -->
        <div class="sidebar">

          <div class="filter-group">
            <h3>Categories</h3>

            <button type="button" onclick="setCategory('all')" class="filter-btn <?= $category === 'all' ? 'active' : '' ?>">
              All Positions
              <span class="count"><?= $all_count ?></span>
            </button>

            <button type="button" onclick="setCategory('senior')" class="filter-btn <?= $category === 'senior' ? 'active' : '' ?>">
              Senior Level
              <span class="count"><?= $sr_count ?></span>
            </button>

            <button type="button" onclick="setCategory('mid')" class="filter-btn <?= $category === 'mid' ? 'active' : '' ?>">
              Mid Level
              <span class="count"><?= $mid_count ?></span>
            </button>

            <button type="button" onclick="setCategory('fresher')" class="filter-btn <?= $category === 'fresher' ? 'active' : '' ?>">
              Fresher / Intern
              <span class="count"><?= $fresh_count ?></span>
            </button>

            <!-- Theme Toggle button inside Categories sidebar list -->
            <button type="button" id="themeToggle" class="filter-btn" style="margin-top: 15px; border: 1px dashed var(--card-border); background: var(--filter-btn-bg);">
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
                <input type="checkbox" name="type[]" value="Remote" <?= in_array('Remote', $job_types) ? 'checked' : '' ?> onchange="this.form.submit()">
                Remote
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
                  $badge = 'ENTRY LEVEL';
                  if ($job['exp'] >= 5) $badge = 'SENIOR LEVEL';
                  elseif ($job['exp'] >= 3) $badge = 'MID LEVEL';
                ?>
                <!-- CARD -->
                <div class="job-card">
                  <span class="badge"><?= $badge ?></span>
                  <h2><?= htmlspecialchars($job['title']) ?></h2>
                  <p><?= htmlspecialchars($job['description']) ?></p>

                  <div class="job-info">
                    <span>📍 <?= htmlspecialchars($job['location']) ?></span>
                    <span>💼 <?= htmlspecialchars($job['type']) ?></span>
                    <span>🕒 <?= htmlspecialchars($job['notice'] === 'Immediate' ? 'Immediate Join' : $job['notice'] . ' Notice') ?></span>
                  </div>

                  <div class="job-footer">
                    <div class="salary"><?= htmlspecialchars($job['ctc']) ?></div>
                    <a href="../form.php?job_id=<?= urlencode($job['id']) ?>" class="apply-btn">Apply Now →</a>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div style="text-align: center; padding: 50px 0; color: #666; width: 100%;">
                <p>No open positions match your selected filters.</p>
                <a href="home.php" style="color: #3b82f6; text-decoration: none; font-weight: 600; margin-top: 10px; display: inline-block;">Clear All Filters</a>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div> <!-- Close career-wrapper -->
    </form>
  </div> <!-- Close container -->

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