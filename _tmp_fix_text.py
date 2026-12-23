# -*- coding: utf-8 -*-
from pathlib import Path

# fix brand-card.php
p = Path(r'C:\xampp\htdocs\tunningpart\includes\components\brand-card.php')
s = p.read_text(encoding='utf-8', errors='ignore')
repls = {
    'PiA"ces dActachAces': 'Pièces détachées',
    'Marque supportAce': 'Marque supportée',
    'Voir les piA"ces': 'Voir les pièces',
    "cherche une piA\"ce pour camion": "cherche une pièce pour camion",
    "piA\"ce": "pièce",
}
for a,b in repls.items():
    s = s.replace(a,b)
p.write_text(s, encoding='utf-8')

# fix marques grid
p = Path(r'C:\xampp\htdocs\tunningpart\includes\marques\grid.php')
s = p.read_text(encoding='utf-8', errors='ignore')
s = s.replace('SAclectionnez une marque pour voir les piA"ces disponibles dans le catalogue ou contactez-nous directement pour une recherche personnalisAce.',
              'Sélectionnez une marque pour voir les pièces disponibles dans le catalogue ou contactez-nous directement pour une recherche personnalisée.')
p.write_text(s, encoding='utf-8')
print('ok')
