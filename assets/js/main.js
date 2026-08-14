/* ============================================================
   FILE: assets/js/main.js
   BloodLink KUET — Client-side JavaScript
   ============================================================ */

'use strict';

// ── Scroll Reveal ─────────────────────────────────────────────
(function initReveal() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal, .reveal-left').forEach(el => observer.observe(el));
})();

// ── Live search filter for admin donor table (JS enhancement) ──
(function initLiveSearch() {
  const searchInput = document.getElementById('donor-search-input');
  if (!searchInput) return;

  searchInput.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#donor-table-body tr').forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(q) ? '' : 'none';
    });
  });
})();

// ── Phone number formatter (register form) ───────────────────
(function initPhoneFormat() {
  const phoneInput = document.getElementById('reg-phone');
  if (!phoneInput) return;

  phoneInput.addEventListener('input', function () {
    // Remove any non-digit
    let val = this.value.replace(/\D/g, '');
    // Limit to 11 digits (Bangladesh)
    if (val.length > 11) val = val.slice(0, 11);
    this.value = val;
  });
})();

// ── Client-side register form validation (before server) ──────
(function initFormValidation() {
  const form = document.getElementById('reg-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    const name  = document.getElementById('reg-name');
    const phone = document.getElementById('reg-phone');
    const blood = document.getElementById('reg-blood');
    const area  = document.getElementById('reg-area');

    let valid = true;

    [name, phone, blood, area].forEach(el => {
      if (!el) return;
      el.classList.remove('is-invalid');
      if (!el.value.trim()) {
        el.classList.add('is-invalid');
        valid = false;
      }
    });

    // Phone pattern validation
    if (phone && phone.value && !/^01[3-9]\d{8}$/.test(phone.value)) {
      phone.classList.add('is-invalid');
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
      // Scroll to first invalid
      const firstInvalid = form.querySelector('.is-invalid');
      if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  // Clear invalid on input
  form.querySelectorAll('.form-control, .form-select').forEach(el => {
    el.addEventListener('input', () => el.classList.remove('is-invalid'));
    el.addEventListener('change', () => el.classList.remove('is-invalid'));
  });
})();

// ── Navbar scroll effect ─────────────────────────────────────
(function initNavbarScroll() {
  const nav = document.getElementById('main-navbar');
  if (!nav) return;

  let lastY = 0;
  window.addEventListener('scroll', function () {
    const y = window.scrollY;
    if (y > 60) {
      nav.style.boxShadow = '0 2px 16px rgba(0,0,0,.18)';
    } else {
      nav.style.boxShadow = '';
    }
    lastY = y;
  }, { passive: true });
})();

// ── Hero search — prevent empty submission ────────────────────
(function initHeroSearch() {
  const form = document.getElementById('hero-search-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    const bg   = document.getElementById('hero-blood-group');
    const area = document.getElementById('hero-area');
    if (bg && !bg.value && area && !area.value) {
      e.preventDefault();
      // Navigate to all donors
      window.location.href = 'donors.php';
    }
  });
})();

// ── Auto-dismiss alerts after 4s ─────────────────────────────
(function autoDismissAlerts() {
  document.querySelectorAll('.alert.alert-success, .alert.alert-warning').forEach(alert => {
    setTimeout(() => {
      if (alert.parentNode) {
        alert.style.transition = 'opacity .5s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
      }
    }, 4000);
  });
})();
