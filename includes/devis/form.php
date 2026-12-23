<?php
$prefillPart = $prefillPart ?? '';
$prefillBrand = $prefillBrand ?? '';
?>
  <!-- Quote Form Section -->
  <section class="section quote-form-section" id="demande-devis">
    <div class="container quote-grid">
      <div class="quote-copy reveal">
        <p class="eyebrow"><span class="eyebrow-line"></span>Votre demande</p>
        <h2 class="section-title">Dites-nous ce qu'il vous faut.</h2>
        <p class="section-lead">Plus votre demande est précise, plus notre réponse sera rapide. Ajoutez la marque, le modèle, l'année et la référence si vous l'avez.</p>

        <div class="quote-steps-mini">
          <div class="quote-step-mini">
            <span class="quote-step-mini-num">1</span>
            <div>
              <h4>Vous remplissez la demande</h4>
              <p>Marque, modèle, pièce recherchée et détails utiles.</p>
            </div>
          </div>
          <div class="quote-step-mini">
            <span class="quote-step-mini-num">2</span>
            <div>
              <h4>La demande est enregistrée</h4>
              <p>Votre demande arrive dans l'espace admin pour le suivi.</p>
            </div>
          </div>
          <div class="quote-step-mini">
            <span class="quote-step-mini-num">3</span>
            <div>
              <h4>WhatsApp s'ouvre</h4>
              <p>Le message est prêt à envoyer pour une réponse rapide.</p>
            </div>
          </div>
        </div>

        <div class="quote-side-card">
          <div class="quote-side-card-icon"><i class="fa-solid fa-circle-info"></i></div>
          <div>
            <strong>Astuce pour un devis précis</strong>
            <p>Ajoutez une photo, une référence OEM, ou le numéro VIN si possible dans le message WhatsApp après ouverture.</p>
          </div>
        </div>

        <div class="quote-direct">
          <p>Vous préférez écrire directement ?</p>
          <a class="quote-direct-link" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode('Bonjour T&M Tunning Parts, je souhaite un devis pour une pièce camion.'); ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Ouvrir WhatsApp maintenant</span>
          </a>
        </div>
      </div>

      <div class="contact-form-wrap reveal">
        <form class="order-form" id="quoteForm" novalidate>
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($tmCsrfToken ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="source_page" value="devis">
          <div class="form-head">
            <h3>Formulaire de devis</h3>
            <p>Enregistré côté admin + envoi rapide via WhatsApp.</p>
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
                  <option value="<?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (strtolower($prefillBrand) === strtolower($b)) ? 'selected' : ''; ?>><?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
                <option value="Autre" <?php echo ($prefillBrand !== '' && !in_array($prefillBrand, $brandList, true)) ? 'selected' : ''; ?>>Autre</option>
              </select>
            </div>
            <div class="field">
              <label for="model">Modèle / Année</label>
              <input type="text" id="model" name="model" placeholder="Ex: FH4 2018">
            </div>
          </div>

          <div class="field">
            <label for="part">Pièce recherchée *</label>
            <input type="text" id="part" name="part" placeholder="Ex: phare avant gauche, filtre à huile..." value="<?php echo htmlspecialchars($prefillPart, ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>

          <div class="form-row">
            <div class="field">
              <label for="quantity">Quantité</label>
              <input type="text" id="quantity" name="quantity" placeholder="Ex: 1, 2, 4...">
            </div>
            <div class="field">
              <label for="country">Pays de livraison</label>
              <input type="text" id="country" name="country" placeholder="Ex: France, Belgique...">
            </div>
          </div>

          <div class="field">
            <label for="message">Détails (référence, VIN, remarque)</label>
            <textarea id="message" name="message" rows="4" placeholder="Décrivez votre besoin..."></textarea>
          </div>

          <p class="form-error" id="formError" aria-live="polite"></p>

          <button type="submit" class="btn btn-primary btn-full">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Envoyer ma demande de devis</span>
          </button>

          <p class="form-footnote"><i class="fa-solid fa-shield-halved"></i> Votre demande est enregistrée pour le suivi admin, puis WhatsApp s'ouvre.</p>
        </form>
      </div>
    </div>
  </section>
