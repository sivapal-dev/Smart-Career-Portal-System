<?php
// admin-UI/profile.php — Premium Tabbed Profile Settings Management Panel
include("load_db_data.php");
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Profile Settings — BY8LABS AI HR</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
  /* Custom Tab Navigation Styles */
  .tabs-nav {
    display: flex;
    gap: 8px;
    margin-bottom: 32px;
    border-bottom: 1px solid var(--panel-border);
    padding-bottom: 12px;
  }
  .tab-link {
    background: transparent;
    border: none;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    color: var(--text-muted);
    padding: 8px 20px;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    border-radius: 6px 6px 0 0;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .tab-link:hover {
    color: var(--text-primary);
    background: rgba(33, 70, 255, 0.03);
  }
  .tab-link.active {
    color: var(--text-primary);
    border-bottom: 2px solid var(--panel-border-focus);
    background: rgba(33, 70, 255, 0.05);
  }
  .tab-content {
    display: none;
    animation: tabFadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .tab-content.active {
    display: block;
  }
  @keyframes tabFadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: none; }
  }
</style>
</head>
<body>
<div id="appShell"></div>

<main class="page">
  <header class="page-head">
    <div>
      <p class="eyebrow">Settings</p>
      <h1>Profile Settings</h1>
      <p class="muted">Manage your administrator account details, display name, and credentials.</p>
    </div>
  </header>

  <section class="card" style="max-width: 600px; margin: 30px auto 0; padding: 40px; border-radius: 24px; box-shadow: var(--shadow-lg);">
    
    <!-- Real-time Avatar Preview Card -->
    <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 32px; text-align: center;">
      <span class="avatar lg js-avatar-preview" style="height: 80px; width: 80px; font-size: 28px; margin-bottom: 12px; border-radius: 50%; display: grid; place-items: center; background: var(--accent-gradient); color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 700; box-shadow: var(--shadow-glow);">NC</span>
      <h3 id="profileNameDisplay" style="margin: 0; font-size: 20px; font-weight: 700;">Nancy</h3>
      <p class="muted" style="font-size: 13px; font-weight: 500; margin-top: 4px;">HR Manager</p>
    </div>

    <!-- Tabs Navigation -->
    <div class="tabs-nav">
      <button type="button" class="tab-link active" data-target="tabDetails">Account Details</button>
      <button type="button" class="tab-link" data-target="tabSecurity">Security & Password</button>
    </div>

    <!-- Page 1: Account Details Form -->
    <div id="tabDetails" class="tab-content active">
      <form id="detailsForm" class="form" novalidate>
        <div style="display: flex; flex-direction: column; gap: 20px;">
          <label class="field" style="display: block;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Display Name</span>
            <input type="text" id="profName" required style="width: 100%;" placeholder="Nancy" />
          </label>

          <label class="field" style="display: block;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Work Email / Login Username</span>
            <input type="text" id="profEmail" required style="width: 100%;" placeholder="by8labsai_Hr" />
          </label>

          <label class="field" style="display: block;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Notification Email <span style="color: var(--accent-blue); font-size: 10px; font-weight: 700; background: rgba(59,130,246,0.08); border-radius: 4px; padding: 2px 6px; margin-left: 4px;">Used for Forgot Password</span></span>
            <input type="email" id="profNotifyEmail" required style="width: 100%;" placeholder="e.g. hr@yourcompany.com" />
            <small style="color: var(--text-muted); font-size: 11px; margin-top: 5px; display: block;">📧 Recovery codes will be sent to this email address when you use Forgot Password.</small>
          </label>
        </div>

        <div style="display: flex; gap: 16px; justify-content: flex-end; margin-top: 36px; border-top: 1px solid var(--panel-border); padding-top: 24px;">
          <button type="button" class="btn btn-ghost" onclick="location.href='dashboard.php'">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>

    <!-- Page 2: Security & Password Form -->
    <div id="tabSecurity" class="tab-content">
      <form id="securityForm" class="form" novalidate>
        <div style="display: flex; flex-direction: column; gap: 20px;">
          <label class="field" style="display: block;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Current Password</span>
            <div style="position: relative; width: 100%;">
              <input type="password" id="currentPassword" required style="width: 100%; padding-right: 44px;" placeholder="••••••••" />
              <button type="button" class="btn-toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 16px; cursor: pointer; color: var(--text-muted); outline: none; user-select: none;" tabindex="-1">👁️</button>
            </div>
          </label>

          <label class="field" style="display: block;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">New Password</span>
            <div style="position: relative; width: 100%;">
              <input type="password" id="newPassword" required style="width: 100%; padding-right: 44px;" placeholder="••••••••" />
              <button type="button" class="btn-toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 16px; cursor: pointer; color: var(--text-muted); outline: none; user-select: none;" tabindex="-1">👁️</button>
            </div>
          </label>

          <label class="field" style="display: block;">
            <span style="font-size: 12px; color: var(--text-secondary); font-weight: 600; display: block; margin-bottom: 8px;">Confirm New Password</span>
            <div style="position: relative; width: 100%;">
              <input type="password" id="confirmPassword" required style="width: 100%; padding-right: 44px;" placeholder="••••••••" />
              <button type="button" class="btn-toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 16px; cursor: pointer; color: var(--text-muted); outline: none; user-select: none;" tabindex="-1">👁️</button>
            </div>
          </label>
        </div>

        <div style="display: flex; gap: 16px; justify-content: flex-end; margin-top: 36px; border-top: 1px solid var(--panel-border); padding-top: 24px;">
          <button type="button" class="btn btn-ghost" onclick="location.href='dashboard.php'">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Password</button>
        </div>
      </form>
    </div>

  </section>
