// Ouvrir l'overlay
function openOverlay(id) {
  const overlay = document.getElementById(id);
  if (overlay) {
    overlay.classList.add('active');
  }
}

// Fermer l'overlay
function closeOverlay(id) {
  const overlay = document.getElementById(id);
  if (overlay) {
    overlay.classList.remove('active');
  }
}

// Exemple d’utilisation :
// Quand tu veux ouvrir l'overlay Orléans, appelle
openOverlay('overlay-orleans');
