/**
 * Produit detail page - gallery image switch
 */
(() => {
  'use strict';
  const main = document.getElementById('productMainImage');
  const thumbsWrap = document.getElementById('productThumbs');
  if (!main || !thumbsWrap) return;

  const thumbs = Array.from(thumbsWrap.querySelectorAll('.product-thumb[data-image]'));
  if (!thumbs.length) return;

  thumbs.forEach((btn) => {
    btn.addEventListener('click', () => {
      const src = btn.getAttribute('data-image');
      if (!src) return;

      main.style.opacity = '0.35';
      const img = new Image();
      img.onload = () => {
        main.src = src;
        main.style.opacity = '1';
      };
      img.src = src;

      thumbs.forEach((t) => t.classList.toggle('is-active', t === btn));
    });
  });
})();
