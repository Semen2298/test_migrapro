(function () {
  'use strict';

  const toggles = document.querySelectorAll('[data-menu-toggle]');
  const menu = document.getElementById('services-menu');
  let activeToggle = null;
  let mobileView = window.innerWidth <= 1100;

  if (!toggles.length || !menu) {
    return;
  }

  const closeMenu = () => {
    toggles.forEach((toggle) => {
      toggle.setAttribute('aria-expanded', 'false');

      const label = toggle.querySelector('.visually-hidden');
      if (label) {
        label.textContent = 'Открыть меню';
      }
    });

    menu.hidden = true;
  };

  const openMenu = (toggle) => {
    activeToggle = toggle;
    toggles.forEach((item) => item.setAttribute('aria-expanded', 'false'));
    toggle.setAttribute('aria-expanded', 'true');
    menu.hidden = false;

    const label = toggle.querySelector('.visually-hidden');
    if (label) {
      label.textContent = 'Закрыть меню';
    }
  };

  toggles.forEach((toggle) => {
    toggle.addEventListener('click', (event) => {
      event.preventDefault();

      if (toggle.getAttribute('aria-expanded') === 'true') {
        closeMenu();
      } else {
        openMenu(toggle);
      }
    });
  });

  menu.addEventListener('click', (event) => {
    if (event.target === menu || event.target.closest('a')) {
      closeMenu();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !menu.hidden) {
      closeMenu();
      activeToggle?.focus();
    }
  });

  document.addEventListener('click', (event) => {
    if (!menu.hidden && !menu.contains(event.target) && !event.target.closest('[data-menu-toggle]')) {
      closeMenu();
    }
  });

  window.addEventListener('resize', () => {
    const nextMobileView = window.innerWidth <= 1100;

    if (nextMobileView !== mobileView && !menu.hidden) {
      closeMenu();
    }

    mobileView = nextMobileView;
  });
})();
