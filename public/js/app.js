(function () {
    'use strict';

    var body = document.body;

    var header = document.querySelector('[data-header]');

    if (header) {
        var syncHeader = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };

        syncHeader();
        window.addEventListener('scroll', syncHeader, { passive: true });
    }

    var navToggle = document.querySelector('[data-nav-toggle]');
    var nav = document.getElementById('site-nav');

    function closeNav() {
        if (!nav || !navToggle) {
            return;
        }

        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
    }

    if (nav && navToggle) {
        navToggle.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                closeNav();
            }
        });

        document.addEventListener('click', function (event) {
            if (!nav.classList.contains('is-open')) {
                return;
            }

            if (nav.contains(event.target) || navToggle.contains(event.target)) {
                return;
            }

            closeNav();
        });
    }

    var sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    var sidebarBackdrop = document.querySelector('.sidebar-backdrop');

    function setSidebar(open) {
        body.classList.toggle('is-sidebar-open', open);

        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.hidden = !open;
        }
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            setSidebar(!body.classList.contains('is-sidebar-open'));
        });
    }

    document.querySelectorAll('[data-sidebar-close]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            setSidebar(false);
        });
    });

    function dismissAlert(alert) {
        if (!alert || alert.dataset.closing === 'true') {
            return;
        }

        alert.dataset.closing = 'true';
        alert.style.transition = 'opacity .2s ease, transform .2s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(8px)';

        window.setTimeout(function () {
            var region = alert.parentElement;

            alert.remove();

            if (region && region.hasAttribute('data-flash-region') && region.children.length === 0) {
                region.remove();
            }
        }, 220);
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-dismiss]');

        if (trigger) {
            dismissAlert(trigger.closest('.alert'));
        }
    });

    document.querySelectorAll('[data-flash-region] .alert').forEach(function (alert) {
        window.setTimeout(function () {
            dismissAlert(alert);
        }, 7000);
    });

    var modal = document.getElementById('delete-modal');
    var modalText = document.getElementById('delete-modal-text');
    var modalConfirm = modal ? modal.querySelector('[data-modal-confirm]') : null;
    var pendingForm = null;

    function openModal(form) {
        pendingForm = form;

        if (modalText) {
            modalText.textContent = 'Data "' + (form.dataset.title || 'ini') +
                '" akan dihapus permanen dan tidak dapat dikembalikan.';
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        body.style.overflow = 'hidden';

        if (modalConfirm) {
            modalConfirm.focus({ preventScroll: true });
        }
    }

    function closeModal() {
        if (!modal || !modal.classList.contains('is-open')) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        body.style.removeProperty('overflow');
        pendingForm = null;
    }

    if (modal) {
        document.querySelectorAll('[data-delete-form]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.confirmed === 'true') {
                    return;
                }

                event.preventDefault();
                openModal(form);
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach(function (trigger) {
            trigger.addEventListener('click', closeModal);
        });

        if (modalConfirm) {
            modalConfirm.addEventListener('click', function () {
                if (!pendingForm) {
                    closeModal();
                    return;
                }

                var form = pendingForm;

                form.dataset.confirmed = 'true';
                form.submit();
            });
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }

        closeNav();
        closeModal();
        setSidebar(false);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 900) {
            closeNav();
            setSidebar(false);
        }
    });

    document.querySelectorAll('[data-image-input]').forEach(function (input) {
        var preview = document.getElementById(input.dataset.previewTarget || '');

        if (!preview) {
            return;
        }

        var image = preview.querySelector('[data-preview-image]');
        var placeholder = preview.querySelector('[data-preview-empty]');
        var objectUrl = null;

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];

            if (!file || file.type.indexOf('image/') !== 0) {
                return;
            }

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }

            objectUrl = URL.createObjectURL(file);

            if (image) {
                image.src = objectUrl;
                image.hidden = false;
            }

            if (placeholder) {
                placeholder.hidden = true;
            }

            preview.hidden = false;
        });
    });
})();
