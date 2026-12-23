/**
 * FAQ accordion
 */
(() => {
  'use strict';
  const items = Array.from(document.querySelectorAll('.faq-acc-item'));
  if (!items.length) return;

  const closeItem = (item) => {
    const btn = item.querySelector('.faq-acc-trigger');
    const content = item.querySelector('.faq-acc-content');
    if (!btn || !content) return;
    item.classList.remove('is-open');
    btn.setAttribute('aria-expanded', 'false');
    content.style.maxHeight = '0px';
  };

  const openItem = (item) => {
    const btn = item.querySelector('.faq-acc-trigger');
    const content = item.querySelector('.faq-acc-content');
    if (!btn || !content) return;
    item.classList.add('is-open');
    btn.setAttribute('aria-expanded', 'true');
    content.style.maxHeight = content.scrollHeight + 'px';
  };

  // Normalize initial state
  items.forEach((item) => {
    const isOpen = item.classList.contains('is-open');
    const content = item.querySelector('.faq-acc-content');
    if (isOpen && content) {
      content.style.maxHeight = content.scrollHeight + 'px';
    } else if (content) {
      content.style.maxHeight = '0px';
    }
  });

  items.forEach((item) => {
    const btn = item.querySelector('.faq-acc-trigger');
    if (!btn) return;
    btn.addEventListener('click', () => {
      const isOpen = item.classList.contains('is-open');
      items.forEach(closeItem);
      if (!isOpen) openItem(item);
    });
  });

  window.addEventListener('resize', () => {
    const open = document.querySelector('.faq-acc-item.is-open .faq-acc-content');
    if (open) open.style.maxHeight = open.scrollHeight + 'px';
  });
})();
