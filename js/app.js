'use strict';

document.documentElement.classList.remove('no-js');
document.documentElement.classList.add('js');

const STORAGE_KEY = 'resplendentSelection';

const defaultSelection = {
  tier: '',
  tagline: '',
  duration: '',
  basePrice: 0,
  target: '',
  hotel: null,
  activities: [],
  total: 0
};

const currencyFormatter = new Intl.NumberFormat('en-US', {
  style: 'currency',
  currency: 'USD'
});

const prefersReducedMotion = () => typeof window !== 'undefined'
  && typeof window.matchMedia === 'function'
  && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const shouldUseLightweightAnimation = () => {
  if (prefersReducedMotion()) {
    return true;
  }
  if (typeof window === 'undefined' || typeof window.matchMedia !== 'function') {
    return false;
  }
  return window.matchMedia('(max-width: 900px)').matches;
};

const runWhenIdle = (callback) => {
  if (typeof window === 'undefined') return;
  if ('requestIdleCallback' in window) {
    window.requestIdleCallback(() => callback(), { timeout: 1200 });
  } else {
    window.setTimeout(callback, 220);
  }
};

let animationsFallbackEnabled = false;

const lazyLoadBackgrounds = () => {
  const nodes = document.querySelectorAll('[data-bg]');
  if (!nodes.length) return;

  const loadBackground = (node) => {
    if (!node || node.dataset.bgLoaded === 'true') return;
    const src = node.dataset.bg;
    if (!src) return;

    const reveal = () => {
      node.style.backgroundImage = `url("${src}")`;
      node.dataset.bgLoaded = 'true';
    };

    const image = new Image();
    image.decoding = 'async';
    image.src = src;
    image.addEventListener('load', reveal, { once: true });
    image.addEventListener('error', () => {
      node.dataset.bgLoaded = 'true';
    }, { once: true });

    if (image.complete) {
      reveal();
    } else if (typeof image.decode === 'function') {
      image.decode().then(reveal).catch(reveal);
    }
  };

  const deferred = [];

  nodes.forEach((node) => {
    if (node.dataset.bgPriority === 'true') {
      loadBackground(node);
    } else {
      deferred.push(node);
    }
  });

  if (!deferred.length) return;

  if (!('IntersectionObserver' in window)) {
    deferred.forEach(loadBackground);
    return;
  }

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        loadBackground(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { rootMargin: '240px 0px' });

  deferred.forEach((node) => observer.observe(node));
};

const optimizeInlineImages = () => {
  const images = document.querySelectorAll('img');
  if (!images.length) return;

  images.forEach((img) => {
    const priority = img.dataset.priority;
    if (priority === 'high') {
      img.loading = 'eager';
      img.decoding = 'async';
      img.fetchPriority = 'high';
      return;
    }

    if (!img.hasAttribute('loading')) {
      img.loading = 'lazy';
    }
    if (!img.hasAttribute('decoding')) {
      img.decoding = 'async';
    }
    if (!img.hasAttribute('fetchpriority')) {
      img.fetchPriority = 'low';
    }
  });
};

const populateCurrentYear = () => {
  const currentYear = new Date().getFullYear();
  document.querySelectorAll('[data-current-year]').forEach((node) => {
    node.textContent = currentYear;
  });
};

const initFooterNewsletter = () => {
  const forms = document.querySelectorAll('.footer-form');
  if (!forms.length) return;

  forms.forEach((form) => {
    const submitButton = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      form.reset();
      if (!submitButton) return;

      const originalLabel = submitButton.textContent;
      submitButton.textContent = 'Subscribed';
      submitButton.disabled = true;

      window.setTimeout(() => {
        submitButton.textContent = originalLabel;
        submitButton.disabled = false;
      }, 2600);
    });
  });
};

const getSelection = () => {
  try {
    const raw = window.localStorage.getItem(STORAGE_KEY);
    return raw ? { ...defaultSelection, ...JSON.parse(raw) } : { ...defaultSelection };
  } catch (error) {
    console.error('Unable to read selection', error);
    return { ...defaultSelection };
  }
};

const saveSelection = (selection) => {
  try {
    window.localStorage.setItem(STORAGE_KEY, JSON.stringify(selection));
  } catch (error) {
    console.error('Unable to save selection', error);
  }
};

const clearSelection = () => {
  try {
    window.localStorage.removeItem(STORAGE_KEY);
    refreshSelectionSummaries();
  } catch (error) {
    console.error('Unable to clear selection', error);
  }
};

const calculateTotal = (selection) => {
  const base = Number(selection.basePrice) || 0;
  const hotel = selection.hotel?.price ? Number(selection.hotel.price) : 0;
  const activities = (selection.activities || []).reduce((sum, activity) => sum + (Number(activity.price) || 0), 0);
  return base + hotel + activities;
};

const renderSelectionHtml = (selection) => {
  if (!selection.tier) {
    return '<p class="text-muted">No package has been selected yet. Explore the packages and start curating your adventure.</p>';
  }

  const activities = selection.activities?.length
    ? selection.activities.map((activity) => `<li>${activity.name} <span>${currencyFormatter.format(activity.price)}</span></li>`).join('')
    : '<li>No activities selected yet</li>';

  return `
    <div class="selection-meta">
      <div>
        <span class="label">Package</span>
        <strong>${selection.tier}</strong>
      </div>
      <div>
        <span class="label">Target guest</span>
        <strong>${selection.target || 'Traveller seeking authenticity'}</strong>
      </div>
      <div>
        <span class="label">Hotel</span>
        <strong>${selection.hotel ? selection.hotel.name : 'Pending selection'}</strong>
      </div>
    </div>
    <ul class="feature-list">
      <li>Base journey: ${currencyFormatter.format(selection.basePrice || 0)}</li>
      <li>Preferred hotel: ${selection.hotel ? currencyFormatter.format(selection.hotel.price) : '--'}</li>
      <li>Activities:</li>
      ${activities}
    </ul>
    <p class="selection-total">${currencyFormatter.format(selection.total || 0)}</p>
    <small class="text-muted">All prices are in USD and include guide, transfers and cultural concierge.</small>
  `;
};

const refreshSelectionSummaries = () => {
  const selection = getSelection();
  const blocks = document.querySelectorAll('[data-selection-summary]');
  blocks.forEach((block) => {
    block.innerHTML = renderSelectionHtml(selection);
  });

  document.querySelectorAll('[data-selection-pill]').forEach((pill) => {
    pill.textContent = selection.tier
      ? `${selection.tier} • ${currencyFormatter.format(selection.total || selection.basePrice || 0)}`
      : 'No package selected';
  });

  const totalField = document.querySelector('[data-selection-total]');
  if (totalField) {
    totalField.textContent = currencyFormatter.format(selection.total || 0);
  }
};

const bindSelectionReset = (button, afterClear) => {
  if (!button) return;
  button.addEventListener('click', () => {
    clearSelection();
    refreshSelectionSummaries();
    if (typeof afterClear === 'function') {
      afterClear();
    }
  });
  button.dataset.resetBound = 'true';
};

