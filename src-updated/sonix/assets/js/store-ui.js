(function () {
  'use strict';

  var THEME_KEY = 'sonix_store_theme';

  if (window.AOS && typeof window.AOS.init === 'function') {
    var isElEditor = document.body && document.body.classList.contains('elementor-editor-active');
    window.AOS.init({ once: true, duration: 650, offset: 60, disable: isElEditor });

    var bindAosElementorHook = function () {
      if (!window.elementorFrontend || !window.elementorFrontend.hooks || typeof window.elementorFrontend.hooks.addAction !== 'function') {
        return;
      }
      if (window.__sonixAosElementorBound) return;
      window.__sonixAosElementorBound = true;
      window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
        if (document.body && document.body.classList.contains('elementor-editor-active') && $scope && $scope[0]) {
          $scope[0].querySelectorAll('[data-aos]').forEach(function (el) {
            el.classList.add('aos-init', 'aos-animate');
          });
        }
        if (window.AOS && typeof window.AOS.refreshHard === 'function') {
          window.AOS.refreshHard();
        }
      });
    };

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      bindAosElementorHook();
    } else {
      if (window.jQuery) {
        window.jQuery(window).on('elementor/frontend/init', bindAosElementorHook);
      }
      window.addEventListener('elementor/frontend/init', bindAosElementorHook);
    }
  }

  var DEFAULT_THEME = document.documentElement.getAttribute('data-theme') || 'official-white';

  function updateDrawerThemeLabel() {
    var label = document.getElementById('drawerThemeLabel');
    if (!label) return;
    var current = localStorage.getItem(THEME_KEY) || DEFAULT_THEME;
    label.textContent = current === 'dark-luxury' ? 'الثيم الأبيض الرسمي' : 'الثيم الليلي الفاخر';
  }

  window.closeThemeDropdown = function () {
    var td = document.getElementById('themeDropdown');
    if (td) td.classList.remove('open');
  };

  window.toggleThemeDropdown = function () {
    var td = document.getElementById('themeDropdown');
    if (td) td.classList.toggle('open');
  };

  window.applyTheme = function (theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
    document.querySelectorAll('.theme-option').forEach(function (el) {
      var isActive = el.dataset.theme === theme;
      el.classList.toggle('active', isActive);
      var themeCheck = el.querySelector('.theme-check');
      if (themeCheck) themeCheck.style.display = isActive ? 'block' : 'none';
    });
    updateDrawerThemeLabel();
    window.closeThemeDropdown();
  };

  window.toggleQuickTheme = function () {
    var current = localStorage.getItem(THEME_KEY) || DEFAULT_THEME;
    var next = current === 'dark-luxury' ? 'official-white' : 'dark-luxury';
    window.applyTheme(next);
  };

  var savedTheme = localStorage.getItem(THEME_KEY) || DEFAULT_THEME;
  if (savedTheme !== 'dark-luxury' && savedTheme !== 'official-white') {
    savedTheme = 'official-white';
  }
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateDrawerThemeLabel();

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.theme-switcher')) window.closeThemeDropdown();
  });

  var backToTopBtn = document.getElementById('backToTop');
  var navbar = document.getElementById('mainNavbar');
  window.addEventListener('scroll', function () {
    if (backToTopBtn) {
      backToTopBtn.classList.toggle('visible', window.scrollY > 250);
    }
    if (navbar) {
      navbar.style.boxShadow = window.scrollY > 50 ? '0 4px 30px rgba(0,0,0,0.4)' : '';
    }
  }, { passive: true });

  function notifyToast(msg) {
    if (typeof window.showStoreToast === 'function') {
      window.showStoreToast(msg);
    }
  }

  function fallbackCopyText(text, successMsg) {
    var temp = document.createElement('textarea');
    temp.value = text;
    temp.style.position = 'fixed';
    temp.style.opacity = '0';
    document.body.appendChild(temp);
    temp.select();
    try {
      document.execCommand('copy');
      notifyToast(successMsg);
    } catch (e) {}
    document.body.removeChild(temp);
  }

  window.copyDownloaderCode = function (code, event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
    if (!code) return;
    var msg = 'تم نسخ كود الداونلودر: ' + code + ' بنجاح! 📋';
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(function () {
        notifyToast(msg);
      }).catch(function () {
        fallbackCopyText(code, msg);
      });
    } else {
      fallbackCopyText(code, msg);
    }
  };

  window.copyCouponCode = function (code) {
    if (!code) return;
    var msg = 'تم نسخ كود الخصم (' + code + ') بنجاح! 🏷️';
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(function () {
        notifyToast(msg);
      }).catch(function () {
        fallbackCopyText(code, msg);
      });
    } else {
      fallbackCopyText(code, msg);
    }
  };

  window.toggleFaq = function (btn) {
    var item = btn && btn.closest ? btn.closest('.faq-item') : null;
    if (!item) return;
    var wasActive = item.classList.contains('active');
    document.querySelectorAll('.faq-item').forEach(function (i) {
      i.classList.remove('active');
    });
    if (!wasActive) {
      item.classList.add('active');
    }
  };

  window.handleContactFormSubmit = function (form, event) {
    if (event) event.preventDefault();
    notifyToast('تم استلام رسالتك بنجاح! سيتم مراجعة رسالتك من فريق SONIX.');
    if (form && typeof form.reset === 'function') form.reset();
    return false;
  };

  window.googleTranslateElementInit = function () {
    if (window.google && window.google.translate && window.google.translate.TranslateElement) {
      new window.google.translate.TranslateElement({
        pageLanguage: 'ar',
        includedLanguages: 'ar,en',
        autoDisplay: false
      }, 'google_translate_element');
    }
  };

  window.clearTranslateCookies = function () {
    var hostname = window.location.hostname;
    document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
    document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=' + hostname + ';';
    var parts = hostname.split('.');
    if (parts.length >= 2) {
      var rootDomain = '.' + parts.slice(-2).join('.');
      document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=' + rootDomain + ';';
    }
  };

  window.toggleLanguage = function () {
    var currentLang = localStorage.getItem('site_lang') || 'ar';
    var nextLang = currentLang === 'ar' ? 'en' : 'ar';
    localStorage.setItem('site_lang', nextLang);

    if (nextLang === 'en') {
      document.documentElement.setAttribute('dir', 'ltr');
      document.documentElement.setAttribute('lang', 'en');
      document.documentElement.classList.add('lang-en');
      document.cookie = 'googtrans=/ar/en; path=/;';
    } else {
      document.documentElement.setAttribute('dir', 'rtl');
      document.documentElement.setAttribute('lang', 'ar');
      document.documentElement.classList.remove('lang-en');
      window.clearTranslateCookies();
    }
    window.location.reload();
  };

  document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
      document.querySelectorAll('.alert-box').forEach(function (el) {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(function () { el.remove(); }, 500);
      });
    }, 5000);

    var label = document.getElementById('langBtnText');
    if (label) {
      var lang = localStorage.getItem('site_lang') || 'ar';
      label.textContent = lang === 'en' ? 'عربي' : 'EN';
    }
  });

  // 3D Product Card Hover Tilt
  (function () {
    var supportsHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!supportsHover || reducedMotion) return;

    var activeCard = null;
    var rafId = null;
    var lastEvent = null;
    var maxTilt = 5.5;

    function resetCard(card) {
      if (!card) return;
      card.classList.remove('is-3d-tilting');
      card.style.setProperty('--rx', '0deg');
      card.style.setProperty('--ry', '0deg');
      card.style.setProperty('--gx', '50%');
      card.style.setProperty('--gy', '50%');
    }

    function updateTilt() {
      rafId = null;
      if (!activeCard || !lastEvent) return;

      var rect = activeCard.getBoundingClientRect();
      if (rect.width === 0 || rect.height === 0) return;

      var x = Math.max(0, Math.min(1, (lastEvent.clientX - rect.left) / rect.width));
      var y = Math.max(0, Math.min(1, (lastEvent.clientY - rect.top) / rect.height));

      var rotateY = ((x - 0.5) * 2 * maxTilt).toFixed(2);
      var rotateX = ((0.5 - y) * 2 * maxTilt).toFixed(2);

      activeCard.classList.add('is-3d-tilting');
      activeCard.style.setProperty('--rx', rotateX + 'deg');
      activeCard.style.setProperty('--ry', rotateY + 'deg');
      activeCard.style.setProperty('--gx', (x * 100).toFixed(1) + '%');
      activeCard.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
    }

    document.addEventListener('pointermove', function (e) {
      if (e.pointerType && e.pointerType !== 'mouse') return;
      var card = e.target && e.target.closest ? e.target.closest('.creative-prod-card') : null;
      if (activeCard && activeCard !== card) resetCard(activeCard);
      activeCard = card;
      if (!activeCard) return;
      lastEvent = e;
      if (!rafId) rafId = window.requestAnimationFrame(updateTilt);
    }, { passive: true });

    document.addEventListener('pointerout', function (e) {
      if (!activeCard) return;
      var toCard = e.relatedTarget && e.relatedTarget.closest ? e.relatedTarget.closest('.creative-prod-card') : null;
      if (toCard !== activeCard) {
        resetCard(activeCard);
        activeCard = null;
      }
    }, { passive: true });
  })();
})();
