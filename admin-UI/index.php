

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sign in — BY8LABS AI HR</title>
<meta name="description" content="HR admin panel login for BY8LABS AI — manage jobs, candidates, and hiring pipeline." />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css?v=1.2" />
</head>
<body class="auth-body">
  <div class="mesh"></div>
  <main class="auth-shell">
    <section class="auth-side">
      <a class="brand" href="index.php" style="align-self: center; flex-direction: column; gap: 12px; text-align: center;">
        <img src="img/logo.png" class="brand-logo" alt="Logo" style="height: 48px;" />
        <span>BY8LABSAI<span class="brand-slash"> - </span>HR</span>
      </a>
      <div class="auth-pitch">
        <h1>Hiring,<br/>but make it <em>operatic</em>.</h1>
        <p>One control room for jobs, candidates, interviews and offers — built for people who actually do the hiring.</p>
        <ul class="auth-stats">
          <li><strong>24k+</strong><span>Candidates parsed</span></li>
          <li><strong>312</strong><span>Live roles</span></li>
          <li><strong>98%</strong><span>Reply rate</span></li>
        </ul>
      </div>
      <div class="auth-foot">© 2026 BY8LABS AI · v2.4</div>
    </section>

    <section class="auth-card">
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">◐</button>
      <p class="eyebrow">HR sign in</p>
      <h2>Welcome back.</h2>

      <form id="loginForm" class="form">
        <label class="field">
          <span>Work email</span>
          <input type="text" id="email" value="by8labsai_Hr" autocomplete="username" required />
        </label>
        <label class="field">
          <span>Password</span>
          <input type="password" id="password" value="by8labs@123" autocomplete="current-password" required />
        </label>
        <div class="row-between">
          <label class="check"><input type="checkbox" checked /> <span>Remember this device</span></label>
          <a href="javascript:void(0)" class="link" id="btnForgot">Forgot?</a>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Enter dashboard →</button>
        <p class="err" id="loginErr" hidden>Invalid credentials. Try by8labsai_Hr / by8labs@123.</p>
      </form>
      <p style="text-align: center; font-size: 12.5px; color: var(--text-muted); margin-top: 20px;">
        New here? <a href="register.php" class="link">Create an admin account</a>
      </p>
    </section>
  </main>

  <!-- Premium Glassmorphic Recovery Modal -->
  <div class="modal" id="recoveryModal">
    <div class="modal-card" style="width: min(440px, 100%); position: relative;">
      <div class="modal-head" style="margin-bottom: 24px;">
        <h3 id="recoveryModalTitle" style="font-size: 20px; font-family: 'Poppins', sans-serif; font-weight: 700;">Password Recovery</h3>
        <button class="modal-close-btn" id="closeRecoveryModal" type="button" aria-label="Close modal">&times;</button>
      </div>

      <!-- State 1: Request Code -->
      <div id="recoveryState1" class="recovery-state">
        <p class="muted" style="margin-bottom: 20px; font-size: 13.5px; line-height: 1.5;">Enter the <strong>notification email</strong> you registered in <strong>Profile Settings</strong>. A 6-digit recovery code will be sent to that address.</p>
        <form id="recoveryForm1" class="form">
          <label class="field" style="display: block; margin-bottom: 20px;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Notification Email</span>
            <input type="email" id="recoveryEmail" required style="width: 100%;" placeholder="Enter your notification email" />
          </label>
          <button type="submit" class="btn btn-primary btn-block" id="btnRequestCode">Send Verification Code</button>
        </form>
      </div>

      <!-- State 2: Verify Code -->
      <div id="recoveryState2" class="recovery-state" style="display: none;">
        <p class="muted" style="margin-bottom: 20px; font-size: 13.5px; line-height: 1.5;">A 6-digit verification code has been dispatched. Please check your inbox and enter it below.</p>
        <form id="recoveryForm2" class="form">
          <label class="field" style="display: block; margin-bottom: 20px;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">6-Digit Verification Code</span>
            <input type="text" id="recoveryCode" required maxlength="6" pattern="\d{6}" style="width: 100%; text-align: center; font-size: 22px; font-weight: 700; letter-spacing: 0.25em;" placeholder="000000" />
          </label>
          <button type="submit" class="btn btn-primary btn-block" id="btnVerifyCode">Verify Code</button>
        </form>
      </div>

      <!-- State 3: Reset Password -->
      <div id="recoveryState3" class="recovery-state" style="display: none;">
        <p class="muted" style="margin-bottom: 20px; font-size: 13.5px; line-height: 1.5;">Email verification successful. Please choose a strong new password for your account.</p>
        <form id="recoveryForm3" class="form">
          <label class="field" style="display: block; margin-bottom: 16px;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">New Password</span>
            <input type="password" id="recoveryNewPass" required style="width: 100%;" placeholder="••••••••" />
          </label>
          <label class="field" style="display: block; margin-bottom: 20px;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Confirm New Password</span>
            <input type="password" id="recoveryConfPass" required style="width: 100%;" placeholder="••••••••" />
          </label>
          <button type="submit" class="btn btn-primary btn-block" id="btnResetPassword">Update Password</button>
        </form>
      </div>
    </div>
  </div>

