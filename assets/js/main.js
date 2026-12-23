/**
 * T&M Tunning Parts - Global interactions
 */
(() => {
  'use strict';

  const config = window.TM_CONFIG || {};
  const whatsappNumber = config.whatsappNumber || '33768235333';
  const whatsappBase = config.whatsappLink || `https://wa.me/${whatsappNumber}`;

  // ---------- Preloader ----------
  const preloader = document.getElementById('preloader');
  const hidePreloader = () => {
    if (!preloader) return;
    preloader.classList.add('hidden');
  };

  window.addEventListener('load', () => {
    setTimeout(hidePreloader, 650);
  });
  setTimeout(hidePreloader, 2500);

  // ---------- Header scroll ----------
  const header = document.getElementById('header');
  const backTop = document.getElementById('backTop');

  const onScroll = () => {
    const y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('scrolled', y > 20);
    if (backTop) backTop.classList.toggle('visible', y > 600);
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // ---------- Mobile nav ----------
  const navToggle = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');

  const closeNav = () => {
    if (!navToggle || !navMenu) return;
    navToggle.classList.remove('active');
    navMenu.classList.remove('open');
    navToggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('nav-open');
  };

  const openNav = () => {
    if (!navToggle || !navMenu) return;
    navToggle.classList.add('active');
    navMenu.classList.add('open');
    navToggle.setAttribute('aria-expanded', 'true');
    document.body.classList.add('nav-open');
  };

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      const isOpen = navMenu.classList.contains('open');
      if (isOpen) closeNav(); else openNav();
    });

    navMenu.querySelectorAll('a[href^="#"]').forEach((link) => {
      link.addEventListener('click', () => closeNav());
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeNav();
    });

    document.addEventListener('click', (e) => {
      if (!navMenu.classList.contains('open')) return;
      const target = e.target;
      if (header && !header.contains(target)) closeNav();
    });

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        if (window.innerWidth > 860) {
          closeNav();
          navMenu.classList.remove('open');
        }
      }, 100);
    });
  }

  // ---------- Smooth anchor offset for fixed header ----------
  const headerOffset = () => (header ? header.offsetHeight + 20 : 90);

  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;

      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - headerOffset();
      window.scrollTo({ top: Math.max(top, 0), behavior: 'smooth' });
      history.pushState(null, '', href);
    });
  });

  // ---------- Active nav link on scroll ----------
  const sections = Array.from(document.querySelectorAll('section[id]'));
  const navLinks = Array.from(document.querySelectorAll('.nav-link[href^="#"]'));

  const updateActiveLink = () => {
    const scrollPos = window.scrollY + headerOffset() + 120;
    let currentId = '';
    sections.forEach((section) => {
      const top = section.offsetTop;
      const height = section.offsetHeight;
      if (scrollPos >= top && scrollPos < top + height) currentId = section.getAttribute('id') || '';
    });
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 80) currentId = 'contact';
    navLinks.forEach((link) => {
      const href = link.getAttribute('href');
      link.classList.toggle('active', href === `#${currentId}`);
    });
  };

  window.addEventListener('scroll', updateActiveLink, { passive: true });
  updateActiveLink();

  // ---------- Reveal on scroll ----------
  const revealElements = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  revealElements.forEach((el) => revealObserver.observe(el));

  // ---------- Counter animation ----------
  const counters = document.querySelectorAll('.stat-number[data-count]');
  const animateCounter = (el) => {
    const target = parseInt(el.getAttribute('data-count') || '0', 10);
    if (!Number.isFinite(target) || target <= 0) { el.textContent = String(target); return; }
    const duration = 1600;
    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = String(Math.round(eased * target));
      if (progress < 1) requestAnimationFrame(tick); else el.textContent = String(target);
    };
    requestAnimationFrame(tick);
  };
  const counterObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) { animateCounter(entry.target); observer.unobserve(entry.target); }
    });
  }, { threshold: 0.5 });
  counters.forEach((counter) => counterObserver.observe(counter));

  // ---------- Back to top ----------
  if (backTop) {
    backTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // ---------- WhatsApp helpers ----------
  const buildWhatsAppUrl = (message) => `${whatsappBase}?text=${encodeURIComponent(message)}`;
  const openWhatsApp = (message) => window.open(buildWhatsAppUrl(message), '_blank', 'noopener');

  // ---------- Product quick buttons ----------
  document.querySelectorAll('.product-quick[data-product]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const name = btn.getAttribute('data-product') || 'une pièce';
      const brand = btn.getAttribute('data-brand') || '';
      const brandText = brand ? ` (${brand})` : '';
      openWhatsApp(`Bonjour T&M Tunning Parts, je suis intéressé par : ${name}${brandText}. Pouvez-vous me donner le prix et la disponibilité ?`);
    });
  });

  // ---------- Shared order save ----------
  async function saveOrderToServer(payload) {
    try {
      const res = await fetch('actions/save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json().catch(() => null);
      if (!res.ok || !data || data.ok !== true) {
        return { ok: false, error: (data && data.error) || 'save_failed' };
      }
      return { ok: true, data };
    } catch (_) {
      return { ok: false, error: 'network_error' };
    }
  }

  function setSubmitting(btn, loading) {
    if (!btn) return;
    if (!btn.dataset.originalHtml) btn.dataset.originalHtml = btn.innerHTML;
    btn.disabled = !!loading;
    btn.style.opacity = loading ? '0.75' : '';
    btn.style.pointerEvents = loading ? 'none' : '';
    if (loading) {
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Envoi en cours...</span>';
    } else {
      btn.innerHTML = btn.dataset.originalHtml;
    }
  }

  // ---------- Order form -> save + WhatsApp ----------
  const form = document.getElementById('orderForm');
  const formError = document.getElementById('formError');

  const showError = (msg) => { if (formError) formError.textContent = msg; };
  const clearError = () => { if (formError) formError.textContent = ''; };
  const setFieldError = (field, hasError) => { if (field) field.classList.toggle('input-error', hasError); };

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearError();

      const name = document.getElementById('name');
      const phone = document.getElementById('phone');
      const brand = document.getElementById('brand');
      const model = document.getElementById('model');
      const part = document.getElementById('part');
      const messageField = document.getElementById('message');
      const csrf = form.querySelector('input[name="_csrf"]');
      const sourcePage = form.querySelector('input[name="source_page"]');
      const submitBtn = form.querySelector('button[type="submit"]');

      const payload = {
        name: (name?.value || '').trim(),
        phone: (phone?.value || '').trim(),
        brand: (brand?.value || '').trim(),
        model: (model?.value || '').trim(),
        part: (part?.value || '').trim(),
        message: (messageField?.value || '').trim(),
        source_page: (sourcePage?.value || 'website').trim(),
        _csrf: (csrf?.value || '').trim()
      };

      let hasError = false;
      if (!payload.name) { setFieldError(name, true); hasError = true; } else setFieldError(name, false);
      if (!payload.brand) { setFieldError(brand, true); hasError = true; } else setFieldError(brand, false);
      if (!payload.part) { setFieldError(part, true); hasError = true; } else setFieldError(part, false);
      if (hasError) {
        showError('Veuillez remplir les champs obligatoires (nom, marque, pièce recherchée).');
        form.querySelector('.input-error')?.focus({ preventScroll: false });
        return;
      }

      setSubmitting(submitBtn, true);
      const saved = await saveOrderToServer(payload);
      setSubmitting(submitBtn, false);

      if (!saved.ok) {
        // Keep UX smooth: still allow WhatsApp, but inform user.
        showError("La demande n'a pas pu être enregistrée sur le site, mais WhatsApp va s'ouvrir.");
      }

      const lines = [
        'Bonjour T&M Tunning Parts,',
        '',
        'Je souhaite une demande de pièce :',
        `- Nom : ${payload.name}`,
        payload.phone ? `- Téléphone : ${payload.phone}` : null,
        `- Marque camion : ${payload.brand}`,
        payload.model ? `- Modèle / Année : ${payload.model}` : null,
        `- Pièce recherchée : ${payload.part}`,
        payload.message ? `- Détails : ${payload.message}` : null,
        saved.ok && saved.data?.order_number ? `- Réf. demande : ${saved.data.order_number}` : null,
        '',
        'Merci de me communiquer la disponibilité et le prix.'
      ].filter(Boolean);

      openWhatsApp(lines.join('\n'));
      if (saved.ok) {
        form.reset();
        clearError();
      }
    });

    ['name', 'brand', 'part'].forEach((id) => {
      const el = document.getElementById(id);
      if (!el) return;
      const handler = () => { el.classList.remove('input-error'); clearError(); };
      el.addEventListener('input', handler);
      el.addEventListener('change', handler);
    });
  }

  // ---------- Small parallax for hero (desktop) ----------
  const heroBg = document.querySelector('.hero-bg-image');
  const canParallax = () => window.innerWidth > 900 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const onParallax = () => {
    if (!heroBg) return;
    if (!canParallax()) { heroBg.style.transform = ''; return; }
    const y = window.scrollY || 0;
    const offset = Math.min(y * 0.25, 140);
    heroBg.style.transform = `scale(1.03) translateY(${offset}px)`;
  };
  window.addEventListener('scroll', onParallax, { passive: true });
  window.addEventListener('resize', onParallax);
  onParallax();
})();
