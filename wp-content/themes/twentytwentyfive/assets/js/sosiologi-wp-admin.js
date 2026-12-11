/**
 * Portal Sosiologi - Helper Interaksi Global wp-admin
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var portalWidget = document.getElementById('sosiologi_dashboard_portal_widget');
        var normalCol = document.getElementById('normal-sortables');
        if (portalWidget && normalCol && normalCol.firstElementChild !== portalWidget) {
            normalCol.insertBefore(portalWidget, normalCol.firstElementChild);
        }
    });
})();
