<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* DATABASE CONNECTION */
include("config/db_config.php");

/* CREATE UPLOADS FOLDER */

if(!is_dir("uploads")){

    mkdir("uploads");

}

// Fetch all open jobs for dropdown
$jobs_res = mysqli_query($conn, "SELECT * FROM jobs WHERE status='open' ORDER BY title ASC");
$all_jobs = [];
while($j_row = mysqli_fetch_assoc($jobs_res)) {
    $all_jobs[] = $j_row;
}

// Check if a specific job_id is requested via GET
$get_job_id = isset($_GET['job_id']) ? trim($_GET['job_id']) : '';
$preselected_title = '';
if ($get_job_id !== '') {
    foreach($all_jobs as $job) {
        if ($job['id'] === $get_job_id) {
            $preselected_title = $job['title'];
            break;
        }
    }
}

$message = "";

/* INSERT DATA */

if(isset($_POST['apply'])){

    $name                  = trim($_POST['name']);
    $email                 = trim($_POST['email']);
    $phone                 = trim($_POST['phone']);
    $job_title             = trim($_POST['job_title']);
    $experience            = trim($_POST['experience']);
    $relevant_experience   = '';
    $current_company       = '';
    $designation           = trim($_POST['designation']);
    $current_ctc           = trim($_POST['current_ctc']);
    $expected_ctc          = trim($_POST['expected_ctc']);
    $notice_period         = trim($_POST['notice_period']);
    $last_working_day      = trim($_POST['last_working_day']);
    $last_working_company  = trim($_POST['last_working_company']);
    $current_location      = trim($_POST['current_location']);
    $qualification         = trim($_POST['qualification']);
    $graduation_year       = trim($_POST['graduation_year']);
    $linkedin              = trim($_POST['linkedin']);
    $portfolio             = trim($_POST['portfolio']);
    $skills                = trim($_POST['skills']);
    $cover_letter          = trim($_POST['cover_letter']);
    $job_id                = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';

    // Experience parsing and validation helper
    function parse_experience($str) {
        if (empty($str)) return 0;
        preg_match('/([0-9]+(\.[0-9]+)?)/', $str, $matches);
        return !empty($matches) ? (float)$matches[1] : 0;
    }

    // Query required experience from jobs table
    $req_exp = 0;
    if ($job_id !== '') {
        $job_id_esc = mysqli_real_escape_string($conn, $job_id);
        $job_q = mysqli_query($conn, "SELECT exp FROM jobs WHERE id = '$job_id_esc'");
        if ($job_row = mysqli_fetch_assoc($job_q)) {
            $req_exp = (int)$job_row['exp'];
        }
    } else {
        // Fallback using job_title
        $job_title_esc = mysqli_real_escape_string($conn, $job_title);
        $job_q = mysqli_query($conn, "SELECT id, exp FROM jobs WHERE title = '$job_title_esc'");
        if ($job_row = mysqli_fetch_assoc($job_q)) {
            $req_exp = (int)$job_row['exp'];
            $job_id = $job_row['id'];
        }
    }

    $user_exp = parse_experience($experience);

    if ($user_exp < $req_exp) {
        $message = "❌ Validation Error: The selected position requires at least {$req_exp} years of experience. Your entered experience is {$user_exp} year(s).";
    } else {

        /* FILE */

        $file_name = $_FILES['resume_file']['name'];
        $temp_name = $_FILES['resume_file']['tmp_name'];
        $file_size = $_FILES['resume_file']['size'];

        if (empty($file_name)) {
            $message = "❌ Please upload your resume to submit the application.";
        } else {
            // 3MB limit
            $max_size = 3 * 1024 * 1024;

            if($file_size > $max_size){
                $message = "❌ File size exceeds 3MB limit. Please upload a smaller file.";
            } else {

            $new_file_name = time() . "_" . $file_name;

            $folder = "uploads/" . $new_file_name;

            /* MOVE FILE */

            if(move_uploaded_file($temp_name, $folder)){

                $sql = "INSERT INTO candidate_applications(

                name,
                email,
                phone,
                job_title,
                experience,
                relevant_experience,
                current_company,
                designation,
                current_ctc,
                expected_ctc,
                notice_period,
                last_working_day,
                last_working_company,
                current_location,
                qualification,
                graduation_year,
                linkedin,
                portfolio,
                skills,
                cover_letter,
                upload_file,
                status,
                job_id

                ) VALUES (

                '$name',
                '$email',
                '$phone',
                '$job_title',
                '$experience',
                '$relevant_experience',
                '$current_company',
                '$designation',
                '$current_ctc',
                '$expected_ctc',
                '$notice_period',
                '$last_working_day',
                '$last_working_company',
                '$current_location',
                '$qualification',
                '$graduation_year',
                '$linkedin',
                '$portfolio',
                '$skills',
                '$cover_letter',
                '$new_file_name',
                'Applied',
                '$job_id'

                )";

                if(mysqli_query($conn,$sql)){

                    header("Location: success.php");
                    exit;

                }else{

                    $message = "Database Error : " . mysqli_error($conn);

                }

            }else{

                $message = "File Upload Failed";

            }
            }
        }
    }

}

