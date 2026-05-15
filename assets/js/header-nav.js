(() => {
  const header = document.querySelector(".site-header");
  if (!header) return;

  const mqDesktop = window.matchMedia("(min-width: 768px)");
  const backdrop = header.querySelector("[data-nav-dropdown-backdrop]");
  const dropdownRoots = () =>
    header.querySelectorAll(".nav-dropdown.menu-item-has-children");

  const setBackdrop = (show) => {
    if (!backdrop) return;
    if (!mqDesktop.matches) {
      backdrop.hidden = true;
      backdrop.classList.remove("is-active");
      backdrop.removeAttribute("tabindex");
      return;
    }
    backdrop.hidden = !show;
    backdrop.classList.toggle("is-active", show);
    if (show) {
      backdrop.setAttribute("tabindex", "-1");
    } else {
      backdrop.removeAttribute("tabindex");
    }
  };

  const closeAllDropdowns = () => {
    dropdownRoots().forEach((li) => {
      li.classList.remove("is-open");
      const btn = li.querySelector("[data-nav-dropdown-toggle]");
      if (btn) btn.setAttribute("aria-expanded", "false");
    });
    setBackdrop(false);
  };

  const openDropdown = (li) => {
    closeAllDropdowns();
    li.classList.add("is-open");
    const btn = li.querySelector("[data-nav-dropdown-toggle]");
    if (btn) btn.setAttribute("aria-expanded", "true");
    if (mqDesktop.matches) setBackdrop(true);
  };

  const toggleDropdown = (li) => {
    const isOpen = li.classList.contains("is-open");
    if (isOpen) {
      closeAllDropdowns();
    } else {
      openDropdown(li);
    }
  };

  // Mobile menu hamburger
  const menuToggle = header.querySelector("[data-menu-toggle]");
  const mobileMenu = header.querySelector("[data-mobile-menu]");
  const iconMenu = menuToggle?.querySelector(".icon-menu");
  const iconClose = menuToggle?.querySelector(".icon-close");

  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener("click", () => {
      const expanded = menuToggle.getAttribute("aria-expanded") === "true";
      menuToggle.setAttribute("aria-expanded", expanded ? "false" : "true");
      mobileMenu.style.display = expanded ? "none" : "block";
      if (iconMenu && iconClose) {
        iconMenu.style.display = expanded ? "" : "none";
        iconClose.style.display = expanded ? "none" : "";
      }
      if (expanded) {
        closeAllDropdowns();
      }
    });
  }

  // Nav dropdown toggles (desktop + mobile inline submenus)
  header.querySelectorAll("[data-nav-dropdown-toggle]").forEach((button) => {
    button.addEventListener("click", (event) => {
      event.preventDefault();
      event.stopPropagation();
      const li = button.closest(".nav-dropdown");
      if (!li) return;
      toggleDropdown(li);
    });
  });

  if (backdrop) {
    backdrop.addEventListener("click", () => {
      closeAllDropdowns();
    });
  }

  header.addEventListener("click", (event) => {
    const link = event.target.closest?.("a.nav-dropdown__item");
    if (link && header.contains(link)) {
      closeAllDropdowns();
    }
  });

  document.addEventListener("click", (event) => {
    if (!mqDesktop.matches) return;
    const t = event.target;
    if (!(t instanceof Node)) return;
    if (header.contains(t) && t.closest?.(".nav-dropdown")) {
      return;
    }
    if (backdrop && t === backdrop) return;
    closeAllDropdowns();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeAllDropdowns();
    }
  });

  mqDesktop.addEventListener("change", () => {
    if (!mqDesktop.matches) {
      setBackdrop(false);
    }
  });
})();
