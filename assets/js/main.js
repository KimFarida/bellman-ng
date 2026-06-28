(function () {
  'use strict';

  // ── Dark mode toggle ───────────────────────────────────
  const themeToggle = document.getElementById('theme-toggle');
  const html        = document.documentElement;

  function applyThemeIcons(isDark) {
    if (!themeToggle) return;
    themeToggle.querySelector('.theme-toggle__icon--moon').style.display = isDark ? 'none'  : '';
    themeToggle.querySelector('.theme-toggle__icon--sun').style.display  = isDark ? ''      : 'none';
    themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
  }

  // Sync icons with current theme on load
  applyThemeIcons(html.getAttribute('data-theme') === 'dark');

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      const isDark = html.getAttribute('data-theme') === 'dark';
      const next   = isDark ? 'light' : 'dark';
      html.setAttribute('data-theme', next);
      localStorage.setItem('bellman-theme', next);
      applyThemeIcons(!isDark);
    });
  }

  // ── MENU drawer ────────────────────────────────────────
  const nav       = document.querySelector('.site-nav');
  const menuBtn   = document.getElementById('nav-menu-btn');
  const drawer    = document.getElementById('nav-drawer');

  if (menuBtn && drawer) {
    menuBtn.addEventListener('click', function () {
      const isOpen = drawer.classList.toggle('is-open');
      menuBtn.classList.toggle('is-active', isOpen);
      menuBtn.setAttribute('aria-expanded', isOpen);
      drawer.setAttribute('aria-hidden', !isOpen);
    });

    document.addEventListener('click', function (e) {
      if (drawer.classList.contains('is-open') && nav && !nav.contains(e.target)) {
        drawer.classList.remove('is-open');
        menuBtn.classList.remove('is-active');
        menuBtn.setAttribute('aria-expanded', 'false');
        drawer.setAttribute('aria-hidden', 'true');
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
        drawer.classList.remove('is-open');
        menuBtn.classList.remove('is-active');
        menuBtn.setAttribute('aria-expanded', 'false');
        drawer.setAttribute('aria-hidden', 'true');
        menuBtn.focus();
      }
    });
  }

  // ── Search toggle ──────────────────────────────────────
  const searchToggle = document.querySelector('.search-toggle');
  const searchForm   = document.getElementById('site-search');

  if (searchToggle && searchForm) {
    searchToggle.addEventListener('click', function () {
      const isOpen = searchForm.classList.toggle('is-open');
      searchToggle.setAttribute('aria-expanded', isOpen);
      if (isOpen) {
        const input = searchForm.querySelector('input[type="search"]');
        if (input) input.focus();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && searchForm.classList.contains('is-open')) {
        searchForm.classList.remove('is-open');
        searchToggle.setAttribute('aria-expanded', 'false');
        searchToggle.focus();
      }
    });
  }

  // ── Breaking news ticker — duplicate items for seamless loop ──
  const tickerList = document.querySelector('.breaking-ticker__list');

  if (tickerList) {
    const items    = tickerList.innerHTML;
    // Duplicate content so the CSS animation loops without a visible jump
    tickerList.innerHTML = items + items;
  }

  // ── Lazy-load images (native where supported) ──────────
  if ('loading' in HTMLImageElement.prototype) {
    document.querySelectorAll('img[data-src]').forEach(function (img) {
      img.src = img.dataset.src;
    });
  } else {
    // Fallback: IntersectionObserver polyfill path
    const observer = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          obs.unobserve(img);
        }
      });
    }, { rootMargin: '200px' });

    document.querySelectorAll('img[data-src]').forEach(function (img) {
      observer.observe(img);
    });
  }

  // ── Sticky article subheader ──────────────────────────
  const stickyBar      = document.querySelector('.sticky-article-bar');
  const articleTitle   = document.querySelector('.article-header__title');

  if (stickyBar && articleTitle && window.IntersectionObserver) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) {
          stickyBar.classList.add('is-visible');
        } else {
          stickyBar.classList.remove('is-visible');
        }
      });
    }, { rootMargin: '-60px 0px 0px 0px' });

    observer.observe(articleTitle);
  }

  // ── Sticky sidebar MPU ad ──────────────────────────────
  const sidebarAd = document.querySelector('.ad-slot--mpu');

  if (sidebarAd && window.innerWidth >= 1024) {
    const stickyOffset = 80; // below sticky nav

    window.addEventListener('scroll', function () {
      const sidebar = sidebarAd.closest('.sidebar');
      if (!sidebar) return;

      const sidebarRect  = sidebar.getBoundingClientRect();
      const adRect       = sidebarAd.getBoundingClientRect();
      const mainContent  = document.querySelector('.main-col');
      const mainBottom   = mainContent ? mainContent.getBoundingClientRect().bottom : Infinity;

      if (sidebarRect.top < stickyOffset && adRect.bottom < mainBottom) {
        sidebarAd.style.position = 'sticky';
        sidebarAd.style.top      = stickyOffset + 'px';
      } else {
        sidebarAd.style.position = '';
        sidebarAd.style.top      = '';
      }
    }, { passive: true });
  }

})();