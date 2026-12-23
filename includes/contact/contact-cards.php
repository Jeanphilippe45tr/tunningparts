  <!-- Contact Methods -->
  <section class="section contact-methods">
    <div class="container">
      <div class="section-head section-head-center">
        <p class="eyebrow eyebrow-center"><span class="eyebrow-line"></span>Nous contacter<span class="eyebrow-line"></span></p>
        <h2 class="section-title">Simple. Direct. <span class="text-accent">Efficace</span>.</h2>
        <p class="section-lead">Le plus rapide : WhatsApp. Décrivez votre besoin (marque, modèle, pièce) et on s'occupe du reste.</p>
      </div>

      <div class="contact-methods-grid">
        <a class="contact-method-card reveal" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode('Bonjour T&M Tunning Parts, je souhaite un devis pour une pièce poids lourd.'); ?>" target="_blank" rel="noopener" style="--delay: 0s;">
          <div class="contact-method-icon"><i class="fa-brands fa-whatsapp"></i></div>
          <p class="contact-method-label">WhatsApp (recommandé)</p>
          <h3 class="contact-method-value"><?php echo htmlspecialchars($whatsappNumberDisplay, ENT_QUOTES, 'UTF-8'); ?></h3>
          <p class="contact-method-text">Cliquez pour ouvrir une conversation et recevoir votre devis rapidement.</p>
          <span class="contact-method-action">Démarrer la discussion <i class="fa-solid fa-arrow-right"></i></span>
        </a>

        <div class="contact-method-card reveal" style="--delay: 0.08s;">
          <div class="contact-method-icon"><i class="fa-solid fa-truck-fast"></i></div>
          <p class="contact-method-label">Zone de livraison</p>
          <h3 class="contact-method-value"><?php echo htmlspecialchars((string)($shippingZone ?? "Toute l'Europe"), ENT_QUOTES, 'UTF-8'); ?></h3>
          <p class="contact-method-text">France, Belgique, Allemagne, Espagne, Italie, Pays-Bas, Pologne et plus encore.</p>
          <span class="contact-method-action is-muted">Expédition rapide & suivie</span>
        </div>

        <div class="contact-method-card reveal" style="--delay: 0.16s;">
          <div class="contact-method-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
          <p class="contact-method-label">Spécialité</p>
          <h3 class="contact-method-value">Multi-marques</h3>
          <p class="contact-method-text">Scania, Volvo, Mercedes-Benz, MAN, DAF, Renault Trucks, Iveco et autres marques.</p>
          <span class="contact-method-action is-muted">Pièces détachées poids lourds</span>
        </div>
      </div>
    </div>
  </section>
