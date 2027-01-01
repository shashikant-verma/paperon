document.addEventListener('DOMContentLoaded', function () {
    var hasJQuery = typeof window.jQuery !== 'undefined';
    var prefersReducedMotion = Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    // Sticky header shadow + Scroll-to-top visibility
    function updateScrollUI() {
        var scrollY = window.scrollY || window.pageYOffset || 0;
        var topnav = document.querySelector('.topnav');
        var scrollBtn = document.getElementById('scrollTopBtn');

        if (topnav) {
            topnav.classList.toggle('scrolled', scrollY > 20);
        }
        if (scrollBtn) {
            scrollBtn.classList.toggle('show', scrollY > 300);
        }
    }

    window.addEventListener('scroll', updateScrollUI, { passive: true });
    updateScrollUI();

    var scrollTopBtn = document.getElementById('scrollTopBtn');
    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
    }

    // Homepage section scroll-spy for navbar active state
    var sectionIds = ['use_cases', 'categories', 'products', 'testimonial', 'clients'];
    var trackedSections = sectionIds.map(function (id) {
        return document.getElementById(id);
    }).filter(Boolean);
    var homeHashNavLinks = Array.prototype.slice.call(document.querySelectorAll('.topnav .nav-link[href*="#"]'));

    function updateActiveNavOnScroll() {
        if (!trackedSections.length || !homeHashNavLinks.length) return;
        var topnav = document.querySelector('.topnav');
        var offset = (topnav ? topnav.offsetHeight : 80) + 48;
        var scrollPos = (window.scrollY || window.pageYOffset || 0) + offset;
        var activeId = '';

        trackedSections.forEach(function (sec) {
            if (scrollPos >= sec.offsetTop) {
                activeId = sec.id;
            }
        });

        homeHashNavLinks.forEach(function (navItem) {
            var href = navItem.getAttribute('href') || '';
            var hashIndex = href.indexOf('#');
            var linkHash = hashIndex !== -1 ? href.slice(hashIndex + 1) : '';
            navItem.classList.toggle('active', Boolean(activeId && linkHash === activeId));
        });
    }

    if (trackedSections.length) {
        window.addEventListener('scroll', updateActiveNavOnScroll, { passive: true });
        updateActiveNavOnScroll();
    }

    // Smooth scrolling for homepage hash links
    document.addEventListener('click', function (e) {
        var link = e.target.closest('a[href*="#"]');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.indexOf('javascript:') === 0) {
            return;
        }

        var url;
        try {
            url = new URL(href, window.location.href);
        } catch (err) {
            return;
        }

        if (!url.hash) return;

        var normalizePath = function (path) {
            return (path || '/').replace(/\/index\.php\/?$/i, '/').replace(/\/+$/, '') || '/';
        };

        var isHomeTarget = normalizePath(url.pathname) === '/';
        var isOnHome = normalizePath(window.location.pathname) === '/';
        var samePage = url.origin === window.location.origin && normalizePath(url.pathname) === normalizePath(window.location.pathname);

        if (samePage || (isHomeTarget && isOnHome)) {
            var target = document.querySelector(url.hash);
            if (target) {
                e.preventDefault();
                if (link.closest('.topnav')) {
                    document.querySelectorAll('.topnav .nav-link').forEach(function (navItem) {
                        navItem.classList.remove('active');
                    });
                    link.classList.add('active');
                }
                var topnav = document.querySelector('.topnav');
                var navHeight = topnav ? topnav.offsetHeight : 80;
                var targetTop = target.getBoundingClientRect().top + (window.pageYOffset || 0) - navHeight - 8;
                window.scrollTo({
                    top: Math.max(0, targetTop),
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
                if (window.history && window.history.pushState) {
                    window.history.pushState(null, '', url.hash);
                }
                var collapseEl = document.getElementById('navbarCollapse');
                if (collapseEl && collapseEl.classList.contains('show') && typeof bootstrap !== 'undefined') {
                    bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
                }
            }
        }
    });

    // Owl Carousels (only initialize when elements exist)
    if (hasJQuery && typeof jQuery.fn.owlCarousel === 'function') {
        var $ = window.jQuery;

        if ($('.client-slider').length) {
            $('.client-slider').owlCarousel({
                loop: true,
                margin: 52,
                nav: false,
                dots: false,
                items: 5,
                autoplay: !prefersReducedMotion,
                autoplayHoverPause: true,
                slideTransition: 'linear',
                autoplaySpeed: 4000,
                autoplayTimeout: 4000,
                responsive: {
                    0: { items: 2, margin: 32 },
                    600: { items: 3, margin: 36 },
                    768: { items: 4, margin: 48 },
                    1000: { items: 5, margin: 56 }
                }
            });
        }

        if ($('.testimonial-slider').length) {
            $('.testimonial-slider').owlCarousel({
                loop: false,
                margin: 18,
                nav: true,
                navText: ["<i class='fi fi-rr-angle-small-left' aria-hidden='true'></i>", "<i class='fi fi-rr-angle-small-right' aria-hidden='true'></i>"],
                dots: true,
                items: 3,
                autoplay: false,
                autoplaySpeed: prefersReducedMotion ? 0 : 2000,
                responsive: {
                    0: { items: 1, nav: false },
                    600: { items: 1, nav: false },
                    992: { items: 3 }
                }
            });
        }

        if ($('.banner-slider').length) {
            $('.banner-slider').owlCarousel({
                loop: false,
                rewind: true,
                margin: 0,
                nav: true,
                navText: ["<i class='fi fi-rr-angle-small-left' aria-hidden='true'></i>", "<i class='fi fi-rr-angle-small-right' aria-hidden='true'></i>"],
                dots: true,
                items: 1,
                autoplay: !prefersReducedMotion,
                autoplayTimeout: 5500,
                autoplayHoverPause: true,
                smartSpeed: prefersReducedMotion ? 0 : 600
            });
        }
    }

    // Hero WhatsApp CTA triggers
    document.querySelectorAll('.banner-wa-trigger, #bannerBookBtn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var customMessage = this.getAttribute('data-whatsapp-message');
            if (customMessage && typeof WhatsAppEnquiry !== 'undefined') {
                var whatsappNumber = WhatsAppEnquiry.getWhatsAppNumber();
                var whatsappUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(customMessage);
                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            }
        });
    });

    // Dynamic Product Detail Modal
    var productTriggers = document.querySelectorAll('[data-bs-target="#productDetailModal"]');
    productTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var image = this.getAttribute('data-image') || '';
            var title = this.getAttribute('data-title') || '';
            var originalPrice = this.getAttribute('data-original-price') || '';
            var salePrice = this.getAttribute('data-sale-price') || '';
            var description = this.getAttribute('data-description') || '';
            if (!description) {
                var card = this.closest('.card');
                var richTrigger = card ? card.querySelector('[data-description]:not([data-description=""])') : null;
                if (richTrigger) description = richTrigger.getAttribute('data-description') || '';
            }

            var modalImg = document.getElementById('modalProductImage');
            if (modalImg) {
                modalImg.src = image;
                modalImg.alt = title || 'PaperOn Product';
            }
            var modalTitle = document.getElementById('modalProductTitle');
            if (modalTitle) modalTitle.textContent = title;
            var modalOrig = document.getElementById('modalOriginalPrice');
            if (modalOrig) modalOrig.textContent = originalPrice;
            var modalSale = document.getElementById('modalSalePrice');
            if (modalSale) modalSale.textContent = salePrice;
            var modalDesc = document.getElementById('modalProductDescription');
            if (modalDesc) modalDesc.innerHTML = description;
        });
    });

    // Helper: normalize Indian mobile number -> 10 digits or null
    function normalizeIndianMobile(raw) {
        var digits = String(raw || '').replace(/\D+/g, '');
        if (digits.length === 12 && digits.indexOf('91') === 0) {
            digits = digits.slice(2);
        } else if (digits.length === 13 && digits.indexOf('091') === 0) {
            digits = digits.slice(3);
        } else if (digits.length === 11 && digits.indexOf('0') === 0) {
            digits = digits.slice(1);
        }
        return /^[6-9]\d{9}$/.test(digits) ? digits : null;
    }

    // Helper: update CSRF tokens across DOM
    function refreshCsrfTokens(csrfName, csrfHash) {
        if (!csrfName || !csrfHash) return;
        document.querySelectorAll('input[name="' + csrfName + '"]').forEach(function (inp) {
            inp.value = csrfHash;
        });
        var metaHash = document.querySelector('meta[name="csrf-token-hash"]');
        if (metaHash) metaHash.setAttribute('content', csrfHash);
    }

    // Contact Form client-side validation & double-submit prevention
    var contactForm = document.getElementById('contactForm');
    if (contactForm) {
        var contactAlert = document.getElementById('contactClientAlert');
        var contactBtn = document.getElementById('contactSubmitBtn');
        var isSubmittingContact = false;

        contactForm.addEventListener('submit', function (e) {
            if (isSubmittingContact) {
                e.preventDefault();
                return;
            }

            var nameVal = (document.getElementById('contactFullName').value || '').trim();
            var emailVal = (document.getElementById('contactEmail').value || '').trim();
            var phoneVal = (document.getElementById('contactPhone').value || '').trim();
            var msgVal = (document.getElementById('contactMessage').value || '').trim();
            var errors = [];

            if (nameVal.length < 2) errors.push('Please enter your full name (at least 2 characters).');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) errors.push('Please enter a valid email address.');
            var digits = phoneVal.replace(/\D+/g, '');
            if (!normalizeIndianMobile(phoneVal) && (digits.length < 10 || digits.length > 15)) {
                errors.push('Please enter a valid 10-digit Indian mobile number or phone number.');
            }
            if (msgVal.length < 10) errors.push('Please enter your requirement details (at least 10 characters).');

            if (errors.length > 0) {
                e.preventDefault();
                if (contactAlert) {
                    contactAlert.innerHTML = '<ul class="mb-0 ps-3">' + errors.map(function (err) {
                        var li = document.createElement('li');
                        li.textContent = err;
                        return li.outerHTML;
                    }).join('') + '</ul>';
                    contactAlert.classList.remove('d-none');
                }
                return;
            }

            if (contactAlert) contactAlert.classList.add('d-none');
            isSubmittingContact = true;
            if (contactBtn) {
                contactBtn.disabled = true;
                contactBtn.textContent = 'Sending...';
            }
        });
    }

    // Product specification filter tabs (Thermal Rolls catalog)
    var filterTabs = document.getElementById('productFilterTabs');
    var productGrid = document.getElementById('productCatalogGrid');
    var filterStatus = document.getElementById('productFilterStatus');
    if (filterTabs && productGrid) {
        var filterButtons = filterTabs.querySelectorAll('[data-product-filter]');
        var productItems = productGrid.querySelectorAll('.product-item');

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var filterVal = this.getAttribute('data-product-filter') || 'all';
                filterButtons.forEach(function (b) {
                    b.classList.remove('active');
                    b.setAttribute('aria-pressed', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-pressed', 'true');

                var visibleCount = 0;
                productItems.forEach(function (item) {
                    var matches = true;
                    if (filterVal !== 'all') {
                        var parts = filterVal.split(':');
                        if (parts[0] === 'width') {
                            matches = item.getAttribute('data-width') === parts[1];
                        } else if (parts[0] === 'gsm') {
                            matches = item.getAttribute('data-gsm') === parts[1];
                        }
                    }
                    item.classList.toggle('d-none', !matches);
                    if (matches) visibleCount += 1;
                });

                if (filterStatus) {
                    filterStatus.textContent = 'Showing ' + visibleCount + ' of ' + productItems.length + ' products';
                }
            });
        });
    }

    // Minimal Crossfade Slider for Opening Hero Showcase
    document.querySelectorAll('[data-opening-slider]').forEach(function (slider) {
        var slides = Array.prototype.slice.call(slider.querySelectorAll('.uc-opening-slide'));
        var dots = Array.prototype.slice.call(slider.querySelectorAll('.uc-slider-dot'));
        var prevBtn = slider.querySelector('.uc-slider-prev');
        var nextBtn = slider.querySelector('.uc-slider-next');
        if (slides.length < 2) return;

        var currentIndex = 0;
        var timerId = null;
        var isPaused = false;
        var intervalMs = 3500;

        function goToSlide(nextIndex) {
            var target = ((nextIndex % slides.length) + slides.length) % slides.length;
            if (target === currentIndex) return;

            slides[currentIndex].classList.remove('is-active');
            slides[currentIndex].setAttribute('aria-hidden', 'true');
            if (dots[currentIndex]) {
                dots[currentIndex].classList.remove('is-active');
                dots[currentIndex].setAttribute('aria-pressed', 'false');
            }

            currentIndex = target;

            slides[currentIndex].classList.add('is-active');
            slides[currentIndex].setAttribute('aria-hidden', 'false');
            if (dots[currentIndex]) {
                dots[currentIndex].classList.add('is-active');
                dots[currentIndex].setAttribute('aria-pressed', 'true');
            }
        }

        function stopAutoPlay() {
            if (timerId !== null) {
                clearInterval(timerId);
                timerId = null;
            }
        }

        function startAutoPlay() {
            stopAutoPlay();
            if (prefersReducedMotion || isPaused || document.hidden) return;
            timerId = setInterval(function () {
                goToSlide(currentIndex + 1);
            }, intervalMs);
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goToSlide(currentIndex - 1);
                startAutoPlay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goToSlide(currentIndex + 1);
                startAutoPlay();
            });
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(this.getAttribute('data-slide-to'), 10);
                if (!isNaN(idx)) {
                    goToSlide(idx);
                    startAutoPlay();
                }
            });
        });

        slider.addEventListener('mouseenter', function () {
            isPaused = true;
            stopAutoPlay();
        });

        slider.addEventListener('mouseleave', function () {
            isPaused = false;
            startAutoPlay();
        });

        slider.addEventListener('focusin', function () {
            isPaused = true;
            stopAutoPlay();
        });

        slider.addEventListener('focusout', function (e) {
            if (!slider.contains(e.relatedTarget)) {
                isPaused = false;
                startAutoPlay();
            }
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopAutoPlay();
            } else {
                startAutoPlay();
            }
        });

        startAutoPlay();
    });

    // Staggered Scroll-Reveal Entrance for Benefits & How Ordering Works Cards
    (function initB2BCardsScrollReveal() {
        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || !('IntersectionObserver' in window)) {
            return;
        }

        var groups = [
            document.querySelectorAll('#b2b-benefits .b2b-benefit-card'),
            document.querySelectorAll('#how-ordering-works .b2b-step-card')
        ];

        groups.forEach(function (nodeList) {
            if (!nodeList || !nodeList.length) {
                return;
            }
            var cards = Array.prototype.slice.call(nodeList);
            cards.forEach(function (card) {
                card.classList.add('po-reveal-pending');
            });

            var groupTriggered = false;
            var revealGroup = function () {
                if (groupTriggered) {
                    return;
                }
                groupTriggered = true;
                cards.forEach(function (card, idx) {
                    var delayMs = idx * 120;
                    card.style.transitionDelay = delayMs + 'ms';
                    window.requestAnimationFrame(function () {
                        card.classList.add('is-revealed');
                    });
                    window.setTimeout(function () {
                        card.style.transitionDelay = '0ms';
                    }, delayMs + 720);
                });
            };

            var observer = new IntersectionObserver(function (entries) {
                for (var i = 0; i < entries.length; i++) {
                    if (entries[i].isIntersecting) {
                        revealGroup();
                        observer.disconnect();
                        break;
                    }
                }
            }, { threshold: 0.15 });

            cards.forEach(function (card) {
                observer.observe(card);
            });
        });
    })();

    // Auto-Cycling Live Spotlight Loop for #how-ordering-works
    (function initOrderingWorkflowCycle() {
        var row = document.querySelector('#how-ordering-works .b2b-steps-row');
        if (!row) {
            return;
        }
        var cards = Array.prototype.slice.call(row.querySelectorAll('.b2b-step-card'));
        var connectors = Array.prototype.slice.call(row.querySelectorAll('[data-step-connector]'));
        if (!cards.length) {
            return;
        }

        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var activeIdx = 0;
        var cycleTimer = null;
        var isPaused = false;

        function applyStepState(targetIdx) {
            activeIdx = targetIdx;
            cards.forEach(function (card, idx) {
                card.classList.toggle('is-active', idx === activeIdx);
                card.classList.toggle('is-done', idx < activeIdx);
            });
            connectors.forEach(function (conn, idx) {
                conn.classList.toggle('is-fast', idx < activeIdx);
            });
        }

        function startCycle() {
            if (prefersReduced || cycleTimer || isPaused || document.hidden) {
                return;
            }
            cycleTimer = window.setInterval(function () {
                applyStepState((activeIdx + 1) % cards.length);
            }, 2200);
        }

        function stopCycle() {
            if (cycleTimer) {
                window.clearInterval(cycleTimer);
                cycleTimer = null;
            }
        }

        cards.forEach(function (card, idx) {
            card.addEventListener('mouseenter', function () {
                isPaused = true;
                stopCycle();
                applyStepState(idx);
            });
            card.addEventListener('mouseleave', function () {
                isPaused = false;
                startCycle();
            });
            card.addEventListener('focusin', function () {
                isPaused = true;
                stopCycle();
                applyStepState(idx);
            });
            card.addEventListener('focusout', function (e) {
                if (!row.contains(e.relatedTarget)) {
                    isPaused = false;
                    startCycle();
                }
            });
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopCycle();
            } else {
                startCycle();
            }
        });

        applyStepState(0);
        startCycle();
    })();

    // Selective 7-Image Scroll-Triggered Mask Reveal (#uc-chapter-02 3 images + #categories Row 1 4 images)
    // Scroll-Driven Camera Movement (Hero + Bento Sticky Stack + Storytelling Parallax + Frames + Exploded Roll)
    (function initCinematicScrollAndMasks() {
        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) {
            return;
        }

        var maskTargets = Array.prototype.slice.call(document.querySelectorAll('[data-po-mask-reveal]'));
        var unmaskedMap = typeof WeakSet !== 'undefined' ? new WeakSet() : null;
        var pendingMasks = [];

        function revealMaskTarget(el) {
            if (!el || (unmaskedMap && unmaskedMap.has(el)) || el.classList.contains('is-unmasked')) {
                return;
            }
            if (unmaskedMap) {
                unmaskedMap.add(el);
            }
            var isNarrow = (window.innerWidth || document.documentElement.clientWidth) < 768;
            var rawDelay = parseInt(el.getAttribute('data-po-mask-reveal') || '0', 10);
            var delayMs = isNarrow ? 0 : (isNaN(rawDelay) ? 0 : rawDelay);
            el.style.transitionDelay = delayMs + 'ms';
            window.requestAnimationFrame(function () {
                el.classList.add('is-unmasked');
            });
            window.setTimeout(function () {
                el.style.transitionDelay = '0ms';
            }, delayMs + 820);
        }

        if (maskTargets.length) {
            maskTargets.forEach(function (el) {
                el.classList.add('po-mask-ready');
                var observeNode = el.closest('.po-overlay-card, .category-card') || el.parentElement || el;
                pendingMasks.push({ target: el, trigger: observeNode });
            });

            if ('IntersectionObserver' in window) {
                var maskObserver = new IntersectionObserver(function (entries) {
                    for (var i = 0; i < entries.length; i++) {
                        if (entries[i].isIntersecting) {
                            for (var j = 0; j < pendingMasks.length; j++) {
                                if (pendingMasks[j].trigger === entries[i].target) {
                                    revealMaskTarget(pendingMasks[j].target);
                                }
                            }
                            maskObserver.unobserve(entries[i].target);
                        }
                    }
                }, { threshold: 0.08, rootMargin: '60px 0px 60px 0px' });

                pendingMasks.forEach(function (item) {
                    maskObserver.observe(item.trigger);
                });
            }
        }

        var heroSection = document.querySelector('[data-po-cinema-hero]');
        var storyBand = document.querySelector('[data-po-story-band]');
        var stackCardTwo = document.querySelector('#use_cases .uc-bento-stack [data-po-stack-card="2"]');
        var stackCardThree = document.querySelector('#use_cases .uc-bento-stack [data-po-stack-card="3"]');
        var camFrames = Array.prototype.slice.call(document.querySelectorAll('[data-po-cam-frame]'));
        var explodedStage = document.querySelector('[data-po-exploded-cam]');

        if (!heroSection && !storyBand && !stackCardTwo && !camFrames.length && !explodedStage && !pendingMasks.length) {
            return;
        }

        var ticking = false;
        function updateCamera() {
            ticking = false;
            var vw = window.innerWidth || document.documentElement.clientWidth;
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var isBentoDesktop = vw >= 1200;
            var isDesktop = vw >= 992;
            var isTabletPlus = vw >= 768;

            for (var m = 0; m < pendingMasks.length; m++) {
                var item = pendingMasks[m];
                if (!item.target.classList.contains('is-unmasked')) {
                    var mRect = item.trigger.getBoundingClientRect();
                    if (mRect.top < vh * 0.96 && mRect.bottom > 0) {
                        revealMaskTarget(item.target);
                    }
                }
            }

            if (heroSection) {
                var hRect = heroSection.getBoundingClientRect();
                if (hRect.bottom > 0 && hRect.top < vh) {
                    var hProgress = Math.max(0, Math.min(1, -hRect.top / Math.max(1, hRect.height)));
                    var hScale = (1 + hProgress * (isTabletPlus ? 0.10 : 0.05)).toFixed(4);
                    var hY = (isTabletPlus ? hProgress * 36 : 0).toFixed(1) + 'px';
                    var fgY = (isTabletPlus ? -hProgress * 18 : 0).toFixed(1) + 'px';
                    var fgOpacity = (isTabletPlus ? (1 - hProgress * 0.12) : 1).toFixed(3);
                    heroSection.style.setProperty('--po-hero-scale', hScale);
                    heroSection.style.setProperty('--po-hero-y', hY);
                    heroSection.style.setProperty('--po-hero-fg-y', fgY);
                    heroSection.style.setProperty('--po-hero-fg-opacity', fgOpacity);
                }
            }

            if (storyBand) {
                var sRect = storyBand.getBoundingClientRect();
                if (sRect.bottom > -40 && sRect.top < vh + 40) {
                    var sNorm = Math.max(-0.5, Math.min(0.5, ((sRect.top + sRect.height / 2) / vh) - 0.5));
                    var factor = isDesktop ? 1 : (isTabletPlus ? 0.5 : 0);
                    storyBand.style.setProperty('--po-story-fg-y', (-sNorm * 32 * factor).toFixed(1) + 'px');
                    storyBand.style.setProperty('--po-story-bg-y', (sNorm * 40 * factor).toFixed(1) + 'px');
                }
            }

            if (stackCardTwo && stackCardThree) {
                if (isBentoDesktop) {
                    var c3Rect = stackCardThree.getBoundingClientRect();
                    var stackDist = Math.max(0, Math.min(1, (320 - c3Rect.top) / 202));
                    var stackScale = (1 - stackDist * 0.035).toFixed(4);
                    stackCardTwo.style.setProperty('--po-stack-scale', stackScale);
                } else {
                    stackCardTwo.style.removeProperty('--po-stack-scale');
                }
            }

            for (var i = 0; i < camFrames.length; i++) {
                var frame = camFrames[i];
                var rect = frame.getBoundingClientRect();
                if (rect.bottom < -40 || rect.top > vh + 40) {
                    continue;
                }
                var centerNorm = ((rect.top + rect.height / 2) / vh) - 0.5;
                var scale = (1.02 + (0.5 - Math.min(0.5, Math.abs(centerNorm))) * 0.05).toFixed(4);
                var panX = (centerNorm * 14).toFixed(1) + 'px';
                frame.style.setProperty('--po-cam-scale', scale);
                frame.style.setProperty('--po-cam-x', panX);
            }

            if (explodedStage) {
                var exRect = explodedStage.getBoundingClientRect();
                if (exRect.bottom > 0 && exRect.top < vh) {
                    var exDist = Math.min(1, Math.abs((exRect.top + exRect.height / 2) - vh * 0.5) / (vh * 0.7));
                    var exScale = (1.045 - exDist * 0.045).toFixed(4);
                    explodedStage.style.setProperty('--po-ex-cam-scale', exScale);
                }
            }
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateCamera);
            }
        }, { passive: true });
        window.addEventListener('resize', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateCamera);
            }
        }, { passive: true });
        updateCamera();
    })();

    // Interactive Exploded Roll Layer Selector
    (function initExplodedRollInspector() {
        var stage = document.querySelector('#roll-architecture .po-exploded-stage');
        if (!stage) {
            return;
        }
        var pins = Array.prototype.slice.call(document.querySelectorAll('#roll-architecture [data-ex-layer]'));
        var tabs = Array.prototype.slice.call(document.querySelectorAll('#roll-architecture [data-ex-tab]'));

        function setActiveLayer(layerKey) {
            stage.setAttribute('data-active-layer', layerKey);
            pins.forEach(function (pin) {
                var active = pin.getAttribute('data-ex-layer') === layerKey;
                pin.classList.toggle('is-active', active);
                pin.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            tabs.forEach(function (tab) {
                var active = tab.getAttribute('data-ex-tab') === layerKey;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        }

        pins.forEach(function (pin) {
            pin.addEventListener('click', function () {
                setActiveLayer(pin.getAttribute('data-ex-layer'));
            });
        });

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                setActiveLayer(tab.getAttribute('data-ex-tab'));
            });
        });
    })();

    // Pill CTA Full Wave Animation (Hero, Opening Storytelling, Navbar Contact Us & #products CTAs)
    (function initProductCtaWaves() {
        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) {
            return;
        }

        var waveSelector = [
            '#products .product-actions .btn',
            '#products .products-custom-actions .btn',
            '.hero-cta-group .hero-btn-primary',
            '.hero-cta-group .hero-btn-glass',
            '#use_cases .uc-hero-pill-btn',
            '.topnav .btn-primary'
        ].join(', ');
        var waveButtons = document.querySelectorAll(waveSelector);
        if (!waveButtons.length) {
            return;
        }

        function spawnWaveRipple(btn, clientX, clientY, fromKeyboard) {
            var rect = btn.getBoundingClientRect();
            if (!rect.width || !rect.height) {
                return;
            }
            var size = Math.max(rect.width, rect.height) * 2.25;
            var relX = fromKeyboard ? rect.width / 2 : (clientX - rect.left);
            var relY = fromKeyboard ? rect.height / 2 : (clientY - rect.top);

            var ripple = document.createElement('span');
            ripple.className = 'po-wave-ripple';
            ripple.setAttribute('aria-hidden', 'true');
            ripple.style.width = size + 'px';
            ripple.style.height = size + 'px';
            ripple.style.left = (relX - size / 2) + 'px';
            ripple.style.top = (relY - size / 2) + 'px';

            var cleanup = function () {
                if (ripple.parentNode) {
                    ripple.parentNode.removeChild(ripple);
                }
            };
            ripple.addEventListener('animationend', cleanup, { once: true });
            window.setTimeout(cleanup, 720);
            btn.appendChild(ripple);
        }

        waveButtons.forEach(function (btn) {
            btn.classList.add('po-wave-btn');
            if (!btn.querySelector('.po-wave-layer')) {
                var waveLayer = document.createElement('span');
                waveLayer.className = 'po-wave-layer';
                waveLayer.setAttribute('aria-hidden', 'true');

                var crest1 = document.createElement('span');
                crest1.className = 'po-wave-crest po-wave-crest-1';
                var crest2 = document.createElement('span');
                crest2.className = 'po-wave-crest po-wave-crest-2';

                waveLayer.appendChild(crest1);
                waveLayer.appendChild(crest2);
                btn.appendChild(waveLayer);
            }

            btn.addEventListener('pointerdown', function (e) {
                if (typeof e.button === 'number' && e.button !== 0) {
                    return;
                }
                spawnWaveRipple(btn, e.clientX, e.clientY, false);
            });

            btn.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    spawnWaveRipple(btn, 0, 0, true);
                }
            });
        });
    })();
});
