// Shared app shell + theme + toasts
(function(){
  const saved = localStorage.getItem('hp_theme') || 'light';
  document.documentElement.setAttribute('data-theme', saved);
})();

window.toggleTheme = function toggleTheme(){
  const cur = document.documentElement.getAttribute('data-theme');
  const next = cur === 'dark' ? 'light' : 'dark';
  document.documentElement.setAttribute('data-theme', next);
  localStorage.setItem('hp_theme', next);
}

document.addEventListener('click', e=>{
  if (e.target.closest('#themeToggle, .js-theme')) window.toggleTheme();
  
  // Password Visibility Toggle
  if (e.target.classList.contains('btn-toggle-password')) {
    const wrapper = e.target.parentElement;
    const input = wrapper ? wrapper.querySelector('input') : null;
    if (input) {
      if (input.type === 'password') {
        input.type = 'text';
        e.target.textContent = '🙈';
      } else {
        input.type = 'password';
        e.target.textContent = '👁️';
      }
    }
  }
});

window.requireAuth = function requireAuth(){
  if (!localStorage.getItem('hp_auth')) location.href = 'index.php';
}

window.logout = function logout(){
  const doLogout = () => {
    localStorage.removeItem('hp_auth');
    location.href = 'index.php';
  };
  
  const showConfirm = () => {
    Swal.fire({
      title: 'Sign Out',
      text: 'Are you sure you want to sign out of BY8LABS AI HR?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, Sign Out',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#4b5563'
    }).then((result) => {
      if (result.isConfirmed) {
        doLogout();
      }
    });
  };

  if (window.Swal) {
    showConfirm();
  } else {
    // Dynamically load SweetAlert2 library
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
    script.onload = showConfirm;
    script.onerror = () => {
      if (confirm('Are you sure you want to sign out?')) {
        doLogout();
      }
    };
    document.head.appendChild(script);
  }
}

// Injected Toast Notification System
window.HP = window.HP || {};
window.HP.toast = function(message, type = 'success') {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  
  const toast = document.createElement('div');
  toast.className = `toast-item ${type}`;
  
  let icon = '✅';
  if (type === 'success') icon = '✅';
  else if (type === 'error') icon = '❌';
  else if (type === 'warning') icon = '⚠️';
  else icon = 'ℹ️';
  
  toast.innerHTML = `<span>${icon}</span> <span>${message}</span>`;
  container.appendChild(toast);
  
  // Slide out and remove toast
  setTimeout(() => {
    toast.classList.add('fade-out');
    setTimeout(() => {
      toast.remove();
    }, 300);
  }, 2800);
};

// Initialize Toast Container on Load
document.addEventListener('DOMContentLoaded', () => {
  if (!document.querySelector('.toast-container')) {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
});

window.renderShell = function renderShell(active){
  const root = document.getElementById('appShell');
  if (!root) return;
  const nav = [
    ['dashboard','Dashboard','◆'],
    ['jobs','Jobs','▤'],
    ['candidates','Candidates','◉'],
  ];
  
  const profileName = localStorage.getItem('hp_name') || 'Nancy';
  const profileInitials = profileName.split(' ').map(n=>n[0]).join('').toUpperCase().slice(0,2);
  
  root.innerHTML = `
    <!-- Mobile Sticky Header -->
    <header class="mobile-header">
      <a class="brand" href="dashboard.php">
        <img src="img/logo.png" class="brand-logo" alt="Logo" />
        <span>BY8LABSAI<span class="brand-slash"> - </span>HR</span>
      </a>
      <button class="theme-toggle sm js-theme" type="button" aria-label="Toggle Theme">◐</button>
    </header>

    <!-- Desktop Sidebar -->
    <aside class="sidebar">
      <a class="brand" href="dashboard.php">
        <img src="img/logo.png" class="brand-logo" alt="Logo" />
        <span>BY8LABSAI<span class="brand-slash"> - </span>HR</span>
      </a>
      <nav class="nav">
        ${nav.map(([k,l,i])=>`
          <a href="${k}.php" class="nav-item ${k===active?'on':''}">
            <span class="nav-ico">${i}</span><span>${l}</span>
          </a>`).join('')}
      </nav>
      <div class="side-foot">
        <button class="nav-item js-theme" type="button">
          <span class="nav-ico">◐</span><span>Theme</span>
        </button>
        <button class="nav-item" type="button" onclick="logout()">
          <span class="nav-ico">⎋</span><span>Sign out</span>
        </button>
        <a href="profile.php" class="me" style="text-decoration: none; cursor: pointer; display: flex; transition: all 0.25s;" title="Profile Settings">
          <span class="avatar sm">${profileInitials}</span>
          <div><strong style="color: var(--text-primary); transition: color 0.25s;">${profileName}</strong><small style="color: var(--text-muted);">HR Manager</small></div>
        </a>
      </div>
    </aside>

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="mobile-nav">
      ${nav.map(([k,l,i])=>`
        <a href="${k}.php" class="mobile-nav-item ${k===active?'on':''}">
          <span class="mobile-nav-ico">${i}</span>
          <span class="mobile-nav-lbl">${l}</span>
        </a>`).join('')}
      <a href="profile.php" class="mobile-nav-item ${active==='profile'?'on':''}">
        <span class="mobile-nav-ico">👤</span>
        <span class="mobile-nav-lbl">Profile</span>
      </a>
      <button class="mobile-nav-item" onclick="logout()" type="button" aria-label="Sign Out">
        <span class="mobile-nav-ico">⎋</span>
        <span class="mobile-nav-lbl">Exit</span>
      </button>
    </nav>
  `;
}
