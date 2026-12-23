/**
 * Devis page - saves request to admin then opens WhatsApp
 */
(() => {
  'use strict';

  const config = window.TM_CONFIG || {};
  const whatsappBase = config.whatsappLink || ('https://wa.me/' + (config.whatsappNumber || '33768235333'));

  const form = document.getElementById('quoteForm');
  if (!form) return;

  const errorEl = document.getElementById('formError');
  const get = (id) => document.getElementById(id);

  const showError = (msg) => { if (errorEl) errorEl.textContent = msg; };
  const clearError = () => { if (errorEl) errorEl.textContent = ''; };
  const mark = (el, bad) => { if (el) el.classList.toggle('input-error', !!bad); };

  const name = get('name');
  const phone = get('phone');
  const brand = get('brand');
  const model = get('model');
  const part = get('part');
  const quantity = get('quantity');
  const country = get('country');
  const message = get('message');
  const csrf = form.querySelector('input[name="_csrf"]');
  const sourcePage = form.querySelector('input[name="source_page"]');
  const submitBtn = form.querySelector('button[type="submit"]');

  function setSubmitting(loading) {
    if (!submitBtn) return;
    if (!submitBtn.dataset.originalHtml) submitBtn.dataset.originalHtml = submitBtn.innerHTML;
    submitBtn.disabled = !!loading;
    submitBtn.style.opacity = loading ? '0.75' : '';
    submitBtn.style.pointerEvents = loading ? 'none' : '';
    submitBtn.innerHTML = loading
      ? '<i class="fa-solid fa-spinner fa-spin"></i><span>Envoi en cours...</span>'
      : submitBtn.dataset.originalHtml;
  }

  async function saveOrderToServer(payload) {
    try {
      const res = await fetch('actions/save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json().catch(() => null);
      if (!res.ok || !data || data.ok !== true) return { ok: false, data };
      return { ok: true, data };
    } catch (_) {
      return { ok: false, data: null };
    }
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearError();

    const payload = {
      name: (name?.value || '').trim(),
      phone: (phone?.value || '').trim(),
      brand: (brand?.value || '').trim(),
      model: (model?.value || '').trim(),
      part: (part?.value || '').trim(),
      quantity: (quantity?.value || '').trim(),
      country: (country?.value || '').trim(),
      message: (message?.value || '').trim(),
      source_page: (sourcePage?.value || 'devis').trim(),
      _csrf: (csrf?.value || '').trim()
    };

    let bad = false;
    if (!payload.name) { mark(name, true); bad = true; } else mark(name, false);
    if (!payload.brand) { mark(brand, true); bad = true; } else mark(brand, false);
    if (!payload.part) { mark(part, true); bad = true; } else mark(part, false);
    if (bad) {
      showError('Veuillez remplir les champs obligatoires (nom, marque, pièce recherchée).');
      form.querySelector('.input-error')?.focus();
      return;
    }

    setSubmitting(true);
    const saved = await saveOrderToServer(payload);
    setSubmitting(false);

    if (!saved.ok) {
      showError("La demande n'a pas pu être enregistrée sur le site, mais WhatsApp va s'ouvrir.");
    }

    const lines = [
      'Bonjour T&M Tunning Parts,',
      '',
      'Je souhaite un devis pour une pièce poids lourd :',
      `- Nom : ${payload.name}`,
      payload.phone ? `- Téléphone : ${payload.phone}` : null,
      `- Marque camion : ${payload.brand}`,
      payload.model ? `- Modèle / Année : ${payload.model}` : null,
      `- Pièce recherchée : ${payload.part}`,
      payload.quantity ? `- Quantité : ${payload.quantity}` : null,
      payload.country ? `- Pays de livraison : ${payload.country}` : null,
      payload.message ? `- Détails : ${payload.message}` : null,
      saved.ok && saved.data?.order_number ? `- Réf. demande : ${saved.data.order_number}` : null,
      '',
      'Merci de me confirmer la disponibilité, la compatibilité et le prix (livraison incluse si possible).'
    ].filter(Boolean);

    window.open(whatsappBase + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
    if (saved.ok) {
      form.reset();
      // Restore prefill if needed? no, keep clean after successful save.
      clearError();
    }
  });

  ['name', 'brand', 'part'].forEach((id) => {
    const el = get(id);
    if (!el) return;
    const handler = () => { el.classList.remove('input-error'); clearError(); };
    el.addEventListener('input', handler);
    el.addEventListener('change', handler);
  });
})();
