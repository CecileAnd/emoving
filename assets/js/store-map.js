document.addEventListener('DOMContentLoaded', function () {
  const stores = window.emovingStores || [];
  const map = L.map('map').setView([46.8, 2.2], 6); // Centré sur la France

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
  }).addTo(map);

  stores.forEach(store => {
    if (!store.lat || !store.lng) return;

    const marker = L.marker([store.lat, store.lng]).addTo(map);
    marker.on('click', function () {
      const overlay = document.getElementById(`overlay-${store.slug}`);
      if (overlay) overlay.classList.add('visible');
    });
  });

  // Fermeture des overlays
  document.querySelectorAll('.close-overlay').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.closest('.store-overlay').classList.remove('visible');
    });
  });
});
