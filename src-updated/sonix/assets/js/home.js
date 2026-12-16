(function () {
  'use strict';

  function animateCounter(el, target) {
    var start = 0;
    var duration = 2000;
    var step = target / (duration / 16);
    var timer = setInterval(function () {
      start += step;
      if (start >= target) {
        start = target;
        clearInterval(timer);
      }
      var suffix = el.querySelector('span');
      if (suffix && el.childNodes[0]) {
        el.childNodes[0].textContent = String(Math.floor(start));
      }
    }, 16);
  }

  function initCounters(scope) {
    var root = scope && scope.querySelectorAll ? scope : document;
    var targets = root.querySelectorAll('[data-target]');
    if (!targets.length || typeof IntersectionObserver === 'undefined') return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          var target = parseInt(el.dataset.target, 10);
          if (target) animateCounter(el, target);
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.5 });

    targets.forEach(function (el) {
      if (!el.classList.contains('osma-dot') && !el.classList.contains('prod-dot') && el.dataset.sonixCounterBound !== '1') {
        el.dataset.sonixCounterBound = '1';
        observer.observe(el);
      }
    });
  }

  function initServerCarousel(scope) {
    var root = scope && scope.querySelector ? scope : document;
    var stage = root.querySelector('#osmaStageContainer') || document.getElementById('osmaStageContainer');
    if (!stage || stage.dataset.sonixBound === '1') return;
    stage.dataset.sonixBound = '1';

    var section = stage.closest ? (stage.closest('.osma-server-section') || root) : root;
    var cards = Array.from(section.querySelectorAll('.osma-card-item'));
    var dots = Array.from(section.querySelectorAll('.osma-dot'));
    var prevBtn = section.querySelector('#osmaPrevBtn');
    var nextBtn = section.querySelector('#osmaNextBtn');
    var activeName = section.querySelector('#osmaActiveName');
    var activeTaglineText = section.querySelector('#osmaActiveTaglineText');

    var total = cards.length;
    if (total === 0) return;

    var currentIndex = 0;
    var autoPlayTimer = null;

    function updateShowcase(newIndex) {
      currentIndex = (newIndex + total) % total;

      cards.forEach(function (card, idx) {
        var diff = idx - currentIndex;
        while (diff > total / 2) diff -= total;
        while (diff < -total / 2) diff += total;

        var posClass = 'hidden';
        if (diff === 0) posClass = '0';
        else if (diff === 1) posClass = '1';
        else if (diff === -1) posClass = 'left-1';
        else if (diff === 2) posClass = '2';
        else if (diff === -2) posClass = 'left-2';
        else posClass = 'back';

        card.setAttribute('data-pos', posClass);
      });

      dots.forEach(function (dot, idx) {
        dot.classList.toggle('active', idx === currentIndex);
      });

      var currentCard = cards[currentIndex];
      if (currentCard) {
        var name = currentCard.getAttribute('data-name');
        var tagline = currentCard.getAttribute('data-tagline');

        if (activeName) {
          activeName.style.opacity = '0';
          activeName.style.transform = 'translateY(5px)';
          setTimeout(function () {
            activeName.textContent = name;
            activeName.style.opacity = '1';
            activeName.style.transform = 'translateY(0)';
          }, 150);
        }

        if (activeTaglineText) {
          activeTaglineText.textContent = tagline;
        }
      }
    }

    function stopAutoPlay() {
      if (autoPlayTimer) {
        clearInterval(autoPlayTimer);
        autoPlayTimer = null;
      }
    }

    function startAutoPlay() {
      stopAutoPlay();
      autoPlayTimer = setInterval(function () {
        updateShowcase(currentIndex + 1);
      }, 4500);
    }

    function resetAutoPlay() {
      stopAutoPlay();
      startAutoPlay();
    }

    cards.forEach(function (card, idx) {
      card.addEventListener('click', function (e) {
        var pos = card.getAttribute('data-pos');
        if (pos !== '0') {
          e.preventDefault();
          updateShowcase(idx);
          resetAutoPlay();
        } else {
          var isEditor = document.body && document.body.classList.contains('elementor-editor-active');
          var url = card.getAttribute('data-url');
          if (url && !isEditor) window.location.href = url;
        }
      });
    });

    dots.forEach(function (dot, idx) {
      dot.addEventListener('click', function () {
        updateShowcase(idx);
        resetAutoPlay();
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        updateShowcase(currentIndex - 1);
        resetAutoPlay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        updateShowcase(currentIndex + 1);
        resetAutoPlay();
      });
    }

    var touchStartX = 0;
    var touchEndX = 0;
    stage.addEventListener('touchstart', function (e) {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    stage.addEventListener('touchend', function (e) {
      touchEndX = e.changedTouches[0].screenX;
      var threshold = 35;
      if (touchEndX < touchStartX - threshold) {
        updateShowcase(currentIndex + 1);
        resetAutoPlay();
      } else if (touchEndX > touchStartX + threshold) {
        updateShowcase(currentIndex - 1);
        resetAutoPlay();
      }
    }, { passive: true });

    stage.addEventListener('mouseenter', stopAutoPlay);
    stage.addEventListener('mouseleave', startAutoPlay);

    updateShowcase(0);
    startAutoPlay();
  }

  window.initCoverflowShowcase = function (wrapperId, prevId, nextId, dotsId, scope) {
    var root = scope && scope.querySelector ? scope : document;
    var wrapper = root.querySelector('#' + wrapperId) || document.getElementById(wrapperId);
    if (!wrapper || wrapper.dataset.sonixBound === '1') return;
    wrapper.dataset.sonixBound = '1';

    var stage = wrapper.querySelector('.prod-coverflow-stage');
    var slides = Array.from(wrapper.querySelectorAll('.prod-coverflow-slide'));
    var prevBtn = wrapper.querySelector('#' + prevId) || document.getElementById(prevId);
    var nextBtn = wrapper.querySelector('#' + nextId) || document.getElementById(nextId);
    var dotsContainer = wrapper.querySelector('#' + dotsId) || document.getElementById(dotsId);
    var dots = dotsContainer ? Array.from(dotsContainer.querySelectorAll('.prod-dot')) : [];

    var total = slides.length;
    if (total === 0) return;

    var currentIndex = 0;
    var autoPlayTimer = null;

    function render(newIndex) {
      currentIndex = (newIndex + total) % total;

      slides.forEach(function (slide, idx) {
        var diff = idx - currentIndex;
        while (diff > total / 2) diff -= total;
        while (diff < -total / 2) diff += total;

        var pos = 'hidden';
        if (diff === 0) pos = '0';
        else if (diff === 1) pos = '1';
        else if (diff === -1) pos = 'left-1';
        else if (diff === 2) pos = '2';
        else if (diff === -2) pos = 'left-2';
        else pos = 'hidden';

        slide.setAttribute('data-pos', pos);
      });

      dots.forEach(function (dot, idx) {
        dot.classList.toggle('active', idx === currentIndex);
      });
    }

    function stopTimer() {
      if (autoPlayTimer) {
        clearInterval(autoPlayTimer);
        autoPlayTimer = null;
      }
    }

    function startTimer() {
      stopTimer();
      autoPlayTimer = setInterval(function () {
        render(currentIndex + 1);
      }, 4200);
    }

    function resetTimer() {
      stopTimer();
      startTimer();
    }

    slides.forEach(function (slide, idx) {
      slide.addEventListener('click', function (e) {
        if (idx !== currentIndex) {
          var isActionButton = e.target.closest('button') || e.target.closest('form');
          if (!isActionButton) {
            e.preventDefault();
            render(idx);
            resetTimer();
          }
        }
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        render(currentIndex - 1);
        resetTimer();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        render(currentIndex + 1);
        resetTimer();
      });
    }

    dots.forEach(function (dot, idx) {
      dot.addEventListener('click', function () {
        render(idx);
        resetTimer();
      });
    });

    var touchStartX = 0;
    var touchEndX = 0;
    if (stage) {
      stage.addEventListener('touchstart', function (e) {
        touchStartX = e.changedTouches[0].screenX;
      }, { passive: true });

      stage.addEventListener('touchend', function (e) {
        touchEndX = e.changedTouches[0].screenX;
        var threshold = 35;
        if (touchEndX < touchStartX - threshold) {
          render(currentIndex + 1);
          resetTimer();
        } else if (touchEndX > touchStartX + threshold) {
          render(currentIndex - 1);
          resetTimer();
        }
      }, { passive: true });

      stage.addEventListener('mouseenter', stopTimer);
      stage.addEventListener('mouseleave', startTimer);
    }

    render(0);
    startTimer();
  };

  window.toggleServerProductsMobile = function (btn) {
    var container = btn && btn.closest ? btn.closest('.container') : null;
    var grid = container ? container.querySelector('.server-products-grid') : null;
    if (!grid) return;

    var expanded = grid.classList.toggle('is-expanded');
    btn.classList.toggle('is-open', expanded);

    var textEl = btn.querySelector('.btn-more-text');
    var moreCount = btn.getAttribute('data-more-count') || '';
    if (textEl) {
      textEl.textContent = expanded ? 'عرض أقل' : 'عرض المزيد (' + moreCount + ')';
    }
  };

  function initAllHomeWidgets(scope) {
    initCounters(scope);
    initServerCarousel(scope);
    window.initCoverflowShowcase('latestProductsShowcase', 'latestPrevBtn', 'latestNextBtn', 'latestCoverflowDots', scope);
  }

  function registerElementorHomeHooks() {
    if (!window.elementorFrontend || !window.elementorFrontend.hooks || typeof window.elementorFrontend.hooks.addAction !== 'function') {
      return;
    }
    if (window.__sonixHomeElementorBound) return;
    window.__sonixHomeElementorBound = true;

    window.elementorFrontend.hooks.addAction('frontend/element_ready/sonix-stats-strip.default', function ($scope) {
      initCounters($scope && $scope[0] ? $scope[0] : document);
    });
    window.elementorFrontend.hooks.addAction('frontend/element_ready/sonix-server-carousel-3d.default', function ($scope) {
      initServerCarousel($scope && $scope[0] ? $scope[0] : document);
    });
    window.elementorFrontend.hooks.addAction('frontend/element_ready/sonix-coverflow-showcase.default', function ($scope) {
      var scopeEl = $scope && $scope[0] ? $scope[0] : document;
      window.initCoverflowShowcase('latestProductsShowcase', 'latestPrevBtn', 'latestNextBtn', 'latestCoverflowDots', scopeEl);
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initAllHomeWidgets(document);
    registerElementorHomeHooks();
  });

  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    registerElementorHomeHooks();
  } else {
    if (window.jQuery) {
      window.jQuery(window).on('elementor/frontend/init', registerElementorHomeHooks);
    }
    window.addEventListener('elementor/frontend/init', registerElementorHomeHooks);
  }
})();
