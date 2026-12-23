const fs = require('fs');

function fixFile(file, replacements) {
  let s = fs.readFileSync(file, 'utf8');
  for (const [a,b] of replacements) s = s.split(a).join(b);
  fs.writeFileSync(file, s, 'utf8');
}

fixFile('C:/xampp/htdocs/tunningpart/includes/components/brand-card.php', [
  ['PiA"ces dActachAces', 'Pièces détachées'],
  ['Marque supportAce', 'Marque supportée'],
  ['Voir les piA"ces', 'Voir les pièces'],
  ["Bonjour, je cherche une piA\"ce pour camion ", "Bonjour, je cherche une pièce pour camion "],
]);

fixFile('C:/xampp/htdocs/tunningpart/includes/marques/grid.php', [
  ['SAclectionnez une marque pour voir les piA"ces disponibles dans le catalogue ou contactez-nous directement pour une recherche personnalisAce.', 'Sélectionnez une marque pour voir les pièces disponibles dans le catalogue ou contactez-nous directement pour une recherche personnalisée.'],
]);

console.log('ok');
