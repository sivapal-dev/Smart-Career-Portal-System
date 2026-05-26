<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Register — BY8LABS AI HR</title>
<meta name="description" content="Create your HR admin account for BY8LABS AI — manage jobs, candidates, and the hiring pipeline." />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css?v=1.2" />
<style>
  /* Password Strength Meter */
  .strength-bar {
    height: 4px;
    border-radius: 4px;
    background: var(--panel-border);
    margin-top: 8px;
    overflow: hidden;
  }
  .strength-fill {
    height: 100%;
    border-radius: 4px;
    width: 0%;
    transition: width 0.4s ease, background 0.4s ease;
  }
  .strength-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-top: 4px;
    color: var(--text-muted);
    transition: color 0.3s ease;
  }
  .step-indicator {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 28px;
  }
  .step-dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--panel-bg-hover);
    border: 2px solid var(--panel-border);
    display: grid;
    place-items: center;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    flex-shrink: 0;
    transition: all 0.3s ease;
  }
  .step-dot.active {
    background: var(--accent-gradient);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
  }
  .step-dot.done {
    background: linear-gradient(135deg, #10b981, #059669);
    border-color: transparent;
    color: #fff;
  }
  .step-line {
    flex: 1;
    height: 2px;
    background: var(--panel-border);
    transition: background 0.4s ease;
  }
  .step-line.active {
    background: var(--accent-gradient);
  }
  .step-label {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-muted);
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }
  .reg-step { display: none; }
  .reg-step.active { display: block; animation: regFadeIn 0.35s ease; }
  @keyframes regFadeIn {
    from { opacity: 0; transform: translateX(12px); }
    to   { opacity: 1; transform: translateX(0); }
  }
  .notify-hint {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    background: rgba(59, 130, 246, 0.06);
    border: 1px solid rgba(59, 130, 246, 0.15);
    border-radius: 10px;
    padding: 10px 14px;
    margin-top: 6px;
    font-size: 11.5px;
    color: var(--text-secondary);
    line-height: 1.5;
  }
  .notify-hint span { flex-shrink: 0; font-size: 14px; }
