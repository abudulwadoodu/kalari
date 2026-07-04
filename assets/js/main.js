/**
 * Bogar Veera Marma Kalari — main site script (ES6 module, no build step required)
 */
import { initLightbox } from './lightbox.js';
import { initGalleryFilters } from './gallery-filter.js';
import { initContactForm } from './form-validation.js';

function initStickyHeaderShadow() {
  const header = document.getElementById('site-header');
  if (!header) return;
  const onScroll = () => {
    header.classList.toggle('scrolled', window.scrollY > 20);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

function initScrollTopButton() {
  const btn = document.getElementById('scrollTopBtn');
  if (!btn) return;
  const toggle = () => btn.classList.toggle('visible', window.scrollY > 400);
  window.addEventListener('scroll', toggle, { passive: true });
  toggle();
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

function initRevealOnScroll() {
  const items = document.querySelectorAll('.reveal');
  if (!items.length) return;

  if (!('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15 }
  );

  items.forEach((el) => observer.observe(el));
}

function initAutoCollapseNav() {
  const nav = document.getElementById('mainNav');
  if (!nav) return;
  nav.querySelectorAll('.nav-link').forEach((link) => {
    link.addEventListener('click', () => {
      if (nav.classList.contains('show') && window.bootstrap) {
        const collapse = window.bootstrap.Collapse.getOrCreateInstance(nav);
        collapse.hide();
      }
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initStickyHeaderShadow();
  initScrollTopButton();
  initRevealOnScroll();
  initAutoCollapseNav();
  initLightbox();
  initGalleryFilters();
  initContactForm();
});
