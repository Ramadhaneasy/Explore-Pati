/**
 * Explore Pati - Main Interactive Scripts (2026 UI/UX)
 */

document.addEventListener('DOMContentLoaded', function() {
  // Mobile Nav Drawer Toggle
  const toggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-nav-menu]');
  
  if (toggle && menu) {
    toggle.addEventListener('click', () => {
      menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', menu.classList.contains('open'));
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('open');
      }
    });
  }

  // Header Scroll Blur Shift Effect
  const header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 20) {
        header.style.boxShadow = '0 10px 30px -10px rgba(15, 23, 42, 0.1)';
      } else {
        header.style.boxShadow = 'none';
      }
    });
  }

  // Interactive Live Filter for Destination List
  const searchInput = document.querySelector('[data-search-input]');
  const cards = Array.from(document.querySelectorAll('[data-card]'));
  const filterButtons = document.querySelectorAll('[data-filter]');
  const count = document.querySelector('[data-result-count]');
  const empty = document.querySelector('[data-empty-state]');
  let activeFilter = 'Semua';

  function applyFilter() {
    const q = searchInput ? searchInput.value.toLowerCase().trim() : '';
    let visible = 0;
    cards.forEach(card => {
      const name = (card.dataset.name || '').toLowerCase();
      const district = (card.dataset.district || '').toLowerCase();
      const matchText = !q || name.includes(q) || district.includes(q);
      const matchFilter = activeFilter === 'Semua' || card.dataset.category === activeFilter;
      const show = matchText && matchFilter;
      card.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    if (count) count.textContent = visible;
    if (empty) empty.hidden = visible !== 0;
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyFilter);
  }
  
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      filterButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeFilter = btn.dataset.filter || 'Semua';
      applyFilter();
    });
  });
});
