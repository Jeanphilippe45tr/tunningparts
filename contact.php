<?php
require_once __DIR__ . '/config/site.php';

$activePage = 'Contact';
$pageTitle = $siteName . " | Contact & Devis WhatsApp";
$pageDescription = "Contactez T&M Tunning Parts pour vos pièces détachées poids lourds. Devis rapide via WhatsApp, expédition dans toute l'Europe.";
$pageCss = ['assets/css/pages/contact.css'];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/contact/hero.php';
require __DIR__ . '/includes/contact/contact-cards.php';
require __DIR__ . '/includes/contact/form.php';
require __DIR__ . '/includes/contact/faq.php';
require __DIR__ . '/includes/footer.php';
