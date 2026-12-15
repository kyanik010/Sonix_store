(function () {
  var defaultTheme = document.documentElement.getAttribute('data-theme') || 'official-white';
  var t = localStorage.getItem('sonix_store_theme') || defaultTheme;
  if (t !== 'dark-luxury' && t !== 'official-white' && t !== 'dark-premium') {
    t = 'official-white';
  }
  document.documentElement.setAttribute('data-theme', t);

  var l = localStorage.getItem('site_lang') || 'ar';
  if (l === 'en') {
    document.documentElement.setAttribute('dir', 'ltr');
    document.documentElement.setAttribute('lang', 'en');
    document.documentElement.classList.add('lang-en');
  } else {
    document.documentElement.setAttribute('dir', 'rtl');
    document.documentElement.setAttribute('lang', 'ar');
    document.documentElement.classList.remove('lang-en');
  }
})();
