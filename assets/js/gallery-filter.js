/**
 * Filters .gallery-item elements by data-category, driven by .gallery-filters buttons.
 */
export function initGalleryFilters() {
  const filterBar = document.querySelector('.gallery-filters');
  const items = document.querySelectorAll('.gallery-item');
  if (!filterBar || !items.length) return;

  filterBar.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-filter]');
    if (!btn) return;

    filterBar.querySelectorAll('button').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;
    items.forEach((item) => {
      const match = filter === 'all' || item.dataset.category === filter;
      item.closest('.gallery-col').classList.toggle('d-none', !match);
    });
  });
}
