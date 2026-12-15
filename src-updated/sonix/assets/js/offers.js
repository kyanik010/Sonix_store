(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var deviceTabs = document.querySelectorAll('.device-tab');
    var deviceSections = document.querySelectorAll('.device-section-container');
    deviceTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        deviceTabs.forEach(function (t) { t.classList.remove('is-active'); });
        tab.classList.add('is-active');
        var targetDev = tab.getAttribute('data-device-target');
        deviceSections.forEach(function (sec) {
          sec.style.display = sec.id === 'device-section-' + targetDev ? 'block' : 'none';
        });
      });
    });

    var serverPills = document.querySelectorAll('.server-pill');
    serverPills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        var parentSection = pill.closest('.server-explorer-wrap');
        if (!parentSection) return;
        parentSection.querySelectorAll('.server-pill').forEach(function (p) {
          p.classList.remove('is-active');
        });
        pill.classList.add('is-active');
        var targetPanelId = 'panel-' + pill.getAttribute('data-server-target');
        parentSection.querySelectorAll('.server-panel').forEach(function (panel) {
          if (panel.id === targetPanelId) {
            panel.classList.add('is-open');
          } else {
            panel.classList.remove('is-open');
          }
        });
      });
    });
  });
})();
