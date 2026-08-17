/*
 * Popups (Ticket 005)
 *
 * The server already decided which popups may be delivered. This file only
 * decides when they open, how often a visitor sees them and how they close.
 *
 * Not bundled through vite on purpose: the file has no dependencies and works
 * without a build step, just like assets/css/popups.css.
 */
(function () {
    "use strict";

    var DAY = 86400000;

    // the popup that is currently open – never more than one at a time
    var current = null;

    // popups whose trigger fired while the consent for their category was missing
    var waitingForConsent = [];

    function readState(key) {
        try {
            return JSON.parse(window.localStorage.getItem(key)) || {};
        } catch (error) {
            return {};
        }
    }

    function writeState(key, state) {
        try {
            window.localStorage.setItem(key, JSON.stringify(state));
        } catch (error) {
            /* storage unavailable (private mode, quota) – popup just shows again */
        }
    }

    function seenThisSession(key) {
        try {
            return window.sessionStorage.getItem(key) === "1";
        } catch (error) {
            return false;
        }
    }

    function markSession(key) {
        try {
            window.sessionStorage.setItem(key, "1");
        } catch (error) {
            /* ignore */
        }
    }

    /**
     * Has the visitor seen this popup recently enough to skip it?
     */
    function isSuppressed(popup) {
        var key = popup.dataset.popup;
        var frequency = popup.dataset.frequency;

        if (frequency === "always") {
            return false;
        }

        if (frequency === "session") {
            return seenThisSession(key);
        }

        var state = readState(key);
        var last = state.closedAt || state.shownAt;

        if (!last) {
            return false;
        }

        if (frequency === "once") {
            return true;
        }

        var days = frequency === "day" ? 1 : parseInt(popup.dataset.days, 10) || 1;

        return Date.now() - last < days * DAY;
    }

    /**
     * Popups that are not technically necessary must not open before the
     * visitor accepted their consent category.
     */
    function consentGiven(popup) {
        var category = popup.dataset.consent;

        if (!category || category === "necessary") {
            return true;
        }

        var consent = window.CookieConsent;

        if (!consent || typeof consent.acceptedCategory !== "function") {
            return false;
        }

        return consent.acceptedCategory(category);
    }

    function isPreview(popup) {
        return popup.dataset.popupPreview === "true";
    }

    function open(popup) {
        if (current || popup.open) {
            return;
        }

        current = popup;

        if (typeof popup.showModal === "function") {
            popup.showModal();
        } else {
            popup.setAttribute("open", "");
        }

        if (isPreview(popup)) {
            return;
        }

        var key = popup.dataset.popup;
        var state = readState(key);

        state.shown = true;
        state.shownAt = Date.now();
        writeState(key, state);

        if (popup.dataset.frequency === "session") {
            markSession(key);
        }
    }

    function close(popup) {
        if (typeof popup.close === "function") {
            popup.close();
        } else {
            popup.removeAttribute("open");
            onClosed(popup);
        }
    }

    function onClosed(popup) {
        if (current === popup) {
            current = null;
        }

        if (isPreview(popup)) {
            return;
        }

        var key = popup.dataset.popup;
        var state = readState(key);

        state.closed = true;
        state.closedAt = Date.now();
        writeState(key, state);
    }

    /**
     * Called by every trigger. Re-checks all conditions, because consent or
     * another popup may have changed since the trigger was armed.
     */
    function request(popup) {
        if (current || popup.open || isSuppressed(popup)) {
            return;
        }

        if (consentGiven(popup) === false) {
            if (waitingForConsent.indexOf(popup) === -1) {
                waitingForConsent.push(popup);
            }
            return;
        }

        open(popup);
    }

    function onConsentChange() {
        var pending = waitingForConsent;
        waitingForConsent = [];

        pending.forEach(request);
    }

    function armTrigger(popup) {
        var trigger = popup.dataset.trigger;

        if (trigger === "scroll") {
            var target = Math.min(100, Math.max(1, parseInt(popup.dataset.scroll, 10) || 50));

            var onScroll = function () {
                var scrollable = document.documentElement.scrollHeight - window.innerHeight;
                var reached = scrollable <= 0
                    ? 100
                    : ((window.scrollY || window.pageYOffset) / scrollable) * 100;

                if (reached >= target) {
                    window.removeEventListener("scroll", onScroll);
                    request(popup);
                }
            };

            window.addEventListener("scroll", onScroll, { passive: true });
            onScroll();
            return;
        }

        if (trigger === "exit") {
            // exit intent is only meaningful where a mouse pointer exists
            if (window.matchMedia && window.matchMedia("(pointer: fine)").matches === false) {
                return;
            }

            var onLeave = function (event) {
                if (event.clientY > 0 || event.relatedTarget) {
                    return;
                }

                document.removeEventListener("mouseout", onLeave);
                request(popup);
            };

            document.addEventListener("mouseout", onLeave);
            return;
        }

        var delay = (parseInt(popup.dataset.delay, 10) || 0) * 1000;

        window.setTimeout(function () {
            request(popup);
        }, delay);
    }

    function setup(popup) {
        popup.addEventListener("close", function () {
            onClosed(popup);
        });

        // the dialog element closes on escape by default
        popup.addEventListener("cancel", function (event) {
            if (popup.dataset.closeEscape !== "true") {
                event.preventDefault();
            }
        });

        popup.addEventListener("click", function (event) {
            if (event.target.closest("[data-popup-close]")) {
                close(popup);
                return;
            }

            // a click on the dialog element itself is a click on the backdrop
            if (event.target === popup && popup.dataset.closeBackdrop === "true") {
                close(popup);
            }
        });

        if (isPreview(popup)) {
            open(popup);
            return;
        }

        armTrigger(popup);
    }

    function init() {
        var popups = Array.prototype.slice.call(document.querySelectorAll("[data-popup]"));

        if (popups.length === 0) {
            return;
        }

        // highest priority first, so it wins when several triggers are ready
        popups.sort(function (a, b) {
            return (parseInt(b.dataset.priority, 10) || 0) - (parseInt(a.dataset.priority, 10) || 0);
        });

        popups.forEach(setup);

        window.addEventListener("cc:onConsent", onConsentChange);
        window.addEventListener("cc:onChange", onConsentChange);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
