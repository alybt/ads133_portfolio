(function () {
    'use strict';

    function openModal(modal) {
        if (!modal) {
            return;
        }

        modal._lastFocus = document.activeElement;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        var focusTarget = modal.querySelector(
            'input:not([type="hidden"]):not([type="file"]), textarea, select, button'
        );

        if (focusTarget) {
            window.setTimeout(function () {
                focusTarget.focus();
            }, 60);
        }
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');

        if (!document.querySelector('.modal-overlay.is-open')) {
            document.body.classList.remove('modal-open');
        }

        if (modal._lastFocus && typeof modal._lastFocus.focus === 'function') {
            modal._lastFocus.focus();
        }
    }

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-modal-open]');

        if (opener) {
            event.preventDefault();
            openModal(document.getElementById(opener.getAttribute('data-modal-open')));
            return;
        }

        var closer = event.target.closest('[data-modal-close]');

        if (closer) {
            event.preventDefault();
            closeModal(closer.closest('.modal-overlay'));
            return;
        }

        if (event.target.classList && event.target.classList.contains('modal-overlay')) {
            closeModal(event.target);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.key === 'Esc') {
            var modal = document.querySelector('.modal-overlay.is-open');

            if (modal) {
                closeModal(modal);
            }
        }
    });

    function init() {
        document.querySelectorAll('.modal-overlay[data-modal-autopen]').forEach(function (modal) {
            openModal(modal);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
