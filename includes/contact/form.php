  <!-- Contact Form Section -->
  <section class="section contact-form-section" id="devis">
    <div class="container contact-grid">
      <div class="contact-copy reveal">
        <p class="eyebrow"><span class="eyebrow-line"></span>Demande de devis</p>
        <h2 class="section-title">Recevez une réponse <span class="text-accent">rapide</span>.</h2>
        <p class="section-lead">Remplissez ce formulaire : votre demande est enregistrée puis votre message WhatsApp est préparé automatiquement.</p>

        <div class="contact-points">
          <div class="contact-point">
            <div class="contact-point-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div>
              <h4>Demande claire</h4>
              <p>On reçoit directement les détails de votre pièce pour vous répondre plus vite.</p>
            </div>
          </div>
          <div class="contact-point">
            <div class="contact-point-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div>
              <h4>Gain de temps</h4>
              <p>Pas de compte à créer. Le formulaire ouvre WhatsApp avec les bonnes informations.</p>
            </div>
          </div>
          <div class="contact-point">
            <div class="contact-point-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div>
              <h4>Accompagnement pro</h4>
              <p>On vous aide à vérifier la compatibilité selon votre camion et votre besoin.</p>
            </div>
          </div>
        </div>

        <div class="contact-note">
          <i class="fa-solid fa-circle-info"></i>
          <p>Pour un devis précis, indiquez si possible : <strong>marque</strong>, <strong>modèle</strong>, <strong>année</strong>, <strong>référence pièce</strong> et <strong>quantité</strong>.</p>
        </div>
      </div>

      <div class="contact-form-wrap reveal">
        <form class="order-form" id="orderForm" novalidate>
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($tmCsrfToken ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="source_page" value="contact">
          <div class="form-head">
            <h3>Demande rapide</h3>
            <p>Votre demande sera envoyée à l'admin et sur WhatsApp.</p>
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