const initHeroSlider = () => {
  const slider = document.querySelector('[data-hero-slider]');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
  if (slides.length <= 1) return;

  const captionTarget = slider.querySelector('[data-hero-slider-caption]');
  const progressBar = slider.querySelector('[data-hero-progress]');
  const reduceMotionPreference = prefersReducedMotion();
  const useGsap = Boolean(window.gsap) && !shouldUseLightweightAnimation() && !reduceMotionPreference;
  const slideDuration = 6;

  const setCaption = (index) => {
    if (!captionTarget) return;
    const nextCaption = slides[index]?.dataset.caption || '';
    captionTarget.textContent = nextCaption;
  };

  if (!useGsap) {
    setCaption(0);
    if (progressBar) {
      progressBar.style.transform = 'scaleY(1)';
    }

    if (reduceMotionPreference) {
      return;
    }

    let currentIndex = 0;
    const intervalMs = slideDuration * 1000;

    const showSlide = (index) => {
      slides.forEach((slide, idx) => {
        slide.classList.toggle('is-active', idx === index);
      });
      setCaption(index);
    };

    const advance = () => {
      currentIndex = (currentIndex + 1) % slides.length;
      showSlide(currentIndex);
    };

    showSlide(currentIndex);

    let timerId = window.setInterval(advance, intervalMs);

    const pause = () => {
      if (!timerId) return;
      window.clearInterval(timerId);
      timerId = null;
    };

    const resume = () => {
      if (timerId || document.hidden) return;
      timerId = window.setInterval(advance, intervalMs);
    };

    slider.addEventListener('mouseenter', pause);
    slider.addEventListener('mouseleave', resume);
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        pause();
      } else {
        resume();
      }
    });
    return;
  }

  let currentIndex = 0;
  let progressTween = null;
  let autoplayCall = null;

  window.gsap.set(slides.slice(1), { autoAlpha: 0 });

  const playProgress = () => {
    if (!progressBar) return;
    if (progressTween) {
      progressTween.kill();
    }
    progressTween = window.gsap.fromTo(progressBar, { scaleY: 0 }, {
      scaleY: 1,
      duration: slideDuration,
      ease: 'none'
    });
  };

  const scheduleNext = () => {
    if (autoplayCall) {
      autoplayCall.kill();
    }
    autoplayCall = window.gsap.delayedCall(slideDuration, advance);
  };

  const transitionTo = (nextIndex) => {
    if (nextIndex === currentIndex) return;
    if (autoplayCall) {
      autoplayCall.kill();
    }

    const currentSlide = slides[currentIndex];
    const nextSlide = slides[nextIndex];

    currentSlide.classList.remove('is-active');
    nextSlide.classList.add('is-active');

    window.gsap.timeline()
      .set(nextSlide, { zIndex: 2, xPercent: 8 })
      .set(currentSlide, { zIndex: 1, xPercent: 0 })
      .to(currentSlide, { autoAlpha: 0, xPercent: -6, duration: 1.2, ease: 'power2.out' }, 0)
      .to(nextSlide, { autoAlpha: 1, xPercent: 0, duration: 1.2, ease: 'power2.out' }, 0);

    currentIndex = nextIndex;
    setCaption(currentIndex);
    playProgress();
    scheduleNext();
  };

  const advance = () => {
    const nextIndex = (currentIndex + 1) % slides.length;
    transitionTo(nextIndex);
  };

  setCaption(currentIndex);
  playProgress();
  scheduleNext();

  slider.addEventListener('mouseenter', () => {
    progressTween?.pause();
    autoplayCall?.pause();
  });

  slider.addEventListener('mouseleave', () => {
    progressTween?.resume();
    autoplayCall?.resume();
  });

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      progressTween?.pause();
      autoplayCall?.pause();
    } else {
      progressTween?.resume();
      autoplayCall?.resume();
    }
  });
};

const initHeaderState = () => {
  const headers = document.querySelectorAll('.echo-header, .mobile-header');
  if (!headers.length) return;

  let lastY = window.scrollY;
  const delta = 5;
  let ticking = false;
  const solidThreshold = 24;

  const handleScroll = () => {
    const currentY = window.scrollY;
    const nearTop = currentY <= solidThreshold;
    const scrollingDown = currentY > lastY + delta;
    const scrollingUp = currentY < lastY - delta;

    headers.forEach(header => {
      const pastHeader = currentY > header.offsetHeight;
      const shouldBeSolid = !nearTop && !scrollingUp;
      header.classList.toggle('is-solid', shouldBeSolid);

      if (scrollingDown && pastHeader) {
        header.classList.add('is-hidden');
      }

      if (nearTop || scrollingUp || !pastHeader) {
        header.classList.remove('is-hidden');
      }
    });

    lastY = currentY;
    ticking = false;
  };

  const onScroll = () => {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(handleScroll);
  };

  handleScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
};

const initMobileNav = () => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const navList = document.querySelector('#primaryNav');
  const overlay = document.querySelector('[data-nav-overlay]');
  if (!toggle || !navList || !overlay) return;

  const breakpointWatcher = window.matchMedia('(min-width: 769px)');
  const isDesktop = () => breakpointWatcher.matches;

  const syncNavState = () => {
    const navIsOpen = document.body.classList.contains('nav-open');
    const shouldHideNav = !navIsOpen;
    toggle.setAttribute('aria-expanded', navIsOpen ? 'true' : 'false');
    navList.setAttribute('aria-hidden', shouldHideNav ? 'true' : 'false');
  };

  const closeNav = ({ restoreFocus = false } = {}) => {
    document.body.classList.remove('nav-open');
    syncNavState();
    if (restoreFocus) {
      toggle.focus();
    }
  };

  const openNav = () => {
    document.body.classList.add('nav-open');
    syncNavState();
    if (!isDesktop() && document.activeElement === toggle) {
      const firstLink = navList.querySelector('a');
      if (firstLink) {
        firstLink.focus();
      }
    }
  };

  const toggleNav = () => {
    if (document.body.classList.contains('nav-open')) {
      closeNav();
    } else {
      openNav();
    }
  };

  const handleBreakpoint = () => {
    if (isDesktop()) {
      document.body.classList.remove('nav-open');
    }
    syncNavState();
  };

  toggle.addEventListener('click', toggleNav);
  overlay.addEventListener('click', () => closeNav({ restoreFocus: true }));
  navList.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => closeNav());
  });
  window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.body.classList.contains('nav-open')) {
      closeNav({ restoreFocus: true });
    }
  });

  if (typeof breakpointWatcher.addEventListener === 'function') {
    breakpointWatcher.addEventListener('change', handleBreakpoint);
  } else if (typeof breakpointWatcher.addListener === 'function') {
    breakpointWatcher.addListener(handleBreakpoint);
  }

  handleBreakpoint();
};

