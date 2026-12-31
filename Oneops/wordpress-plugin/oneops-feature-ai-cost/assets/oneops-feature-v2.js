/* OneOps Landing Page — JavaScript */
(function () {
  'use strict';

  /* ── Smooth scroll for anchor links ── */
  var wrap = document.querySelector('.oneops-wrap');
  if (wrap) {
    wrap.querySelectorAll('a[href^="#"]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        var href = a.getAttribute('href');
        if (href === '#') return;
        var target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  /* ── Elementor Popup via action URL ──
     Same mechanism as Elementor's own button widget.
     We find a hidden anchor with the action URL and click it —
     Elementor's own JS intercepts the click and opens the popup.
  ── */
  var actionUrl = (typeof oneopsData !== 'undefined') ? oneopsData.actionUrl : null;

  // Create a hidden anchor with the Elementor popup action URL
  // and inject it into the page once — Elementor listens for clicks on these.
  var triggerAnchor = null;

  function getTriggerAnchor() {
    if (triggerAnchor) return triggerAnchor;
    if (!actionUrl) return null;

    triggerAnchor = document.createElement('a');
    triggerAnchor.href = actionUrl;
    triggerAnchor.style.cssText = 'position:absolute;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;';
    triggerAnchor.setAttribute('aria-hidden', 'true');
    triggerAnchor.setAttribute('tabindex', '-1');
    document.body.appendChild(triggerAnchor);
    return triggerAnchor;
  }

  // Delegate click on any .oneops-popup-btn
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.oneops-popup-btn');
    if (!btn) return;
    e.preventDefault();

    var anchor = getTriggerAnchor();
    if (anchor) {
      // Simulate a real click that Elementor's event listener will catch
      anchor.click();
    }
  });

  /* ── FAQ Accordion ── */
  document.addEventListener('click', function (e) {
    var question = e.target.closest('.faq-question');
    if (!question) return;
    var item = question.closest('.faq-item');
    if (!item) return;

    var isActive = item.classList.contains('active');

    // Close all FAQ items
    document.querySelectorAll('.oneops-wrap .faq-item.active').forEach(function (el) {
      el.classList.remove('active');
      el.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
    });

    // Open clicked item if it wasn't already open
    if (!isActive) {
      item.classList.add('active');
      question.setAttribute('aria-expanded', 'true');
    }
  });

  /* ── Capabilities Tabs ── */
  var wrapEl = document.querySelector('.oneops-wrap');
  if (wrapEl) {
    wrapEl.querySelectorAll('.tab-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        wrapEl.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
        wrapEl.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.remove('active'); });
        btn.classList.add('active');
        var targetPanel = wrapEl.querySelector('#panel-' + btn.getAttribute('data-tab'));
        if (targetPanel) {
          targetPanel.classList.add('active');
        }
      });
    });
  }

})();
