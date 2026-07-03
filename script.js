// =========================================================
// LAPTOPKU — interactivity
// =========================================================
document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Mobile nav toggle ---------- */
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      mainNav.classList.toggle('open');
    });
    mainNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => mainNav.classList.remove('open'));
    });
  }

  /* ---------- Header shadow on scroll ---------- */
  const header = document.getElementById('siteHeader');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 10) {
      header.style.boxShadow = '0 1px 0 rgba(20,22,26,0.06)';
    } else {
      header.style.boxShadow = 'none';
    }
  });

  /* ---------- Product filter + sort ---------- */
  const grid = document.getElementById('productGrid');
  const cards = Array.from(document.querySelectorAll('.product-card'));
  const checkboxes = document.querySelectorAll('input[data-filter]');
  const sortSelect = document.getElementById('sortSelect');
  const resetBtn = document.getElementById('resetFilters');
  const emptyState = document.getElementById('emptyState');

  function getActiveFilters(type) {
    return Array.from(document.querySelectorAll(`input[data-filter="${type}"]:checked`))
      .map(el => el.value);
  }

  function applyFilters() {
    const jurusanFilters = getActiveFilters('jurusan');
    const merekFilters = getActiveFilters('merek');
    let visibleCount = 0;

    cards.forEach(card => {
      const matchesJurusan = jurusanFilters.length === 0 || jurusanFilters.includes(card.dataset.jurusan);
      const matchesMerek = merekFilters.length === 0 || merekFilters.includes(card.dataset.merek);
      const visible = matchesJurusan && matchesMerek;
      card.classList.toggle('hide', !visible);
      if (visible) visibleCount++;
    });

    emptyState.hidden = visibleCount !== 0;
  }

  function applySort() {
    const mode = sortSelect.value;
    const sorted = [...cards];

    if (mode === 'price-asc') {
      sorted.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
    } else if (mode === 'price-desc') {
      sorted.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
    } else if (mode === 'name-asc') {
      sorted.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
    }

    sorted.forEach(card => grid.appendChild(card));
  }

  checkboxes.forEach(cb => cb.addEventListener('change', applyFilters));
  if (sortSelect) sortSelect.addEventListener('change', applySort);
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      checkboxes.forEach(cb => (cb.checked = false));
      if (sortSelect) sortSelect.value = 'default';
      applyFilters();
      cards.forEach(card => grid.appendChild(card)); // restore original order
    });
  }

  /* ---------- Pagination (visual only, demo) ---------- */
  document.querySelectorAll('.page-num').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.page-num').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById('temukan').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* ---------- Stats count-up on scroll into view ---------- */
  const statNums = document.querySelectorAll('.stat-num');
  const duration = 1400;

  function animateCount(el) {
    const target = Number(el.dataset.target);
    const suffix = el.dataset.suffix || '';
    const start = performance.now();

    function tick(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
      const value = Math.round(target * eased);
      el.textContent = value + suffix;
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  const statsObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCount(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  statNums.forEach(el => statsObserver.observe(el));

});