const initDesktopQuickNav = () => {
  if (document.querySelector('[data-desktop-nav-trigger]')) return;
  const navLinks = document.querySelector('.echo-header .nav-links');
  if (!navLinks) return;

  const navClone = navLinks.cloneNode(true);
  navClone.classList.add('desktop-nav-overlay__links');

  const overlay = document.createElement('aside');
  overlay.className = 'desktop-nav-overlay';
  overlay.id = 'desktopQuickNav';
  overlay.dataset.desktopNavOverlay = 'true';
  overlay.setAttribute('aria-hidden', 'true');
  overlay.innerHTML = `
    <button type="button" class="desktop-nav-overlay__backdrop" data-desktop-nav-close aria-label="Close navigation"></button>
    <div class="desktop-nav-overlay__panel" role="dialog" aria-modal="true" aria-label="Resplendent Lanka navigation">
      <header class="desktop-nav-overlay__header">
        <span>Navigate</span>
        <button type="button" class="desktop-nav-overlay__close" data-desktop-nav-close aria-label="Close menu">
          <span aria-hidden="true">&times;</span>
        </button>
      </header>
      <nav class="desktop-nav-overlay__nav" aria-label="Desktop navigation" data-desktop-nav-slot></nav>
      <div class="desktop-nav-overlay__cta">
        <a class="btn btn-secondary" href="tours.html">Plan a visual escape</a>
        <a class="btn btn-primary" href="contact.html">Talk to concierge</a>
      </div>
    </div>
  `;

  const navSlot = overlay.querySelector('[data-desktop-nav-slot]');
  if (!navSlot) return;
  navSlot.textContent = '';
  navSlot.appendChild(navClone);

  const trigger = document.createElement('button');
  trigger.type = 'button';
  trigger.className = 'desktop-nav-fab';
  trigger.dataset.desktopNavTrigger = 'true';
  trigger.setAttribute('aria-controls', 'desktopQuickNav');
  trigger.setAttribute('aria-label', 'Open navigation menu');
  trigger.setAttribute('aria-expanded', 'false');
  trigger.setAttribute('aria-hidden', 'true');
  trigger.tabIndex = -1;
  trigger.innerHTML = `
    <span class="desktop-nav-fab__bars" aria-hidden="true">
      <span></span>
      <span></span>
      <span></span>
    </span>
    <span class="desktop-nav-fab__label">Menu</span>
  `;

  document.body.appendChild(trigger);
  document.body.appendChild(overlay);

  const desktopQuery = window.matchMedia('(min-width: 769px)');
  const scrollThreshold = 220;
  let isOpen = false;
  let focusableNodes = [];
  let firstFocusable = null;
  let lastFocusable = null;

  const refreshFocusables = () => {
    focusableNodes = Array.from(overlay.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'));
    firstFocusable = focusableNodes[0] || null;
    lastFocusable = focusableNodes[focusableNodes.length - 1] || null;
  };

  const handleKeydown = (event) => {
    if (event.key === 'Escape') {
      closeOverlay({ restoreFocus: true });
      return;
    }
    if (event.key === 'Tab' && focusableNodes.length) {
      if (event.shiftKey) {
        if (document.activeElement === firstFocusable) {
          event.preventDefault();
          (lastFocusable || firstFocusable)?.focus();
        }
        return;
      }
      if (document.activeElement === lastFocusable) {
        event.preventDefault();
        (firstFocusable || lastFocusable)?.focus();
      }
    }
  };

  const openOverlay = () => {
    if (isOpen || !desktopQuery.matches) return;
    isOpen = true;
    refreshFocusables();
    overlay.classList.add('is-active');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.classList.add('desktop-nav-open');
    trigger.setAttribute('aria-expanded', 'true');
    (firstFocusable || overlay).focus();
    document.addEventListener('keydown', handleKeydown);
  };

  const closeOverlay = ({ restoreFocus = false } = {}) => {
    if (!isOpen) return;
    isOpen = false;
    overlay.classList.remove('is-active');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('desktop-nav-open');
    trigger.setAttribute('aria-expanded', 'false');
    document.removeEventListener('keydown', handleKeydown);
    if (restoreFocus) {
      trigger.focus();
    }
  };

  const updateTriggerState = () => {
    const shouldShow = desktopQuery.matches && window.scrollY > scrollThreshold;
    trigger.classList.toggle('is-visible', shouldShow);
    trigger.setAttribute('aria-hidden', shouldShow ? 'false' : 'true');
    trigger.tabIndex = shouldShow ? 0 : -1;
    if (!desktopQuery.matches && isOpen) {
      closeOverlay({ restoreFocus: false });
    }
  };

  const handleScroll = () => updateTriggerState();
  window.addEventListener('scroll', handleScroll, { passive: true });

  const handleBreakpointChange = () => {
    updateTriggerState();
  };
  if (typeof desktopQuery.addEventListener === 'function') {
    desktopQuery.addEventListener('change', handleBreakpointChange);
  } else if (typeof desktopQuery.addListener === 'function') {
    desktopQuery.addListener(handleBreakpointChange);
  }

  trigger.addEventListener('click', () => {
    if (isOpen) {
      closeOverlay({ restoreFocus: true });
    } else {
      openOverlay();
    }
  });

  overlay.querySelectorAll('[data-desktop-nav-close]').forEach((button) => {
    button.addEventListener('click', () => closeOverlay({ restoreFocus: true }));
  });

  overlay.addEventListener('click', (event) => {
    if (event.target === overlay) {
      closeOverlay({ restoreFocus: true });
    }
  });

  navClone.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => closeOverlay());
  });

  updateTriggerState();
};

const initPackageButtons = () => {
  const buttons = document.querySelectorAll('[data-package-select]');
  if (!buttons.length) return;

  buttons.forEach((button) => {
    button.addEventListener('click', () => {
      const selection = getSelection();
      const tier = button.dataset.tier || selection.tier;
      const basePrice = Number(button.dataset.basePrice) || selection.basePrice;
      const target = button.dataset.target || selection.target;
      const duration = button.dataset.duration || selection.duration;
      const tagline = button.dataset.tagline || selection.tagline;

      const nextSelection = {
        ...selection,
        tier,
        basePrice,
        target,
        duration,
        tagline
      };
      nextSelection.total = calculateTotal(nextSelection);
      saveSelection(nextSelection);
      refreshSelectionSummaries();
    });
  });
};

const initBuilderForm = () => {
  const builder = document.querySelector('[data-builder]');
  if (!builder) return;

  const params = new URLSearchParams(window.location.search);
  const forcedTier = params.get('tier');
  const forcedPrice = Number(params.get('price'));
  const forcedTarget = params.get('target');
  const forcedTagline = params.get('tagline');
  const forcedDuration = params.get('duration');

  const current = getSelection();
  const next = {
    ...current,
    tier: forcedTier || current.tier || 'Bespoke Collection',
    basePrice: forcedPrice || current.basePrice || 0,
    target: forcedTarget || current.target,
    tagline: forcedTagline || current.tagline,
    duration: forcedDuration || current.duration || '10 days'
  };
  next.total = calculateTotal(next);
  saveSelection(next);

  const hotelInputs = builder.querySelectorAll('input[name="hotel"]');
  const activityInputs = builder.querySelectorAll('input[name="activity"]');

  const syncUI = () => {
    const selection = getSelection();
    hotelInputs.forEach((input) => {
      input.checked = selection.hotel?.name === input.dataset.name;
    });
    activityInputs.forEach((input) => {
      input.checked = selection.activities?.some((activity) => activity.name === input.dataset.name);
    });
    refreshSelectionSummaries();
  };

  const recalc = () => {
    const selection = getSelection();
    const hotelChoice = builder.querySelector('input[name="hotel"]:checked');
    const hotel = hotelChoice
      ? {
          name: hotelChoice.dataset.name,
          price: Number(hotelChoice.dataset.price || 0),
          notes: hotelChoice.dataset.notes
        }
      : selection.hotel;

    const activities = [...activityInputs]
      .filter((input) => input.checked)
      .map((input) => ({
        name: input.dataset.name,
        price: Number(input.dataset.price || 0),
        notes: input.dataset.notes
      }));

    const nextSelection = {
      ...selection,
      hotel,
      activities,
      total: calculateTotal({ ...selection, hotel, activities })
    };
    saveSelection(nextSelection);
    refreshSelectionSummaries();
  };

  hotelInputs.forEach((input) => input.addEventListener('change', recalc));
  activityInputs.forEach((input) => input.addEventListener('change', recalc));
  const clearButton = builder.querySelector('[data-clear-selection]');
  if (clearButton) {
    bindSelectionReset(clearButton, syncUI);
  }
  syncUI();
};

