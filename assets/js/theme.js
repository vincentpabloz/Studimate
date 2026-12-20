(() => {
  const storageKey = 'studimate-theme';
  const paletteStorageKey = 'studimate-palette';
  const palettes = ['blue', 'lavender', 'mint', 'peach', 'rose'];
  const root = document.documentElement;

  function getSavedTheme() {
    try {
      return localStorage.getItem(storageKey);
    } catch (error) {
      return null;
    }
  }

  function applyTheme(theme) {
    const isDark = theme === 'dark';
    if (isDark) {
      root.dataset.theme = 'dark';
    } else {
      delete root.dataset.theme;
    }

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      const label = isDark ? 'Light mode' : 'Dark mode';
      button.setAttribute('aria-label', `Switch to ${label.toLowerCase()}`);
      button.setAttribute('title', `Switch to ${label.toLowerCase()}`);
      button.setAttribute('aria-pressed', String(isDark));

      const icon = button.querySelector('[data-theme-icon]');
      if (icon) {
        icon.textContent = isDark ? '☀' : '☾';
      }

      const text = button.querySelector('[data-theme-label]');
      if (text) {
        text.textContent = label;
      }
    });
  }

  function getSavedPalette() {
    try {
      const palette = localStorage.getItem(paletteStorageKey);
      return palettes.includes(palette) ? palette : 'lavender';
    } catch (error) {
      return 'lavender';
    }
  }

  function applyPalette(palette) {
    const selectedPalette = palettes.includes(palette) ? palette : 'lavender';
    root.dataset.palette = selectedPalette;
    document.querySelectorAll('[data-theme-palette]').forEach((button) => {
      button.setAttribute('aria-pressed', String(button.dataset.themePalette === selectedPalette));
    });
  }

  applyTheme(getSavedTheme());
  applyPalette(getSavedPalette());

  function initializeThemeToggles() {
    applyTheme(root.dataset.theme);
    applyPalette(getSavedPalette());
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      button.addEventListener('click', () => {
        const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(theme);
        try {
          localStorage.setItem(storageKey, theme);
        } catch (error) {
          // The current page still changes theme when storage is unavailable.
        }
      });
    });
    document.querySelectorAll('[data-theme-palette]').forEach((button) => {
      button.addEventListener('click', () => {
        const palette = button.dataset.themePalette;
        if (!palettes.includes(palette)) return;
        applyPalette(palette);
        try {
          localStorage.setItem(paletteStorageKey, palette);
        } catch (error) {
          // The current page still changes palette when storage is unavailable.
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeThemeToggles, { once: true });
  } else {
    initializeThemeToggles();
  }
})();
