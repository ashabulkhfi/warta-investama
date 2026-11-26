/**
 * Warta Investama Main JavaScript
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const root = document.documentElement;
        const header = document.getElementById('masthead');
        const searchOverlay = document.getElementById('search-overlay');
        const searchToggle = document.querySelector('.btn-search-toggle');
        const searchClose = document.querySelector('.search-overlay__close');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileToggle = document.querySelector('.btn-mobile-menu-toggle');
        const mobileClose = document.querySelector('.mobile-menu__close');
        const mobileBackdrop = document.querySelector('.mobile-menu__backdrop');
        const backToTop = document.querySelector('.back-to-top');
        const readingProgress = document.getElementById('reading-progress');
        const themeToggles = document.querySelectorAll('.btn-theme-toggle');

        // 0. Dark / Light Theme Switcher
        function applyTheme(theme) {
            const isDark = theme === 'dark';
            root.setAttribute('data-theme', isDark ? 'dark' : 'light');
            themeToggles.forEach(function (btn) {
                btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                const label = btn.querySelector('.theme-toggle__label');
                if (label) {
                    label.textContent = isDark ? 'Terang' : 'Gelap';
                }
                btn.setAttribute(
                    'title',
                    isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'
                );
            });
        }

        const initialTheme = root.getAttribute('data-theme') || 'light';
        applyTheme(initialTheme);

        themeToggles.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                try {
                    localStorage.setItem('warta_theme', next);
                } catch (e) {}
            });
        });

        // 1. Sticky Header & Back to Top & Reading Progress
        window.addEventListener('scroll', function () {
            const scrollY = window.scrollY || window.pageYOffset;

            if (header) {
                if (scrollY > 100) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }

            if (backToTop) {
                if (scrollY > 500) {
                    backToTop.classList.add('is-visible');
                } else {
                    backToTop.classList.remove('is-visible');
                }
            }

            if (readingProgress) {
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                const progress = docHeight > 0 ? Math.min(100, (scrollY / docHeight) * 100) : 0;
                readingProgress.style.width = progress + '%';
            }
        });

        if (backToTop) {
            backToTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // 2. Mobile Menu
        function openMobileMenu() {
            if (!mobileMenu) return;
            mobileMenu.classList.add('is-active');
            mobileMenu.setAttribute('aria-hidden', 'false');
            if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            if (!mobileMenu) return;
            mobileMenu.classList.remove('is-active');
            mobileMenu.setAttribute('aria-hidden', 'true');
            if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        if (mobileToggle) mobileToggle.addEventListener('click', openMobileMenu);
        if (mobileClose) mobileClose.addEventListener('click', closeMobileMenu);
        if (mobileBackdrop) mobileBackdrop.addEventListener('click', closeMobileMenu);

        // 3. Search Overlay
        function openSearch() {
            if (!searchOverlay) return;
            searchOverlay.classList.add('is-active');
            searchOverlay.setAttribute('aria-hidden', 'false');
            if (searchToggle) searchToggle.setAttribute('aria-expanded', 'true');
            const input = searchOverlay.querySelector('input[type="search"], .search-field');
            if (input) setTimeout(function () { input.focus(); }, 100);
        }

        function closeSearch() {
            if (!searchOverlay) return;
            searchOverlay.classList.remove('is-active');
            searchOverlay.setAttribute('aria-hidden', 'true');
            if (searchToggle) searchToggle.setAttribute('aria-expanded', 'false');
        }

        if (searchToggle) searchToggle.addEventListener('click', openSearch);
        if (searchClose) searchClose.addEventListener('click', closeSearch);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSearch();
                closeMobileMenu();
            }
        });

        // 4. Copy Link Share Button
        document.querySelectorAll('.social-share__btn--copy').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const url = btn.getAttribute('data-url') || window.location.href;
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).then(function () {
                        const tooltip = btn.querySelector('.tooltip');
                        if (tooltip) {
                            tooltip.classList.add('is-visible');
                            setTimeout(function () { tooltip.classList.remove('is-visible'); }, 2000);
                        }
                    });
                }
            });
        });

        // 5. Newsletter AJAX Form (jQuery)
        if (typeof jQuery !== 'undefined' && typeof warta_ajax !== 'undefined') {
            jQuery('#newsletter-form').on('submit', function (e) {
                e.preventDefault();
                const $form = jQuery(this);
                const $msg = jQuery('#newsletter-message');
                const email = $form.find('input[name="email"]').val().trim();

                if (!email) return;

                jQuery.post(warta_ajax.ajax_url, {
                    action: 'warta_newsletter_subscribe',
                    nonce: warta_ajax.nonce,
                    email: email
                }, function (response) {
                    $msg.removeClass('newsletter-form__message--error');
                    if (response.success) {
                        $msg.text(response.data.message);
                        $form[0].reset();
                    } else {
                        $msg.addClass('newsletter-form__message--error');
                        $msg.text(response.data && response.data.message ? response.data.message : 'Terjadi kesalahan.');
                    }
                }).fail(function () {
                    $msg.addClass('newsletter-form__message--error').text('Gagal menghubungi server.');
                });
            });
        }
    });
})();
