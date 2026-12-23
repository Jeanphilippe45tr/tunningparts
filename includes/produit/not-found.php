  <!-- Product Not Found -->
  <section class="section product-not-found">
    <div class="container">
      <div class="product-not-found-card reveal">
        <div class="product-not-found-icon"><i class="fa-solid fa-box-open"></i></div>
        <p class="eyebrow eyebrow-center"><span class="eyebrow-line"></span>Produit introuvable<span class="eyebrow-line"></span></p>
        <h1 class="section-title">Cette pièce n'est pas <span class="text-accent">disponible ici</span>.</h1>
        <p class="section-lead">Le lien est peut-être incorrect ou la pièce n'est pas encore dans le catalogue en ligne. Envoyez-nous votre demande sur WhatsApp, on vous aide à la trouver.</p>
        <div class="product-not-found-actions">
          <a class="btn btn-primary" href="<?php echo htmlspecialchars((string)($whatsappLink ?? ''), ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode("Bonjour, je cherche une pièce qui n'est pas sur le site. Pouvez-vous m'aider ?"); ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i><span>Demander sur WhatsApp</span>
          </a>
          <a class="btn btn-ghost" href="catalogue.php"><span>Retour au catalogue</span><i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </section>