</main>

<script src="js/data.js?v=1.3"></script>
<script src="js/app.js?v=1.4"></script>
<script>
  requireAuth(); renderShell('profile');

  // Elements
  const profName = document.getElementById('profName');
  const profEmail = document.getElementById('profEmail');
  const avatarPreview = document.querySelector('.js-avatar-preview');
  const nameDisplay = document.getElementById('profileNameDisplay');

  // Load current values on load
  const currentName = localStorage.getItem('hp_name') || 'Nancy';
  const currentEmail = localStorage.getItem('hp_email') || 'by8labsai_Hr';
  const currentNotifyEmail = localStorage.getItem('hp_notify_email') || '';

  profName.value = currentName;
  profEmail.value = currentEmail;
  document.getElementById('profNotifyEmail').value = currentNotifyEmail;

  // Real-time avatar initials update
  function updateAvatarPreview(name) {
    const initials = name.trim().split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    avatarPreview.textContent = initials || '?';
    nameDisplay.textContent = name || 'User';
  }

  // Initial render
  updateAvatarPreview(currentName);

  profName.addEventListener('input', (e) => {
    updateAvatarPreview(e.target.value);
  });

  // ── Tab Navigation Logic ──
  const tabLinks = document.querySelectorAll('.tab-link');
  const tabContents = document.querySelectorAll('.tab-content');

  tabLinks.forEach(link => {
    link.addEventListener('click', () => {
      const target = link.dataset.target;
      
      tabLinks.forEach(btn => btn.classList.remove('active'));
      tabContents.forEach(content => content.classList.remove('active'));
      
      link.classList.add('active');
      document.getElementById(target).classList.add('active');
    });
  });

  // ── Form 1 Submission: Account Details ──
  document.getElementById('detailsForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    
    if (!form.checkValidity()) {
      form.reportValidity();
      HP.toast('❌ Please fill in all fields correctly.', 'error');
      return;
    }

    const nameVal = profName.value.trim();
    const emailVal = profEmail.value.trim();
    const notifyEmailVal = document.getElementById('profNotifyEmail').value.trim();
    const currentEmailVal = localStorage.getItem('hp_email') || 'by8labsai_Hr';

    try {
      const response = await fetch('auth_api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'update_profile',
          current_email: currentEmailVal,
          name: nameVal,
          email: emailVal,
          notify_email: notifyEmailVal
        })
      });
      const res = await response.json();
      if (res.success) {
        // Successful DB update! Now update localStorage to keep UI in sync
        localStorage.setItem('hp_name', nameVal);
        localStorage.setItem('hp_email', emailVal);
        localStorage.setItem('hp_notify_email', notifyEmailVal);

        HP.toast('✓ Account details updated successfully! Redirecting...', 'success');

        // Update real-time preview and sidebar shell layout
        updateAvatarPreview(nameVal);
        renderShell('profile');

        // Return to dashboard after a brief delay so they can read the toast message
        setTimeout(() => {
          location.href = 'dashboard.php';
        }, 1200);
      } else {
        HP.toast('❌ ' + (res.message || 'Failed to update account details.'), 'error');
      }
    } catch (err) {
      HP.toast('❌ Connection failed. Please try again.', 'error');
    }
  });

  // Reset password field error borders on input
  document.getElementById('currentPassword').addEventListener('input', (e) => { e.target.style.borderColor = ''; });
  document.getElementById('newPassword').addEventListener('input', (e) => { e.target.style.borderColor = ''; });
  document.getElementById('confirmPassword').addEventListener('input', (e) => { e.target.style.borderColor = ''; });

  // ── Form 2 Submission: Password Security Settings ──
  document.getElementById('securityForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    
    if (!form.checkValidity()) {
      form.reportValidity();
      HP.toast('❌ Please fill in all fields correctly.', 'error');
      return;
    }

    const enteredCurrent = document.getElementById('currentPassword').value;
    const enteredNew = document.getElementById('newPassword').value;
    const enteredConfirm = document.getElementById('confirmPassword').value;
    const currentEmailVal = localStorage.getItem('hp_email') || 'by8labsai_Hr';

    const letterReg = /[A-Za-z]/;
    const numReg = /[0-9]/;
    const specReg = /[^A-Za-z0-9]/;

    if (enteredNew.length < 8) {
      HP.toast('❌ New password must be at least 8 characters long.', 'error');
      document.getElementById('newPassword').style.borderColor = 'var(--danger)';
      document.getElementById('newPassword').focus();
      return;
    }
    if (!letterReg.test(enteredNew) || !numReg.test(enteredNew) || !specReg.test(enteredNew)) {
      HP.toast('❌ New password must contain at least one letter, one number, and one special character.', 'error');
      document.getElementById('newPassword').style.borderColor = 'var(--danger)';
      document.getElementById('newPassword').focus();
      return;
    }

    // 1. If new password and confirm password do not match, show validation alert
    if (enteredNew !== enteredConfirm) {
      HP.toast('❌ New passwords do not match.', 'error');
      document.getElementById('confirmPassword').style.borderColor = 'var(--danger)';
      document.getElementById('confirmPassword').focus();
      return;
    }

    try {
      const response = await fetch('auth_api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'change_password',
          email: currentEmailVal,
          current_password: enteredCurrent,
          new_password: enteredNew
        })
      });
      const res = await response.json();
      if (res.success) {
        // Successful DB update! Force logout and clear auth
        localStorage.setItem('hp_password', enteredNew);
        localStorage.removeItem('hp_auth'); // Log out user to verify new credentials

        HP.toast('✓ Password updated successfully! Redirecting...', 'success');

        setTimeout(() => {
          location.href = 'index.php';
        }, 1500);
      } else {
        HP.toast('❌ ' + (res.message || 'Incorrect current password.'), 'error');
        if (res.message && res.message.includes('current password')) {
          document.getElementById('currentPassword').style.borderColor = 'var(--danger)';
          document.getElementById('currentPassword').focus();
        }
      }
    } catch (err) {
      HP.toast('❌ Connection failed. Please try again.', 'error');
    }
  });
</script>
</body>
</html>
