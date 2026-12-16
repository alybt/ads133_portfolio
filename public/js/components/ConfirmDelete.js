(function () {
    'use strict';

    var overlay = null;
    var messageEl = null;
    var cancelButton = null;
    var confirmButton = null;
    var pendingForm = null;
    var lastFocus = null;

    function build() {
        overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        overlay.innerHTML =
            '<div class="modal-dialog confirm-dialog" role="alertdialog" aria-modal="true" ' +
                'aria-labelledby="confirm-delete-title" aria-describedby="confirm-delete-text">' +
                '<div class="confirm-dialog__body">' +
                    '<h2 class="confirm-dialog__title" id="confirm-delete-title">Delete item?</h2>' +
                    '<p class="confirm-dialog__text" id="confirm-delete-text"></p>' +
                    '<div class="confirm-dialog__actions">' +
                        '<button type="button" class="btn-cancel" data-confirm-cancel>Cancel</button>' +
                        '<button type="button" class="confirm-dialog__danger" data-confirm-ok>Delete</button>' +
                    '</div>' +
                '</div>' +
            '</div>';

        document.body.appendChild(overlay);

        messageEl = overlay.querySelector('.confirm-dialog__text');
        cancelButton = overlay.querySelector('[data-confirm-cancel]');
        confirmButton = overlay.querySelector('[data-confirm-ok]');

        cancelButton.addEventListener('click', close);
        confirmButton.addEventListener('click', confirm);

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                close();
            }
        });
    }

    function open(form, trigger) {
        if (!overlay) {
            build();
        }

        pendingForm = form;
        lastFocus = trigger || form.querySelector('button[type="submit"]');

        messageEl.textContent = form.getAttribute('data-confirm-message') ||
            'Are you sure you want to delete this item? This action cannot be undone.';

        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        window.setTimeout(function () {
            cancelButton.focus();
        }, 60);
    }

    function close() {
        if (!overlay) {
            return;
        }

        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');

        if (!document.querySelector('.modal-overlay.is-open')) {
            document.body.classList.remove('modal-open');
        }

        pendingForm = null;

        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus();
        }
    }

    function confirm() {
        if (!pendingForm) {
            return;
        }

        var form = pendingForm;
        pendingForm = null;

        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');

        form.submit();
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!form.matches || !form.matches('form[data-confirm-delete]')) {
            return;
        }

        event.preventDefault();
        open(form, event.submitter);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.key === 'Esc') {
            if (overlay && overlay.classList.contains('is-open')) {
                close();
            }
        }
    });
})();
