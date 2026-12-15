(function ($) {
  'use strict';

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  window.showStoreToast = function (msg) {
    var toast = document.getElementById('storeToastContainer');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'storeToastContainer';
      toast.className = 'store-toast-container';
      document.body.appendChild(toast);
    }
    toast.innerHTML = '<i class="fas fa-check-circle" style="color:#10B981; font-size:18px;"></i> <span>' + escapeHtml(msg) + '</span>';
    toast.classList.add('show');
    clearTimeout(window.storeToastTimer);
    window.storeToastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 3200);
  };

  window.toggleNavSearch = function (forceState) {
    var dropdown = document.getElementById('navSearchDropdown');
    var btn = document.getElementById('navSearchToggleBtn');
    var input = document.getElementById('dropdownNavSearchInput');
    if (!dropdown) return;
    var isOpen = dropdown.classList.contains('open');
    var shouldOpen = typeof forceState === 'boolean' ? forceState : !isOpen;
    if (shouldOpen) {
      dropdown.classList.add('open');
      if (btn) btn.classList.add('active');
      setTimeout(function () { if (input) input.focus(); }, 150);
    } else {
      dropdown.classList.remove('open');
      if (btn) btn.classList.remove('active');
    }
  };

  window.openMobileDrawer = function () {
    var drawer = document.getElementById('mobileMenuDrawer');
    var overlay = document.getElementById('mobileMenuOverlay');
    if (drawer && overlay) {
      drawer.classList.add('active');
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeMobileDrawer = function () {
    var drawer = document.getElementById('mobileMenuDrawer');
    var overlay = document.getElementById('mobileMenuOverlay');
    if (drawer && overlay) {
      drawer.classList.remove('active');
      overlay.classList.remove('active');
      document.body.style.overflow = '';
    }
  };

  window.closeLiveReviewPopup = function () {
    var popup = document.getElementById('liveReviewPopup');
    if (popup) popup.classList.remove('active');
  };

  // Activation Guide Tabs + Hash Deep-Linking (#receiver, #lg-samsung, ...)
  window.switchGuideTab = function (target) {
    if (!target) return;
    var cards = document.querySelectorAll('.act-device-card');
    var panels = document.querySelectorAll('.act-panel');
    var targetPanel = document.getElementById('panel-' + target);
    if (!targetPanel) return;

    cards.forEach(function (c) {
      c.classList.toggle('active', c.getAttribute('data-target') === target);
    });
    panels.forEach(function (p) {
      p.classList.toggle('active', p.id === 'panel-' + target);
    });
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      window.closeMobileDrawer();
      window.toggleNavSearch(false);
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    // Support hash navigation on Activation Guide page
    if (window.location.hash && document.querySelector('.act-guide-wrap')) {
      var target = window.location.hash.replace('#', '');
      window.switchGuideTab(target);
    }

    // Subtle Live Review Popup reveal on homepage
    var popup = document.getElementById('liveReviewPopup');
    if (popup) {
      setTimeout(function () {
        popup.classList.add('active');
      }, 3500);
    }
  });
})(jQuery);
