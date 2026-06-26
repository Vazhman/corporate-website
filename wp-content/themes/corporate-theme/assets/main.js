/* AccordGroup Corporate main.js */
(function() {
  'use strict';

  const header = document.getElementById('site-header');
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobile-menu');

  // Sticky header
  if (header) {
    window.addEventListener('scroll', function() {
      header.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });
  }

  // Hamburger
  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', function() {
      const open = mobileMenu.classList.toggle('open');
      hamburger.setAttribute('aria-expanded', open);
    });
  }

  // Counter animation
  function animateCounter(el) {
    const target = parseFloat(el.dataset.target);
    const suffix = el.dataset.suffix || '';
    const duration = 2000;
    const start = performance.now();
    function update(now) {
      const p = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.floor(target * eased) + suffix;
      if (p < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
  }

  // Reveal + counters
  const io = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        if (entry.target.classList.contains('hero-stat-num')) {
          animateCounter(entry.target);
        }
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  document.querySelectorAll('.reveal, .hero-stat-num').forEach(function(el) { io.observe(el); });

  // Accordion
  document.querySelectorAll('.accordion-trigger').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const idx = btn.dataset.index;
      const body = document.getElementById('acc-body-' + idx);
      const isOpen = btn.classList.contains('open');
      // Close all
      document.querySelectorAll('.accordion-trigger').forEach(function(b) { b.classList.remove('open'); b.setAttribute('aria-expanded', 'false'); });
      document.querySelectorAll('.accordion-body').forEach(function(b) { b.classList.remove('open'); });
      // Open clicked (if was closed)
      if (!isOpen && body) {
        btn.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
        body.classList.add('open');
      }
    });
  });
})();
