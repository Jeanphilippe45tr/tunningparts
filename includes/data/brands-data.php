<?php
// Shared brands data (DB-backed with static fallback)

$brandsData = [
    [
        'name' => 'Scania',
        'slug' => 'scania',
        'description' => 'Pièces pour camions Scania : carrosserie, éclairage, mécanique, freinage et accessoires cabine.',
        'image' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Carrosserie', 'Éclairage', 'Moteur', 'Cabine']
    ],
    [
        'name' => 'Volvo',
        'slug' => 'volvo',
        'description' => 'Pièces détachées Volvo FH/FM et plus. Solutions fiables pour la route et le long-courrier.',
        'image' => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Filtration', 'Freinage', 'Suspension', 'Éclairage']
    ],
    [
        'name' => 'Mercedes-Benz',
        'slug' => 'mercedes-benz',
        'description' => 'Pièces compatibles Mercedes-Benz Actros/Arocs. Performance et fiabilité pour les pros.',
        'image' => 'https://images.unsplash.com/photo-1631621907012-8e5f2e8a8b2d?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Actros', 'Freinage', 'Moteur', 'Carrosserie']
    ],
    [
        'name' => 'MAN',
        'slug' => 'man',
        'description' => 'Large sélection de pièces MAN TGX/TGS pour entretien, réparation et tuning camion.',
        'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['TGX/TGS', 'Rétroviseurs', 'Carrosserie', 'Électricité']
    ],
    [
        'name' => 'DAF',
        'slug' => 'daf',
        'description' => "Pièces pour DAF XF/CF : composants robustes pour réduire l'immobilisation de votre véhicule.",
        'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['XF/CF', 'Suspension', 'Cabine', 'Éclairage']
    ],
    [
        'name' => 'Renault Trucks',
        'slug' => 'renault-trucks',
        'description' => 'Pièces Renault Trucks T/C/K pour flottes et indépendants, avec expédition rapide en Europe.',
        'image' => 'https://images.unsplash.com/photo-1591768793355-74d04bb6608f?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Série T', 'Freinage', 'Moteur', 'Carrosserie']
    ],
    [
        'name' => 'Iveco',
        'slug' => 'iveco',
        'description' => 'Pièces Iveco Stralis/Daily Heavy et plus. Des références utiles pour entretien et réparation.',
        'image' => 'https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Stralis', 'Embrayage', 'Moteur', 'Filtration']
    ],
];

$brandImageByName = [];
foreach ($brandsData as $b) {
    $name = strtolower(trim((string)($b['name'] ?? '')));
    if ($name !== '') {
        $brandImageByName[$name] = (string)($b['image'] ?? '');
    }
}

try {
    $bootstrap = __DIR__ . '/../bootstrap.php';
    $brandsLib = __DIR__ . '/../lib/brands.php';
    if (is_file($bootstrap)) {
        require_once $bootstrap;
    }
    if (is_file($brandsLib)) {
        require_once $brandsLib;
    }

    if (function_exists('tm_brands_all') && function_exists('tm_brands_table_ready') && tm_brands_table_ready()) {
        $rows = tm_brands_all(true);
        if (!empty($rows)) {
            $mapped = [];
            foreach ($rows as $row) {
                $name = trim((string)($row['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $slug = trim((string)($row['slug'] ?? ''));
                if ($slug === '') {
                    $slug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
                }
                $key = strtolower($name);
                $fallbackImage = $brandImageByName[$key] ?? 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80';
                $logo = trim((string)($row['logo_path'] ?? ''));
                $image = $logo !== '' ? $logo : $fallbackImage; // root-relative path (uploads/brands/...)
                $mapped[] = [
                    'name' => $name,
                    'slug' => $slug,
                    'description' => 'Pièces détachées compatibles ' . $name . '. Demandez un devis rapide sur WhatsApp.',
                    'image' => $image,
                    'logo_path' => $logo,
                    'specialties' => ['Pièces détachées', 'Compatibilité vérifiée', 'Livraison Europe']
                ];
            }
            if (!empty($mapped)) {
                $brandsData = $mapped;
            }
        }
    }
} catch (Throwable $e) {
    // Keep static fallback.
}
