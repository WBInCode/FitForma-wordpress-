/* ==========================================================================
   FITNESS WOW — Animation & Interaction Engine
   ========================================================================== */
;(function () {
  'use strict';

  /* ---------- Intersection Observer Fallback for SDA ---------- */
  const sdaSupported = CSS.supports && CSS.supports('animation-timeline', 'view()');

  if (!sdaSupported) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.sda-up, .sda-wipe, .sda-left, .sda-right').forEach((el) => {
      observer.observe(el);
    });
  }

  /* ---------- Sticky Header — Auto-hide on Scroll ---------- */
  const header = document.querySelector('.site-header');
  if (header) {
    let lastY = 0;
    let ticking = false;

    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          const y = window.scrollY;
          if (y > 80) {
            header.classList.add('scrolled');
            header.classList.toggle('hidden', y > lastY && y > 300);
          } else {
            header.classList.remove('scrolled', 'hidden');
          }
          lastY = y;
          ticking = false;
        });
        ticking = true;
      }
    });
  }

  /* ---------- Mobile Nav Toggle ---------- */
  const navToggle = document.querySelector('.nav-toggle');
  const mobileNav = document.querySelector('.mobile-nav');

  if (navToggle && mobileNav) {
    navToggle.addEventListener('click', () => {
      const open = mobileNav.classList.toggle('open');
      navToggle.classList.toggle('active', open);
      navToggle.setAttribute('aria-expanded', String(open));
      document.body.style.overflow = open ? 'hidden' : '';
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        mobileNav.classList.remove('open');
        navToggle.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      });
    });
  }

  /* ---------- Counter Animation ---------- */
  function animateCounter(el) {
    const target = parseInt(el.dataset.target, 10);
    const suffix = el.dataset.suffix || '';
    const duration = 2000;
    let start = 0;
    const step = (ts) => {
      if (!start) start = ts;
      const progress = Math.min((ts - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
      el.textContent = Math.floor(eased * target) + suffix;
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }

  const counterObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.3 }
  );

  document.querySelectorAll('[data-target]').forEach((el) => {
    counterObserver.observe(el);
  });

  /* ---------- Pricing Toggle ---------- */
  const toggleBtns = document.querySelectorAll('.toggle-btn');
  const priceCards = document.querySelectorAll('.price-card');

  toggleBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const period = btn.dataset.period; // 'monthly' or 'yearly'
      toggleBtns.forEach((b) => {
        b.classList.remove('active');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-pressed', 'true');

      priceCards.forEach((card) => {
        const amountEl = card.querySelector('.price-amount');
        if (!amountEl) return;
        const val = amountEl.dataset[period]; // data-monthly or data-yearly
        if (val) amountEl.textContent = val;
      });
    });
  });

  /* ---------- Magnetic Button ---------- */
  document.querySelectorAll('.btn-magnetic').forEach((btn) => {
    const strength = 0.3;

    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * strength}px, ${y * strength}px)`;
    });

    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
      btn.style.transition = 'transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
      setTimeout(() => { btn.style.transition = ''; }, 400);
    });
  });

  /* ---------- Smooth Scroll for Anchor Links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const id = link.getAttribute('href');
      if (!id || id === '#') return;
      const target = document.querySelector(id);
      if (target) {
        e.preventDefault();
        const headerH = header ? header.offsetHeight : 0;
        const top = target.getBoundingClientRect().top + window.scrollY - headerH - 16;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

  /* ---------- Scroll Progress (JS fallback for no SDA) ---------- */
  if (!sdaSupported) {
    const bar = document.querySelector('.scroll-progress');
    if (bar) {
      window.addEventListener('scroll', () => {
        const scrollH = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = scrollH > 0 ? window.scrollY / scrollH : 0;
        bar.style.transform = 'scaleX(' + ratio + ')';
      });
    }
  }

  /* ---------- Contact Form — AJAX Submit ---------- */
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const btn = contactForm.querySelector('button[type="submit"]');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = 'Wysyłanie...';

      // Remove previous messages
      const oldMsg = contactForm.querySelector('.form-message');
      if (oldMsg) oldMsg.remove();

      const formData = new FormData(contactForm);
      formData.append('action', 'fitness_wow_contact');
      formData.append('nonce', (typeof fitnessWow !== 'undefined') ? fitnessWow.nonce : '');

      const ajaxUrl = (typeof fitnessWow !== 'undefined') ? fitnessWow.ajaxUrl : '/wp-admin/admin-ajax.php';

      fetch(ajaxUrl, { method: 'POST', body: formData })
        .then((res) => res.json())
        .then((data) => {
          const msg = document.createElement('div');
          msg.className = 'form-message ' + (data.success ? 'form-message--ok' : 'form-message--err');
          msg.textContent = data.data ? data.data.message : (data.success ? 'Wysłano!' : 'Błąd. Spróbuj ponownie.');
          contactForm.appendChild(msg);

          if (data.success) {
            contactForm.reset();
          }
        })
        .catch(() => {
          const msg = document.createElement('div');
          msg.className = 'form-message form-message--err';
          msg.textContent = 'Błąd połączenia. Spróbuj ponownie lub zadzwoń.';
          contactForm.appendChild(msg);
        })
        .finally(() => {
          btn.disabled = false;
          btn.innerHTML = originalText;
        });
    });
  }
})();
