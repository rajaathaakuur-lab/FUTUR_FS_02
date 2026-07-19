/**
 * LeadFlow — light UI enhancements
 */
(function () {
  function animateCounters() {
    document.querySelectorAll("[data-count]").forEach(function (el) {
      var target = parseInt(el.getAttribute("data-count"), 10) || 0;
      var duration = 700;
      var start = performance.now();

      function frame(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = String(Math.round(target * eased));
        if (progress < 1) {
          requestAnimationFrame(frame);
        }
      }

      requestAnimationFrame(frame);
    });
  }

  function autoHideAlerts() {
    document.querySelectorAll(".alert").forEach(function (alert) {
      setTimeout(function () {
        alert.style.transition = "opacity 0.35s ease, transform 0.35s ease";
        alert.style.opacity = "0";
        alert.style.transform = "translateY(-6px)";
        setTimeout(function () {
          if (alert.parentNode) {
            alert.parentNode.removeChild(alert);
          }
        }, 380);
      }, 4500);
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    animateCounters();
    autoHideAlerts();
  });
})();
