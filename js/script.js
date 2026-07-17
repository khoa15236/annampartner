/**
 * Annam Partners — Main JS v2.2
 * Handles: theme toggle, scroll header, mobile nav, GTranslate button sync, animations, and PJAX transitions
 */

/* ═══════════════════════════════════════════════════════════════
   1. THEME (DARK / LIGHT) PERSISTENCE
 ═══════════════════════════════════════════════════════════════ */
(function () {
  // Apply saved mode before paint to prevent flash
  const saved = document.cookie.match(/annam_theme_mode=(\w+)/);
  const mode  = saved ? saved[1] : 'dark';
  document.documentElement.setAttribute('data-theme', mode);
})();

document.addEventListener('DOMContentLoaded', function () {

  // Global variables inside DOMContentLoaded closure
  let fadeObserver = null;
  let bentoObserver = null;
  let ringObserver = null;
  window.heroSliderInterval = null;

  /* ═══════════════════════════════════════════════════════════════
     0. LOADING PAGE (front page only)
   ═══════════════════════════════════════════════════════════════ */
  const loadingPage = document.getElementById('loading-page');

  if (loadingPage) {
    const progressBar  = document.getElementById('loading-progress');
    const percentLabel = document.getElementById('loading-percent');
    const totalMs = 1200; // optimized, snappy duration (reduced from 2400ms)
    const startTime = performance.now();

    function tick(now) {
      const elapsed = now - startTime;
      const pct = Math.min(elapsed / totalMs, 1);
      const eased = 1 - Math.pow(1 - pct, 3);
      const value = Math.round(eased * 100);

      if (progressBar) progressBar.style.width = value + '%';
      if (percentLabel) percentLabel.textContent = value + '%';

      if (pct < 1) {
        requestAnimationFrame(tick);
      } else {
        loadingPage.classList.add('hidden');
        setTimeout(function () {
          loadingPage.style.display = 'none';
        }, 400); // matches the 0.4s theme.css transition
      }
    }
    requestAnimationFrame(tick);
  }

  /* ─── Theme toggle ──────────────────────────────────────────── */
  const btnTheme = document.getElementById('btn-theme');
  if (btnTheme) {
    btnTheme.addEventListener('click', function () {
      const html    = document.documentElement;
      const current = html.getAttribute('data-theme');
      const next    = current === 'dark' ? 'light' : 'dark';

      html.setAttribute('data-theme', next);
      document.cookie = `annam_theme_mode=${next}; path=/; max-age=31536000; SameSite=Lax`;
    });
  }

  /* ═══════════════════════════════════════════════════════════════
     2. HEADER SCROLL SHADOW
   ═══════════════════════════════════════════════════════════════ */
  const header = document.getElementById('site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('scrolled', window.scrollY > 24);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ═══════════════════════════════════════════════════════════════
     2b. SLIDING NAV PILL INDICATOR
   ═══════════════════════════════════════════════════════════════ */
  (function () {
    const navList = document.querySelector('.nav-list');
    const indicator = document.getElementById('nav-indicator');
    if (!navList || !indicator) return;

    const items = navList.querySelectorAll(':scope > li');

    function moveTo(el) {
      if (!el) { indicator.style.opacity = '0'; return; }
      indicator.style.opacity = '1';
      indicator.style.width = el.offsetWidth + 'px';
      indicator.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function currentItem() {
      return navList.querySelector(':scope > li.current-menu-item');
    }

    requestAnimationFrame(function () { moveTo(currentItem()); });

    items.forEach(function (li) {
      li.addEventListener('mouseenter', function () { moveTo(li); });
      const link = li.querySelector('a');
      if (link) link.addEventListener('focus', function () { moveTo(li); });
    });

    navList.addEventListener('mouseleave', function () { moveTo(currentItem()); });

    window.addEventListener('resize', function () {
      const hovered = navList.querySelector(':scope > li:hover');
      moveTo(hovered || currentItem());
    });

    window.repositionNavIndicator = function() {
      requestAnimationFrame(function () { moveTo(currentItem()); });
    };
  })();

  /* ═══════════════════════════════════════════════════════════════
     2c. LANGUAGE SWITCHER SLIDING HIGHLIGHT
   ═══════════════════════════════════════════════════════════════ */
  (function () {
    const switcher = document.querySelector('.lang-switcher');
    const highlight = document.getElementById('lang-highlight');
    if (!switcher || !highlight) return;

    const buttons = switcher.querySelectorAll('.lang-btn');

    function moveTo(btn) {
      if (!btn) { highlight.style.width = '0'; return; }
      highlight.style.width = btn.offsetWidth + 'px';
      highlight.style.transform = 'translateX(' + btn.offsetLeft + 'px)';
    }

    requestAnimationFrame(function () {
      moveTo(switcher.querySelector('.lang-btn.active'));
    });

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        requestAnimationFrame(function () {
          moveTo(switcher.querySelector('.lang-btn.active') || btn);
        });
      });
    });

    window.addEventListener('resize', function () {
      moveTo(switcher.querySelector('.lang-btn.active'));
    });

    window.repositionLangHighlight = function() {
      requestAnimationFrame(function () {
        moveTo(switcher.querySelector('.lang-btn.active'));
      });
    };
  })();

  /* ═══════════════════════════════════════════════════════════════
     3. MOBILE NAV DRAWER
   ═══════════════════════════════════════════════════════════════ */
  const btnHam    = document.getElementById('btn-hamburger');
  const overlay   = document.getElementById('mobile-nav-overlay');
  const mobileNav = document.getElementById('mobile-nav');

  function openNav() {
    document.body.classList.add('nav-open');
    btnHam  && btnHam.setAttribute('aria-expanded', 'true');
    mobileNav && mobileNav.setAttribute('aria-hidden', 'false');
    overlay   && overlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeNav() {
    document.body.classList.remove('nav-open');
    btnHam  && btnHam.setAttribute('aria-expanded', 'false');
    mobileNav && mobileNav.setAttribute('aria-hidden', 'true');
    overlay   && overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  btnHam  && btnHam.addEventListener('click', function () {
    document.body.classList.contains('nav-open') ? closeNav() : openNav();
  });

  overlay && overlay.addEventListener('click', closeNav);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeNav();
  });

  window.closeMobileNav = closeNav;

  /* ═══════════════════════════════════════════════════════════════
     4. LANGUAGE SWITCHER BUTTON SYNC
   ═══════════════════════════════════════════════════════════════ */
  function syncLanguageButtons() {
    const switcher = document.querySelector('.lang-switcher');
    const highlight = document.getElementById('lang-highlight');
    if (!switcher || !highlight) return;

    // Detect active GTranslate indicator code from cookie
    const gtCookieMatch = document.cookie.match(/googtrans=\/[^/]+\/([a-zA-Z-]+)/);
    const restoredLang = gtCookieMatch ? gtCookieMatch[1].toLowerCase() : 'vi';
    const langCode = (restoredLang === 'vi' || restoredLang === 'vn') ? 'vn' : 'en';

    const buttons = switcher.querySelectorAll('.lang-btn');
    let activeBtn = null;

    buttons.forEach(function (btn) {
      const dataLang = btn.getAttribute('data-lang');
      if (dataLang === langCode) {
        btn.classList.add('active');
        activeBtn = btn;
      } else {
        btn.classList.remove('active');
      }
    });

    if (activeBtn) {
      requestAnimationFrame(function () {
        highlight.style.width = activeBtn.offsetWidth + 'px';
        highlight.style.transform = 'translateX(' + activeBtn.offsetLeft + 'px)';
      });
    }
  }

  // Handle active class settings on GTranslate click event
  document.querySelectorAll('.lang-btn[data-lang]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const lang = this.getAttribute('data-lang');
      document.cookie = `annam_lang=${lang}; path=/; max-age=31536000; SameSite=Lax`;

      document.querySelectorAll('.lang-btn[data-lang]').forEach(function (b) {
        b.classList.remove('active');
      });
      this.classList.add('active');

      if (typeof window.repositionLangHighlight === 'function') {
        window.repositionLangHighlight();
      }
    });
  });

  /* ═══════════════════════════════════════════════════════════════
     MODULAR COMPONENT INITIALIZATIONS (Re-run on AJAX transitions)
   ═══════════════════════════════════════════════════════════════ */

  // 5. FADE-UP SCROLL ANIMATIONS
  function initFadeUp() {
    if ('IntersectionObserver' in window) {
      if (!fadeObserver) {
        fadeObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('visible');
              fadeObserver.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.12,
          rootMargin: '0px 0px -40px 0px'
        });
      }
      document.querySelectorAll('.fade-up').forEach(function (el) {
        fadeObserver.observe(el);
      });
    } else {
      document.querySelectorAll('.fade-up').forEach(function (el) {
        el.classList.add('visible');
      });
    }
  }

  // 6. BENTO NETWORK SVG DRAW
  function initBento() {
    if ('IntersectionObserver' in window) {
      if (!bentoObserver) {
        bentoObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('in-view');
              bentoObserver.unobserve(entry.target);
            }
          });
        }, { threshold: 0.3 });
      }
      document.querySelectorAll('.bento-card.feature-card').forEach(function (card) {
        bentoObserver.observe(card);
      });
    }
  }

  // 7. SVG PROGRESS RING FILL
  function initProgressRings() {
    const CIRCUMFERENCE = 2 * Math.PI * 24; // ≈150.8
    function fillRing(container) {
      const fill    = container.querySelector('.progress-ring-fill');
      const pct     = parseFloat(container.getAttribute('data-percent')) || 0;
      const offset  = CIRCUMFERENCE * (1 - pct / 100);
      if (fill) fill.style.strokeDashoffset = offset;
    }

    if ('IntersectionObserver' in window) {
      if (!ringObserver) {
        ringObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              fillRing(entry.target);
              ringObserver.unobserve(entry.target);
            }
          });
        }, { threshold: 0.5 });
      }
      document.querySelectorAll('.progress-container[data-percent]').forEach(function (c) {
        ringObserver.observe(c);
      });
    } else {
      document.querySelectorAll('.progress-container[data-percent]').forEach(fillRing);
    }
  }

  // 8. STAGGERED FADE DELAY for grid components
  function initStaggers() {
    document.querySelectorAll('.grid-2, .grid-3, .grid-4, .bento-grid').forEach(function (grid) {
      grid.querySelectorAll(':scope > .fade-up').forEach(function (child, index) {
        child.style.transitionDelay = (index * 0.08) + 's';
      });
    });
  }

  // 9. HERO BANNER AUTO SLIDER
  function initHeroSlider() {
    if (window.heroSliderInterval) {
      clearInterval(window.heroSliderInterval);
      window.heroSliderInterval = null;
    }

    const bannerSlider = document.querySelector('.hero-banner-slider');
    if (!bannerSlider) return;

    const slides = bannerSlider.querySelectorAll('.banner-slide');
    const dots = bannerSlider.querySelectorAll('.slider-dot');
    const prevBtn = bannerSlider.querySelector('.slider-prev');
    const nextBtn = bannerSlider.querySelector('.slider-next');
    
    if (slides.length > 1) {
      let currentSlide = 0;
      let isAnimating = false;
      const slideInterval = 5000;
      const transitionMs = 1400;

      function goToSlide(index, dir) {
        if (index === currentSlide || isAnimating) return;
        isAnimating = true;

        const direction = dir || ( (index === (currentSlide + 1) % slides.length) ? 'next' : 'prev' );
        const outgoing = slides[currentSlide];
        const incoming = slides[index];
        const enterClass = direction === 'next' ? 'enter-from-right' : 'enter-from-left';
        const exitClass  = direction === 'next' ? 'exit-to-left'    : 'exit-to-right';

        incoming.classList.remove('active', 'exit-to-left', 'exit-to-right');
        incoming.classList.add(enterClass);
        void incoming.offsetWidth;

        if (dots[currentSlide]) dots[currentSlide].classList.remove('active');
        if (dots[index]) dots[index].classList.add('active');

        requestAnimationFrame(function () {
          outgoing.classList.remove('active');
          outgoing.classList.add(exitClass);
          incoming.classList.remove(enterClass);
          incoming.classList.add('active');
        });

        setTimeout(function () {
          outgoing.classList.remove('exit-to-left', 'exit-to-right');
          isAnimating = false;
        }, transitionMs);

        currentSlide = index;
      }

      function nextSlide() {
        const nextIndex = (currentSlide + 1) % slides.length;
        goToSlide(nextIndex, 'next');
      }

      function prevSlide() {
        const prevIndex = (currentSlide - 1 + slides.length) % slides.length;
        goToSlide(prevIndex, 'prev');
      }

      function resetAutoSlide() {
        if (window.heroSliderInterval) {
          clearInterval(window.heroSliderInterval);
        }
        window.heroSliderInterval = setInterval(nextSlide, slideInterval);
      }

      window.heroSliderInterval = setInterval(nextSlide, slideInterval);

      if (prevBtn) {
        prevBtn.addEventListener('click', function() {
          prevSlide();
          resetAutoSlide();
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', function() {
          nextSlide();
          resetAutoSlide();
        });
      }

      dots.forEach(function(dot, index) {
        dot.addEventListener('click', function() {
          goToSlide(index);
          resetAutoSlide();
        });
      });

      bannerSlider.addEventListener('mouseenter', function () {
        if (window.heroSliderInterval) {
          clearInterval(window.heroSliderInterval);
          window.heroSliderInterval = null;
        }
      });
      bannerSlider.addEventListener('mouseleave', function () {
        resetAutoSlide();
      });

      let touchStartX = 0;
      let touchDeltaX = 0;

      bannerSlider.addEventListener('touchstart', function (e) {
        touchStartX = e.touches[0].clientX;
        touchDeltaX = 0;
        if (window.heroSliderInterval) {
          clearInterval(window.heroSliderInterval);
          window.heroSliderInterval = null;
        }
      }, { passive: true });

      bannerSlider.addEventListener('touchmove', function (e) {
        touchDeltaX = e.touches[0].clientX - touchStartX;
      }, { passive: true });

      bannerSlider.addEventListener('touchend', function () {
        const swipeThreshold = 50;
        if (touchDeltaX > swipeThreshold) {
          prevSlide();
        } else if (touchDeltaX < -swipeThreshold) {
          nextSlide();
        }
        resetAutoSlide();
      });
    }
  }

  // 11. FLOATING CONTACT DOCK
  const dockTrigger = document.getElementById('dock-trigger');
  const floatingDock = document.getElementById('floating-dock');

  if (dockTrigger && floatingDock) {
    dockTrigger.addEventListener('click', function (e) {
      e.preventDefault();
      floatingDock.classList.toggle('active');
    });

    dockTrigger.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        floatingDock.classList.toggle('active');
      }
    });

    document.addEventListener('click', function (e) {
      if (floatingDock.classList.contains('active') && !floatingDock.contains(e.target)) {
        floatingDock.classList.remove('active');
      }
    });
  }

  // 12. HERO MOUSE PARALLAX EFFECT
  function initHeroParallax() {
    const heroSection = document.querySelector('.hero-section');
    const heroBox = document.querySelector('.hero-box');
    const heroOrbs = document.querySelectorAll('.hero-orb');

    if (heroSection && heroBox) {
      heroSection.addEventListener('mousemove', function(e) {
        const rect = heroSection.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;

        heroBox.style.transform = `perspective(1000px) rotateY(${x * 3}deg) rotateX(${-y * 3}deg) translateZ(20px)`;

        heroOrbs.forEach((orb, index) => {
          const speed = (index + 1) * 15;
          orb.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
        });
      });

      heroSection.addEventListener('mouseleave', function() {
        heroBox.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg) translateZ(0)';
        heroOrbs.forEach(orb => {
          orb.style.transform = 'translate(0, 0)';
        });
      });
    }
  }

  // 13. SCROLL PROGRESS BAR
  const scrollProgress = document.getElementById('scroll-progress');
  if (scrollProgress) {
    window.addEventListener('scroll', function() {
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrollPercent = (scrollTop / scrollHeight) * 100;
      scrollProgress.style.width = scrollPercent + '%';
    });
  }

  // Global Reinit call
  function reinitAllComponents() {
    initFadeUp();
    initBento();
    initProgressRings();
    initStaggers();
    initHeroSlider();
    initHeroParallax();

    // Re-apply GTranslate client-side translation state on AJAX loaded elements
    const gtCookieMatch = document.cookie.match(/googtrans=\/[^/]+\/([a-zA-Z-]+)/);
    const currentLang = gtCookieMatch ? gtCookieMatch[1].toLowerCase() : 'vi';
    if ((currentLang === 'en' || currentLang === 'english') && typeof doGTranslate === 'function') {
      // Revert to vi first to clean Google Translate's active state cache, then apply en after a brief delay
      // This forces the newly loaded AJAX content (which is in Vietnamese) to be scanned and translated.
      doGTranslate('vi|vi');
      setTimeout(function() {
        if (typeof doGTranslate === 'function') {
          doGTranslate('vi|en');
        }
      }, 100);
    }

    // Refresh Contact Form 7 controls
    if (typeof wpcf7 !== 'undefined' && typeof wpcf7.initForm === 'function') {
      document.querySelectorAll('.wpcf7-form').forEach(wpcf7.initForm);
    }
  }

  // Initial setup call
  reinitAllComponents();
  syncLanguageButtons();


  /* ═══════════════════════════════════════════════════════════════
     14. CUSTOM PJAX (AJAX PAGE TRANSITIONS WITH PRELOADING)
   ═══════════════════════════════════════════════════════════════ */
  const pageCache = {};

  function preloadUrl(url) {
    if (!url || pageCache[url]) return;
    if (
      url.includes('#') || 
      url.includes('wp-admin') || 
      url.includes('wp-login') ||
      url.includes('feed=') ||
      url.match(/\.(png|jpg|jpeg|gif|webp|svg|pdf|zip)$/i)
    ) {
      return;
    }
    fetch(url)
      .then(function(res) {
        if (res.status === 200) return res.text();
        throw new Error("Preload failed");
      })
      .then(function(html) {
        pageCache[url] = html;
      })
      .catch(function() {});
  }

  function updateActiveNavItem(url) {
    try {
      const urlObj = new URL(url, window.location.origin);
      const path = urlObj.pathname.replace(/\/$/, ""); 

      const navList = document.querySelector('.nav-list');
      if (navList) {
        const items = navList.querySelectorAll(':scope > li');
        items.forEach(function(li) {
          li.classList.remove('current-menu-item');
          let matches = false;
          const links = li.querySelectorAll('a');
          
          links.forEach(function(a) {
            try {
              const aUrl = new URL(a.getAttribute('href'), window.location.origin);
              const aPath = aUrl.pathname.replace(/\/$/, "");
              if (aPath === path) {
                matches = true;
              }
            } catch(e) {}
          });

          if (matches) {
            li.classList.add('current-menu-item');
          }
        });

        if (typeof window.repositionNavIndicator === 'function') {
          window.repositionNavIndicator();
        }
      }
    } catch(err) {
      console.error(err);
    }
  }

  function loadPageAjax(url, pushToHistory) {
    if (pushToHistory === undefined) pushToHistory = true;

    const mainEl = document.getElementById('main');
    if (!mainEl) return false;

    const scrollProgress = document.getElementById('scroll-progress');
    if (scrollProgress) {
      scrollProgress.style.transition = 'none';
      scrollProgress.style.width = '10%';
      scrollProgress.style.opacity = '1';
      setTimeout(function() {
        scrollProgress.style.transition = 'width 0.4s ease';
        scrollProgress.style.width = '70%';
      }, 20);
    }

    // Smooth fade out
    mainEl.style.transition = 'opacity 0.25s ease';
    mainEl.style.opacity = '0';

    function onContentLoaded(htmlText) {
      const parser = new DOMParser();
      const doc = parser.parseFromString(htmlText, 'text/html');
      const newMainContent = doc.getElementById('main');
      const newTitle = doc.querySelector('title');

      if (!newMainContent) {
        window.location.href = url;
        return;
      }

      setTimeout(function() {
        if (newTitle) document.title = newTitle.textContent;
        mainEl.innerHTML = newMainContent.innerHTML;

        const newBody = doc.querySelector('body');
        if (newBody && newBody.className) {
          document.body.className = newBody.className;
        }

        const scripts = mainEl.querySelectorAll('script');
        scripts.forEach(function(script) {
          const newScript = document.createElement('script');
          Array.from(script.attributes).forEach(function(attr) {
            newScript.setAttribute(attr.name, attr.value);
          });
          newScript.innerHTML = script.innerHTML;
          script.parentNode.replaceChild(newScript, script);
        });

        window.scrollTo({ top: 0, behavior: 'instant' });
        updateActiveNavItem(url);
        syncLanguageButtons();
        reinitAllComponents();

        if (scrollProgress) {
          scrollProgress.style.width = '100%';
          setTimeout(function() {
            scrollProgress.style.opacity = '0';
            setTimeout(function() {
              scrollProgress.style.width = '0%';
            }, 300);
          }, 150);
        }

        mainEl.style.opacity = '1';

        if (pushToHistory) {
          history.pushState({ ajaxUrl: url }, '', url);
        }
      }, 250);
    }

    if (pageCache[url]) {
      if (scrollProgress) scrollProgress.style.width = '85%';
      onContentLoaded(pageCache[url]);
    } else {
      fetch(url)
        .then(function(res) {
          if (res.status === 200) return res.text();
          throw new Error("Page not loaded");
        })
        .then(function(html) {
          pageCache[url] = html;
          onContentLoaded(html);
        })
        .catch(function(err) {
          console.error("AJAX navigation failed, navigating normally: ", err);
          window.location.href = url;
        });
    }
    return true;
  }

  // Click interceptor
  document.addEventListener('click', function(e) {
    const anchor = e.target.closest('a');
    if (!anchor) return;

    const href = anchor.getAttribute('href');
    if (!href) return;

    if (
      href.startsWith('#') ||
      href.startsWith('mailto:') ||
      href.startsWith('tel:') ||
      href.startsWith('javascript:') ||
      anchor.getAttribute('target') === '_blank' ||
      anchor.classList.contains('no-ajax') ||
      anchor.closest('.no-ajax') ||
      href.includes('wp-admin') ||
      href.includes('wp-login') ||
      href.includes('feed=') ||
      href.match(/\.(png|jpg|jpeg|gif|webp|svg|pdf|zip)$/i) ||
      anchor.classList.contains('glink') ||
      anchor.closest('.lang-switcher')
    ) {
      return;
    }

    try {
      const url = new URL(href, window.location.origin);
      if (url.origin === window.location.origin) {
        e.preventDefault();
        if (typeof window.closeMobileNav === 'function') {
          window.closeMobileNav();
        }
        loadPageAjax(url.href);
      }
    } catch(err) {}
  });

  // Preload hovered links
  document.addEventListener('mouseover', function(e) {
    const anchor = e.target.closest('a');
    if (!anchor) return;

    const href = anchor.getAttribute('href');
    if (!href) return;

    if (
      href.startsWith('#') ||
      href.startsWith('javascript:') ||
      href.startsWith('mailto:') ||
      href.startsWith('tel:') ||
      anchor.getAttribute('target') === '_blank' ||
      href.includes('wp-admin') ||
      href.includes('wp-login')
    ) {
      return;
    }

    try {
      const url = new URL(href, window.location.origin);
      if (url.origin === window.location.origin) {
        preloadUrl(url.href);
      }
    } catch(err) {}
  }, { passive: true });

  // Popstate history navigation support
  window.addEventListener('popstate', function(e) {
    loadPageAjax(window.location.href, false);
  });

}); // end DOMContentLoaded