</style>
</head>
<body class="auth-body">
  <div class="mesh"></div>
  <main class="auth-shell" style="max-width: 1060px;">

    <!-- Left Side Panel -->
    <section class="auth-side">
      <a class="brand" href="index.php" style="align-self: center; flex-direction: column; gap: 12px; text-align: center;">
        <img src="img/logo.png" class="brand-logo" alt="Logo" style="height: 48px;" />
        <span>BY8LABSAI<span class="brand-slash"> - </span>HR</span>
      </a>
      <div class="auth-pitch">
        <h1>Join the<br/>team that <em>hires</em>.</h1>
        <p>Set up your HR administrator account in seconds. Full access to the hiring pipeline from day one.</p>
        <ul class="auth-stats">
          <li><strong>24k+</strong><span>Candidates parsed</span></li>
          <li><strong>312</strong><span>Live roles</span></li>
          <li><strong>98%</strong><span>Reply rate</span></li>
        </ul>
      </div>
      <div class="auth-foot">© 2026 BY8LABS AI · v2.4</div>
    </section>

    <!-- Right Side: Registration Card -->
    <section class="auth-card" style="overflow-y: auto;">
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">◐</button>
      <p class="eyebrow">HR admin setup</p>
      <h2>Create your account.</h2>

      <!-- Step Progress Indicator -->
      <div style="margin: 20px 0 28px;">
        <div class="step-indicator">
          <div class="step-dot active" id="stepDot1">1</div>
          <div class="step-line" id="stepLine1"></div>
          <div class="step-dot" id="stepDot2">2</div>
          <div class="step-line" id="stepLine2"></div>
          <div class="step-dot" id="stepDot3">3</div>
        </div>
        <div style="display: flex; justify-content: space-between; margin-top: 6px;">
          <span class="step-label" style="color: var(--accent-blue);">Profile</span>
          <span class="step-label">Account</span>
          <span class="step-label">Password</span>
        </div>
      </div>

      <!-- Step 1: Profile Info -->
      <div id="regStep1" class="reg-step active">
        <p class="muted" style="font-size: 13px; margin-bottom: 20px;">Start with your name and notification email. This email is used for account recovery.</p>
        <form id="regForm1" class="form" novalidate>
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <label class="field" style="display: block;">
              <span>Display Name</span>
              <input type="text" id="regName" required autocomplete="name" placeholder="e.g. Nancy" style="width: 100%;" />
            </label>
            <label class="field" style="display: block;">
              <span>Notification Email <span style="color: var(--accent-blue); font-size: 10px; font-weight: 700; background: rgba(59,130,246,0.08); border-radius: 4px; padding: 2px 6px; margin-left: 4px;">For Forgot Password</span></span>
              <input type="email" id="regNotifyEmail" required autocomplete="email" placeholder="e.g. hr@yourcompany.com" style="width: 100%;" />
              <div class="notify-hint">
                <span>📧</span>
                <span>This email will receive password recovery codes. Make sure it's a real inbox you can access.</span>
              </div>
            </label>
          </div>
          <button type="submit" class="btn btn-primary btn-block" style="margin-top: 28px;">Continue →</button>
        </form>
      </div>

      <!-- Step 2: Login Credentials -->
      <div id="regStep2" class="reg-step">
        <p class="muted" style="font-size: 13px; margin-bottom: 20px;">Choose a unique login username for the dashboard. This is what you'll type in the Sign In field.</p>
        <form id="regForm2" class="form" novalidate>
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <label class="field" style="display: block;">
              <span>Work Email / Username</span>
              <input type="text" id="regUsername" required autocomplete="username" placeholder="e.g. by8labsai_Hr" style="width: 100%;" />
              <small style="color: var(--text-muted); font-size: 11px; margin-top: 5px; display: block;">💡 This is your login identifier — it can be a username or email format.</small>
            </label>
          </div>
          <div style="display: flex; gap: 10px; margin-top: 28px;">
            <button type="button" class="btn btn-ghost" id="btnBack1" style="flex: 1;">← Back</button>
            <button type="submit" class="btn btn-primary" style="flex: 2;">Continue →</button>
          </div>
        </form>
      </div>

      <!-- Step 3: Set Password -->
      <div id="regStep3" class="reg-step">
        <p class="muted" style="font-size: 13px; margin-bottom: 20px;">Choose a strong password to secure your HR admin account.</p>
        <form id="regForm3" class="form" novalidate>
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <label class="field" style="display: block;">
              <span>Password</span>
              <div style="position: relative; width: 100%;">
                <input type="password" id="regPassword" required autocomplete="new-password" placeholder="••••••••" style="width: 100%; padding-right: 44px;" />
                <button type="button" class="btn-toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 16px; cursor: pointer; color: var(--text-muted); outline: none; user-select: none;" tabindex="-1">👁️</button>
              </div>
              <!-- Strength Bar -->
              <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
              <div class="strength-label" id="strengthLabel">Enter a password</div>
            </label>
            <label class="field" style="display: block;">
              <span>Confirm Password</span>
              <div style="position: relative; width: 100%;">
                <input type="password" id="regConfirmPassword" required autocomplete="new-password" placeholder="••••••••" style="width: 100%; padding-right: 44px;" />
                <button type="button" class="btn-toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 16px; cursor: pointer; color: var(--text-muted); outline: none; user-select: none;" tabindex="-1">👁️</button>
              </div>
            </label>
          </div>
          <div style="display: flex; gap: 10px; margin-top: 28px;">
            <button type="button" class="btn btn-ghost" id="btnBack2" style="flex: 1;">← Back</button>
            <button type="submit" class="btn btn-primary" id="btnCreateAccount" style="flex: 2;">Create Account ✓</button>
          </div>
        </form>
      </div>

      <p style="text-align: center; font-size: 12.5px; color: var(--text-muted); margin-top: 24px;">
        Already have an account? <a href="index.php" class="link">Sign in</a>
      </p>
    </section>
  </main>

