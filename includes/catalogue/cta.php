  <!-- Catalogue CTA -->
  <section class="section catalogue-cta-section">
    <div class="container">
      <div class="catalogue-cta-card reveal">
        <div class="catalogue-cta-copy">
          <p class="eyebrow"><span class="eyebrow-line"></span>Vous ne trouvez pas votre pièce ?</p>
          <h2 class="section-title">On s'occupe de la <span class="text-accent">trouver pour vous</span>.</h2>
          <p class="section-lead">Envoyez-nous la marque, le modèle, l'année et une photo ou référence de la pièce. Nous vous répondons rapidement sur WhatsApp.</p>
        </div>
        <div class="catalogue-cta-actions">
          <a class="btn btn-primary" href="<?php echo htmlspecialchars((string)($whatsappLink ?? ''), ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode("Bonjour, je cherche une pièce spécifique pour mon camion. Voici les détails : "); ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Envoyer ma demande</span>
          </a>
          <p class="catalogue-cta-note"><i class="fa-solid fa-clock"></i> Réponse rapide • Expédition Europe</p>
        </div>
      </div>
    </div>
  </section>
