/* Katechs theme behaviour: mobile menu, scroll reveal (once), pill tabs. No dependencies. */
(function () {
    'use strict';

    // Mobile menu
    var nav = document.querySelector('[data-k-nav]');
    var toggle = document.querySelector('[data-k-nav-toggle]');
    if (nav && toggle) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Scroll reveal: fade + rise once when the element enters the screen
    var items = document.querySelectorAll('.k-rv');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!('IntersectionObserver' in window) || reduce) {
        items.forEach(function (el) { el.classList.add('k-in'); });
    } else {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('k-in');
                    io.unobserve(e.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px' });
        items.forEach(function (el) { io.observe(el); });
    }

    // Tabs: buttons with data-k-tab="id" inside [data-k-tabs="active-class"]; panels with data-k-panel="id"
    // inside the nearest [data-k-tabs-scope]. Without panels only the active state moves.
    document.querySelectorAll("[data-k-tabs]").forEach(function (group) {
        var cls = group.getAttribute("data-k-tabs") || "active";
        var scope = group.closest("[data-k-tabs-scope]") || group.parentElement;
        group.addEventListener("click", function (ev) {
            var btn = ev.target.closest("[data-k-tab]");
            if (!btn) {
                return;
            }
            var id = btn.getAttribute("data-k-tab");
            group.querySelectorAll("[data-k-tab]").forEach(function (b) {
                var on = b === btn;
                b.classList.toggle(cls, on);
                b.setAttribute("aria-selected", on ? "true" : "false");
                b.setAttribute("tabindex", on ? "0" : "-1");
            });
            scope.querySelectorAll("[data-k-panel]").forEach(function (p) {
                p.hidden = p.getAttribute("data-k-panel") !== id;
            });
        });
    });

    // Disclosure buttons (FAQ rows, plan "more"): aria-expanded + aria-controls
    document.addEventListener("click", function (ev) {
        var btn = ev.target.closest("button[aria-expanded][aria-controls], [role=button][aria-expanded][aria-controls]");
        if (!btn || btn.getAttribute("role") === "tab") {
            return;
        }
        var target = document.getElementById(btn.getAttribute("aria-controls"));
        if (!target) {
            return;
        }
        var open = btn.getAttribute("aria-expanded") !== "true";
        btn.setAttribute("aria-expanded", open ? "true" : "false");
        btn.classList.toggle("is-open", open);
        if (target.classList.contains("hub-acc")) {           // service-page FAQ
            target.classList.toggle("open", open);
            target.setAttribute("aria-hidden", open ? "false" : "true");
        } else if (btn.hasAttribute("data-k-more")) {          // plan card: show the rest of the list
            target.classList.toggle("is-open", open);
        } else {                                               // home FAQ (hidden attribute)
            target.hidden = !open;
        }
    });

    // Section sub-navigation: highlight the section on screen; mobile bar steps through them
    var subnav = document.querySelector("[data-k-subnav]");
    if (subnav && "IntersectionObserver" in window) {
        var links = Array.prototype.slice.call(subnav.querySelectorAll("a[href^=\"#\"]"));
        var secs = links.map(function (a) { return document.getElementById(a.getAttribute("href").slice(1)); });
        var bar = document.querySelector("[data-k-secbar]");
        var cur = 0;
        var paint = function (i) {
            if (i < 0) { return; }
            cur = i;
            links.forEach(function (a, n) {
                if (n === i) { a.setAttribute("aria-current", "true"); } else { a.removeAttribute("aria-current"); }
            });
            var a = links[i];
            var ul = subnav.querySelector("ul");
            if (ul && ul.scrollWidth > ul.clientWidth) { // keep the active pill in view (works in RTL too)
                var ar = a.getBoundingClientRect(), ur = ul.getBoundingClientRect();
                ul.scrollLeft += (ar.left + ar.width / 2) - (ur.left + ur.width / 2);
            }
            if (bar) {
                var now = bar.querySelector("[data-k-step=\"0\"]");
                var of = (bar.getAttribute("data-k-of") || "%n / %t").replace("%n", i + 1).replace("%t", links.length);
                var b = document.createElement("b"); b.textContent = links[i].textContent;
                var sm = document.createElement("small"); sm.textContent = of;
                now.textContent = ""; now.appendChild(b); now.appendChild(sm);
                bar.querySelector("[data-k-step=\"-1\"]").disabled = i === 0;
                bar.querySelector("[data-k-step=\"1\"]").disabled = i === links.length - 1;
            }
        };
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { paint(secs.indexOf(e.target)); }
            });
        }, { rootMargin: "-45% 0px -50% 0px" });
        secs.forEach(function (s) { if (s) { spy.observe(s); } });
        if (bar) {
            bar.addEventListener("click", function (ev) {
                var b = ev.target.closest("[data-k-step]");
                if (!b) { return; }
                var step = parseInt(b.getAttribute("data-k-step"), 10);
                var to = secs[Math.max(0, Math.min(secs.length - 1, cur + step))];
                if (to) { to.scrollIntoView({ behavior: reduce ? "auto" : "smooth" }); }
            });
            var showBar = function () { bar.classList.toggle("on", window.scrollY > window.innerHeight * 0.6); };
            window.addEventListener("scroll", showBar, { passive: true });
            showBar();
        }
    }
})();