const buildSummaryText = (selection) => {
  if (!selection.tier) {
    return 'No package selected yet. Use the Packages page to craft your stay.';
  }
  const activities = selection.activities?.length
    ? selection.activities.map((activity) => `- ${activity.name} (${currencyFormatter.format(activity.price)})`).join('\n')
    : '- Activities pending selection';
  return `Package: ${selection.tier}\nGuest profile: ${selection.target || 'Adventurer'}\nHotel: ${selection.hotel ? selection.hotel.name : 'Not chosen'}\nBase Price: ${currencyFormatter.format(selection.basePrice || 0)}\nTotal Quote: ${currencyFormatter.format(selection.total || 0)}\nActivities:\n${activities}`;
};

const initContactForms = () => {
  const toggleButtons = document.querySelectorAll('[data-contact-tab]');
  if (toggleButtons.length) {
    toggleButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const target = button.dataset.contactTab;
        document.querySelectorAll('[data-contact-panel]').forEach((panel) => {
          panel.classList.toggle('hidden', panel.dataset.contactPanel !== target);
        });
        toggleButtons.forEach((btn) => btn.classList.toggle('is-active', btn === button));
      });
    });
  }

  const selection = getSelection();
  const summaryFields = document.querySelectorAll('[data-selection-text]');
  summaryFields.forEach((field) => {
    field.value = buildSummaryText(selection);
  });

  const sendMail = ({ to, subject, body }) => {
    window.location.href = `mailto:${to}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
  };

  const holidayForm = document.querySelector('#holiday-form');
  if (holidayForm) {
    holidayForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const data = new FormData(holidayForm);
      const subject = `Holiday request • ${data.get('name')} (${data.get('guests')} guests)`;
      const body = `Guest Name: ${data.get('name')}\nEmail: ${data.get('email')}\nPhone/WhatsApp: ${data.get('phone')}\nGuests: ${data.get('guests')}\nTravel Month: ${data.get('month')}\nWishlist: ${data.get('notes')}\n\nItinerary summary:\n${buildSummaryText(getSelection())}`;
      sendMail({ to: 'journeys@resplendentlanka.com', subject, body });
    });
  }

  const inquiryForm = document.querySelector('#inquiry-form');
  if (inquiryForm) {
    inquiryForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const data = new FormData(inquiryForm);
      const subject = `Inquiry • ${data.get('topic')}`;
      const body = `Name: ${data.get('inq-name')}\nEmail: ${data.get('inq-email')}\nTopic: ${data.get('topic')}\nMessage: ${data.get('inq-message')}`;
      sendMail({ to: 'hello@resplendentlanka.com', subject, body });
    });
  }
};

const initCtaButtons = () => {
  document.querySelectorAll('[data-go-media]').forEach((button) => {
    button.addEventListener('click', () => {
      window.location.href = 'media.html';
    });
  });

  document.querySelectorAll('[data-go-contact]').forEach((button) => {
    button.addEventListener('click', () => {
      window.location.href = 'contact.html';
    });
  });
};

const initSelectionResetButtons = () => {
  const buttons = document.querySelectorAll('[data-clear-selection]');
  if (!buttons.length) return;
  buttons.forEach((button) => {
    if (button.dataset.resetBound === 'true') return;
    bindSelectionReset(button);
  });
};

const initScrollToLinks = () => {
  const triggers = document.querySelectorAll('[data-scroll-to]');
  if (!triggers.length) return;
  triggers.forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
      const targetSelector = trigger.dataset.scrollTo;
      if (!targetSelector) return;
      const target = document.querySelector(targetSelector);
      if (!target) return;
      if (trigger.tagName === 'A') {
        event.preventDefault();
      }
      if (window.gsap && window.ScrollToPlugin) {
        window.gsap.registerPlugin(window.ScrollToPlugin);
        window.gsap.to(window, {
          duration: 1,
          scrollTo: target,
          ease: 'power2.out'
        });
        return;
      }
      target.scrollIntoView({ behavior: 'smooth' });
    });
  });
};

const stylizeSectionHeadings = () => {
  const headings = document.querySelectorAll('.section-heading');
  if (!headings.length) return;

  headings.forEach((heading) => {
    if (heading.dataset.typographyEnhanced === 'true') return;
    const original = heading.textContent.trim();
    if (!original) return;

    const tokens = original.split(/(\s+)/);
    heading.textContent = '';

    let wordIndex = 0;
    tokens.forEach((token) => {
      if (!token.trim()) {
        heading.appendChild(document.createTextNode(token));
        return;
      }

      const span = document.createElement('span');
      span.className = wordIndex % 2 === 0 ? 'font-absortile' : 'font-baron';
      span.textContent = token;
      heading.appendChild(span);
      wordIndex += 1;
    });

    heading.dataset.typographyEnhanced = 'true';
  });
};

const parseAnimateDelay = (value) => {
  if (typeof value === 'undefined') return 0;
  const numeric = Number(value);
  if (Number.isNaN(numeric)) return 0;
  return numeric > 10 ? numeric / 1000 : numeric;
};

function applyLightweightReveal(nodes) {
  const elements = Array.from(nodes || []);
  if (!elements.length) return;

  document.documentElement.classList.add('animations--fallback');

  const revealNode = (node) => {
    if (!node) return;
    const delaySeconds = parseAnimateDelay(node.dataset.animateDelay);
    if (delaySeconds) {
      node.style.transitionDelay = `${delaySeconds}s`;
    }
    node.classList.add('is-visible');
  };

  if (!('IntersectionObserver' in window)) {
    elements.forEach(revealNode);
    return;
  }

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        revealNode(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -10%' });

  elements.forEach((element) => observer.observe(element));
}

const initLandingAnimations = () => {
  if (!window.gsap || animationsFallbackEnabled || shouldUseLightweightAnimation()) return;
  const hero = document.querySelector('.hero-banner');
  if (!hero) return;

  const header = document.querySelector('.echo-header');
  const heroSlider = hero.querySelector('.hero-slider');
  const heroVertical = hero.querySelector('.hero-vertical');
  const heroMarquee = hero.querySelector('.hero-marquee');
  const heroCtas = heroMarquee ? heroMarquee.querySelectorAll('.hero-marquee__cta .btn') : [];
  const timeline = window.gsap.timeline({ defaults: { ease: 'power3.out' } });

  if (header) {
    timeline.from(header, { autoAlpha: 0, y: -32, duration: 0.8 });
  }

  if (heroSlider) {
    timeline.from(heroSlider, { autoAlpha: 0, scale: 1.03, duration: 1.1 }, '-=0.3');
  }

  if (heroVertical) {
    timeline.from(heroVertical, { autoAlpha: 0, x: -30, duration: 0.9 }, '-=0.8');
  }

  if (heroMarquee) {
    const marqueeParts = [
      heroMarquee.querySelector('.hero-overline'),
      heroMarquee.querySelector('.hero-marquee__headline'),
      heroMarquee.querySelector('.hero-marquee__sub'),
      heroMarquee.querySelector('.hero-marquee__block')
    ].filter(Boolean);
    if (marqueeParts.length) {
      timeline.from(marqueeParts, {
        autoAlpha: 0,
        y: 28,
        duration: 0.9,
        stagger: 0.12
      }, '-=0.6');
    }
  }

  if (heroCtas.length) {
    timeline.from(heroCtas, {
      autoAlpha: 0,
      y: 20,
      duration: 0.6,
      stagger: 0.1
    }, '-=0.5');
  }

  const scrollHint = hero.querySelector('.hero-scroll-hint');
  if (scrollHint) {
    timeline.from(scrollHint, { autoAlpha: 0, y: 18, duration: 0.6 }, '-=0.4');
  }
};

const initScrollAnimations = () => {
  const animatedNodes = document.querySelectorAll('[data-animate]');
  if (!animatedNodes.length) return;

  const canUseGsap = Boolean(window.gsap && window.ScrollTrigger) && !shouldUseLightweightAnimation();

  if (!canUseGsap) {
    animationsFallbackEnabled = true;
    applyLightweightReveal(animatedNodes);
    return;
  }

  document.documentElement.classList.remove('animations--fallback');
  animationsFallbackEnabled = false;
  window.gsap.registerPlugin(window.ScrollTrigger);
  if (window.ScrollToPlugin) {
    window.gsap.registerPlugin(window.ScrollToPlugin);
  }
  window.ScrollTrigger.config({ limitCallbacks: true, ignoreMobileResize: true });

  const reduceMotion = prefersReducedMotion();
  const nodes = window.gsap.utils.toArray(animatedNodes);

  if (reduceMotion) {
    nodes.forEach((node) => {
      window.gsap.set(node, { clearProps: 'opacity,transform', autoAlpha: 1 });
    });
  } else {
    nodes.forEach((node) => {
      if (node.classList?.contains('echo-header')) {
        window.gsap.set(node, { autoAlpha: 1, clearProps: 'opacity,transform' });
        return;
      }
      const animation = node.dataset.animate || 'slide-up';
      const distance = Number(node.dataset.animateDistance) || (animation === 'fade-in' ? 20 : 40);
      const delay = parseAnimateDelay(node.dataset.animateDelay);
      const repeat = node.dataset.animateRepeat === 'true';
      const config = {
        autoAlpha: 0,
        duration: 1.1,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: node,
          start: 'top 85%',
          once: !repeat
        },
        immediateRender: false
      };

      if (repeat) {
        config.scrollTrigger.toggleActions = 'play reverse play reverse';
      }

      if (delay) {
        config.delay = delay;
      }

      if (animation === 'scale-in') {
        config.scale = 0.9;
      } else if (animation === 'fade-in') {
        config.y = distance;
      } else if (animation === 'slide-left') {
        config.x = -distance;
      } else if (animation === 'slide-right') {
        config.x = distance;
      } else {
        config.y = distance;
      }

      window.gsap.from(node, config);
    });
  }

  if (!reduceMotion) {
    const parallaxMedia = document.querySelector('[data-hero-parallax]');
    if (parallaxMedia) {
      window.gsap.to(parallaxMedia, {
        yPercent: 18,
        ease: 'none',
        scrollTrigger: {
          trigger: parallaxMedia,
          start: 'top top',
          scrub: true
        }
      });
    }
  }

  const counters = document.querySelectorAll('[data-counter]');
  counters.forEach((counter) => {
    const goal = Number(counter.dataset.counter) || 0;
    const suffix = counter.dataset.suffix || '';
    if (reduceMotion) {
      counter.textContent = `${goal.toLocaleString()}${suffix}`;
      return;
    }
    const tracker = { value: 0 };
    window.gsap.to(tracker, {
      value: goal,
      duration: 1.5,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: counter,
        start: 'top 85%',
        once: true
      },
      onUpdate: () => {
        counter.textContent = `${Math.round(tracker.value).toLocaleString()}${suffix}`;
      }
    });
  });
};

const initCollectionStaggers = () => {
  if (!window.gsap || !window.ScrollTrigger || animationsFallbackEnabled || shouldUseLightweightAnimation()) return;

  const groups = [
    { selector: '.feature-card', trigger: '.feature-packages', y: 30, stagger: 0.18 },
    { selector: '.testimonial-card', trigger: '.testimonials', y: 24, stagger: 0.15 },
    { selector: '.social-gallery__item', trigger: '.social-gallery__slider', y: 26, stagger: 0.08 }
  ];

  groups.forEach(({ selector, trigger, y, stagger }) => {
    const targets = window.gsap.utils.toArray(selector);
    if (!targets.length) return;

    window.gsap.from(targets, {
      autoAlpha: 0,
      y,
      duration: 0.9,
      stagger,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: document.querySelector(trigger) || targets[0],
        start: 'top 85%',
        once: true
      }
    });
  });
};

window.addEventListener('DOMContentLoaded', () => {
  populateCurrentYear();
  initHeaderState();
  initMobileNav();
  initDesktopQuickNav();
  stylizeSectionHeadings();
  optimizeInlineImages();
  lazyLoadBackgrounds();
  initHeroSlider();
  initFeatureSlider();
  refreshSelectionSummaries();
  initPackageButtons();
  initBuilderForm();
  initContactForms();
  initCtaButtons();
  initSelectionResetButtons();
  initScrollToLinks();
  initTestimonialSlider();
  initSocialSlider();
  initExperienceSlider();
  initBuilderSliders();
  initPackageOffersSlider();
  initAboutTabs();
  initFooterNewsletter();

  runWhenIdle(() => {
    initScrollAnimations();
    initCollectionStaggers();
    initLandingAnimations();
  });
});

function initTestimonialSlider() {
  const list = document.querySelector('[data-testimonial-list]');
  const quoteField = document.querySelector('[data-testimonial-quote]');
  const authorField = document.querySelector('[data-testimonial-author]');
  const metaField = document.querySelector('[data-testimonial-meta]');

  if (!list || !quoteField || !authorField || !metaField) return;

  const avatars = Array.from(list.querySelectorAll('[data-testimonial-avatar]'));
  if (!avatars.length) return;

  let currentIndex = Math.max(0, avatars.findIndex((btn) => btn.classList.contains('is-active')));
  let autoplayId = null;
  const reduceMotion = prefersReducedMotion();
  const interval = 6500;

  const applyContent = (btn) => {
    if (!btn) return;
    const quote = btn.dataset.quote?.trim();
    const author = btn.dataset.author?.trim();
    const meta = btn.dataset.meta?.trim();
    if (quote) {
      quoteField.textContent = `\u201C${quote}\u201D`;
    }
    if (author) {
      authorField.textContent = author;
    }
    if (meta) {
      metaField.textContent = meta;
    }
  };

  const setActive = (index) => {
    if (!avatars[index]) return;
    avatars.forEach((btn, idx) => {
      const isActive = idx === index;
      btn.classList.toggle('is-active', isActive);
      btn.setAttribute('aria-pressed', String(isActive));
    });
    applyContent(avatars[index]);
    currentIndex = index;
  };

  const next = () => {
    const nextIndex = (currentIndex + 1) % avatars.length;
    setActive(nextIndex);
  };

  const stopAutoplay = () => {
    if (!autoplayId) return;
    window.clearInterval(autoplayId);
    autoplayId = null;
  };

  const startAutoplay = () => {
    stopAutoplay();
    if (reduceMotion) return;
    autoplayId = window.setInterval(next, interval);
  };

  avatars.forEach((btn, index) => {
    btn.addEventListener('click', () => {
      setActive(index);
      startAutoplay();
    });
    btn.addEventListener('focus', stopAutoplay);
    btn.addEventListener('blur', startAutoplay);
  });

  list.addEventListener('mouseenter', stopAutoplay);
  list.addEventListener('mouseleave', startAutoplay);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      stopAutoplay();
    } else {
      startAutoplay();
    }
  });

  setActive(currentIndex);
  startAutoplay();
}

function initSocialSlider() {
  const slider = document.querySelector('[data-social-slider]');
  if (!slider) return;

  const viewport = slider.querySelector('[data-social-slider-viewport]');
  const track = slider.querySelector('[data-social-slider-track]');
  const baseItems = track ? Array.from(track.children) : [];

  if (!viewport || !track || baseItems.length <= 1) return;

  const reduceMotion = prefersReducedMotion();
  if (reduceMotion) {
    slider.classList.add('social-gallery--static');
    return;
  }

  const getGap = () => {
    const styles = window.getComputedStyle(track);
    const value = styles.rowGap && styles.rowGap !== 'normal' ? styles.rowGap : styles.gap;
    const parsed = parseFloat(value || '0');
    return Number.isNaN(parsed) ? 0 : parsed;
  };

  const duplicateUntilFull = () => {
    const minWidth = viewport.getBoundingClientRect().width * 2;
    if (!track.scrollWidth) return;
    while (track.scrollWidth < minWidth) {
      baseItems.forEach((item) => {
        track.appendChild(item.cloneNode(true));
      });
    }
  };

  duplicateUntilFull();

  let translateX = 0;
  let gap = getGap();
  const speed = 0.45;
  let rafId = null;

  const tick = () => {
    translateX -= speed;
    const firstItem = track.firstElementChild;
    if (firstItem) {
      const firstWidth = firstItem.getBoundingClientRect().width + gap;
      if (Math.abs(translateX) >= firstWidth) {
        track.appendChild(firstItem);
        translateX += firstWidth;
      }
    }
    track.style.transform = `translateX(${translateX}px)`;
    rafId = window.requestAnimationFrame(tick);
  };

  const start = () => {
    if (rafId) return;
    rafId = window.requestAnimationFrame(tick);
  };

  const stop = () => {
    if (!rafId) return;
    window.cancelAnimationFrame(rafId);
    rafId = null;
  };

  const handleResize = () => {
    stop();
    translateX = 0;
    track.style.transform = 'translateX(0)';
    gap = getGap();
    duplicateUntilFull();
    start();
  };

  const handleVisibilityChange = () => {
    if (document.hidden) {
      stop();
    } else {
      start();
    }
  };

  window.addEventListener('resize', handleResize);
  document.addEventListener('visibilitychange', handleVisibilityChange);

  start();
}

function initExperienceSlider() {
  const slider = document.querySelector('[data-experiences-slider]');
  if (!slider) return;

  const viewport = slider.querySelector('[data-experiences-viewport]');
  const track = slider.querySelector('[data-experiences-track]');
  const prevBtn = slider.querySelector('[data-experiences-prev]');
  const nextBtn = slider.querySelector('[data-experiences-next]');
  const pagination = slider.querySelector('[data-experiences-pagination]');
  const cards = track ? Array.from(track.querySelectorAll('[data-experience-card]')) : [];

  if (!viewport || !track || cards.length <= 1) {
    if (pagination) {
      pagination.textContent = '1 / 1';
    }
    return;
  }

  cards.forEach((card, index) => {
    card.dataset.experienceIndex = index + 1;
  });

  const getGapValue = () => {
    const styles = window.getComputedStyle(track);
    const gapValue = styles.columnGap && styles.columnGap !== 'normal' ? styles.columnGap : styles.gap;
    const parsed = parseFloat(gapValue || '0');
    return Number.isNaN(parsed) ? 0 : parsed;
  };

  const mobileQuery = window.matchMedia('(max-width: 768px)');
  let isMobile = mobileQuery.matches;
  let cleanup = null;

  const setupMobileMode = () => {
    slider.classList.add('experiences--mobile');
    cards.forEach((card) => card.classList.remove('experience-showcase__card--hero'));

    let currentIndex = 0;
    let scrollRaf = null;

    const stepSize = () => {
      const firstCard = track.querySelector('[data-experience-card]');
      if (!firstCard) return viewport.clientWidth;
      return firstCard.getBoundingClientRect().width + getGapValue();
    };

    const clampIndex = (value) => Math.max(0, Math.min(cards.length - 1, value));

    const syncPagination = () => {
      if (!pagination) return;
      pagination.textContent = `${currentIndex + 1} / ${cards.length}`;
    };

    const go = (direction) => {
      const step = stepSize();
      if (!step) return;
      currentIndex = clampIndex(currentIndex + direction);
      viewport.scrollTo({ left: step * currentIndex, behavior: 'smooth' });
      syncPagination();
    };

    const handleScroll = () => {
      if (scrollRaf) return;
      scrollRaf = window.requestAnimationFrame(() => {
        const step = stepSize();
        if (!step) {
          scrollRaf = null;
          return;
        }
        const raw = Math.round(viewport.scrollLeft / step);
        currentIndex = clampIndex(raw);
        syncPagination();
        scrollRaf = null;
      });
    };

    const resizeHandler = () => {
      syncPagination();
    };

    const prevHandler = () => go(-1);
    const nextHandler = () => go(1);

    prevBtn?.addEventListener('click', prevHandler);
    nextBtn?.addEventListener('click', nextHandler);
    viewport.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', resizeHandler);

    syncPagination();

    return () => {
      slider.classList.remove('experiences--mobile');
      prevBtn?.removeEventListener('click', prevHandler);
      nextBtn?.removeEventListener('click', nextHandler);
      viewport.removeEventListener('scroll', handleScroll);
      window.removeEventListener('resize', resizeHandler);
      viewport.scrollLeft = 0;
    };
  };

  const setupDesktopMode = () => {
    slider.classList.remove('experiences--mobile');

    const updateHeroState = () => {
      Array.from(track.children).forEach((card, index) => {
        card.classList.toggle('experience-showcase__card--hero', index === 0);
      });
    };

    const updatePagination = () => {
      if (!pagination) return;
      const firstCard = track.firstElementChild;
      const currentIndexValue = firstCard ? Number(firstCard.dataset.experienceIndex || 1) : 1;
      pagination.textContent = `${currentIndexValue} / ${cards.length}`;
    };

    const prefersReduced = prefersReducedMotion();
    let isAnimating = false;

    const getStep = () => {
      const heroCard = track.querySelector('.experience-showcase__card--hero') || track.firstElementChild;
      if (!heroCard) return 0;
      return heroCard.getBoundingClientRect().width + getGapValue();
    };

    const disableTransition = () => {
      track.style.transition = 'none';
    };

    const enableTransition = () => {
      track.style.transition = '';
    };

    const resetPosition = () => {
      disableTransition();
      track.style.transform = 'translateX(0)';
      void track.offsetWidth;
      enableTransition();
    };

    const slide = (direction) => {
      if (isAnimating) return;
      const step = getStep();
      if (!step) return;

      if (prefersReduced) {
        if (direction === 'next') {
          const first = track.firstElementChild;
          if (first) {
            track.appendChild(first);
          }
        } else {
          const last = track.lastElementChild;
          if (last) {
            track.insertBefore(last, track.firstElementChild);
          }
        }
        updateHeroState();
        updatePagination();
        return;
      }

      isAnimating = true;

      if (direction === 'prev') {
        disableTransition();
        const last = track.lastElementChild;
        if (last) {
          track.insertBefore(last, track.firstElementChild);
        }
        track.style.transform = `translateX(${-step}px)`;
        void track.offsetWidth;
        enableTransition();
      }

      requestAnimationFrame(() => {
        track.style.transform = `translateX(${direction === 'next' ? -step : 0}px)`;
      });

      const handleTransitionEnd = (event) => {
        if (event.target !== track || event.propertyName !== 'transform') return;
        track.removeEventListener('transitionend', handleTransitionEnd);
        if (direction === 'next') {
          const first = track.firstElementChild;
          if (first) {
            track.appendChild(first);
          }
        }
        resetPosition();
        updateHeroState();
        updatePagination();
        isAnimating = false;
      };

      track.addEventListener('transitionend', handleTransitionEnd);
    };

    const prevHandler = () => slide('prev');
    const nextHandler = () => slide('next');
    prevBtn?.addEventListener('click', prevHandler);
    nextBtn?.addEventListener('click', nextHandler);

    const autoplayDelay = 6500;
    let autoplayId = null;
    const startAutoplay = () => {
      stopAutoplay();
      if (prefersReduced) return;
      autoplayId = window.setInterval(() => slide('next'), autoplayDelay);
    };
    const stopAutoplay = () => {
      if (!autoplayId) return;
      window.clearInterval(autoplayId);
      autoplayId = null;
    };

    const mouseEnterHandler = () => stopAutoplay();
    const mouseLeaveHandler = () => startAutoplay();
    const focusInHandler = () => stopAutoplay();
    const focusOutHandler = () => startAutoplay();
    slider.addEventListener('mouseenter', mouseEnterHandler);
    slider.addEventListener('mouseleave', mouseLeaveHandler);
    slider.addEventListener('focusin', focusInHandler);
    slider.addEventListener('focusout', focusOutHandler);

    const handleVisibilityChange = () => {
      if (document.hidden) {
        stopAutoplay();
      } else {
        startAutoplay();
      }
    };

    if (!prefersReduced) {
      document.addEventListener('visibilitychange', handleVisibilityChange);
      startAutoplay();
    }

    updateHeroState();
    updatePagination();
    resetPosition();

    return () => {
      stopAutoplay();
      prevBtn?.removeEventListener('click', prevHandler);
      nextBtn?.removeEventListener('click', nextHandler);
      slider.removeEventListener('mouseenter', mouseEnterHandler);
      slider.removeEventListener('mouseleave', mouseLeaveHandler);
      slider.removeEventListener('focusin', focusInHandler);
      slider.removeEventListener('focusout', focusOutHandler);
      if (!prefersReduced) {
        document.removeEventListener('visibilitychange', handleVisibilityChange);
      }
      track.style.transition = '';
      track.style.transform = '';
    };
  };

  const applyMode = () => {
    if (typeof cleanup === 'function') {
      cleanup();
    }
    cleanup = isMobile ? setupMobileMode() : setupDesktopMode();
  };

  applyMode();

  const handleBreakpointChange = (event) => {
    const nextIsMobile = event.matches;
    if (nextIsMobile === isMobile) return;
    isMobile = nextIsMobile;
    applyMode();
  };

  if (typeof mobileQuery.addEventListener === 'function') {
    mobileQuery.addEventListener('change', handleBreakpointChange);
  } else if (typeof mobileQuery.addListener === 'function') {
    mobileQuery.addListener(handleBreakpointChange);
  }
}

function initFeatureSlider() {
  const slider = document.querySelector('[data-feature-slider]');
  if (!slider) return;

  const viewport = slider.querySelector('[data-slider-viewport]');
  const track = slider.querySelector('[data-slider-track]');
  const prevBtn = slider.querySelector('[data-slider-prev]');
  const nextBtn = slider.querySelector('[data-slider-next]');
  if (!viewport || !track || !prevBtn || !nextBtn) return;

  const cards = Array.from(track.children);
  if (!cards.length) return;

  const getGap = () => {
    const styles = window.getComputedStyle(track);
    const gapValue = styles.columnGap || styles.gap || '0';
    const parsed = parseFloat(gapValue);
    return Number.isNaN(parsed) ? 0 : parsed;
  };

  const cardWidth = () => cards[0].getBoundingClientRect().width;
  const stepSize = () => cardWidth() + getGap();
  const setDisabledState = (button, disabled) => {
    button.disabled = disabled;
    button.setAttribute('aria-disabled', disabled ? 'true' : 'false');
  };

  const mobileQuery = window.matchMedia('(max-width: 768px)');
  let isMobile = mobileQuery.matches;
  let currentIndex = 0;
  let scrollRaf = null;
  let resizeRaf = null;

  const scrollToCurrent = (behavior = 'smooth') => {
    const step = stepSize();
    if (!step) return;
    viewport.scrollTo({ left: step * currentIndex, behavior });
  };

  const updateNavState = () => {
    if (isMobile) {
      setDisabledState(prevBtn, currentIndex === 0);
      setDisabledState(nextBtn, currentIndex >= cards.length - 1);
      return;
    }

    const maxScroll = viewport.scrollWidth - viewport.clientWidth;
    const atStart = viewport.scrollLeft <= 1;
    const atEnd = viewport.scrollLeft >= maxScroll - 1;
    setDisabledState(prevBtn, atStart);
    setDisabledState(nextBtn, atEnd);
  };

  const scrollByCards = (direction) => {
    if (isMobile) {
      const nextIndex = Math.min(Math.max(currentIndex + direction, 0), cards.length - 1);
      if (nextIndex === currentIndex) return;
      currentIndex = nextIndex;
      scrollToCurrent();
      updateNavState();
      return;
    }

    const amount = stepSize() * direction;
    viewport.scrollBy({ left: amount, behavior: 'smooth' });
  };

  prevBtn.addEventListener('click', () => scrollByCards(-1));
  nextBtn.addEventListener('click', () => scrollByCards(1));

  const handleScroll = () => {
    if (scrollRaf) return;
    scrollRaf = window.requestAnimationFrame(() => {
      if (isMobile) {
        const step = stepSize();
        if (step) {
          const rawIndex = Math.round(viewport.scrollLeft / step);
          currentIndex = Math.min(Math.max(rawIndex, 0), cards.length - 1);
        }
      }
      updateNavState();
      scrollRaf = null;
    });
  };

  viewport.addEventListener('scroll', handleScroll, { passive: true });

  const handleResize = () => {
    if (resizeRaf) return;
    resizeRaf = window.requestAnimationFrame(() => {
      if (isMobile) {
        scrollToCurrent('auto');
      }
      updateNavState();
      resizeRaf = null;
    });
  };

  window.addEventListener('resize', handleResize);

  const applyMode = () => {
    if (isMobile) {
      currentIndex = Math.min(currentIndex, cards.length - 1);
      scrollToCurrent('auto');
    } else {
      currentIndex = 0;
      viewport.scrollLeft = 0;
    }
    updateNavState();
  };

  const handleBreakpointChange = () => {
    const nextIsMobile = mobileQuery.matches;
    if (nextIsMobile === isMobile) {
      if (isMobile) {
        scrollToCurrent('auto');
      }
      updateNavState();
      return;
    }
    isMobile = nextIsMobile;
    applyMode();
  };

  if (typeof mobileQuery.addEventListener === 'function') {
    mobileQuery.addEventListener('change', handleBreakpointChange);
  } else if (typeof mobileQuery.addListener === 'function') {
    mobileQuery.addListener(handleBreakpointChange);
  }

  applyMode();
}

function initBuilderSliders() {
  const sliders = document.querySelectorAll('[data-builder-slider]');
  if (!sliders.length) return;

  sliders.forEach((slider) => {
    const viewport = slider.querySelector('[data-builder-viewport]');
    const track = slider.querySelector('[data-builder-track]');
    const prevBtn = slider.querySelector('[data-builder-prev]');
    const nextBtn = slider.querySelector('[data-builder-next]');
    const pagination = slider.querySelector('[data-builder-pagination]');
    if (!viewport || !track) return;

    const items = Array.from(track.children);
    if (!items.length) return;

    const getGap = () => {
      const styles = window.getComputedStyle(track);
      const gapValue = styles.columnGap || styles.gap || '0';
      const parsed = parseFloat(gapValue);
      return Number.isNaN(parsed) ? 0 : parsed;
    };

    const stepSize = () => {
      const first = items[0];
      if (!first) return viewport.clientWidth;
      return first.getBoundingClientRect().width + getGap();
    };

    const visibleCount = () => {
      const step = stepSize();
      if (!step) return 1;
      return Math.max(1, Math.round(viewport.offsetWidth / step));
    };

    const updateNavState = () => {
      if (prevBtn) {
        prevBtn.disabled = viewport.scrollLeft <= 1;
      }
      if (nextBtn) {
        const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth - 1);
        nextBtn.disabled = viewport.scrollLeft >= maxScroll;
      }
    };

    const updatePagination = () => {
      if (!pagination) return;
      const total = items.length;
      if (total <= 1) {
        pagination.textContent = '1 / 1';
        return;
      }
      const step = stepSize();
      const pages = Math.max(1, total - visibleCount() + 1);
      if (!step) {
        pagination.textContent = `1 / ${pages}`;
        return;
      }
      const rawIndex = Math.max(0, Math.round(viewport.scrollLeft / step));
      const current = Math.min(pages, rawIndex + 1);
      pagination.textContent = `${current} / ${pages}`;
    };

    const go = (direction) => {
      const step = stepSize();
      if (!step) return;
      viewport.scrollBy({ left: step * direction, behavior: 'smooth' });
    };

    prevBtn?.addEventListener('click', () => go(-1));
    nextBtn?.addEventListener('click', () => go(1));

    let scrollRaf = null;
    const handleScroll = () => {
      if (scrollRaf) return;
      scrollRaf = window.requestAnimationFrame(() => {
        updateNavState();
        updatePagination();
        scrollRaf = null;
      });
    };

    viewport.addEventListener('scroll', handleScroll, { passive: true });

    const handleResize = () => {
      updateNavState();
      updatePagination();
    };

    window.addEventListener('resize', handleResize);

    // Initial state after images render
    window.requestAnimationFrame(() => {
      updateNavState();
      updatePagination();
    });
  });
}

function initAboutTabs() {
  const groups = document.querySelectorAll('[data-about-tabs]');
  groups.forEach((group) => {
    const buttons = group.querySelectorAll('[data-about-tab]');
    const panels = group.querySelectorAll('[data-about-panel]');
    if (!buttons.length || !panels.length) return;

    const setActive = (targetId) => {
      buttons.forEach((button) => {
        const isActive = button.dataset.aboutTab === targetId;
        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });
      panels.forEach((panel) => {
        const isMatch = panel.dataset.aboutPanel === targetId;
        panel.classList.toggle('is-active', isMatch);
        panel.hidden = !isMatch;
        panel.setAttribute('aria-hidden', isMatch ? 'false' : 'true');
      });
    };

    const defaultId = Array.from(buttons).find((btn) => btn.classList.contains('is-active'))?.dataset.aboutTab
      || buttons[0].dataset.aboutTab;
    if (defaultId) {
      setActive(defaultId);
    }

    buttons.forEach((button) => {
      button.addEventListener('click', () => {
        setActive(button.dataset.aboutTab);
      });
    });
  });
}

function initPackageOffersSlider() {
  const slider = document.querySelector('[data-package-offers-slider]');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('[data-package-offer-slide]'));
  if (slides.length <= 1) return;

  const prevBtn = slider.querySelector('[data-package-offers-prev]');
  const nextBtn = slider.querySelector('[data-package-offers-next]');
  const pagination = slider.querySelector('[data-package-offers-pagination]');
  let current = 0;
  let autoplayId = null;
  const interval = 7000;
  const reduceMotion = prefersReducedMotion();

  const showSlide = (index) => {
    slides.forEach((slide, idx) => {
      slide.classList.toggle('is-active', idx === index);
    });
    if (pagination) {
      pagination.textContent = `${index + 1} / ${slides.length}`;
    }
    current = index;
  };

  const next = () => {
    const nextIndex = (current + 1) % slides.length;
    showSlide(nextIndex);
  };

  const prev = () => {
    const prevIndex = (current - 1 + slides.length) % slides.length;
    showSlide(prevIndex);
  };

  const startAutoplay = () => {
    stopAutoplay();
    if (reduceMotion) return;
    autoplayId = window.setInterval(next, interval);
  };

  const stopAutoplay = () => {
    if (autoplayId) {
      window.clearInterval(autoplayId);
      autoplayId = null;
    }
  };

  prevBtn?.addEventListener('click', () => {
    prev();
    startAutoplay();
  });

  nextBtn?.addEventListener('click', () => {
    next();
    startAutoplay();
  });

  slider.addEventListener('mouseenter', stopAutoplay);
  slider.addEventListener('mouseleave', startAutoplay);

  showSlide(current);

  const handleVisibilityChange = () => {
    if (document.hidden) {
      stopAutoplay();
    } else {
      startAutoplay();
    }
  };

  if (!reduceMotion) {
    document.addEventListener('visibilitychange', handleVisibilityChange);
    startAutoplay();
  }
}

