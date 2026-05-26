// admin-UI/js/data.js — Database-driven state synchronization
(function () {
  // In-memory data store sourced from DOM-injected MySQL data
  const localJobs = window.db_jobs || [];
  const localCandidates = window.db_candidates || [];

  window.HP = window.HP || {};

  // Attach jobs getter
  window.HP.getJobs = function() {
    return localJobs;
  };

  // Attach job save (inserts or updates in-memory and triggers background fetch to MySQL)
  window.HP.saveJob = function(job) {
    const idx = localJobs.findIndex(j => j.id === job.id);
    if (idx >= 0) {
      localJobs[idx] = { ...localJobs[idx], ...job };
    } else {
      localJobs.unshift(job);
    }

    // Background Database synchronization
    fetch('api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        action: 'saveJob',
        job: job
      })
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        console.error('Failed to sync job to database:', data.error);
        if (window.HP.toast) {
          window.HP.toast('❌ Database Sync Error: ' + data.error, 'error');
        }
      }
    })
    .catch(err => {
      console.error('Network error during saveJob sync:', err);
    });
  };

  // Attach job deletion
  window.HP.deleteJob = function(id) {
    const idx = localJobs.findIndex(j => j.id === id);
    if (idx >= 0) {
      localJobs.splice(idx, 1);
    }

    // Background Database synchronization
    fetch('api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        action: 'deleteJob',
        id: id
      })
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        console.error('Failed to sync delete to database:', data.error);
        if (window.HP.toast) {
          window.HP.toast('❌ Database Sync Error: ' + data.error, 'error');
        }
      }
    })
    .catch(err => {
      console.error('Network error during deleteJob sync:', err);
    });
  };

  // Attach candidates getter
  window.HP.getCandidates = function() {
    return localCandidates;
  };

  // Attach candidate updater (for moving candidates through stages)
  window.HP.updateCandidate = function(id, patch, sendEmail = false) {
    const idx = localCandidates.findIndex(c => String(c.id) === String(id));
    if (idx >= 0) {
      localCandidates[idx] = { ...localCandidates[idx], ...patch };
    }

    // Background Database synchronization
    return fetch('api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        action: 'updateCandidate',
        id: id,
        patch: patch,
        send_email: sendEmail,
        sender_name: localStorage.getItem('hp_name') || 'Nancy',
        sender_email: localStorage.getItem('hp_notify_email') || localStorage.getItem('hp_email') || 'kangaisiva15@gmail.com'
      })
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        console.error('Failed to sync candidate status update to database:', data.error);
        if (window.HP.toast) {
          window.HP.toast('❌ Database Sync Error: ' + data.error, 'error');
        }
      }
      return data;
    })
    .catch(err => {
      console.error('Network error during updateCandidate sync:', err);
      throw err;
    });
  };

  // Attach bulk email helper
  window.HP.sendBulkEmail = function(candidateIds, subject, message) {
    return fetch('api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        action: 'sendBulkEmail',
        candidate_ids: candidateIds,
        subject: subject,
        message: message,
        sender_name: localStorage.getItem('hp_name') || 'Nancy',
        sender_email: localStorage.getItem('hp_notify_email') || localStorage.getItem('hp_email') || 'kangaisiva15@gmail.com'
      })
    })
    .then(res => res.json())
    .catch(err => {
      console.error('Network error during sendBulkEmail:', err);
      throw err;
    });
  };

  // Reset helper
  window.HP.reset = function() {
    // Database acts as source of truth; reset not directly supported via client-side local storage anymore
    console.log('Reset triggered. Database serves as persistent truth.');
  };
})();
