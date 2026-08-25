/*
 * Theme Switcher reutilizável, sem dependências externas.
 */
(function (window, document) {
    'use strict';

    var config = window.componentThemeSwitcherConfig || {};
    var messages = config.messages || {};
    var STORAGE_KEY = config.storageKey || 'component-theme-switcher-theme';
    var COOKIE_DAYS = Number(config.cookieDays) > 0 ? Number(config.cookieDays) : 365;
    var root = document.documentElement;

    function safe(callback) {
        try {
            return callback();
        } catch (error) {
            return undefined;
        }
    }

    function message(key, fallback) {
        return typeof messages[key] === 'string' && messages[key] ? messages[key] : fallback;
    }

    function getCookie() {
        try {
            var prefix = encodeURIComponent(STORAGE_KEY) + '=';
            var values = document.cookie ? document.cookie.split('; ') : [];
            for (var index = 0; index < values.length; index += 1) {
                if (values[index].indexOf(prefix) === 0) {
                    var value = decodeURIComponent(values[index].slice(prefix.length));
                    return value === 'dark' || value === 'light' ? value : '';
                }
            }
        } catch (error) {
            return '';
        }
        return '';
    }

    function setCookie(value) {
        try {
            var expires = new Date(Date.now() + COOKIE_DAYS * 86400000).toUTCString();
            var secure = window.location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = encodeURIComponent(STORAGE_KEY) + '=' + encodeURIComponent(value) +
                '; expires=' + expires + '; path=/; SameSite=Lax' + secure;
        } catch (error) {
            // A preferência aplicada na página atual ainda é válida.
        }
    }

    function getStoredTheme() {
        try {
            var stored = window.localStorage.getItem(STORAGE_KEY);
            if (stored === 'dark' || stored === 'light') {
                return stored;
            }
        } catch (error) {
            // O cookie fornece persistência quando localStorage está indisponível.
        }
        return getCookie();
    }

    function currentTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function updateButtons(theme) {
        var isDark = theme === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            var label = isDark ? message('activateLight', 'Ativar tema claro') :
                message('activateDark', 'Ativar tema escuro');
            button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
        });
    }

    function applyTheme(theme, persist) {
        var normalized = theme === 'dark' ? 'dark' : 'light';
        root.setAttribute('data-theme', normalized);
        root.style.colorScheme = normalized;
        updateButtons(normalized);

        if (persist) {
            try {
                window.localStorage.setItem(STORAGE_KEY, normalized);
            } catch (error) {
                // O cookie abaixo mantém a preferência.
            }
            setCookie(normalized);
        }

        document.dispatchEvent(new CustomEvent('component-theme-switcher:change', {
            detail: { theme: normalized }
        }));
    }

    function init() {
        var buttons = document.querySelectorAll('[data-theme-toggle]');
        if (!buttons.length) {
            return;
        }

        updateButtons(currentTheme());

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                safe(function () {
                    applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
                });
            });
        });

        if (window.matchMedia) {
            var media = window.matchMedia('(prefers-color-scheme: dark)');
            var syncSystemTheme = function (event) {
                if (!getStoredTheme()) {
                    applyTheme(event.matches ? 'dark' : 'light', false);
                }
            };

            if (media.addEventListener) {
                media.addEventListener('change', syncSystemTheme);
            } else if (media.addListener) {
                media.addListener(syncSystemTheme);
            }
        }

        window.addEventListener('storage', function (event) {
            if (event.key === STORAGE_KEY && (event.newValue === 'dark' || event.newValue === 'light')) {
                applyTheme(event.newValue, false);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}(window, document));
