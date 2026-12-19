/**
 * Raise Builder — Modern Backend UI Controller
 * Handles Light/Dark theme persistence, Sidebar Collapse/Mobile Drawer, and Quick Search (Ctrl+K).
 */
(function () {
  'use strict';

  const THEME_KEY = 'rb_backend_theme';
  const SIDEBAR_KEY = 'rb_sidebar_collapsed';

  function applyTheme(theme) {
    const normalized = theme === 'dark' ? 'dark' : 'light';
    const root = document.documentElement;
    root.setAttribute('data-theme', normalized);
    root.classList.toggle('theme-dark', normalized === 'dark');
    root.classList.toggle('theme-light', normalized === 'light');
    if (document.body) {
      document.body.classList.toggle('dark', normalized === 'dark');
    }

    const icon = document.getElementById('rbThemeIcon');
    const label = document.getElementById('rbThemeLabel');
    if (icon) {
      icon.className = normalized === 'dark' ? 'bx bx-sun' : 'bx bx-moon';
    }
    if (label) {
      label.textContent = normalized === 'dark' ? 'Light' : 'Dark';
    }

    try {
      localStorage.setItem(THEME_KEY, normalized);
    } catch (e) {}
  }

  function initThemeToggle() {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    applyTheme(current);

    const btn = document.getElementById('rbThemeToggle');
    if (btn && !btn.dataset.rbBound) {
      btn.dataset.rbBound = '1';
      btn.addEventListener('click', function () {
        const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        applyTheme(next);
      });
    }
  }

  function initSidebarControls() {
    const root = document.documentElement;
    const wrapper = document.querySelector('.layout-wrapper');
    const desktopBtn = document.getElementById('rbSidebarCollapseBtn');
    const mobileBtn = document.getElementById('rbMobileMenuBtn');
    const overlay = document.querySelector('.layout-overlay');

    try {
      if (window.innerWidth >= 1200 && localStorage.getItem(SIDEBAR_KEY) === '1') {
        root.classList.add('rb-sidebar-collapsed');
      }
    } catch (e) {}

    if (desktopBtn && !desktopBtn.dataset.rbBound) {
      desktopBtn.dataset.rbBound = '1';
      desktopBtn.addEventListener('click', function () {
        if (window.innerWidth < 1200) {
          root.classList.toggle('layout-menu-expanded');
          if (wrapper) wrapper.classList.toggle('layout-menu-expanded');
          return;
        }
        const collapsed = root.classList.toggle('rb-sidebar-collapsed');
        try {
          localStorage.setItem(SIDEBAR_KEY, collapsed ? '1' : '0');
        } catch (e) {}
      });
    }

    if (mobileBtn && !mobileBtn.dataset.rbBound) {
      mobileBtn.dataset.rbBound = '1';
      mobileBtn.addEventListener('click', function (e) {
        e.preventDefault();
        root.classList.toggle('layout-menu-expanded');
        if (wrapper) wrapper.classList.toggle('layout-menu-expanded');
      });
    }

    if (overlay && !overlay.dataset.rbBound) {
      overlay.dataset.rbBound = '1';
      overlay.addEventListener('click', function () {
        root.classList.remove('layout-menu-expanded');
        if (wrapper) wrapper.classList.remove('layout-menu-expanded');
      });
    }
  }

  function initQuickSearch() {
    const input = document.getElementById('rbQuickSearch');
    const dropdown = document.getElementById('rbQuickSearchDropdown');
    if (!input || !dropdown) return;

    function getNavItems() {
      const nodes = document.querySelectorAll('#layout-menu .menu-inner > li');
      const items = [];
      let currentSection = 'Navigation';

      nodes.forEach(function (li) {
        if (li.classList.contains('menu-header')) {
          const text = (li.textContent || '').replace(/\s+/g, ' ').trim();
          if (text) currentSection = text;
          return;
        }
        const links = li.querySelectorAll('a.menu-link[href]');
        links.forEach(function (link) {
          const href = link.getAttribute('href');
          if (!href || href === 'javascript:void(0);' || href === '#' || href.includes('/logout')) return;
          const text = (link.textContent || '').replace(/\s+/g, ' ').trim();
          if (!text) return;
          items.push({ text: text, href: href, group: currentSection });
        });
      });
      return items;
    }

    const navItems = getNavItems();

    function renderResults(query) {
      const q = (query || '').trim().toLowerCase();
      const matches = q
        ? navItems.filter(function (item) {
            return item.text.toLowerCase().includes(q) || item.group.toLowerCase().includes(q);
          })
        : navItems.slice(0, 8);

      if (!matches.length) {
        dropdown.innerHTML = '<div class="px-3 py-2 text-muted small">No matching pages found</div>';
        dropdown.classList.add('show');
        return;
      }

      dropdown.innerHTML = matches
        .slice(0, 10)
        .map(function (item) {
          return (
            '<a class="rb-search-item" href="' +
            item.href +
            '"><span>' +
            item.text +
            '</span><small>' +
            item.group +
            '</small></a>'
          );
        })
        .join('');
      dropdown.classList.add('show');
    }

    input.addEventListener('focus', function () {
      renderResults(input.value);
    });

    input.addEventListener('input', function () {
      renderResults(input.value);
    });

    document.addEventListener('click', function (e) {
      if (!input.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('show');
      }
    });

    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        input.focus();
        input.select();
      } else if (e.key === 'Escape') {
        dropdown.classList.remove('show');
        input.blur();
      }
    });
  }

  function normalizeLegacyCards() {
    const legacyCards = document.querySelectorAll(
      '.content-wrapper .card[style], .content-wrapper .card-shadow-primary[style], .content-wrapper .main-card[style]'
    );
    legacyCards.forEach(function (card) {
      const inlineBg = (card.style.background || card.style.backgroundColor || '').toLowerCase();
      if (
        inlineBg.includes('#fff') ||
        inlineBg.includes('white') ||
        inlineBg.includes('rgb(255, 255, 255)')
      ) {
        card.style.removeProperty('background');
        card.style.removeProperty('background-color');
      }
    });
  }

  function boot() {
    initThemeToggle();
    initSidebarControls();
    initQuickSearch();
    normalizeLegacyCards();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