?>

<!DOCTYPE html>
<html>

<head>
    

<title>BY8LABS AI Career Portal</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

:root {
    --primary-blue:   #3b82f6;
    --primary-orange: #1e40af;
    --bg-dark:        #f8fafc;
    --card-bg:        #ffffff;
    --card-border:    rgba(15, 23, 42, 0.06);
    --text-main:      #0f172a;
    --text-muted:     #64748b;
    
    --input-bg:       #ffffff;
    --input-border:   rgba(0, 0, 0, 0.12);
    --input-border-hover: rgba(0, 0, 0, 0.25);
    --input-bg-hover: rgba(0, 0, 0, 0.02);
    --input-focus:    rgba(59, 130, 246, 0.15);
    
    --accent-gradient: linear-gradient(135deg, var(--primary-blue) 0%, #1d4ed8 100%);
    --accent-gradient-hover: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    
    --radius-lg:      24px;
    --radius-md:      16px;
    --transition:     0.4s cubic-bezier(0.16, 1, 0.3, 1);
    
    --neon-glow-blue: 0 0 25px rgba(59, 130, 246, 0.1);
    --neon-glow-orange: 0 0 25px rgba(30, 58, 138, 0.06);
    
    --mesh-opacity:   0.05;
    --left-side-bg:   linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    --shadow-card:    0 30px 70px rgba(0, 0, 0, 0.05), 0 0 40px rgba(59, 130, 246, 0.02);
    --title-gradient: linear-gradient(90deg, #0f172a 0%, var(--primary-blue) 100%);
    --select-opt-bg:  #ffffff;
    --select-opt-color: #0f172a;
}

body{
    font-family:'Poppins', system-ui, sans-serif;
    min-height:100vh;
    background-color: var(--bg-dark);
    color: var(--text-main);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
    position: relative;
    overflow-x:hidden;
    letter-spacing: -0.01em;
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

.container{
    width:100%;
    max-width:1250px;
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    border-radius: var(--radius-lg);
    overflow:hidden;
    display:grid;
    grid-template-columns:1fr 1.25fr;
    box-shadow: var(--shadow-card);
    animation: slideInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
}

/* LEFT */
.left-side{
    background: var(--left-side-bg);
    padding:70px 55px;
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
    border-right: 1px solid var(--card-border);
}

.left-side::before{
    content:"";
    position:absolute;
    width:250px;
    height:250px;
    border-radius:50%;
    background: radial-gradient(circle, var(--primary-blue) 0%, transparent 70%);
    opacity: 0.15;
    top:-80px;
    right:-80px;
    filter: blur(40px);
}
.logo{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:35px;
    position:relative;
    z-index:2;
}

.logo img{
    width:120px;
    height:120px;
    object-fit:contain;
    border-radius:28px;
    background: rgba(255, 255, 255, 0.95);
    padding:12px;
    box-shadow: var(--neon-glow-blue), 0 8px 24px rgba(33, 70, 255, 0.3);
}
.left-side h1{
    font-size:46px;
    line-height:1.15;
    margin-bottom:25px;
    font-weight:800;
    letter-spacing: -0.03em;
    background: linear-gradient(135deg, #ffffff 30%, var(--primary-orange) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.left-side p{
    color: var(--text-muted);
    font-size:16px;
    line-height:1.8;
    font-weight: 400;
}

.tag{
    margin-top:40px;
    width:max-content;
    padding:12px 24px;
    border-radius:50px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: var(--primary-orange);
    font-size:14px;
    font-weight:600;
    letter-spacing: 0.05em;
    box-shadow: var(--neon-glow-orange);
}

/* RIGHT */
.right-side{
    padding:60px 50px;
    max-height:85vh;
    overflow-y:auto;
}

/* Custom Scrollbar for Right Side */
.right-side::-webkit-scrollbar {
  width: 6px;
}
.right-side::-webkit-scrollbar-track {
  background: transparent;
}
.right-side::-webkit-scrollbar-thumb {
  background: var(--input-border);
  border-radius: 3px;
}
.right-side::-webkit-scrollbar-thumb:hover {
  background: var(--primary-blue);
}

.form-title{
    margin-bottom:35px;
}

.form-title h2{
    font-size:36px;
    color: var(--text-main);
    margin-bottom:10px;
    font-weight:800;
    letter-spacing: -0.02em;
    background: var(--title-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.form-title p{
    color: var(--text-muted);
    font-size:15px;
}

.message{
    background: rgba(239, 68, 68, 0.08);
    border:1px solid rgba(239, 68, 68, 0.25);
    color:#fca5a5;
    padding:18px;
    border-radius: var(--radius-md);
    margin-bottom:24px;
    font-size:14px;
    font-weight:600;
    line-height: 1.5;
}

.form-group{
    margin-bottom:24px;
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

label{
    display:block;
    margin-bottom:10px;
    font-size:12px;
    font-weight:700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

input,
select,
textarea{
    width:100%;
    padding:16px 18px;
    border-radius: var(--radius-md);
    border:1.5px solid var(--input-border);
    background: var(--input-bg);
    color: var(--text-main);
    font-size:15px;
    font-family:'Poppins', sans-serif;
    transition: var(--transition);
    outline:none;
}

input::placeholder,
textarea::placeholder {
  color: rgba(148, 163, 184, 0.35);
}

input:hover,
select:hover,
textarea:hover {
  border-color: var(--input-border-hover);
  background: var(--input-bg-hover);
}

input:focus,
select:focus,
textarea:focus{
    border-color: var(--primary-blue);
    background: rgba(33, 70, 255, 0.05);
    box-shadow: var(--neon-glow-blue);
}

select {
  cursor: pointer;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 18px center;
  background-size: 16px;
  padding-right: 48px;
}

select option {
  background: var(--select-opt-bg);
  color: var(--select-opt-color);
  padding: 12px;
}

textarea{
    resize:vertical;
    min-height: 120px;
}

.upload-box{
    border: 2px dashed var(--input-border);
    border-radius: var(--radius-lg);
    padding: 35px;
    text-align:center;
    background: var(--input-bg);
    margin-bottom:25px;
    transition: var(--transition);
    cursor:pointer;
}

.upload-box:hover {
  border-color: var(--primary-orange);
  background: rgba(255, 107, 0, 0.04);
  box-shadow: var(--neon-glow-orange);
}

.upload-icon{
    width:64px;
    height:64px;
    border-radius:18px;
    background: var(--accent-gradient);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:26px;
    margin:0 auto 20px;
    box-shadow: var(--neon-glow-blue), 0 8px 20px rgba(33, 70, 255, 0.25);
    font-weight:bold;
}

.upload-box h3{
    font-size:18px;
    color: var(--text-main);
    margin-bottom:8px;
    font-weight:600;
}

.upload-box p{
    color: var(--text-muted);
    font-size:13px;
    margin-bottom:18px;
}

.upload-box input[type="file"]{
    display:none;
}

button[type="submit"]{
    width:100%;
    border:none;
    padding:18px 24px;
    border-radius: var(--radius-md);
    background: var(--accent-gradient);
    color:white;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
    transition: var(--transition);
    box-shadow: var(--neon-glow-blue), 0 10px 30px rgba(33, 70, 255, 0.3);
    letter-spacing: 0.05em;
}

button[type="submit"]:hover{
    transform:translateY(-3px);
    box-shadow: 0 16px 40px rgba(33, 70, 255, 0.45), var(--neon-glow-blue);
}

button[type="submit"]:active{
    transform: translateY(-1px);
}

@keyframes slideInUp {
  from { opacity: 0; transform: translateY(30px); }
  to   { opacity: 1; transform: translateY(0); }
}

@media(max-width:950px){
    .container{
        grid-template-columns:1fr;
    }
    .grid{
        grid-template-columns:1fr;
        gap:0;
    }
    .left-side{
        padding:40px 30px;
        border-right: none;
        border-bottom: 1px solid var(--card-border);
    }
    .left-side h1{
        font-size:32px;
    }
    .right-side{
        padding:40px 30px;
        max-height:none;
    }
}

/* Conditional required asterisk */
label .required-star {
    color: #ef4444;
    margin-left: 3px;
    font-weight: 700;
    opacity: 0;
    transition: opacity 0.3s ease;
}
label .required-star.visible {
    opacity: 1;
}

</style>

</head>

<body>

<div class="container">

    <!-- LEFT -->

    <div class="left-side">

        <div class="logo">

            <img  src="https://by8labs.com/assets/by8labs-logo-DiTVdU1o.png" alt="BY8LABS AI Logo">

        </div>

        <h1>
            Join BY8LABS AI
            Build The Future
        </h1>

        <p>
            Join our innovative AI and software development team to create powerful digital experiences and next generation solutions.
        </p>

        <div class="tag">
            AI • Software • Innovation
        </div>

    </div>

    <!-- RIGHT -->

    <div class="right-side">

        <div class="form-title">

            <h2>
                Apply Now
            </h2>

            <p>
                Complete the application form below.
            </p>

        </div>

        <?php

        if($message != ""){

            echo "<div class='message'>$message</div>";

        }

        ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="job_id" id="job_id_hidden" value="<?= htmlspecialchars($get_job_id) ?>">

            <div class="form-group">

                <label>Full Name</label>

                <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                required>

            </div>

        
            <div class="grid">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                    type="email"
                    name="email"
                    placeholder="example@gmail.com"
                    required>

                </div>

                <div class="form-group">

                    <label>Phone Number</label>

                    <input
                    type="text"
                    name="phone"
                    id="phoneInput"
                    placeholder="9876543210"
                    pattern="[0-9]{10}"
                    maxlength="10"
                    required>

                </div>

            </div>

            <div class="form-group">

                <label>Job Position</label>

                <select name="job_title" required>

                    <option value="">
                        Select Position
                    </option>

                    <?php foreach($all_jobs as $job): ?>
                        <option value="<?= htmlspecialchars($job['title']) ?>" 
                                data-id="<?= htmlspecialchars($job['id']) ?>" 
                                data-exp="<?= htmlspecialchars($job['exp']) ?>" 
                                <?= ($preselected_title === $job['title'] || $get_job_id === $job['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($job['title']) ?> (<?= htmlspecialchars($job['exp']) ?>+ Yrs Exp)
                        </option>
                    <?php endforeach; ?>

                </select>

            </div>

            <!-- EXPERIENCE -->

            <div class="grid">

                <div class="form-group">

                    <label>Total Experience</label>

                    <input
                    type="text"
                    name="experience"
                    placeholder="2 Years"
                    required>

                </div>

                <div class="form-group">

                    <label>Designation</label>

                    <input
                    type="text"
                    name="designation"
                    placeholder="Software Engineer">

                </div>

            </div>

            <div class="grid">

                <div class="form-group">

                    <label>Current CTC<span class="required-star">*</span></label>

                    <input
                    type="text"
                    name="current_ctc"
                    placeholder="4.5 LPA">

                </div>

                <div class="form-group">

                    <label>Expected CTC<span class="required-star">*</span></label>

                    <input
                    type="text"
                    name="expected_ctc"
                    placeholder="6 LPA">

                </div>

            </div>

            <div class="grid">

                <div class="form-group">

                    <label>Notice Period<span class="required-star">*</span></label>

                    <select name="notice_period">
                        <option value="">Select</option>
                        <option value="Immediate">Immediate</option>
                        <option value="15 Days">15 Days</option>
                        <option value="30 Days">30 Days</option>
                        <option value="60 Days">60 Days</option>
                    </select>

                </div>

                <div class="form-group">

                    <label>Last Working Day<span class="required-star">*</span></label>

                    <input
                    type="date"
                    name="last_working_day">

                </div>

            </div>

            <div class="form-group">

                <label>Last Working Company<span class="required-star">*</span></label>

                <input
                type="text"
                name="last_working_company"
                placeholder="XYZ Solutions">

            </div>

            <div class="grid">

                <div class="form-group">

                    <label>Current Location<span class="required-star">*</span></label>

                    <input
                    type="text"
                    name="current_location"
                    placeholder="Chennai">

                </div>

                <!-- <div class="form-group">

                    <label>Preferred Location</label>

                    <input
                    type="text"
                    name="preferred_location"
                    placeholder="Bangalore">

                </div> -->

            </div>

            <div class="grid">

                <div class="form-group">

                    <label>Highest Qualification</label>

                    <input
                    type="text"
                    name="qualification"
                    placeholder="M.Sc Computer Science">

                </div>

                <div class="form-group">

                    <label>Passout Year</label>

                    <input
                    type="text"
                    name="graduation_year"
                    placeholder="2026">

                </div>

            </div>

            <div class="grid">

                <div class="form-group">

                    <label>LinkedIn Profile</label>

                    <input
                    type="url"
                    name="linkedin"
                    placeholder="https://linkedin.com/in/username">

                </div>

                <div class="form-group">

                    <label>GitHub / Portfolio</label>

                    <input
                    type="url"
                    name="portfolio"
                    placeholder="https://github.com/username">

                </div>

            </div>

            <div class="form-group">

                <label>Skills</label>

                <textarea
                name="skills"
                rows="4"
                placeholder="Java, Spring Boot, React, MySQL"></textarea>

            </div>

            <div class="form-group">

                <label>Cover Letter</label>

                <textarea
                name="cover_letter"
                rows="5"
                placeholder="Write your cover letter..."
                required></textarea>

            </div>

            <div class="upload-box" id="uploadBox">

                <div class="upload-icon">
                    ↑
                </div>

                <h3>
                    Upload Resume
                </h3>

                <p id="uploadText">
                    PDF / DOC / DOCX Supported (Max 3MB)
                </p>

                <p id="uploadError" style="color: #ef4444; font-size: 13px; font-weight: 600; margin-top: 8px; display: none;">
                    ⚠️ Please upload your resume to submit the application.
                </p>

                <input
                type="file"
                name="resume_file"
                accept=".pdf,.doc,.docx">

            </div>

            <button
            type="submit"
            name="apply">

            Submit Application

            </button>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jobSelect = document.querySelector('select[name="job_title"]');
    const jobHiddenInput = document.getElementById('job_id_hidden');
    const expInput = document.querySelector('input[name="experience"]');
    const form = document.querySelector('form');
    
    // File upload elements
    const uploadBox = document.querySelector('.upload-box');
    const fileInput = document.querySelector('input[name="resume_file"]');

    // Click on card triggers input
    uploadBox.addEventListener('click', function() {
        fileInput.click();
    });
    
    // Stop event bubbling on input click itself
    fileInput.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // Conditional required fields (depend on valid experience)
    const conditionalFields = [
        document.querySelector('[name="current_ctc"]'),
        document.querySelector('[name="expected_ctc"]'),
        document.querySelector('[name="notice_period"]'),
        document.querySelector('[name="last_working_day"]'),
        document.querySelector('[name="last_working_company"]'),
        document.querySelector('[name="current_location"]')
    ];
    const requiredStars = document.querySelectorAll('.required-star');

    function parseExp(str) {
        if (!str) return 0;
        var m = str.match(/([0-9]+(\.[0-9]+)?)/);
        return m ? parseFloat(m[1]) : 0;
    }

    function toggleConditionalRequired() {
        var expStr = expInput.value.trim();
        var expVal = parseExp(expStr);
        var isValid = expStr !== '' && expVal > 0;

        conditionalFields.forEach(function(field) {
            if (field) {
                field.required = isValid;
            }
        });

        requiredStars.forEach(function(star) {
            if (isValid) {
                star.classList.add('visible');
            } else {
                star.classList.remove('visible');
            }
        });
    }

    // File change state updates
    fileInput.addEventListener('change', function() {
        const errEl = document.getElementById('uploadError');
        if (fileInput.files.length > 0) {
            var file = fileInput.files[0];
            var maxSize = 3 * 1024 * 1024; // 3MB
            if (file.size > maxSize) {
                alert('File size exceeds 3MB limit. Please upload a smaller file.');
                fileInput.value = '';
                uploadBox.querySelector('h3').textContent = 'Upload Resume';
                uploadBox.querySelector('#uploadText').textContent = 'PDF / DOC / DOCX Supported (Max 3MB)';
                uploadBox.style.borderColor = '';
                uploadBox.style.boxShadow = '';
                if (errEl) errEl.style.display = 'none';
                return;
            }
            uploadBox.querySelector('h3').textContent = 'File Selected';
            uploadBox.querySelector('#uploadText').textContent = '📄 ' + file.name;
            uploadBox.style.borderColor = 'var(--primary-blue)';
            uploadBox.style.boxShadow = 'var(--neon-glow-blue)';
            if (errEl) errEl.style.display = 'none';
        } else {
            uploadBox.querySelector('h3').textContent = 'Upload Resume';
            uploadBox.querySelector('#uploadText').textContent = 'PDF / DOC / DOCX Supported (Max 3MB)';
            uploadBox.style.borderColor = '';
            uploadBox.style.boxShadow = '';
            if (errEl) errEl.style.display = 'none';
        }
    });

    function syncAndValidate() {
        const selectedOption = jobSelect.options[jobSelect.selectedIndex];
        
        // Update hidden job_id
        if (selectedOption && selectedOption.dataset.id) {
            jobHiddenInput.value = selectedOption.dataset.id;
        } else {
            jobHiddenInput.value = '';
        }

        // Validate Experience
        if (selectedOption && selectedOption.value) {
            const reqExp = parseFloat(selectedOption.dataset.exp || 0);
            const userExpStr = expInput.value.trim();
            
            // Helper to parse experience string
            const matches = userExpStr.match(/([0-9]+(\.[0-9]+)?)/);
            const userExp = matches ? parseFloat(matches[1]) : 0;

            if (userExpStr && userExp < reqExp) {
                expInput.setCustomValidity("The selected position requires at least " + reqExp + " years of experience. Your entered experience is " + userExp + " year(s).");
            } else {
                expInput.setCustomValidity("");
            }
        } else {
            expInput.setCustomValidity("");
        }

        // Toggle conditional required fields
        toggleConditionalRequired();
    }

    // Event listeners
    jobSelect.addEventListener('change', syncAndValidate);
    expInput.addEventListener('input', syncAndValidate);

    // Real-time phone number constraint validation
    const pInput = document.getElementById('phoneInput');
    if (pInput) {
        pInput.addEventListener('input', function() {
            // Strip any non-digit characters in real-time
            this.value = this.value.replace(/\D/g, '');
            // Limit to max 10
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
            // Check for exactly 10 digits
            if (this.value.length > 0 && this.value.length !== 10) {
                this.setCustomValidity("Please enter exactly 10 digits for your phone number.");
            } else {
                this.setCustomValidity("");
            }
        });
    }

    // Validate missing resume file on submit
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                
                // Show custom validation warning message directly inside the upload box
                const errEl = document.getElementById('uploadError');
                if (errEl) {
                    errEl.style.display = 'block';
                }
                
                uploadBox.style.borderColor = '#ef4444';
                uploadBox.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.2)';
                uploadBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
        });
    }

    // Initial run to validate pre-filled values
    syncAndValidate();

});
</script>

</body>
</html>