<div id="cookie-consent" class="cookie-consent" style="display: none;">
    <div class="cookie-consent-inner">
        <div class="cookie-content">
            <h3 data-i18n="messages.cookie_title">{{ __('messages.cookie_title') }}</h3>
            <p data-i18n="messages.cookie_message">{!! __('messages.cookie_message') !!}</p>
        </div>
        <div class="cookie-actions">
            <button id="cookie-reject" class="btn btn-secondary"
                data-i18n="messages.cookie_reject">{{ __('messages.cookie_reject') }}</button>
            <button id="cookie-accept" class="btn btn-primary"
                data-i18n="messages.cookie_accept">{{ __('messages.cookie_accept') }}</button>
        </div>
    </div>
</div>

<div id="cookie-settings-overlay" class="cookie-settings-overlay" style="display: none;">
    <div class="cookie-settings-modal" role="dialog" aria-modal="true" aria-labelledby="cookieSettingsTitle">
        <button type="button" id="cookie-settings-close" class="cookie-settings-close"
            aria-label="{{ __('messages.cookie_settings_close') }}">&times;</button>

        <h3 id="cookieSettingsTitle" data-i18n="messages.cookie_settings_title">
            {{ __('messages.cookie_settings_title') }}</h3>
        <p data-i18n="messages.cookie_settings_intro">{{ __('messages.cookie_settings_intro') }}</p>

        <div class="cookie-settings-category">
            <button type="button" class="cookie-settings-category-toggle" aria-expanded="false">
                <span class="cookie-settings-chevron">&#8250;</span>
                <span data-i18n="messages.cookie_settings_necessary_title">
                    {{ __('messages.cookie_settings_necessary_title') }}</span>
            </button>

            <div class="cookie-settings-category-body">
                <p data-i18n="messages.cookie_settings_necessary_desc">
                    {{ __('messages.cookie_settings_necessary_desc') }}</p>

                <div class="cookie-settings-switch-row">
                    <span class="cookie-settings-switch is-locked" aria-disabled="true"></span>
                    <span class="cookie-settings-switch-label"
                        data-i18n="messages.cookie_settings_toggle_label">{{ __('messages.cookie_settings_toggle_label') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cookie-consent {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #2c3e50;
        color: #fff;
        padding: 20px;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        animation: slideUp 0.3s ease-in-out;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    @keyframes slideUp {
        from {
            transform: translateY(100%);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .cookie-consent-inner {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .cookie-content h3 {
        margin: 0 0 10px 0;
        font-size: 18px;
        font-weight: 600;
        color: #fff;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .cookie-content p {
        margin: 0;
        font-size: 14px;
        line-height: 1.5;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .cookie-settings-link {
        background: none;
        border: none;
        padding: 0;
        margin: 0;
        color: #fff;
        text-decoration: underline;
        font: inherit;
        cursor: pointer;
    }

    .cookie-settings-link:hover {
        opacity: 0.85;
    }

    .cookie-actions {
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }

    .cookie-actions button {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .cookie-actions .btn-primary {
        background: var(--primary-color-one, #ff6b35);
        color: #fff;
    }

    .cookie-actions .btn-primary:hover {
        opacity: 0.9;
    }

    .cookie-actions .btn-secondary {
        background: transparent;
        color: #fff;
        border: 1px solid #fff;
    }

    .cookie-actions .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    @media (max-width: 768px) {
        .cookie-consent-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .cookie-actions {
            width: 100%;
        }

        .cookie-actions button {
            flex: 1;
        }
    }

    /* Cookie settings popup */
    .cookie-settings-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .cookie-settings-modal {
        position: relative;
        background: #fff;
        color: #1a1a1a;
        width: 100%;
        max-width: 420px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 6px;
        padding: 24px 24px 0;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .cookie-settings-close {
        position: absolute;
        top: 12px;
        right: 14px;
        background: none;
        border: none;
        font-size: 24px;
        line-height: 1;
        color: #666;
        cursor: pointer;
    }

    .cookie-settings-close:hover {
        color: #1a1a1a;
    }

    .cookie-settings-modal h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 14px;
        padding-right: 24px;
    }

    .cookie-settings-modal>p {
        font-size: 14px;
        line-height: 1.6;
        color: #333;
        margin: 0 0 20px;
    }

    .cookie-settings-category {
        border-top: 1px solid #e2e2e2;
        margin: 0 -24px;
    }

    .cookie-settings-category-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f5f5f5;
        border: none;
        padding: 14px 24px;
        font-size: 14px;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
        color: #1a1a1a;
    }

    .cookie-settings-chevron {
        display: inline-block;
        transition: transform 0.2s ease;
        font-size: 18px;
        line-height: 1;
    }

    .cookie-settings-category-toggle[aria-expanded="true"] .cookie-settings-chevron {
        transform: rotate(90deg);
    }

    .cookie-settings-category-body {
        display: none;
        padding: 16px 24px 20px;
    }

    .cookie-settings-category-toggle[aria-expanded="true"]+.cookie-settings-category-body {
        display: block;
    }

    .cookie-settings-category-body p {
        font-size: 13px;
        line-height: 1.6;
        color: #333;
        margin: 0 0 14px;
    }

    .cookie-settings-switch-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cookie-settings-switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 22px;
        border-radius: 999px;
        background: #ff4757;
        flex-shrink: 0;
        cursor: not-allowed;
    }

    .cookie-settings-switch::before {
        content: '';
        position: absolute;
        top: 2px;
        right: 2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
    }

    .cookie-settings-switch-label {
        font-size: 13px;
        font-weight: 700;
        color: #ff4757;
    }
</style>

<script>
    (function() {
        const COOKIE_CONSENT_KEY = 'proxel_cookie_consent';

        function showCookieConsent() {
            const banner = document.getElementById('cookie-consent');
            if (banner) {
                banner.style.display = 'block';
            }
        }

        function getCookieConsent() {
            try {
                return localStorage.getItem(COOKIE_CONSENT_KEY);
            } catch (e) {
                return null;
            }
        }

        function setCookieConsent(accepted) {
            try {
                localStorage.setItem(COOKIE_CONSENT_KEY, accepted ? 'accepted' : 'rejected');
            } catch (e) {}

            if (accepted) {
                // Set actual cookies or tracking code here if needed
                console.log('Cookies accepted');
            } else {
                console.log('Cookies rejected');
            }

            hideCookieConsent();
        }

        function hideCookieConsent() {
            const banner = document.getElementById('cookie-consent');
            if (!banner) return;
            banner.style.animation = 'slideUp 0.3s ease-in-out reverse';
            setTimeout(() => {
                banner.style.display = 'none';
            }, 300);
        }

        document.getElementById('cookie-accept')?.addEventListener('click', function() {
            setCookieConsent(true);
        });

        document.getElementById('cookie-reject')?.addEventListener('click', function() {
            setCookieConsent(false);
        });

        // Only show the banner if the visitor hasn't accepted cookies yet.
        if (getCookieConsent() !== 'accepted') {
            showCookieConsent();
        }

        // Cookie settings popup
        function openCookieSettings() {
            const overlay = document.getElementById('cookie-settings-overlay');
            if (overlay) overlay.style.display = 'flex';
        }

        function closeCookieSettings() {
            const overlay = document.getElementById('cookie-settings-overlay');
            if (overlay) overlay.style.display = 'none';
        }

        document.addEventListener('click', function(event) {
            if (event.target.closest('#cookie-settings-link')) {
                event.preventDefault();
                openCookieSettings();
            }

            if (event.target.id === 'cookie-settings-close' || event.target.id ===
                'cookie-settings-overlay') {
                closeCookieSettings();
            }

            const categoryToggle = event.target.closest('.cookie-settings-category-toggle');
            if (categoryToggle) {
                const expanded = categoryToggle.getAttribute('aria-expanded') === 'true';
                categoryToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCookieSettings();
            }
        });
    })();
</script>
