/**
 * WenTao theme front-end interactions.
 * - Mobile drawer navigation
 * - Night mode toggle
 * - Mobile header parallax / top bar reveal
 * - Back-to-top visibility
 * - TOC scrollspy (right rail + mobile drawer)
 * - Copy button for code blocks
 */
(function () {
  "use strict";

  var settings = window.wentaoSettings || {};
  var i18n = settings.i18n || {};
  var openLabel = i18n.openMenu || "Open menu";
  var closeLabel = i18n.closeMenu || "Close menu";
  var copyLabel = i18n.copy || "Copy code";
  var copiedLabel = i18n.copied || "Copied";
  var reduceMotion =
    window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------------------------------------------------------------------
   * Night mode
   * ------------------------------------------------------------------- */
  var nightButtons = Array.prototype.slice.call(
    document.querySelectorAll("[data-night-toggle]")
  );

  var syncNightButtons = function (on) {
    nightButtons.forEach(function (button) {
      button.setAttribute("aria-pressed", on ? "true" : "false");
    });
  };

  var setNightMode = function (on) {
    document.documentElement.classList.toggle("night", on);
    syncNightButtons(on);

    try {
      window.localStorage.setItem("wentao-night", on ? "1" : "0");
    } catch (e) {
      /* ignore storage failures */
    }

    document.cookie =
      "night=" + (on ? "1" : "0") + ";path=/;max-age=31536000;SameSite=Lax";

    var meta = document.getElementById("theme-color-meta");
    if (meta) {
      meta.setAttribute("content", on ? "#121212" : "#ffffff");
    }
  };

  if (nightButtons.length) {
    syncNightButtons(document.documentElement.classList.contains("night"));

    nightButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        setNightMode(!document.documentElement.classList.contains("night"));
      });
    });

    // Follow system changes when the reader has not chosen manually.
    if (window.matchMedia) {
      var media = window.matchMedia("(prefers-color-scheme: dark)");
      var onSystemChange = function (event) {
        var stored = null;
        try {
          stored = window.localStorage.getItem("wentao-night");
        } catch (e) {
          stored = null;
        }
        if (stored === "1" || stored === "0") {
          return;
        }
        setNightMode(event.matches);
      };

      if (media.addEventListener) {
        media.addEventListener("change", onSystemChange);
      } else if (media.addListener) {
        media.addListener(onSystemChange);
      }
    }
  }

  /* ---------------------------------------------------------------------
   * Mobile drawer
   * ------------------------------------------------------------------- */
  var toggle = document.getElementById("nav-toggle");
  var drawer = document.getElementById("drawer");
  var mask = document.getElementById("drawer-mask");

  if (toggle && drawer && mask) {
    var lastFocused = null;
    var closeTimer = null;

    var setOpen = function (open) {
      if (closeTimer) {
        window.clearTimeout(closeTimer);
        closeTimer = null;
      }

      if (open) {
        lastFocused = document.activeElement;
        mask.hidden = false;
        // Force reflow so the opacity transition plays.
        void mask.offsetWidth;
        mask.classList.add("is-open");
        drawer.classList.add("is-open");
        drawer.setAttribute("aria-hidden", "false");
        document.body.classList.add("drawer-open");
        toggle.setAttribute("aria-expanded", "true");
        toggle.setAttribute("aria-label", closeLabel);
        var focusable = drawer.querySelector(
          "a[href], button, input, [tabindex]:not([tabindex='-1'])"
        );
        if (focusable) {
          window.setTimeout(function () {
            focusable.focus();
          }, 50);
        }
      } else {
        mask.classList.remove("is-open");
        drawer.classList.remove("is-open");
        drawer.setAttribute("aria-hidden", "true");
        document.body.classList.remove("drawer-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", openLabel);
        closeTimer = window.setTimeout(function () {
          if (!drawer.classList.contains("is-open")) {
            mask.hidden = true;
          }
        }, 300);
        if (lastFocused && typeof lastFocused.focus === "function") {
          lastFocused.focus();
        }
      }
    };

    toggle.addEventListener("click", function () {
      setOpen(!drawer.classList.contains("is-open"));
    });

    mask.addEventListener("click", function () {
      setOpen(false);
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && drawer.classList.contains("is-open")) {
        setOpen(false);
      }

      if (event.key !== "Tab" || !drawer.classList.contains("is-open")) {
        return;
      }

      var focusable = drawer.querySelectorAll(
        "a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex='-1'])"
      );
      if (!focusable.length) {
        return;
      }

      var first = focusable[0];
      var last = focusable[focusable.length - 1];

      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    });

    // Close the drawer when a navigation or TOC link is tapped.
    drawer.addEventListener("click", function (event) {
      var target = event.target;
      if (target && target.closest && target.closest("a") && !target.closest(".drawer-head")) {
        setOpen(false);
      }
    });

    // Reset state if resized to desktop while open.
    window.addEventListener("resize", function () {
      if (window.innerWidth > 1020 && drawer.classList.contains("is-open")) {
        setOpen(false);
      }
    });
  }

  /* ---------------------------------------------------------------------
   * Mobile top bar reveal + header parallax (BYVoid style)
   * ------------------------------------------------------------------- */
  var topNav = document.getElementById("top-nav");
  var mobileHeader = document.querySelector(".mobile-header");
  var mobileTicking = false;

  var updateMobileChrome = function () {
    if (!topNav || !mobileHeader) {
      return;
    }

    if (window.innerWidth > 1020) {
      topNav.classList.remove("is-scrolled");
      mobileHeader.style.transform = "";
      mobileHeader.style.opacity = "";
      return;
    }

    var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
    var navHeight = topNav.offsetHeight || 56;
    var headHeight = mobileHeader.offsetHeight || 0;
    var threshold = Math.max(1, headHeight - navHeight * 0.8);
    var navOpacity = Math.min(1, Math.max(0, scrollY / threshold));

    topNav.classList.toggle("is-scrolled", navOpacity >= 1);

    if (!reduceMotion) {
      mobileHeader.style.transform =
        "translateZ(0) translateY(" + 0.3 * scrollY + "px)";
      mobileHeader.style.opacity = String(Math.max(0, 1 - navOpacity));
    }
  };

  if (topNav && mobileHeader) {
    var onMobileScroll = function () {
      if (mobileTicking) {
        return;
      }
      mobileTicking = true;
      window.requestAnimationFrame(function () {
        updateMobileChrome();
        mobileTicking = false;
      });
    };

    updateMobileChrome();
    window.addEventListener("scroll", onMobileScroll, { passive: true });
    window.addEventListener("resize", onMobileScroll);
  }

  /* ---------------------------------------------------------------------
   * Back-to-top visibility
   * ------------------------------------------------------------------- */
  var backTop = document.getElementById("globalBackToTop");

  if (backTop) {
    var updateBackTop = function () {
      var shouldHide = (window.pageYOffset || 0) <= 0;
      backTop.classList.toggle("is-invisible", shouldHide);
    };
    updateBackTop();
    window.addEventListener("scroll", updateBackTop, { passive: true });
  }

  /* ---------------------------------------------------------------------
   * TOC scrollspy (rail and drawer)
   * ------------------------------------------------------------------- */
  var tocLinks = Array.prototype.slice.call(
    document.querySelectorAll(".toc .toc-link")
  );

  if (tocLinks.length) {
    var headingMap = {};
    var itemParents = {};

    tocLinks.forEach(function (link) {
      var href = link.getAttribute("href") || "";
      if (href.charAt(0) !== "#") {
        return;
      }

      var id = decodeURIComponent(href.slice(1));
      var heading = document.getElementById(id);
      if (!heading) {
        return;
      }

      headingMap[id] = heading;
      if (!itemParents[id]) {
        itemParents[id] = [];
      }
      itemParents[id].push(link.parentElement);
    });

    var ids = Object.keys(headingMap);

    if (ids.length) {
      var activeId = null;

      var setActive = function (id) {
        if (id === activeId) {
          return;
        }
        activeId = id;

        Object.keys(itemParents).forEach(function (key) {
          itemParents[key].forEach(function (item) {
            item.classList.toggle("is-active", key === id);
          });
        });
      };

      var updateActive = function () {
        var offset = window.innerWidth <= 1020 ? 100 : 120;
        var active = ids[0];

        for (var i = 0; i < ids.length; i++) {
          var rect = headingMap[ids[i]].getBoundingClientRect();
          if (rect.top <= offset) {
            active = ids[i];
          } else {
            break;
          }
        }

        // If the page is scrolled to the very bottom, highlight the last heading.
        if (
          window.innerHeight + (window.pageYOffset || 0) >=
          document.documentElement.scrollHeight - 2
        ) {
          active = ids[ids.length - 1];
        }

        setActive(active);
      };

      var tocTicking = false;
      var onTocScroll = function () {
        if (tocTicking) {
          return;
        }
        tocTicking = true;
        window.requestAnimationFrame(function () {
          updateActive();
          tocTicking = false;
        });
      };

      updateActive();
      window.addEventListener("scroll", onTocScroll, { passive: true });
      window.addEventListener("resize", onTocScroll);

      tocLinks.forEach(function (link) {
        link.addEventListener("click", function () {
          var href = link.getAttribute("href") || "";
          if (href.charAt(0) === "#") {
            setActive(decodeURIComponent(href.slice(1)));
          }
        });
      });
    }
  }

  /* ---------------------------------------------------------------------
   * Copy button for code blocks
   * ------------------------------------------------------------------- */
  if (navigator.clipboard && document.querySelectorAll) {
    var pres = document.querySelectorAll(".post-body pre");

    Array.prototype.forEach.call(pres, function (pre) {
      if (pre.querySelector(".code-copy")) {
        return;
      }

      var code = pre.querySelector("code") || pre;
      var button = document.createElement("button");

      button.type = "button";
      button.className = "code-copy";
      button.textContent = copyLabel;
      button.setAttribute("aria-label", copyLabel);

      button.addEventListener("click", function () {
        navigator.clipboard
          .writeText(code.innerText || code.textContent || "")
          .then(function () {
            button.textContent = copiedLabel;
            button.classList.add("is-copied");
            window.setTimeout(function () {
              button.textContent = copyLabel;
              button.classList.remove("is-copied");
            }, 1600);
          })
          .catch(function () {
            /* clipboard not permitted */
          });
      });

      pre.appendChild(button);
    });
  }
})();
