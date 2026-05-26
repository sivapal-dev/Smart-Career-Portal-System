<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Your job application was submitted successfully. We'll be in touch soon." />
  <title>Application Submitted | Success</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <!-- Theme Toggle -->
  <button class="theme-toggle" id="themeToggle" data-tooltip="Toggle Theme" aria-label="Toggle dark/light mode">
    <span class="t-icon t-sun">☀️</span>
    <span class="t-icon t-moon">🌙</span>
  </button>

  <div class="page-wrapper">

    <!-- Header Badge -->
    <div class="header-badge">
      <div class="badge-icon">💼</div>
      <div class="badge-text">
        <h1>Application Portal</h1>
        <p>Secure &amp; Fast Job Application</p>
      </div>
    </div>

    <!-- Card -->
    <div class="card">
      <div class="success-wrapper">

        <!-- Animated Success Icon -->
        <div class="success-icon-circle">✅</div>

        <h2 class="success-title">Application Submitted!</h2>
        <p class="success-subtitle">
          Thank you for applying. Our HR team will review your profile and
          get back to you within <strong>3–5 business days</strong>.
        </p>

        <!-- Details Summary Card -->
        <div class="success-details">
          <div class="detail-row">
            <span class="detail-key">📋 Status</span>
            <span class="detail-val" style="color: var(--success);">Under Review</span>
          </div>
          <div class="detail-row">
            <span class="detail-key">📬 Next Step</span>
            <span class="detail-val">Shortlisting &amp; Interview</span>
          </div>
          <div class="detail-row">
            <span class="detail-key">⏱️ Response Time</span>
            <span class="detail-val">3–5 Business Days</span>
          </div>
          <div class="detail-row">
            <span class="detail-key">📧 Confirmation</span>
            <span class="detail-val">Sent to your email</span>
          </div>
        </div>

        <!-- Action Buttons -->
        <div style="display:flex; gap:14px; flex-wrap:wrap; justify-content:center;">
          <a href="web/home.php" class="btn-back">
            🔄 &nbsp;Apply for Another Role
          </a>
          <a href="web/home.php" class="btn-back" style="background: linear-gradient(135deg,#22c55e,#16a34a); box-shadow: 0 8px 24px rgba(34,197,94,0.35);">
            🏠 &nbsp;Back to Home
          </a>
        </div>

        <p class="form-footer" style="margin-top: 28px;">
          Have questions? <a href="mailto:hr@by8labs.com">hr@by8labs.com</a>
        </p>

      </div>
    </div><!-- /.card -->

  </div><!-- /.page-wrapper -->

  <script>
    /* ── Theme Toggle ─────────────────────────────── */
    const html   = document.documentElement;
    const toggle = document.getElementById('themeToggle');
    const saved  = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-theme', saved);

    toggle.addEventListener('click', () => {
      const current = html.getAttribute('data-theme');
      const next    = current === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', next);
      localStorage.setItem('theme', next);

      // Ripple
      const r = document.createElement('span');
      r.className = 'ripple-el';
      toggle.appendChild(r);
      r.addEventListener('animationend', () => r.remove());
    });

    /* ── Confetti burst on load ─────────────────── */
    (function confettiBurst() {
      const colors = ['#3b82f6', '#1d4ed8', '#10b981', '#60a5fa', '#94a3b8', '#ffffff'];
      for (let i = 0; i < 60; i++) {
        const el = document.createElement('div');
        const size = Math.random() * 10 + 6;
        el.style.cssText = `
          position: fixed;
          width: ${size}px;
          height: ${size}px;
          background: ${colors[Math.floor(Math.random() * colors.length)]};
          border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
          left: ${Math.random() * 100}vw;
          top: -20px;
          opacity: ${Math.random() * 0.8 + 0.2};
          pointer-events: none;
          z-index: 9998;
          animation: confettiFall ${Math.random() * 2 + 1.5}s ease-in ${Math.random() * 1}s forwards;
        `;
        document.body.appendChild(el);
        el.addEventListener('animationend', () => el.remove());
      }
    })();
  </script>

  <style>
    @keyframes confettiFall {
      0%   { transform: translateY(0) rotate(0deg);   opacity: 1; }
      100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
    }
  </style>

</body>
</html>