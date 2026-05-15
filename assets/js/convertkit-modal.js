(() => {
  const modal = document.querySelector("[data-convertkit-modal]");
  if (!modal) return;

  const triggers = document.querySelectorAll("[data-open-convertkit-modal]");
  const closers = modal.querySelectorAll("[data-convertkit-modal-close]");
  const body = document.body;

  const openModal = () => {
    modal.hidden = false;
    modal.setAttribute("aria-hidden", "false");
    body.classList.add("has-convertkit-modal-open");
  };

  const closeModal = () => {
    modal.hidden = true;
    modal.setAttribute("aria-hidden", "true");
    body.classList.remove("has-convertkit-modal-open");
  };

  triggers.forEach((trigger) => {
    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      openModal();
    });
  });

  closers.forEach((closer) => {
    closer.addEventListener("click", closeModal);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !modal.hidden) {
      closeModal();
    }
  });
})();
