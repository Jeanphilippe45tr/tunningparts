<?php
// Shared brands data for the public site.
// Uses DB table `brands` when available, with static fallback.

$brandsData = [
    [
        'name' => 'Scania',
        'slug' => 'scania',
        'description' => 'Pièces compatibles Scania pour la route, le chantier et le long trajet. Demandez votre référence sur WhatsApp.',
        'image' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Carrosserie', 'Éclairage', 'Freinage', 'Moteur']
    ],
    [
        'name' => 'Volvo',
        'slug' => 'volvo',
        'description' => 'Solutions fiables pour camions Volvo : entretien, mécanique, cabine et accessoires.',
        'image' => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Moteur', 'Suspension', 'Filtres', 'Cabine']
    ],
    [
        'name' => 'Mercedes-Benz',
        'slug' => 'mercedes-benz',
        'description' => 'Pièces pour Mercedes Actros/Arocs et autres modèles. Réponse rapide sur disponibilité.',
        'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Actros', 'Arocs', 'Électricité', 'Transmission']
    ],
    [
        'name' => 'MAN',
        'slug' => 'man',
        'description' => 'Composants robustes pour MAN TGX/TGS. Qualité pro pour usage intensif.',
        'image' => 'https://images.unsplash.com/photo-1501700493788-fa1a4fc9fe62?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['TGX/TGS', 'Freinage', 'Refroidissement', 'Carrosserie']
    ],
    [
        'name' => 'DAF',
        'slug' => 'daf',
        'description' => 'Pièces DAF pour garder votre flotte opérationnelle avec un bon rapport qualité/prix.',
        'image' => 'https://images.unsplash.com/photo-1492168732976-2676c584c675?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['XF/CF', 'Embrayage', 'Éclairage', 'Filtration']
    ],
    [
        'name' => 'Renault Trucks',
        'slug' => 'renault-trucks',
        'description' => 'Pièces détachées Renault Trucks pour maintenance, réparation et tuning poids lourd.',
        'image' => 'https://images.unsplash.com/photo-1605705658744-45f0fe8f9663?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['T-Series', 'Cabine', 'Mécanique', 'Accessoires']
    ],
    [
        'name' => 'Iveco',
        'slug' => 'iveco',
        'description' => 'Large choix de pièces Iveco. Envoyez la référence ou une photo pour identification rapide.',
        'image' => 'https://images.unsplash.com/photo-1591768793355-74d04bb6608f?w=1200&h=900&fit=crop&auto=format&q=80',
        'specialties' => ['Daily/Stralis', 'Moteur', 'Éclairage', 'Freinage']
    ],
];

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
