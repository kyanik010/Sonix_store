(function () {
  'use strict';

  function initOrderBox(box) {
    if (!box || box.getAttribute('data-sonix-bound') === '1') return;
    box.setAttribute('data-sonix-bound', '1');

    var productId = box.getAttribute('data-product-id') || '0';
    var isVariable = box.getAttribute('data-is-variable') === '1';
    var ajaxUrl = box.getAttribute('data-ajax-url') || '';
    var nonce = box.getAttribute('data-nonce') || '';
    var variations = [];
    try {
      variations = JSON.parse(box.getAttribute('data-variations') || '[]');
    } catch (e) {
      variations = [];
    }

    var attrSelects = Array.from(box.querySelectorAll('.sonix-variation-select'));
    var qtyInput = box.querySelector('.sonix-qty-input');
    var minusBtn = box.querySelector('.sonix-qty-minus');
    var plusBtn = box.querySelector('.sonix-qty-plus');
    var couponInput = box.querySelector('.sonix-coupon-input');
    var couponApplyBtn = box.querySelector('.sonix-coupon-apply-btn');
    var couponClearBtn = box.querySelector('.sonix-coupon-clear-btn');
    var couponStatus = box.querySelector('.sonix-coupon-status');
    var priceSummary = box.querySelector('.sonix-price-summary');
    var origEl = box.querySelector('.sonix-summary-original');
    var discRow = box.querySelector('.sonix-summary-discount-row');
    var discEl = box.querySelector('.sonix-summary-discount');
    var finalEl = box.querySelector('.sonix-summary-final');
    var waBtn = box.querySelector('.sonix-wa-order-btn');

    var activeCoupon = '';
    var activeReqId = 0;

    function getQty() {
      if (!qtyInput) return 1;
      var v = parseInt(qtyInput.value, 10);
      if (isNaN(v) || v < 1) v = 1;
      if (v > 99) v = 99;
      qtyInput.value = String(v);
      return v;
    }

    function setStatus(msg, state) {
      if (!couponStatus) return;
      couponStatus.textContent = msg || '';
      couponStatus.classList.remove('is-success', 'is-error', 'is-loading');
      if (state) couponStatus.classList.add('is-' + state);
    }

    function resolveVariationId() {
      if (!isVariable) return 0;
      if (!attrSelects.length) {
        return parseInt(box.getAttribute('data-variation-id') || '0', 10) || 0;
      }
      var selected = {};
      var allPicked = true;
      attrSelects.forEach(function (sel) {
        var key = sel.getAttribute('data-attr-key');
        var val = sel.value || '';
        if (!val) allPicked = false;
        selected[key] = val;
      });
      if (!allPicked) return 0;

      for (var i = 0; i < variations.length; i++) {
        var v = variations[i];
        var attrs = v.attributes || {};
        var matched = true;
        Object.keys(selected).forEach(function (k) {
          var vVal = typeof attrs[k] === 'string' ? attrs[k] : '';
          if (vVal !== '' && vVal !== selected[k]) {
            matched = false;
          }
        });
        if (matched) {
          return parseInt(v.variation_id, 10) || 0;
        }
      }
      return 0;
    }

    function recalculate(explicitCoupon) {
      var variationId = resolveVariationId();
      box.setAttribute('data-variation-id', String(variationId));

      var qty = getQty();
      var codeToSend = typeof explicitCoupon === 'string' ? explicitCoupon.trim() : activeCoupon;

      if (!ajaxUrl) return;
      var myReq = ++activeReqId;

      if (couponApplyBtn && typeof explicitCoupon === 'string' && codeToSend !== '') {
        couponApplyBtn.disabled = true;
        setStatus('جاري التحقق من الكوبون عبر الخادم...', 'loading');
      }

      var body = new URLSearchParams();
      body.append('action', 'sonix_calculate_order');
      body.append('nonce', nonce);
      body.append('product_id', productId);
      body.append('variation_id', String(variationId));
      body.append('quantity', String(qty));
      body.append('coupon_code', codeToSend);

      fetch(ajaxUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body.toString()
      })
        .then(function (r) { return r.json(); })
        .then(function (json) {
          if (myReq !== activeReqId) return;
          if (couponApplyBtn) couponApplyBtn.disabled = false;

          if (!json || !json.success || !json.data) {
            var errMsg = (json && json.data && json.data.message) ? json.data.message : 'تعذر التحقق من الطلب حالياً.';
            setStatus(errMsg, 'error');
            return;
          }

          var d = json.data;
          if (waBtn && d.whatsapp_url) {
            waBtn.setAttribute('href', d.whatsapp_url);
            waBtn.setAttribute('data-requires-variation', d.requires_variation ? '1' : '0');
            waBtn.classList.toggle('is-awaiting-variation', Boolean(d.requires_variation));
          }

          if (priceSummary) {
            priceSummary.style.display = (d.has_price && !d.requires_variation) ? '' : 'none';
          }
          if (origEl && d.formatted) origEl.textContent = d.formatted.original;
          if (finalEl && d.formatted) finalEl.textContent = d.formatted.final;

          if (d.coupon && d.coupon.provided) {
            if (d.coupon.valid) {
              activeCoupon = d.coupon.code || codeToSend;
              if (couponInput) couponInput.value = activeCoupon;
              if (couponClearBtn) couponClearBtn.style.display = 'inline-flex';
              if (discRow && discEl) {
                discRow.style.display = d.discount_amount > 0 ? 'flex' : 'none';
                discEl.textContent = '-' + d.formatted.discount;
              }
              setStatus(d.coupon.message, 'success');
            } else {
              if (typeof explicitCoupon === 'string') {
                activeCoupon = '';
                if (couponClearBtn) couponClearBtn.style.display = 'none';
              }
              if (discRow) discRow.style.display = 'none';
              setStatus(d.coupon.message || 'الكوبون غير صالح.', 'error');
            }
          } else {
            if (discRow) discRow.style.display = 'none';
            if (couponClearBtn) couponClearBtn.style.display = 'none';
            setStatus('', '');
          }
        })
        .catch(function () {
          if (myReq !== activeReqId) return;
          if (couponApplyBtn) couponApplyBtn.disabled = false;
          setStatus('حدث خطأ في الاتصال أثناء التحقق، يرجى المحاولة مرة أخرى.', 'error');
        });
    }

    attrSelects.forEach(function (sel) {
      sel.addEventListener('change', function () {
        recalculate();
      });
    });

    if (minusBtn && qtyInput) {
      minusBtn.addEventListener('click', function () {
        qtyInput.value = String(Math.max(1, getQty() - 1));
        recalculate();
      });
    }
    if (plusBtn && qtyInput) {
      plusBtn.addEventListener('click', function () {
        qtyInput.value = String(Math.min(99, getQty() + 1));
        recalculate();
      });
    }
    if (qtyInput) {
      qtyInput.addEventListener('change', function () {
        recalculate();
      });
    }

    if (couponApplyBtn && couponInput) {
      couponApplyBtn.addEventListener('click', function () {
        var code = couponInput.value.trim();
        if (!code) {
          setStatus('يرجى إدخال كود الخصم أولاً.', 'error');
          couponInput.focus();
          return;
        }
        recalculate(code);
      });
      couponInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          couponApplyBtn.click();
        }
      });
    }

    if (couponClearBtn) {
      couponClearBtn.addEventListener('click', function () {
        activeCoupon = '';
        if (couponInput) couponInput.value = '';
        recalculate('');
      });
    }

    if (waBtn) {
      waBtn.addEventListener('click', function (e) {
        if (waBtn.getAttribute('data-requires-variation') === '1') {
          e.preventDefault();
          setStatus('يرجى اختيار الباقة أو الخيارات المطلوبة أعلاه قبل الإرسال عبر واتساب.', 'error');
          if (attrSelects[0]) attrSelects[0].focus();
        }
      });
    }
  }

  function initAll() {
    document.querySelectorAll('.sonix-order-box').forEach(initOrderBox);
  }

  function registerElementorOrderHook() {
    if (window.elementorFrontend && window.elementorFrontend.hooks && !window.__sonixOrderBoxElementorBound) {
      window.__sonixOrderBoxElementorBound = true;
      window.elementorFrontend.hooks.addAction('frontend/element_ready/sonix-product-order-box.default', function ($scope) {
        var el = $scope && $scope[0] ? $scope[0].querySelector('.sonix-order-box') : null;
        if (el) initOrderBox(el);
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    initAll();
    registerElementorOrderHook();
  });

  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    registerElementorOrderHook();
  } else if (window.jQuery) {
    window.jQuery(window).on('elementor/frontend/init', registerElementorOrderHook);
  }
})();
