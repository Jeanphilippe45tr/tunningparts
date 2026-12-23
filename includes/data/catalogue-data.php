<?php
// Shared catalogue data (static fallback for now; admin products can be wired later)

$catalogCategories = [
  [
    "slug" => "carrosserie-eclairage",
    "name" => "Carrosserie & Éclairage",
    "desc" => "Pare-chocs, calandres, phares, déflecteurs et accessoires extérieur pour un look puissant.",
    "image" => "https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=900&h=700&fit=crop&auto=format&q=80",
    "tag" => "Best-seller",
    "icon" => "fa-solid fa-truck-front"
  ],
  [
    "slug" => "moteur-mecanique",
    "name" => "Moteur & Mécanique",
    "desc" => "Filtres, courroies, embrayage, pièces moteur et composants fiables pour la route.",
    "image" => "https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=900&h=700&fit=crop&auto=format&q=80",
    "tag" => "Performance",
    "icon" => "fa-solid fa-gears"
  ],
  [
    "slug" => "freinage-suspension",
    "name" => "Freinage & Suspension",
    "desc" => "Disques, plaquettes, coussins d'air et suspension pour une sécurité maximale.",
    "image" => "https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=900&h=700&fit=crop&auto=format&q=80",
    "tag" => "Sécurité",
    "icon" => "fa-solid fa-compact-disc"
  ],
  [
    "slug" => "interieur-confort",
    "name" => "Intérieur & Confort",
    "desc" => "Sièges, tapis, accessoires cabine et équipements pour un confort premium.",
    "image" => "https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=900&h=700&fit=crop&auto=format&q=80",
    "tag" => "Confort",
    "icon" => "fa-solid fa-couch"
  ]
];

$catalogProducts = [
  [
    "name" => "Phare LED Scania Série R",
    "slug" => "phare-led-scania-serie-r",
    "brand" => "Scania",
    "category" => "Carrosserie & Éclairage",
    "category_slug" => "carrosserie-eclairage",
    "ref" => "TM-SCA-PL-001",
    "badge" => "Populaire",
    "image" => "https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80",
    "gallery" => [
      "https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80",
      "https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=1200&h=900&fit=crop&auto=format&q=80"
    ],
    "short_description" => "Phare LED haute performance pour Scania Série R, idéal pour remplacement ou upgrade.",
    "description" => "Phare LED compatible Scania Série R. Conçu pour offrir une excellente visibilité, une installation fiable et une finition adaptée aux usages intensifs poids lourds.",
    "features" => ["Éclairage LED puissant", "Montage compatible Série R", "Boîtier robuste", "Usage route longue distance"],
    "compatibility" => ["Scania Série R", "Modèles selon année/configuration"],
    "availability" => "Sur demande"
  ],
  [
    "name" => "Filtre à huile Volvo FH",
    "slug" => "filtre-a-huile-volvo-fh",
    "brand" => "Volvo",
    "category" => "Moteur & Mécanique",
    "category_slug" => "moteur-mecanique",
    "ref" => "TM-VOL-FH-204",
    "badge" => "Top vente",
    "image" => "https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=1200&h=900&fit=crop&auto=format&q=80",
    "gallery" => [
      "https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=1200&h=900&fit=crop&auto=format&q=80"
    ],
    "short_description" => "Filtre à huile pour Volvo FH, qualité fiable pour entretien moteur.",
    "description" => "Filtre à huile adapté aux applications Volvo FH. Recommandé pour un entretien régulier et une bonne protection du moteur.",
    "features" => ["Filtration efficace", "Adapté Volvo FH", "Entretien préventif", "Référence facile à demander"],
    "compatibility" => ["Volvo FH", "Selon motorisation"],
    "availability" => "Sur demande"
  ],
  [
    "name" => "Kit plaquettes frein MAN TGX",
    "slug" => "kit-plaquettes-frein-man-tgx",
    "brand" => "MAN",
    "category" => "Freinage & Suspension",
    "category_slug" => "freinage-suspension",
    "ref" => "TM-MAN-BR-319",
    "badge" => "Sécurité",
    "image" => "https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=1200&h=900&fit=crop&auto=format&q=80",
    "gallery" => [
      "https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=1200&h=900&fit=crop&auto=format&q=80"
    ],
    "short_description" => "Kit plaquettes de frein pour MAN TGX, performance et sécurité.",
    "description" => "Kit de plaquettes de frein pour MAN TGX, conçu pour un freinage stable et fiable en usage professionnel.",
    "features" => ["Freinage stable", "Usage intensif", "Compatibilité TGX", "Demande rapide sur WhatsApp"],
    "compatibility" => ["MAN TGX", "Vérification par référence recommandée"],
    "availability" => "Sur demande"
  ],
  [
    "name" => "Housse siège Mercedes Actros",
    "slug" => "housse-siege-mercedes-actros",
    "brand" => "Mercedes-Benz",
    "category" => "Intérieur & Confort",
    "category_slug" => "interieur-confort",
    "ref" => "TM-MB-IN-410",
    "badge" => "Confort",
    "image" => "https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1200&h=900&fit=crop&auto=format&q=80",
    "gallery" => [
      "https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1200&h=900&fit=crop&auto=format&q=80"
    ],
    "short_description" => "Housse de siège premium pour cabine Mercedes Actros.",
    "description" => "Housse de siège confortable et résistante pour améliorer l'intérieur cabine Mercedes Actros tout en protégeant l'assise d'origine.",
    "features" => ["Confort cabine", "Protection du siège", "Finition soignée", "Adaptée usage pro"],
    "compatibility" => ["Mercedes Actros", "Selon configuration siège"],
    "availability" => "Sur demande"
  ]
];

function tm_slugify_simple(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/i', '-', $value) ?? '';
    return trim($value, '-');
}

function tm_find_product_by_slug(array $products, string $slug): ?array
{
    $needle = tm_slugify_simple($slug);
    foreach ($products as $product) {
        $productSlug = (string)($product['slug'] ?? '');
        if ($productSlug !== '' && tm_slugify_simple($productSlug) === $needle) {
            return $product;
        }
    }
    return null;
}

function tm_find_product_by_ref(array $products, string $ref): ?array
{
    $needle = strtolower(trim($ref));
    if ($needle === '') {
        return null;
    }
    foreach ($products as $product) {
        $productRef = strtolower(trim((string)($product['ref'] ?? '')));
        if ($productRef !== '' && $productRef === $needle) {
            return $product;
        }
    }
    return null;
}
