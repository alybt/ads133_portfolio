(function () {
    'use strict';

    var overlay = null;
    var image = null;
    var caption = null;
    var closeButton = null;
    var lastFocus = null;

    function build() {
        overlay = document.createElement('div');
        overlay.className = 'project-lightbox';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-label', 'Project image preview');
        overlay.setAttribute('aria-hidden', 'true');
        overlay.innerHTML =
            '<button type="button" class="project-lightbox__close" data-lightbox-close aria-label="Close image preview">&times;</button>' +
            '<figure class="project-lightbox__figure">' +
                '<img class="project-lightbox__img" alt="">' +
                '<figcaption class="project-lightbox__caption"></figcaption>' +
            '</figure>';

        document.body.appendChild(overlay);

        image = overlay.querySelector('.project-lightbox__img');
        caption = overlay.querySelector('.project-lightbox__caption');
        closeButton = overlay.querySelector('.project-lightbox__close');

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay || event.target.closest('[data-lightbox-close]')) {
                close();
            }
        });
    }

    function open(card) {
        var src = card.getAttribute('data-project-image');

        if (!src) {
            return;
        }

        if (!overlay) {
            build();
        }

        lastFocus = card;
        image.src = src;
        image.alt = card.getAttribute('data-project-title') || '';
        caption.textContent = card.getAttribute('data-project-title') || '';

        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('lightbox-open');

        closeButton.focus();
    }

    function close() {
        if (!overlay || !overlay.classList.contains('is-open')) {
            return;
        }

        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('lightbox-open');

        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus();
        }
    }

    document.addEventListener('click', function (event) {
        var card = event.target.closest('.project-card--clickable');

        if (!card) {
            return;
        }

        // Let links inside the card work normally.
        if (event.target.closest('a')) {
            return;
        }

        event.preventDefault();
        open(card);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.key === 'Esc') {
            close();
            return;
        }

        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }

        var active = document.activeElement;

        if (active && active.classList && active.classList.contains('project-card--clickable')) {
            event.preventDefault();
            open(active);
        }
    });
})();
