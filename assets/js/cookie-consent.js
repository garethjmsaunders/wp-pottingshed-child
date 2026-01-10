(function () {
  const STORAGE_KEY = "ds45_cookie_consent_v1"; // bump version if you change behaviour
  const CLARITY_PROJECT_ID = "YOUR_CLARITY_ID_HERE"; // set this

  function getConsent() {
    try {
      return localStorage.getItem(STORAGE_KEY);
    } catch (e) {
      return null;
    }
  }

  function setConsent(value) {
    try {
      localStorage.setItem(STORAGE_KEY, value);
    } catch (e) {
      // If storage is blocked, do nothing. Banner will reappear next visit.
    }
  }

  function loadClarity(projectId) {
    if (!projectId || projectId === "YOUR_CLARITY_ID_HERE") return;

    // Avoid double-loading
    if (window.clarity) return;

    (function (c, l, a, r, i, t, y) {
      c[a] =
        c[a] ||
        function () {
          (c[a].q = c[a].q || []).push(arguments);
        };
      t = l.createElement(r);
      t.async = 1;
      t.src = "https://www.clarity.ms/tag/" + i;
      y = l.getElementsByTagName(r)[0];
      y.parentNode.insertBefore(t, y);
    })(window, document, "clarity", "script", projectId);
  }

  function showBanner() {
    const el = document.getElementById("cookie-consent");
    if (!el) return;
    el.hidden = false;

    el.addEventListener("click", function (e) {
      const btn = e.target.closest("[data-consent]");
      if (!btn) return;

      const choice = btn.getAttribute("data-consent");
      if (choice === "accept") {
        setConsent("accept");
        loadClarity(CLARITY_PROJECT_ID);
      } else {
        setConsent("decline");
      }

      el.hidden = true;
    });
  }

  function init() {
    const consent = getConsent();

    if (consent === "accept") {
      loadClarity(CLARITY_PROJECT_ID);
      return;
    }

    if (consent === "decline") {
      return;
    }

    // No choice yet
    showBanner();
  }

  // Optional: expose a helper to reopen banner from your privacy page link
  window.ds45CookieConsent = {
    reset: function () {
      try {
        localStorage.removeItem(STORAGE_KEY);
      } catch (e) {}
      const el = document.getElementById("cookie-consent");
      if (el) el.hidden = false;
    },
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
