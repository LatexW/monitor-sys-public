(function () {
  function init() {
    try {
      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      if (!csrfMeta) {
        console.warn('[Inactivity] CSRF meta not found; skipping');
        return;
      }
      const csrfToken = csrfMeta.getAttribute('content');
      const timeout = window.inactivityTimeout || 5000; // ms

      let idleTimer = null;
      let warningTimer = null;
      let warningCount = 0;

      function getSessionId() {
        return null;
      }

      function resetIdleTimer() {
        clearTimeout(idleTimer);
        clearTimeout(warningTimer);
        hideWarning();

        if (warningCount > 0) {
          sendHeartbeat(false);
          warningCount = 0;
        }

        idleTimer = setTimeout(onIdle, timeout);
      }

      async function onIdle() {
        console.debug('[Inactivity] Idle detected, checking...');
        const res = await checkInactivity();
        if (res) {
          console.debug('[Inactivity] Check response:', res);
        }
        if (res && res.level) {
          warningCount++;
          console.debug('[Inactivity] Showing level:', res.level);
          showWarning(res.level, res.message);

          if (res.logout) {
            setTimeout(function () {
              window.location.href = '/login?reason=inactivity';
            }, 1500);
            return;
          }

          warningTimer = setTimeout(onIdle, timeout);
        } else if (res && res.status) {
          console.debug('[Inactivity] Status:', res.status);
          // schedule next check to keep monitoring
          warningTimer = setTimeout(onIdle, timeout);
        }

        sendHeartbeat(true);
      }

      async function checkInactivity() {
        try {
          const r = await fetch('/api/inactivity/check', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ session_id: getSessionId() }),
            credentials: 'same-origin',
          });
          if (!r.ok) {
            console.error('[Inactivity] Check failed with status', r.status);
            return null;
          }
          return await r.json();
        } catch (e) {
          console.error('[Inactivity] Check error', e);
          return null;
        }
      }

      async function sendHeartbeat(isIdle) {
        try {
          const r = await fetch('/api/inactivity/heartbeat', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ is_idle: !!isIdle, session_id: getSessionId() }),
            credentials: 'same-origin',
          });
          if (!r.ok) {
            console.warn('[Inactivity] Heartbeat status', r.status);
          }
        } catch (e) {
          console.warn('[Inactivity] Heartbeat error', e);
        }
      }

      function showWarning(level, message) {
        hideWarning();
        const overlay = document.createElement('div');
        overlay.className = 'inactivity-overlay';
        overlay.id = 'inactivity-overlay';
        const modal = document.createElement('div');
        modal.id = 'inactivity-warning';
        modal.className = 'inactivity-warning level-' + level;
        const title = level === 1 ? '⚠️ Alert' : (level === 2 ? '⚠️ Warning' : '🚫 Logged Out');
        const showCountdown = level < 3;
        const html = [
          '<div class="warning-card">',
          '<h3 class="warning-title">' + title + '</h3>',
          '<p class="warning-desc">' + (message || '') + (showCountdown ? ' <span class="countdown" id="idle-countdown"></span>' : '') + '</p>',
          showCountdown ? '<p class="warning-hint">Move your mouse to verify you\'re here</p>' : '',
          '</div>'
        ].join('');
        modal.innerHTML = html;
        document.body.appendChild(overlay);
        document.body.appendChild(modal);
        if (showCountdown) {
          startCountdown(Math.floor(timeout / 1000));
        }
      }

      function hideWarning() {
        const el = document.getElementById('inactivity-warning');
        if (el) el.remove();
        const ov = document.getElementById('inactivity-overlay');
        if (ov) ov.remove();
      }

      function startCountdown(seconds) {
        const span = document.getElementById('idle-countdown');
        if (!span) return;
        let s = seconds;
        span.textContent = '(' + s + 's)';
        const interval = setInterval(function () {
          s -= 1;
          if (s <= 0) { clearInterval(interval); return; }
          span.textContent = '(' + s + 's)';
        }, 1000);
      }

      ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(function (evt) {
        document.addEventListener(evt, resetIdleTimer, true);
      });

      console.debug('[Inactivity] Initialized with timeout(ms):', timeout);
      resetIdleTimer();
    } catch (e) {
      console.error('[Inactivity] Initialization error', e);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
