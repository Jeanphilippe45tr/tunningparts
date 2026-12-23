  <!-- Product CTA -->
  <section class="section product-page-cta">
    <div class="container">
      <div class="product-cta-card reveal">
        <div>
          <p class="eyebrow"><span class="eyebrow-line"></span>Besoin d'aide pour choisir ?</p>
          <h2 class="section-title">On vérifie la <span class="text-accent">compatibilité</span> pour vous.</h2>
          <p class="section-lead">Envoyez votre marque, modèle, année et la référence de la pièce. Nous vous confirmons la bonne référence avant expédition.</p>
        </div>
        <div class="product-cta-actions">
          <a class="btn btn-primary" href="<?php echo htmlspecialchars((string)($whatsappLink ?? ''), ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode("Bonjour T&M Tunning Parts, j'ai besoin d'aide pour vérifier la compatibilité d'une pièce."); ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i><span>Parler à un expert</span>
          </a>
        </div>
      </div>
    </div>
  </section>
