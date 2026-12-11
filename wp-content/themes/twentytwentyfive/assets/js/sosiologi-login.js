/**
 * Portal Sosiologi - Peningkatan Interaksi Halaman Login & Lupa Kata Sandi
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var cfg = window.SosiologiLoginCfg || {};

        var userInput = document.getElementById('user_login');
        if (userInput) {
            userInput.setAttribute('placeholder', cfg.userPlaceholder || 'Masukkan username atau email...');
        }

        var passInput = document.getElementById('user_pass');
        if (passInput) {
            passInput.setAttribute('placeholder', cfg.passPlaceholder || 'Masukkan kata sandi...');
        }

        var forms = document.querySelectorAll('#loginform, #lostpasswordform, #resetpassform');
        forms.forEach(function (form) {
            form.addEventListener('submit', function () {
                var btn = form.querySelector('#wp-submit');
                if (btn) {
                    btn.classList.add('is-loading');
                    if (btn.tagName === 'INPUT') {
                        btn.dataset.origVal = btn.value;
                        btn.value = cfg.loadingText || 'Memproses...';
                    }
                }
            });
        });
    });
})();