<script src="js/data.js"></script>
<script src="js/app.js?v=1.2"></script>
<script>
  // Dynamically populate fields with stored or default credentials on load
  const storedEmail = localStorage.getItem('hp_email') || 'by8labsai_Hr';
  const storedPassword = localStorage.getItem('hp_password') || 'by8labs@123';
  
  document.getElementById('email').value = storedEmail;
  document.getElementById('password').value = storedPassword;
  document.getElementById('loginErr').innerHTML = `Invalid credentials. Try <strong>${storedEmail}</strong> / <strong>${storedPassword}</strong>.`;

  document.getElementById('loginForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const u = document.getElementById('email').value.trim();
    const p = document.getElementById('password').value;
    
    const activeEmail = localStorage.getItem('hp_email') || 'by8labsai_Hr';
    const activePassword = localStorage.getItem('hp_password') || 'by8labs@123';
    
    if (u === activeEmail && p === activePassword) {
      localStorage.setItem('hp_auth', '1');
      location.href = 'dashboard.php';
    } else {
      document.getElementById('loginErr').hidden = false;
    }
  });

  // --- Password Recovery Modal Flow ---
  const modal = document.getElementById('recoveryModal');
  const btnForgot = document.getElementById('btnForgot');
  const closeBtn = document.getElementById('closeRecoveryModal');
  
  let verifiedEmail = '';

  // Helpers to switch recovery states
  function switchState(stateNum) {
    document.querySelectorAll('.recovery-state').forEach(el => el.style.display = 'none');
    document.getElementById('recoveryState' + stateNum).style.display = 'block';
  }

  // Open Modal
  btnForgot.addEventListener('click', () => {
    // Set initial state
    switchState(1);
    document.getElementById('recoveryEmail').value = '';
    document.getElementById('recoveryCode').value = '';
    document.getElementById('recoveryNewPass').value = '';
    document.getElementById('recoveryConfPass').value = '';
    
    modal.classList.add('active');
  });

  // Close Modal
  function closeModal() {
    modal.classList.remove('active');
  }
  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  // Base API Call utility
  async function recoveryApiCall(payload) {
    try {
      const response = await fetch('forgot_password.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      return await response.json();
    } catch (e) {
      return { success: false, message: 'Network connection failed. Please try again.' };
    }
  }

  // State 1 Form Submit (Send verification code — only to registered email)
  document.getElementById('recoveryForm1').addEventListener('submit', async (e) => {
    e.preventDefault();
    const emailInput = document.getElementById('recoveryEmail').value.trim();
    if (!emailInput) return;

    // ── Registered Notification Email Guard ─────────────────────────────────
    // Only the saved notification email (set in Profile Settings) is accepted.
    const registeredNotifyEmail = localStorage.getItem('hp_notify_email') || '';
    if (!registeredNotifyEmail) {
      window.HP.toast('⚠️ No notification email set. Please add one in Profile Settings first.', 'error');
      return;
    }
    if (emailInput !== registeredNotifyEmail) {
      window.HP.toast('⚠️ This email does not match your registered notification email.', 'error');
      return;
    }
    // ─────────────────────────────────────────────────────────────────────────

    const btn = document.getElementById('btnRequestCode');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Sending...';

    const res = await recoveryApiCall({ action: 'send_code', email: emailInput });
    
    btn.disabled = false;
    btn.textContent = originalText;

    if (res.success) {
      verifiedEmail = emailInput;
      window.HP.toast(res.message, 'success');
      switchState(2);
    } else {
      window.HP.toast(res.message, 'error');
    }
  });

  // State 2 Form Submit (Verify 6-digit code)
  document.getElementById('recoveryForm2').addEventListener('submit', async (e) => {
    e.preventDefault();
    const codeInput = document.getElementById('recoveryCode').value.trim();
    if (!codeInput) return;

    const btn = document.getElementById('btnVerifyCode');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Verifying...';

    const res = await recoveryApiCall({ action: 'verify_code', code: codeInput });

    btn.disabled = false;
    btn.textContent = originalText;

    if (res.success) {
      window.HP.toast(res.message, 'success');
      switchState(3);
    } else {
      window.HP.toast(res.message, 'error');
    }
  });

  // State 3 Form Submit (Reset Password & Update Local Storage)
  document.getElementById('recoveryForm3').addEventListener('submit', async (e) => {
    e.preventDefault();
    const newPass = document.getElementById('recoveryNewPass').value;
    const confPass = document.getElementById('recoveryConfPass').value;

    if (!newPass || !confPass) {
      window.HP.toast('Please fill out all fields.', 'warning');
      return;
    }

    if (newPass !== confPass) {
      window.HP.toast('New passwords do not match.', 'error');
      return;
    }

    const btn = document.getElementById('btnResetPassword');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Updating...';

    // Call API to complete change (sends success notification email & clears session)
    const res = await recoveryApiCall({ action: 'confirm_change' });

    btn.disabled = false;
    btn.textContent = originalText;

    if (res.success) {
      // Success! Write new credentials to local storage securely
      localStorage.setItem('hp_email', verifiedEmail);
      localStorage.setItem('hp_password', newPass);
      
      // Update display fields on login form
      document.getElementById('email').value = verifiedEmail;
      document.getElementById('password').value = newPass;
      document.getElementById('loginErr').innerHTML = `Invalid credentials. Try <strong>${verifiedEmail}</strong> / <strong>${newPass}</strong>.`;

      window.HP.toast('Password reset successfully! Notification sent.', 'success');
      closeModal();
    } else {
      window.HP.toast(res.message, 'error');
    }
  });
</script>
</body>
</html>
