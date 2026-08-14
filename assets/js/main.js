/* ============================================================
   FILE: assets/js/main.js
   BloodLink KUET — Client-side JavaScript v2.0
   ============================================================ */

'use strict';

/* ── Dark Mode ──────────────────────────────────────────────── */
(function initDarkMode() {
  const btn   = document.getElementById('dark-toggle');
  const saved = localStorage.getItem('bl-theme') || 'light';
  applyTheme(saved);

  if (btn) {
    btn.addEventListener('click', () => {
      const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      localStorage.setItem('bl-theme', next);
    });
  }

  function applyTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    if (btn) {
      btn.innerHTML = t === 'dark'
        ? '<i class="ti ti-sun"></i>'
        : '<i class="ti ti-moon"></i>';
      btn.title = t === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
    }
    // Bootstrap dark mode for tables/modals
    document.body.classList.toggle('bg-dark', false);
  }
})();

/* ── Scroll Reveal ───────────────────────────────────────────── */
(function initReveal() {
  const opts = { threshold: 0.08, rootMargin: '0px 0px -40px 0px' };
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, opts);
  document.querySelectorAll('.reveal, .reveal-left, .reveal-scale').forEach(el => observer.observe(el));
})();

/* ── Navbar Scroll Effect ────────────────────────────────────── */
(function initNavbarScroll() {
  const nav = document.getElementById('main-navbar');
  if (!nav) return;
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 50);
  }, { passive: true });
})();

/* ── Back to Top ─────────────────────────────────────────────── */
(function initBackToTop() {
  const btn = document.getElementById('back-to-top');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 300);
  }, { passive: true });
  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

/* ── Animated Counter ────────────────────────────────────────── */
(function initCounters() {
  const counters = document.querySelectorAll('.counter');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el     = entry.target;
      const target = parseInt(el.getAttribute('data-target'), 10);
      const duration = 1400;
      const startTime = performance.now();

      function tick(now) {
        const elapsed  = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const ease     = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(ease * target).toLocaleString();
        if (progress < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
      observer.unobserve(el);
    });
  }, { threshold: 0.5 });

  counters.forEach(c => observer.observe(c));
})();

/* ── AJAX Live Donor Search ──────────────────────────────────── */
(function initLiveSearch() {
  const input   = document.getElementById('live-search-input');
  const results = document.getElementById('live-search-results');
  const spinner = document.querySelector('.search-spinner');
  if (!input || !results) return;

  let debounceTimer;

  input.addEventListener('input', function () {
    clearTimeout(debounceTimer);
    const q = this.value.trim();

    if (!q) {
      results.innerHTML = '';
      results.style.display = 'none';
      return;
    }

    debounceTimer = setTimeout(() => {
      if (spinner) spinner.style.display = 'block';

      const bloodGroup = document.getElementById('live-bg-select')?.value || '';
      const area       = document.getElementById('live-area-select')?.value || '';
      const url = `ajax_search.php?q=${encodeURIComponent(q)}&blood_group=${encodeURIComponent(bloodGroup)}&area=${encodeURIComponent(area)}`;

      fetch(url)
        .then(r => r.json())
        .then(data => {
          if (spinner) spinner.style.display = 'none';
          renderSearchResults(data);
        })
        .catch(() => { if (spinner) spinner.style.display = 'none'; });
    }, 300);
  });

  // Close on outside click
  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !results.contains(e.target)) {
      results.style.display = 'none';
    }
  });

  function renderSearchResults(donors) {
    if (!donors.length) {
      results.innerHTML = '<div class="p-3 text-muted text-center small">No donors found.</div>';
      results.style.display = 'block';
      return;
    }
    results.innerHTML = donors.slice(0, 8).map(d => `
      <div class="d-flex align-items-center gap-3 p-2 search-result-item" 
           data-donor='${JSON.stringify(d)}' style="cursor:pointer; border-bottom: 1px solid var(--border);">
        <div class="donor-avatar" style="width:36px;height:36px;font-size:.78rem;">${d.initials}</div>
        <div class="flex-grow-1">
          <div class="fw-semibold small">${escHtml(d.name)}</div>
          <div class="text-muted" style="font-size:.75rem;">📍 ${escHtml(d.area)}</div>
        </div>
        <span class="blood-badge" style="font-size:.78rem;">${escHtml(d.blood_group)}</span>
        ${d.is_available ? '<span class="badge bg-success" style="font-size:.68rem;">Available</span>' : ''}
      </div>
    `).join('');
    results.style.display = 'block';

    results.querySelectorAll('.search-result-item').forEach(item => {
      item.addEventListener('mouseenter', () => item.style.background = 'var(--crimson-soft)');
      item.addEventListener('mouseleave', () => item.style.background = '');
      item.addEventListener('click', () => {
        const donor = JSON.parse(item.getAttribute('data-donor'));
        openDonorModal(donor);
        results.style.display = 'none';
        input.value = donor.name;
      });
    });
  }
})();

