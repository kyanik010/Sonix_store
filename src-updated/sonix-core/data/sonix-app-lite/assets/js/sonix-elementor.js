/* SONIX IPTV - Scoped Lazy Loading, Dimensions & Gallery Filter */
(function () {
  function enhanceSonixImages() {
    var belowFoldImgs = document.querySelectorAll(
      '.sonix-wp-poster-card img, .sonix-wp-spotlight-img img, .sonix-wp-closing-section img'
    );
    belowFoldImgs.forEach(function (img) {
      if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
      if (!img.hasAttribute('decoding')) img.setAttribute('decoding', 'async');
      if (!img.hasAttribute('width')) img.setAttribute('width', '800');
      if (!img.hasAttribute('height')) img.setAttribute('height', '1000');
    });

    var heroPoster = document.querySelector('.sonix-wp-hero-section .sonix-wp-hero-poster img');
    if (heroPoster) {
      heroPoster.setAttribute('loading', 'eager');
      heroPoster.setAttribute('fetchpriority', 'high');
      if (!heroPoster.hasAttribute('width')) heroPoster.setAttribute('width', '800');
      if (!heroPoster.hasAttribute('height')) heroPoster.setAttribute('height', '1000');
    }
  }

  function initSonixGalleryFilter() {
    var filterBar = document.querySelector('.sonix-wp-filter-bar');
    if (!filterBar || filterBar.dataset.sonixBound === '1') return;
    filterBar.dataset.sonixBound = '1';

    var buttons = filterBar.querySelectorAll('.sonix-wp-filter-btn');
    var cards = document.querySelectorAll('.sonix-wp-poster-card');

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var pillar = btn.getAttribute('data-pillar') || 'all';
        buttons.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');

        cards.forEach(function (card) {
          if (pillar === 'all' || card.classList.contains('sonix-pillar-' + pillar)) {
            card.classList.remove('sonix-is-hidden');
          } else {
            card.classList.add('sonix-is-hidden');
          }
        });
      });
    });
  }

  function boot() {
    enhanceSonixImages();
    initSonixGalleryFilter();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
