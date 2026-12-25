/* Universitas Maritim — Perilaku bersama shell & modul Pelatihan Bahari */
(function () {
  'use strict';

  /* Menu navigasi mobile */
  var menuBtn = document.getElementById('mobile-menu-btn');
  var menu = document.getElementById('mobile-menu');
  if (menuBtn && menu) {
    menuBtn.addEventListener('click', function () {
      var open = menu.classList.toggle('hidden') === false;
      menuBtn.setAttribute('aria-expanded', String(open));
      menuBtn.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    });
    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.add('hidden');
        menuBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* Pengubah bahasa (ID / EN) */
  var btnId = document.getElementById('lang-id');
  var btnEn = document.getElementById('lang-en');
  if (btnId && btnEn) {
    function setLang(active, inactive) {
      active.classList.add('bg-light-secondary', 'text-pure-white');
      active.classList.remove('text-pure-white/80');
      active.setAttribute('aria-pressed', 'true');
      inactive.classList.remove('bg-light-secondary', 'text-pure-white');
      inactive.classList.add('text-pure-white/80');
      inactive.setAttribute('aria-pressed', 'false');
    }
    btnId.addEventListener('click', function () { setLang(btnId, btnEn); });
    btnEn.addEventListener('click', function () { setLang(btnEn, btnId); });
  }

  /* Filter & Pencarian Jadwal Pelatihan Bahari */
  var searchInput = document.getElementById('search-input');
  var cards = Array.prototype.slice.call(document.querySelectorAll('.schedule-card'));
  if (!searchInput || !cards.length) return;

  var categoryFilter = document.getElementById('category-filter');
  var statusFilter = document.getElementById('status-filter');
  var statusPills = document.querySelectorAll('.status-pill');
  var resultCount = document.getElementById('result-count');
  var emptyState = document.getElementById('empty-state');
  var resetBtn = document.getElementById('reset-filters');
  var resetBarBtn = document.getElementById('reset-filters-bar');

  function updatePills(selectedStatus) {
    statusPills.forEach(function (pill) {
      var isSelected = pill.getAttribute('data-status-pill') === selectedStatus;
      if (isSelected) {
        pill.classList.add('bg-light-primary', 'text-light-on-primary');
        pill.classList.remove('bg-light-surface-container', 'border', 'border-light-outline-variant', 'text-light-on-surface-variant');
        pill.setAttribute('aria-pressed', 'true');
      } else {
        pill.classList.remove('bg-light-primary', 'text-light-on-primary');
        pill.classList.add('bg-light-surface-container', 'border', 'border-light-outline-variant', 'text-light-on-surface-variant');
        pill.setAttribute('aria-pressed', 'false');
      }
    });
  }

  function applyFilters() {
    var query = (searchInput.value || '').trim().toLowerCase();
    var cat = categoryFilter.value;
    var st = statusFilter.value;
    var visible = 0;

    cards.forEach(function (card) {
      var haystack = [
        card.getAttribute('data-title'),
        card.getAttribute('data-ship'),
        card.getAttribute('data-category'),
        card.getAttribute('data-instructor'),
        card.getAttribute('data-code'),
        card.getAttribute('data-location')
      ].join(' ').toLowerCase();
      var matchSearch = !query || haystack.indexOf(query) !== -1;
      var matchCat = cat === 'Semua' || card.getAttribute('data-category') === cat;
      var matchStatus = st === 'Semua' || card.getAttribute('data-status') === st;

      card.hidden = !(matchSearch && matchCat && matchStatus);
      if (!card.hidden) visible++;
    });

    if (resultCount) {
      resultCount.textContent = 'Menampilkan ' + visible + ' dari ' + cards.length + ' jadwal pelatihan bahari';
    }
    if (emptyState) emptyState.hidden = visible > 0;
    updatePills(st);
  }

  function resetAllFilters() {
    searchInput.value = '';
    categoryFilter.value = 'Semua';
    statusFilter.value = 'Semua';
    applyFilters();
  }

  searchInput.addEventListener('input', applyFilters);
  categoryFilter.addEventListener('change', applyFilters);
  statusFilter.addEventListener('change', applyFilters);
  statusPills.forEach(function (pill) {
    pill.addEventListener('click', function () {
      statusFilter.value = pill.getAttribute('data-status-pill');
      applyFilters();
    });
  });
  if (resetBtn) resetBtn.addEventListener('click', resetAllFilters);
  if (resetBarBtn) resetBarBtn.addEventListener('click', resetAllFilters);
  applyFilters();

  /* Modal Detail Pelatihan */
  var modal = document.getElementById('detail-modal');
  var closeBtn = document.getElementById('close-modal');
  var modalCloseBtn = document.getElementById('modal-close-btn');
  var lastFocused = null;

  function closeModal() {
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    document.body.classList.remove('overflow-hidden');
    if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
  }

  document.querySelectorAll('.detail-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var card = btn.closest('.schedule-card');
      if (!card || !modal) return;
      lastFocused = btn;

      var remaining = card.getAttribute('data-remaining');
      document.getElementById('modal-category').textContent = card.getAttribute('data-category');
      document.getElementById('modal-title').textContent = card.getAttribute('data-title');
      document.getElementById('modal-ship').textContent = card.getAttribute('data-ship');
      document.getElementById('modal-status').textContent = card.getAttribute('data-status');
      document.getElementById('modal-dates').textContent = card.getAttribute('data-dates');
      document.getElementById('modal-location').textContent = card.getAttribute('data-location');
      document.getElementById('modal-quota').textContent = card.getAttribute('data-quota');
      document.getElementById('modal-remaining').textContent = Number(remaining) > 0 ? 'Sisa ' + remaining + ' Kursi' : 'Kuota Penuh';
      document.getElementById('modal-instructor').textContent = card.getAttribute('data-instructor');
      document.getElementById('modal-code').textContent = card.getAttribute('data-code');
      document.getElementById('modal-notes').textContent = card.getAttribute('data-notes');

      modal.hidden = false;
      document.body.classList.add('overflow-hidden');
      if (closeBtn) closeBtn.focus();
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
  });
})();