<script src="js/data.js?v=1.3"></script>
<script src="js/app.js?v=1.4"></script>
<script>
  // ── Theme on load ────────────────────────────────────────────────────────
  (function(){
    const saved = localStorage.getItem('hp_theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
  })();

  // ── Step State Machine ───────────────────────────────────────────────────
  let currentStep = 1;
  const totalSteps = 3;

  // Collected data across steps
  const regData = { name: '', notifyEmail: '', username: '', password: '' };

  function goToStep(step) {
    // Hide all steps
    document.querySelectorAll('.reg-step').forEach(el => el.classList.remove('active'));
    document.getElementById('regStep' + step).classList.add('active');
    currentStep = step;

    // Update dots
    for (let i = 1; i <= totalSteps; i++) {
      const dot = document.getElementById('stepDot' + i);
      dot.classList.remove('active', 'done');
      if (i < step) {
        dot.classList.add('done');
        dot.textContent = '✓';
      } else if (i === step) {
        dot.classList.add('active');
        dot.textContent = i;
      } else {
        dot.textContent = i;
      }
    }
    // Update lines
    for (let i = 1; i < totalSteps; i++) {
      const line = document.getElementById('stepLine' + i);
      line.classList.toggle('active', i < step);
    }
    // Update labels
    const labels = document.querySelectorAll('.step-label');
    labels.forEach((lbl, idx) => {
      lbl.style.color = (idx + 1) <= step ? 'var(--accent-blue)' : 'var(--text-muted)';
    });
  }

  // ── Step 1: Profile Info ─────────────────────────────────────────────────
  document.getElementById('regForm1').addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('regName').value.trim();
    const notifyEmail = document.getElementById('regNotifyEmail').value.trim();

    if (!name) { window.HP.toast('Please enter your display name.', 'error'); return; }
    if (!notifyEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(notifyEmail)) {
      window.HP.toast('Please enter a valid notification email.', 'error'); return;
    }

    regData.name = name;
    regData.notifyEmail = notifyEmail;
    goToStep(2);
  });

  // ── Step 2: Username ────────────────────────────────────────────────────
  document.getElementById('btnBack1').addEventListener('click', () => goToStep(1));

  document.getElementById('regForm2').addEventListener('submit', (e) => {
    e.preventDefault();
    const username = document.getElementById('regUsername').value.trim();

    if (!username || username.length < 4) {
      window.HP.toast('Username must be at least 4 characters.', 'error'); return;
    }

    regData.username = username;
    goToStep(3);
  });

  // ── Step 3: Password + Strength Meter ──────────────────────────────────
  document.getElementById('btnBack2').addEventListener('click', () => goToStep(2));

  const passwordInput = document.getElementById('regPassword');
  const strengthFill  = document.getElementById('strengthFill');
  const strengthLabel = document.getElementById('strengthLabel');

  passwordInput.addEventListener('input', () => {
    const val = passwordInput.value;
    let score = 0;
    if (val.length >= 6) score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
      { pct: '0%',   color: '#ef4444', label: 'Enter a password' },
      { pct: '20%',  color: '#ef4444', label: 'Very Weak' },
      { pct: '40%',  color: '#f59e0b', label: 'Weak' },
      { pct: '60%',  color: '#f59e0b', label: 'Fair' },
      { pct: '80%',  color: '#3b82f6', label: 'Strong' },
      { pct: '100%', color: '#10b981', label: '💪 Very Strong' },
    ];
    const lvl = levels[Math.min(score, 5)];
    strengthFill.style.width    = lvl.pct;
    strengthFill.style.background = lvl.color;
    strengthLabel.textContent   = lvl.label;
    strengthLabel.style.color   = lvl.color;
  });

  document.getElementById('regForm3').addEventListener('submit', async (e) => {
    e.preventDefault();
    const password = document.getElementById('regPassword').value;
    const confirm  = document.getElementById('regConfirmPassword').value;

    const letterReg = /[A-Za-z]/;
    const numReg = /[0-9]/;
    const specReg = /[^A-Za-z0-9]/;

    if (!password || password.length < 8) {
      window.HP.toast('❌ Password must be at least 8 characters long.', 'error'); return;
    }
    if (!letterReg.test(password) || !numReg.test(password) || !specReg.test(password)) {
      window.HP.toast('❌ Password must contain at least one letter, one number, and one special character.', 'error'); return;
    }
    if (password !== confirm) {
      window.HP.toast('Passwords do not match.', 'error');
      document.getElementById('regConfirmPassword').style.borderColor = 'var(--danger)';
      return;
    }

    regData.password = password;

    const btn = document.getElementById('btnCreateAccount');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Registering...';

    try {
      const response = await fetch('auth_api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'register',
          name: regData.name,
          username: regData.username,
          notifyEmail: regData.notifyEmail,
          password: regData.password
        })
      });
      const res = await response.json();
      btn.disabled = false;
      btn.textContent = originalText;

      if (res.success) {
        // Clear local storage auth to force fresh sign in
        localStorage.removeItem('hp_auth');
        
        // Optionally save details for helper/hint in index.php
        localStorage.setItem('hp_name', regData.name);
        localStorage.setItem('hp_email', regData.username);
        localStorage.setItem('hp_notify_email', regData.notifyEmail);
        localStorage.setItem('hp_password', regData.password);

        window.HP.toast('✅ Account created! Redirecting to sign in...', 'success');

        setTimeout(() => {
          location.href = 'index.php';
        }, 1600);
      } else {
        window.HP.toast('❌ ' + (res.message || 'Registration failed.'), 'error');
      }
    } catch (err) {
      btn.disabled = false;
      btn.textContent = originalText;
      window.HP.toast('❌ Connection failed. Please try again.', 'error');
    }
  });

  // Clear error borders on confirm input
  document.getElementById('regConfirmPassword').addEventListener('input', (e) => {
    e.target.style.borderColor = '';
  });
</script>
</body>
</html>
