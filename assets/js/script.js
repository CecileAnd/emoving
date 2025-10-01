document.querySelectorAll('.store-marker').forEach(marker => {
  marker.addEventListener('click', () => {
    const storeId = marker.dataset.store;
    const overlay = document.getElementById(`overlay-${storeId}`);
    if (overlay) overlay.classList.add('active');
  });
});

document.querySelectorAll('.close-overlay').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.closest('.store-overlay').classList.remove('active');
  });
});