/* ── Donor Profile Modal ─────────────────────────────────────── */
function openDonorModal(d) {
  const modal = document.getElementById('donorModal');
  if (!modal) return;

  const setT = (id, val) => { const el = modal.querySelector(`#modal-${id}`); if(el) el.textContent = val || '—'; };
  const setH = (id, val) => { const el = modal.querySelector(`#modal-${id}`); if(el) el.innerHTML = val || '—'; };

  modal.querySelector('#modal-initials').textContent  = d.initials || d.name?.charAt(0)?.toUpperCase() || '?';
  modal.querySelector('#modal-blood-badge').textContent = d.blood_group;
  setT('name',  d.name);
  setT('area',  d.area ? '📍 ' + d.area : '');
  setT('donated', d.last_donated || 'Not recorded');

  // Call & WhatsApp links
  const callBtn = modal.querySelector('#modal-call-btn');
  const waBtn   = modal.querySelector('#modal-wa-btn');
  if (d.is_available && d.phone) {
    callBtn.href    = `tel:${d.phone}`;
    callBtn.textContent = '📞 ' + d.phone;
    callBtn.style.display = '';
    waBtn.href = `https://wa.me/88${d.phone}`;
    waBtn.style.display = '';
  } else {
    callBtn.style.display = 'none';
    waBtn.style.display   = 'none';
    setH('name', escHtml(d.name) + ' <span class="badge bg-secondary ms-2 small">Unavailable</span>');
  }

  // Status badge
  const statusEl = modal.querySelector('#modal-status');
  if (statusEl) {
    statusEl.className = 'badge ' + (d.is_available ? 'bg-success' : 'bg-secondary');
    statusEl.textContent = d.is_available ? 'Available' : 'Unavailable';
  }

  const bsModal = new bootstrap.Modal(modal);
  bsModal.show();
}

// Attach donor card click listeners
(function initDonorCardClicks() {
  document.querySelectorAll('.donor-card[data-donor]').forEach(card => {
    card.addEventListener('click', function (e) {
      if (e.target.closest('a, button')) return;
      const d = JSON.parse(this.getAttribute('data-donor'));
      openDonorModal(d);
    });
  });
})();

/* ── Urgency Request Form (AJAX) ─────────────────────────────── */
(function initUrgencyForm() {
  const form = document.getElementById('urgency-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const btn = form.querySelector('button[type=submit]');
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Sending...';
    btn.disabled = true;

    const fd = new FormData(form);

    fetch('ajax_request.php', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(data => {
        btn.innerHTML = orig;
        btn.disabled = false;
        if (data.success) {
          form.innerHTML = `<div class="text-center py-4">
            <div style="font-size:3rem;">✅</div>
            <h5 class="mt-3 fw-bold text-success">Request Sent!</h5>
            <p class="text-muted small">We'll connect you with a donor as soon as possible.</p>
          </div>`;
        } else {
          showFormError(form, data.error || 'Something went wrong.');
        }
      })
      .catch(() => {
        btn.innerHTML = orig;
        btn.disabled = false;
        showFormError(form, 'Network error. Please try again.');
      });
  });
})();

/* ── Share Button ────────────────────────────────────────────── */
(function initShareButtons() {
  document.querySelectorAll('.share-btn').forEach(btn => {
    btn.addEventListener('click', async function () {
      const url  = this.dataset.url  || window.location.href;
      const text = this.dataset.text || 'Find blood donors on BloodLink KUET';

      if (navigator.share) {
        try { await navigator.share({ title: 'BloodLink KUET', text, url }); }
        catch {}
      } else {
        try {
          await navigator.clipboard.writeText(url);
          const orig = this.innerHTML;
          this.innerHTML = '✅ Copied!';
          setTimeout(() => this.innerHTML = orig, 2000);
        } catch {}
      }
    });
  });
})();

/* ── WhatsApp Link Builder ───────────────────────────────────── */
(function initWhatsApp() {
  document.querySelectorAll('.btn-whatsapp[data-phone]').forEach(btn => {
    const phone = btn.dataset.phone.replace(/\D/g, '');
    const msg   = btn.dataset.msg || `Hi, I found your contact on BloodLink KUET. I urgently need blood. Can you help?`;
    btn.href = `https://wa.me/88${phone}?text=${encodeURIComponent(msg)}`;
    btn.target = '_blank';
    btn.rel = 'noopener noreferrer';
  });
})();

/* ── Phone Formatter ─────────────────────────────────────────── */
(function initPhoneFormat() {
  document.querySelectorAll('input[type=tel]').forEach(input => {
    input.addEventListener('input', function () {
      let val = this.value.replace(/\D/g, '');
      if (val.length > 11) val = val.slice(0, 11);
      this.value = val;
    });
  });
})();

/* ── Register Form Validation ────────────────────────────────── */
(function initFormValidation() {
  const form = document.getElementById('reg-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    const fields = ['reg-name','reg-phone','reg-blood','reg-area'];
    let valid = true;

    fields.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.classList.remove('is-invalid');
      if (!el.value.trim()) { el.classList.add('is-invalid'); valid = false; }
    });

    const phone = document.getElementById('reg-phone');
    if (phone?.value && !/^01[3-9]\d{8}$/.test(phone.value)) {
      phone.classList.add('is-invalid');
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
      const first = form.querySelector('.is-invalid');
      if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  form.querySelectorAll('.form-control, .form-select').forEach(el => {
    el.addEventListener('input',  () => el.classList.remove('is-invalid'));
    el.addEventListener('change', () => el.classList.remove('is-invalid'));
  });
})();

