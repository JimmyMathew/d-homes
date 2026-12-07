/**
* Based on: Restaurantly (BootstrapMade) - adapted for D-HOMES
* Template URL: https://bootstrapmade.com/restaurantly-restaurant-template/
* License: https://bootstrapmade.com/license/
*/

(function() {
  "use strict";

  const params = new URLSearchParams(window.location.search);

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader) return;
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    const open = document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
    mobileNavToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    mobileNavToggleBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  }

  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
        mobileNavToggleBtn.focus();
      }
    });
  }

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function(e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      if (this.parentNode.nextElementSibling) {
        this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      }
      e.stopImmediatePropagation();
    });
  });

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }

  if (scrollTop) {
    scrollTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    if (!window.AOS) return;
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false,
      disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
    });
  }
  window.addEventListener('load', aosInit);

  /**
   * Initiate glightbox
   */
  let lightbox = null;
  function initLightbox() {
    if (!window.GLightbox) return;
    if (lightbox) lightbox.destroy();
    lightbox = document.querySelector('.glightbox') ? GLightbox({ selector: '.glightbox' }) : null;
  }
  initLightbox();

  /**
   * Project filter (projects page)
   */
  document.querySelectorAll('.project-filters').forEach(function(filters) {
    const buttons = filters.querySelectorAll('button[data-filter]');
    const items = document.querySelectorAll('.project-item[data-category]');

    function applyFilter(button) {
      const filter = button.getAttribute('data-filter');
      buttons.forEach(b => {
        b.classList.toggle('filter-active', b === button);
        b.setAttribute('aria-pressed', b === button ? 'true' : 'false');
      });
      items.forEach(item => {
        const hidden = filter !== '*' && item.dataset.category !== filter;
        item.classList.toggle('is-hidden', hidden);
        // only the projects on show take part in the lightbox, so the arrows never open a hidden one
        const link = item.querySelector('a[data-gallery]');
        if (link) link.classList.toggle('glightbox', !hidden);
      });
      initLightbox();
      if (window.AOS && AOS.refresh) AOS.refresh();
    }

    buttons.forEach(b => b.addEventListener('click', () => applyFilter(b)));

    const wanted = params.get('filter');
    if (wanted) {
      const match = Array.from(buttons).find(b => b.getAttribute('data-filter') === wanted);
      if (match) applyFilter(match);
    }
  });

  /**
   * Before / after sliders (native range input drives the --pos custom property)
   */
  document.querySelectorAll('.ba-slider').forEach(function(slider) {
    const range = slider.querySelector('input.ba-range');
    if (!range) return;
    function update() {
      slider.style.setProperty('--pos', range.value + '%');
      range.setAttribute('aria-valuetext', range.value + '% before image shown');
    }
    range.addEventListener('input', update);
    update();
  });

  /**
   * Quote form: enhancement layer. Without JS the form posts normally (forms/quote.php).
   */
  const quoteForm = document.getElementById('quote-form');
  if (quoteForm) {
    const status = quoteForm.querySelector('.form-status');
    const submitBtn = quoteForm.querySelector('button[type="submit"]');
    const GENERIC_ERROR = 'Sorry, something went wrong. Please try again or contact us directly.';
    const MAX_FILES = 3;
    const MAX_BYTES = 5 * 1024 * 1024;
    const OK_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];

    function setStatus(kind, text) {
      status.className = 'form-status' + (kind ? ' is-' + kind : '');
      status.textContent = text || '';
    }

    function fieldFor(name) {
      return quoteForm.querySelector('[name="' + name + '"]') || quoteForm.querySelector('[name="' + name + '[]"]');
    }

    function markInvalid(name, message) {
      const field = fieldFor(name);
      if (!field) return null;
      const target = name === 'property_type' ? field.closest('fieldset') : field;
      target.classList.add('is-invalid');
      target.setAttribute('aria-invalid', 'true');
      const fb = document.getElementById(name + '-error');
      if (fb && message) fb.textContent = message;
      return field;
    }

    function clearInvalid() {
      quoteForm.querySelectorAll('.is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
        el.removeAttribute('aria-invalid');
      });
    }

    quoteForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      clearInvalid();
      setStatus('', '');

      // First layer: browser validation
      if (!quoteForm.checkValidity()) {
        quoteForm.classList.add('was-validated');
        const firstBad = quoteForm.querySelector(':invalid');
        if (firstBad) firstBad.focus();
        return;
      }

      // File pre-check (the server checks again)
      const files = Array.from((quoteForm.querySelector('#photos') || { files: [] }).files);
      let fileError = '';
      if (files.length > MAX_FILES) fileError = 'Please attach up to 3 files.';
      else if (files.some(f => f.size > MAX_BYTES)) fileError = 'Each file must be 5 MB or smaller.';
      else if (files.some(f => f.type && !OK_TYPES.includes(f.type))) fileError = 'Only JPG, PNG, WebP or PDF files can be attached.';
      if (fileError) {
        const f = markInvalid('photos', fileError);
        if (f) f.focus();
        return;
      }

      setStatus('loading', 'Sending…');
      submitBtn.disabled = true;

      try {
        const res = await fetch(quoteForm.action, {
          method: 'POST',
          body: new FormData(quoteForm),
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin'
        });
        let data = null;
        try { data = await res.json(); } catch (err) { data = null; }

        if (data && data.ok) {
          quoteForm.reset();
          quoteForm.classList.remove('was-validated');
          setStatus('success', data.message || 'Thank you, your quote request has been sent. We\'ll be in touch soon.');
          status.setAttribute('tabindex', '-1');
          status.focus();
        } else {
          let firstField = null;
          if (data && data.errors) {
            Object.keys(data.errors).forEach(name => {
              const f = markInvalid(name, data.errors[name]);
              if (f && !firstField) firstField = f;
            });
          }
          setStatus('error', (data && data.message) || GENERIC_ERROR);
          if (firstField) firstField.focus();
        }
      } catch (err) {
        setStatus('error', GENERIC_ERROR);
      } finally {
        submitBtn.disabled = false;
      }
    });
  }

  /**
   * Correct scrolling position upon page load for URLs containing hash links.
   */
  window.addEventListener('load', function(e) {
    if (window.location.hash) {
      let section = null;
      try { section = document.querySelector(window.location.hash); } catch (err) { section = null; }
      if (section) {
        setTimeout(() => {
          let scrollMarginTop = getComputedStyle(section).scrollMarginTop;
          window.scrollTo({
            top: section.getBoundingClientRect().top + window.scrollY - (parseInt(scrollMarginTop) || 0),
            behavior: 'smooth'
          });
        }, 100);
      }
    }
  });

  /**
   * Outline every TBC placeholder (add ?placeholders=1 to any URL)
   */
  if (params.has('placeholders')) {
    document.body.classList.add('show-placeholders');
  }

})();
