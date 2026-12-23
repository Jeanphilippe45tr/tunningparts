/**
 * Catalogue page - client-side filtering (works with the GET form)
 */
(() => {
  'use strict';

  const form = document.getElementById('catalogueFilterForm');
  const grid = document.getElementById('catalogueProductsGrid');
  const empty = document.getElementById('catalogueEmpty');
  const countEl = document.getElementById('resultsCount');
  if (!form || !grid) return;

  const qInput = document.getElementById('q');
  const brandSelect = document.getElementById('brand');
  const categorySelect = document.getElementById('category');
  const cards = Array.from(grid.querySelectorAll('.product-card'));

  const slugify = (value) => (value || '')
    .toString()
    .trim()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');

  const getFilters = () => ({
    q: (qInput?.value || '').trim().toLowerCase(),
    brand: slugify(brandSelect?.value || ''),
    category: (categorySelect?.value || '').trim().toLowerCase()
  });

  const applyFilters = () => {
    const { q, brand, category } = getFilters();
    let visible = 0;

    cards.forEach((card) => {
      const cardBrand = (card.getAttribute('data-brand') || '').toLowerCase();
      const cardCategory = (card.getAttribute('data-category') || '').toLowerCase();
      const cardSearch = (card.getAttribute('data-search') || '').toLowerCase();

      const matchBrand = !brand || cardBrand === brand;
      const matchCategory = !category || cardCategory === category;
      const matchQuery = !q || cardSearch.includes(q);
      const show = matchBrand && matchCategory && matchQuery;

      card.classList.toggle('is-hidden', !show);
      if (show) visible += 1;
    });

    if (countEl) countEl.textContent = String(visible);
    if (empty) empty.classList.toggle('is-visible', visible === 0);
  };

  // Update URL (so filters can be shared) without reloading
  const syncUrl = () => {
    const url = new URL(window.location.href);
    const q = (qInput?.value || '').trim();
    const brand = (brandSelect?.value || '').trim();
    const category = (categorySelect?.value || '').trim();

    if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
    if (brand) url.searchParams.set('brand', brand); else url.searchParams.delete('brand');
    if (category) url.searchParams.set('category', category); else url.searchParams.delete('category');

    window.history.replaceState({}, '', url);
  };

  // Live filtering
  const onChange = () => {
    applyFilters();
    syncUrl();
  };

  qInput?.addEventListener('input', onChange);
  brandSelect?.addEventListener('change', onChange);
  categorySelect?.addEventListener('change', onChange);

  // If JS is active, prevent full page reload on submit (progressive enhancement)
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    applyFilters();
    syncUrl();
  });

  // Initial apply (in case server returned full list or query params present)
  applyFilters();
})();