/* ── Multi-step Register Form ────────────────────────────────── */
(function initMultiStep() {
  const step1 = document.getElementById('reg-step-1');
  const step2 = document.getElementById('reg-step-2');
  const nextBtn = document.getElementById('reg-next');
  const backBtn = document.getElementById('reg-back');
  if (!step1 || !step2 || !nextBtn) return;

  nextBtn.addEventListener('click', () => {
    const fields = step1.querySelectorAll('[required]');
    let valid = true;
    fields.forEach(f => {
      f.classList.remove('is-invalid');
      if (!f.value.trim()) { f.classList.add('is-invalid'); valid = false; }
    });
    const phone = step1.querySelector('input[type=tel]');
    if (phone?.value && !/^01[3-9]\d{8}$/.test(phone.value)) {
      phone.classList.add('is-invalid'); valid = false;
    }
    if (!valid) { step1.querySelector('.is-invalid')?.scrollIntoView({ behavior:'smooth', block:'center'}); return; }

    step1.style.display = 'none';
    step2.style.display = 'block';
    updateStepIndicator(2);
  });

  if (backBtn) {
    backBtn.addEventListener('click', () => {
      step2.style.display = 'none';
      step1.style.display = 'block';
      updateStepIndicator(1);
    });
  }

  function updateStepIndicator(activeStep) {
    document.querySelectorAll('.step-dot').forEach((dot, i) => {
      dot.classList.remove('active','done');
      const n = i + 1;
      if (n < activeStep) dot.classList.add('done');
      else if (n === activeStep) dot.classList.add('active');
    });
    document.querySelectorAll('.step-line').forEach((line, i) => {
      line.classList.toggle('done', i + 1 < activeStep);
    });
  }
})();

/* ── Hero Search ─────────────────────────────────────────────── */
(function initHeroSearch() {
  const form = document.getElementById('hero-search-form');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    const bg   = document.getElementById('hero-blood-group');
    const area = document.getElementById('hero-area');
    if (bg && !bg.value && area && !area.value) {
      e.preventDefault();
      window.location.href = 'donors.php';
    }
  });
})();

/* ── Live admin search (table rows) ──────────────────────────── */
(function initAdminLiveSearch() {
  const input = document.getElementById('donor-search-input');
  if (!input) return;
  input.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#donor-table-body tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
})();

/* ── Auto-dismiss alerts ─────────────────────────────────────── */
(function autoDismissAlerts() {
  document.querySelectorAll('.alert.alert-success, .alert.alert-warning').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });
})();

/* ── Password show/hide ──────────────────────────────────────── */
(function initPasswordToggle() {
  document.querySelectorAll('.password-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
      const target = document.getElementById(this.dataset.target);
      if (!target) return;
      const show = target.type === 'password';
      target.type = show ? 'text' : 'password';
      this.innerHTML = show ? '<i class="ti ti-eye-off"></i>' : '<i class="ti ti-eye"></i>';
    });
  });
})();

/* ── Blood Compatibility Chart ───────────────────────────────── */
(function initCompatChart() {
  const grid = document.getElementById('compat-chart');
  if (!grid) return;

  const can_receive = {
    'A+':  ['A+','A-','O+','O-'],
    'A-':  ['A-','O-'],
    'B+':  ['B+','B-','O+','O-'],
    'B-':  ['B-','O-'],
    'AB+': ['A+','A-','B+','B-','AB+','AB-','O+','O-'],
    'AB-': ['A-','B-','AB-','O-'],
    'O+':  ['O+','O-'],
    'O-':  ['O-']
  };

  const groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

  groups.forEach(g => {
    const cell = document.createElement('div');
    cell.className = 'compat-cell';
    cell.textContent = g;
    cell.title = `${g} can receive from: ${can_receive[g].join(', ')}`;
    cell.addEventListener('click', () => {
      grid.querySelectorAll('.compat-cell').forEach(c => c.style.background = '');
      can_receive[g].forEach(src => {
        const idx = groups.indexOf(src);
        if (idx >= 0) {
          const targetCell = grid.querySelectorAll('.compat-cell')[idx];
          if (targetCell) targetCell.style.background = 'var(--success)';
          targetCell.style.color = '#fff';
          targetCell.style.borderColor = 'var(--success)';
        }
      });
      cell.style.background = 'var(--crimson)';
      cell.style.color = '#fff';
      cell.style.borderColor = 'var(--crimson)';
    });
    grid.appendChild(cell);
  });
})();

/* ── Helpers ─────────────────────────────────────────────────── */
function escHtml(s) {
  if (!s) return '';
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function showFormError(form, msg) {
  let errDiv = form.querySelector('.js-error');
  if (!errDiv) {
    errDiv = document.createElement('div');
    errDiv.className = 'alert alert-danger mt-2 js-error';
    form.prepend(errDiv);
  }
  errDiv.textContent = msg;
}
