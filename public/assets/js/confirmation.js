document.addEventListener('DOMContentLoaded', function () {
  // --- Modale ---
  const modal     = document.getElementById('confirmModal');
  const modalMsg  = document.getElementById('modalMessage');
  const yesBtn    = document.getElementById('confirmYes');
  const noBtn     = document.getElementById('confirmNo');
  const overlay   = document.getElementById('modalOverlay');
  let currentForm = null;

  function openModal(text, form) {
    modalMsg.textContent = text;
    currentForm = form;
    modal.setAttribute('aria-hidden', 'false');
  }

  function closeModal() {
    modal.setAttribute('aria-hidden', 'true');
    currentForm = null;
  }

  yesBtn.addEventListener('click', function () {
    if (currentForm) currentForm.submit();
    closeModal();
  });
  noBtn.addEventListener('click', closeModal);
  overlay.addEventListener('click', closeModal);

  // Intercepter les formulaires de suppression
  document.querySelectorAll('form.confirm-delete').forEach(form => {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const nomInput = form.querySelector('input[name="nomActivite"]');
      const nom = nomInput ? nomInput.value : '';
      const text = nom
        ? `Voulez-vous vraiment supprimer  « ${nom} » ?`
        : 'Voulez-vous vraiment le/la supprimer ?';
      openModal(text, form);
    });
  });

  // --- Fermeture auto des alertes ---
  const alerts = document.querySelectorAll('.alert');
  if (alerts.length) {
    setTimeout(() => {
      alerts.forEach(a => {
        a.classList.add('fade-out');
        setTimeout(() => a.remove(), 300);
      });
    }, 4000);
  }

});