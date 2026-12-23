  <!-- Footer -->
  <footer class="footer">
    <div class="container footer-inner">
      <div class="footer-brand-col">
        <a class="brand brand-footer" href="index.php#accueil">
          <span class="brand-mark">T<span class="amp">&</span>M</span>
          <span class="brand-name">Tunning <em>Parts</em></span>
        </a>
        <p class="footer-about">Votre spécialiste en pièces détachées pour poids lourds. Qualité, réactivité et expédition dans toute l'Europe.</p>
        <div class="footer-socials">
          <a class="social-link" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          <a class="social-link" href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a class="social-link" href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a class="social-link" href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Navigation</h4>
        <ul>
          <li><a href="index.php#accueil">Accueil</a></li>
          <li><a href="marques.php">Marques</a></li>
          <li><a href="catalogue.php">Catalogue</a></li>
          <li><a href="apropos.php">Pourquoi nous</a></li>
          <li><a href="devis.php">Demander un devis</a></li>
          <li><a href="faq.php">Livraison & FAQ</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Marques</h4>
        <ul>
          <?php foreach (array_slice($brandList, 0, 6) as $b): ?>
            <li><a href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode('Bonjour, je cherche une pièce pour ' . $b . '.'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Contact</h4>
        <ul class="footer-contact-list">
          <li><i class="fa-brands fa-whatsapp"></i> <a href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($whatsappNumberDisplay, ENT_QUOTES, 'UTF-8'); ?></a></li>
          <?php if (!empty($contactEmail)): ?>
            <li><i class="fa-solid fa-envelope"></i> <a href="mailto:<?php echo htmlspecialchars((string)$contactEmail, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars((string)$contactEmail, ENT_QUOTES, 'UTF-8'); ?></a></li>
          <?php endif; ?>
          <li><i class="fa-solid fa-location-dot"></i> <span><?php echo htmlspecialchars((string)($shippingZone ?? "Toute l'Europe"), ENT_QUOTES, 'UTF-8'); ?></span></li>
          <li><i class="fa-solid fa-truck"></i> <span>Pièces poids lourds multi-marques</span></li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>. Tous droits réservés.</p>
      <p class="footer-bottom-note">Conçu pour la performance.</p>
    </div>
  </footer>

  <!-- Floating WhatsApp -->
  <a class="wa-float" id="waFloat" href="<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo urlencode('Bonjour T&M Tunning Parts, je souhaite des informations.'); ?>" target="_blank" rel="noopener" aria-label="Contacter sur WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="wa-float-text">Besoin d'aide ?</span>
  </a>

  <!-- Back to top -->
  <button class="back-top" id="backTop" aria-label="Retour en haut">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

  <script>
    window.TM_CONFIG = {
      whatsappNumber: "<?php echo htmlspecialchars($whatsappNumber, ENT_QUOTES, 'UTF-8'); ?>",
      whatsappLink: "<?php echo htmlspecialchars($whatsappLink, ENT_QUOTES, 'UTF-8'); ?>"
    };
  </script>
  <script src="assets/js/main.js"></script>
  <?php if (!empty($pageScripts) && is_array($pageScripts)): ?>
    <?php foreach ($pageScripts as $jsFile): ?>
      <script src="<?php echo htmlspecialchars($jsFile, ENT_QUOTES, 'UTF-8'); ?>"></script>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
