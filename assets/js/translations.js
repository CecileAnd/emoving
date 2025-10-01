document.addEventListener('DOMContentLoaded', () => {
  fetch(emovingData.jsonUrl)
    .then(res => res.json())
    .then(translations => {
      const lang = emovingData.lang;

      document.getElementById('help-question').textContent = translations[lang].help_question;
      document.getElementById('track-order').textContent = translations[lang].track_order;
      document.getElementById('cancel-order').textContent = translations[lang].cancel_order;
    })
    .catch(err => console.error('Erreur chargement des traductions:', err));
});
