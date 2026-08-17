<?php

/**
 * Everything that belongs into the <head>: the predefined tracking services
 * and all additional scripts with position "head".
 *
 * All of them are handed to the consent library as blocked scripts. If the
 * cookie consent is switched off in the dashboard, no consent can be collected
 * and nothing is rendered at all – see $site->consentAllows().
 */

// the ids end up inside javascript string literals and a url, so they are
// reduced to the characters the providers actually use
$id = fn ($field) => preg_replace('/[^A-Za-z0-9_-]/', '', (string) $field->value());

$ga4   = $id($site->trackingGa4Id());
$gtm   = $id($site->trackingGtmId());
$pixel = $id($site->trackingFacebookPixelId());

$hasGoogle = ($ga4 || $gtm) && $site->consentAllows('measurement');
$hasPixel  = $pixel && $site->consentAllows('marketing');

?>

<?php if ($hasGoogle): ?>
    <?php /* Google Consent Mode: denies all storage up front. Runs before any
             consent and neither sets cookies nor loads external resources. */ ?>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('consent', 'default', {
            analytics_storage: 'denied',
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied'
        });
    </script>

    <?php /* Mirrors the visitor's choice back into Google Consent Mode, both on
             page load and on every later change or withdrawal. */ ?>
    <script>
        (function() {
            function syncGoogleConsent() {
                if (!window.CookieConsent || typeof window.gtag !== 'function') {
                    return;
                }

                var measurement = window.CookieConsent.acceptedCategory('measurement');
                var marketing = window.CookieConsent.acceptedCategory('marketing');

                gtag('consent', 'update', {
                    analytics_storage: measurement ? 'granted' : 'denied',
                    ad_storage: marketing ? 'granted' : 'denied',
                    ad_user_data: marketing ? 'granted' : 'denied',
                    ad_personalization: marketing ? 'granted' : 'denied'
                });
            }

            window.addEventListener('cc:onConsent', syncGoogleConsent);
            window.addEventListener('cc:onChange', syncGoogleConsent);
        })();
    </script>
<?php endif ?>

<?php if ($ga4 && $site->consentAllows('measurement')): ?>
    <script
        type="text/plain"
        data-category="measurement"
        data-service="Google Analytics"
        async
        src="https://www.googletagmanager.com/gtag/js?id=<?= esc($ga4, 'attr') ?>"></script>

    <script type="text/plain" data-category="measurement" data-service="Google Analytics">
        gtag('js', new Date());
        gtag('config', '<?= esc($ga4) ?>', {
            anonymize_ip: true
        });
    </script>
<?php endif ?>

<?php if ($gtm && $site->consentAllows('measurement')): ?>
    <?php /* No <noscript> iframe on purpose: it would load the Tag Manager
             without any chance to ask for consent first. */ ?>
    <script type="text/plain" data-category="measurement" data-service="Google Tag Manager">
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', '<?= esc($gtm) ?>');
    </script>
<?php endif ?>

<?php if ($hasPixel): ?>
    <?php /* No <noscript> tracking pixel on purpose, see above. */ ?>
    <script type="text/plain" data-category="marketing" data-service="Facebook Pixel">
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');

        fbq('init', '<?= esc($pixel) ?>');
        fbq('track', 'PageView');
    </script>
<?php endif ?>

<?php foreach ($site->trackingScriptsFor('head') as $script): ?>
    <?php snippet('tracking/script', [
        'code'     => $script->code()->value(),
        'category' => $script->category()->value(),
        'service'  => $script->name()->value(),
    ]) ?>
<?php endforeach ?>
