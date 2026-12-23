  <!-- Contact / WhatsApp order form -->
  <section class="section section-contact" id="contact">
    <div class="container contact-grid">
      <div class="contact-copy reveal">
        <p class="eyebrow"><span class="eyebrow-line"></span>Contact &amp; devis</p>
        <h2 class="section-title">Besoin d'une pièce ? <span class="text-accent">Parlons-en</span>.</h2>
        <p class="section-lead">Remplissez le formulaire : votre demande est enregistrée pour le suivi admin puis prête à être envoyée sur WhatsApp.</p>

        <div class="contact-cards">
          <a class="contact-card" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
            <div class="contact-card-icon"><i class="fa-brands fa-whatsapp"></i></div>
            <div>
              <span class="contact-card-label">WhatsApp</span>
              <strong class="contact-card-value"><?php echo htmlspecialchars($whatsappNumberDisplay, ENT_QUOTES, 'UTF-8'); ?></strong>
              <span class="contact-card-note">Réponse rapide</span>
            </div>
          </a>
          <div class="contact-card">
            <div class="contact-card-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <div>
              <span class="contact-card-label">Livraison</span>
              <strong class="contact-card-value">Toute l'Europe</strong>
              <span class="contact-card-note">Expédition rapide &amp; suivie</span>
            </div>
          </div>
          <div class="contact-card">
            <div class="contact-card-icon"><i class="fa-solid fa-clock"></i></div>
            <div>
              <span class="contact-card-label">Disponibilité</span>
              <strong class="contact-card-value">Lun - Sam</strong>
              <span class="contact-card-note">Service client réactif</span>
            </div>
          </div>
        </div>

        <div class="contact-note">
          <i class="fa-solid fa-circle-info"></i>
          <p>Pour un devis précis, pensez à indiquer la <strong>marque</strong>, le <strong>modèle</strong>, l'<strong>année</strong> et si possible la <strong>référence</strong> de la pièce.</p>
        </div>
      </div>

      <div class="contact-form-wrap reveal">
        <form class="order-form" id="orderForm" novalidate>
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($tmCsrfToken ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="source_page" value="home">
          <div class="form-head">
            <h3>Demande rapide</h3>
            <p>Votre demande sera enregistrée puis envoyée sur WhatsApp.</p>
          </div>

          <div class="form-row">
            <div class="field">
              <label for="name">Nom complet *</label>
              <input type="text" id="name" name="name" placeholder="Votre nom" required>
            </div>
            <div class="field">
              <label for="phone">Téléphone</label>
              <input type="tel" id="phone" name="phone" placeholder="+33 ...">
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label for="brand">Marque du camion *</label>
              <select id="brand" name="brand" required>
                <option value="">Sélectionner une marque</option>
                <?php foreach ($brandList as $b): ?>
                  <option value="<?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
                <option value="Autre">Autre</option>
              </select>
            </div>
            <div class="field">
              <label for="model">Modèle / Année</label>
              <input type="text" id="model" name="model" placeholder="Ex: FH4 2018">
            </div>
          </div>

          <div class="field">
            <label for="part">Pièce recherchée *</label>
            <input type="text" id="part" name="part" placeholder="Ex: phare avant gauche, filtre à huile..." required>
          </div>

          <div class="field">
            <label for="message">Détails (référence, quantité, etc.)</label>
            <textarea id="message" name="message" rows="4" placeholder="Décrivez votre besoin..."></textarea>
          </div>

          <p class="form-error" id="formError" aria-live="polite"></p>

          <button type="submit" class="btn btn-primary btn-full">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Envoyer la demande sur WhatsApp</span>
          </button>

          <p class="form-footnote"><i class="fa-solid fa-shield-halved"></i> Votre demande est enregistrée pour le suivi admin, puis WhatsApp s'ouvre.</p>
        </form>
      </div>
    </div>
  </section>
