/**
 * ====================================
 * Ceylon Chronicles Tours - Main JavaScript
 * Advanced Navigation, Animations & Interactions
 * ====================================
 */

(function () {
    'use strict';

    // ====================================
    // CONFIGURATION & STATE
    // ====================================
    const CONFIG = {
        navScrollThreshold: 50,
        debounceDelay: 100,
        animationDelay: 100
    };

    let isMenuOpen = false;

    // ====================================
    // DOM ELEMENT CACHE
    // ====================================
    const elements = {
        nav:                 document.getElementById('main-nav'),
        navBg:               document.getElementById('nav-bg'),
        scrollProgress:      document.getElementById('scroll-progress'),
        mobileMenuBtn:       document.getElementById('mobile-menu-btn'),
        closeMenuBtn:        document.getElementById('close-menu-btn'),
        mobileMenu:          document.getElementById('mobile-menu'),
        mobileMenuOverlay:   document.getElementById('mobile-menu-overlay'),
        backToTop:           document.getElementById('backToTop'),
        heroVideo:           document.getElementById('hero-video'),
        videoToggle:         document.getElementById('video-toggle'),
        videoIcon:           document.getElementById('video-icon'),
        langBtnDesktop:      document.getElementById('lang-btn-desktop'),
        langDropdownDesktop: document.getElementById('lang-dropdown-desktop'),
        langBtnMobile:       document.getElementById('lang-btn-mobile'),
        langDropdownMobile:  document.getElementById('lang-dropdown-mobile'),
        currentLangDesktop:  document.getElementById('current-lang-desktop'),
        currentLangMobile:   document.getElementById('current-lang-mobile'),
    };

    // ====================================
    // UTILITY FUNCTIONS
    // ====================================

    const exists = (el) => el !== null && el !== undefined;

    const debounce = (func, wait) => {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func(...args), wait);
        };
    };

    // ====================================
    // LOADING STATE
    // ====================================

    function initLoadingState() {
        document.documentElement.classList.add('loading');
        const removeLoading = () => {
            setTimeout(() => {
                document.documentElement.classList.remove('loading');
                document.body.classList.add('loaded');
            }, CONFIG.animationDelay);
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', removeLoading);
        } else {
            removeLoading();
        }
    }

    function forceGlassRender() {
        document.querySelectorAll('.glass-badge, .glass-button, .glass-control').forEach(el => {
            el.style.transform = 'translateZ(0)';
            void el.offsetWidth;
        });
    }

    // ====================================
    // NAVIGATION
    // ====================================

    const handleNavScroll = debounce(() => {
        if (!exists(elements.nav)) return;
        const scrolled = window.scrollY > CONFIG.navScrollThreshold;
        elements.nav.classList.toggle('shadow-xl', scrolled);
        if (exists(elements.navBg)) {
            elements.navBg.classList.toggle('bg-white/95', scrolled);
        }
        updateScrollProgress();
    }, CONFIG.debounceDelay);

    function updateScrollProgress() {
        if (!exists(elements.scrollProgress)) return;
        const winH = document.documentElement.scrollHeight - window.innerHeight;
        if (winH <= 0) return;
        const pct = Math.min((window.scrollY / winH) * 100, 100);
        elements.scrollProgress.style.width = `${pct}%`;
    }

    function toggleMobileMenu(forceClose = false) {
        if (!exists(elements.mobileMenu)) return;
        isMenuOpen = forceClose ? false : !isMenuOpen;

        elements.mobileMenu.classList.toggle('active', isMenuOpen);

        if (exists(elements.mobileMenuOverlay)) {
            elements.mobileMenuOverlay.classList.toggle('opacity-100', isMenuOpen);
            elements.mobileMenuOverlay.classList.toggle('visible', isMenuOpen);
            elements.mobileMenuOverlay.classList.toggle('opacity-0', !isMenuOpen);
            elements.mobileMenuOverlay.classList.toggle('invisible', !isMenuOpen);
        }

        if (exists(elements.mobileMenuBtn)) {
            elements.mobileMenuBtn.classList.toggle('active', isMenuOpen);
            elements.mobileMenuBtn.setAttribute('aria-expanded', String(isMenuOpen));
        }

        document.body.style.overflow = isMenuOpen ? 'hidden' : '';
    }

    function initNavigation() {
        window.addEventListener('scroll', handleNavScroll, { passive: true });

        if (exists(elements.mobileMenuBtn)) {
            elements.mobileMenuBtn.addEventListener('click', () => toggleMobileMenu());
        }
        if (exists(elements.closeMenuBtn)) {
            elements.closeMenuBtn.addEventListener('click', () => toggleMobileMenu(true));
        }
        if (exists(elements.mobileMenuOverlay)) {
            elements.mobileMenuOverlay.addEventListener('click', () => toggleMobileMenu(true));
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isMenuOpen) toggleMobileMenu(true);
        });

        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => toggleMobileMenu(true));
        });

        // ✅ Fix: support .php pages (was hardcoded 'index.html')
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.nav-link').forEach(link => {
            const linkPage = (link.getAttribute('href') || '').split('/').pop();
            link.classList.toggle('active', linkPage === currentPage);
        });
    }

    // ====================================
    // LANGUAGE SWITCHER
    // ====================================

    function updateLanguageDisplay(lang) {
        if (exists(elements.currentLangDesktop)) elements.currentLangDesktop.textContent = lang;
        if (exists(elements.currentLangMobile))  elements.currentLangMobile.textContent  = lang;

        ['EN', 'SI', 'TA'].forEach(l => {
            const cd = document.getElementById(`check-${l}`);
            const cm = document.getElementById(`check-mobile-${l}`);
            if (cd) cd.style.opacity = l === lang ? '1' : '0';
            if (cm) cm.style.opacity = l === lang ? '1' : '0';
        });

        localStorage.setItem('preferredLanguage', lang);
        console.log(`Language changed to: ${lang}`);
    }

    function initLanguageSwitcher() {
        const savedLang = localStorage.getItem('preferredLanguage') || 'EN';
        updateLanguageDisplay(savedLang);

        // ✅ Fix: Desktop dropdown toggle (was missing)
        if (exists(elements.langBtnDesktop) && exists(elements.langDropdownDesktop)) {
            elements.langBtnDesktop.addEventListener('click', (e) => {
                e.stopPropagation();
                const hidden = elements.langDropdownDesktop.classList.toggle('hidden');
                elements.langBtnDesktop.setAttribute('aria-expanded', String(!hidden));
            });
        }

        document.querySelectorAll('.lang-option').forEach(option => {
            option.addEventListener('click', () => {
                updateLanguageDisplay(option.getAttribute('data-lang'));
                if (exists(elements.langDropdownDesktop)) {
                    elements.langDropdownDesktop.classList.add('hidden');
                }
            });
        });

        if (exists(elements.langBtnMobile) && exists(elements.langDropdownMobile)) {
            elements.langBtnMobile.addEventListener('click', (e) => {
                e.stopPropagation();
                const hidden = elements.langDropdownMobile.classList.toggle('hidden');
                elements.langBtnMobile.setAttribute('aria-expanded', String(!hidden));
            });
        }

        document.querySelectorAll('.lang-option-mobile').forEach(option => {
            option.addEventListener('click', () => {
                updateLanguageDisplay(option.getAttribute('data-lang'));
                if (exists(elements.langDropdownMobile)) {
                    elements.langDropdownMobile.classList.add('hidden');
                }
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (exists(elements.langDropdownDesktop) &&
                exists(elements.langBtnDesktop) &&
                !elements.langBtnDesktop.contains(e.target) &&
                !elements.langDropdownDesktop.contains(e.target)) {
                elements.langDropdownDesktop.classList.add('hidden');
            }
            if (exists(elements.langDropdownMobile) &&
                exists(elements.langBtnMobile) &&
                !elements.langBtnMobile.contains(e.target) &&
                !elements.langDropdownMobile.contains(e.target)) {
                elements.langDropdownMobile.classList.add('hidden');
            }
        });
    }

    // ====================================
    // VIDEO CONTROLS
    // ====================================

    function initVideoControls() {
        if (!exists(elements.heroVideo) || !exists(elements.videoToggle)) return;

        let isPlaying = true;

        elements.videoToggle.addEventListener('click', () => {
            if (isPlaying) {
                elements.heroVideo.pause();
                if (exists(elements.videoIcon)) {
                    elements.videoIcon.classList.replace('fa-pause', 'fa-play');
                }
                elements.videoToggle.setAttribute('aria-label', 'Play video');
                elements.videoToggle.setAttribute('aria-pressed', 'true');
            } else {
                elements.heroVideo.play().catch(err => console.log('Play error:', err));
                if (exists(elements.videoIcon)) {
                    elements.videoIcon.classList.replace('fa-play', 'fa-pause');
                }
                elements.videoToggle.setAttribute('aria-label', 'Pause video');
                elements.videoToggle.setAttribute('aria-pressed', 'false');
            }
            isPlaying = !isPlaying;
        });

        elements.heroVideo.addEventListener('loadeddata', () => {
            elements.heroVideo.play().catch(err => console.log('Autoplay prevented:', err));
        });
    }

    // ====================================
    // BACK TO TOP
    // ====================================

    const handleBackToTop = debounce(() => {
        if (!exists(elements.backToTop)) return;
        elements.backToTop.classList.toggle('show', window.scrollY > 300);
    }, CONFIG.debounceDelay);

    function initBackToTop() {
        if (!exists(elements.backToTop)) return;
        window.addEventListener('scroll', handleBackToTop, { passive: true });
        elements.backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ====================================
    // SMOOTH SCROLLING
    // ====================================

    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href === '#') return;
                const target = document.getElementById(href.substring(1));
                if (!target) return;
                e.preventDefault();
                if (isMenuOpen) toggleMobileMenu(true);
                const navHeight = exists(elements.nav) ? elements.nav.offsetHeight : 0;
                window.scrollTo({
                    top: target.offsetTop - navHeight,
                    behavior: 'smooth'
                });
            });
        });
    }

    // ====================================
    // SCROLL ANIMATIONS
    // ====================================

    function initScrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0) translateX(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -100px 0px' });

        document.querySelectorAll(
            '[data-animate], .animate-fade-in-up, .animate-scale-in, .animate-slide-in-left, .animate-slide-in-right'
        ).forEach(el => {
            if (!el.style.opacity) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            }
            observer.observe(el);
        });
    }

    // ====================================
    // SECTION DOT INDICATORS
    // ====================================

    function initSectionIndicators() {
        const sections = document.querySelectorAll('section[id]');
        const navDots  = document.querySelectorAll('.fixed.right-8 a');
        if (!sections.length || !navDots.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const id = entry.target.getAttribute('id');

                navDots.forEach(dot => {
                    // ✅ Fix: use lime-green instead of non-existent 'bg-gold'
                    dot.classList.remove('bg-lime-green', 'border-2', 'border-white', 'shadow-glow-gold');
                    dot.classList.add('bg-white/40');
                });

                const activeDot = document.querySelector(`.fixed.right-8 a[href="#${id}"]`);
                if (activeDot) {
                    activeDot.classList.remove('bg-white/40');
                    activeDot.classList.add('bg-lime-green', 'border-2', 'border-white', 'shadow-glow-gold');
                }
            });
        }, { threshold: 0.5, rootMargin: '-100px 0px -50% 0px' });

        sections.forEach(s => observer.observe(s));
    }

    // ====================================
    // MAGNETIC BUTTONS
    // ====================================

    function initMagneticButtons() {
        document.querySelectorAll('.magnetic-btn').forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = (e.clientX - rect.left - rect.width  / 2) * 0.3;
                const y = (e.clientY - rect.top  - rect.height / 2) * 0.3;
                btn.style.transform = `translate(${x}px, ${y}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate(0, 0)';
            });
        });
    }

    // ====================================
    // PAGE VISIBILITY
    // ====================================

    function initVisibilityHandler() {
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) forceGlassRender();
        });
        window.addEventListener('pageshow', (e) => {
            if (e.persisted) forceGlassRender();
        });
    }

    // ====================================
    // PERFORMANCE METRICS
    // ====================================

    function logPerformanceMetrics() {
        window.addEventListener('load', () => {
            // ✅ Fix: use modern PerformanceNavigationTiming (performance.timing deprecated)
            const [entry] = performance.getEntriesByType('navigation');
            if (entry) {
                console.log('🚀 Performance Metrics:');
                console.log(`⏱️ Page Load Time: ${Math.round(entry.duration)}ms`);
                console.log(`🔌 Server Response: ${Math.round(entry.responseEnd - entry.requestStart)}ms`);
                console.log(`🎨 DOM Interactive: ${Math.round(entry.domInteractive)}ms`);
            }
        });
    }

    // ====================================
    // FAQ MODULE
    // ✅ Fix: wrapped in DOMContentLoaded + null checks
    // ====================================

    function initFAQ() {
        // Accordion
        document.querySelectorAll('.faq-question').forEach(btn => {
            btn.addEventListener('click', () => {
                const answer  = btn.nextElementSibling;
                const icon    = btn.querySelector('.faq-icon');
                const isOpen  = !answer.classList.contains('hidden');

                // Close all
                document.querySelectorAll('.faq-answer').forEach(a => a.classList.add('hidden'));
                document.querySelectorAll('.faq-question').forEach(b => {
                    b.setAttribute('aria-expanded', 'false');
                    const ic = b.querySelector('.faq-icon');
                    if (ic) ic.style.transform = 'rotate(0deg)';
                });

                // Open clicked if was closed
                if (!isOpen && answer && icon) {
                    answer.classList.remove('hidden');
                    btn.setAttribute('aria-expanded', 'true');
                    icon.style.transform = 'rotate(45deg)';
                }
            });
        });

        // Category Filter
        document.querySelectorAll('.faq-cat-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const cat = btn.dataset.cat;

                // Update active button styles
                document.querySelectorAll('.faq-cat-btn').forEach(b => {
                    b.classList.remove('bg-gradient-to-r', 'from-lime-green/15', 'to-lime-green/5', 'border-lime-green/30', 'text-dark-green');
                    b.classList.add('border-transparent', 'text-gray-600');
                    // ✅ Fix: null check before classList access
                    const span = b.querySelector('span');
                    if (span) {
                        span.classList.replace('bg-lime-green/20', 'bg-gray-100');
                        span.classList.replace('text-lime-green', 'text-gray-500');
                    }
                });

                btn.classList.add('bg-gradient-to-r', 'from-lime-green/15', 'to-lime-green/5', 'border-lime-green/30', 'text-dark-green');
                btn.classList.remove('border-transparent', 'text-gray-600');

                // Show/hide categories
                document.querySelectorAll('.faq-category').forEach(catEl => {
                    catEl.style.display = (cat === 'all' || catEl.dataset.category === cat) ? '' : 'none';
                });
            });
        });

        // Live Search — ✅ Fix: null check
        const faqSearch = document.getElementById('faq-search');
        if (faqSearch) {
            faqSearch.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let visibleCount = 0;

                document.querySelectorAll('.faq-item').forEach(item => {
                    const questionEl = item.querySelector('.faq-question span');
                    const answerEl   = item.querySelector('.faq-answer');
                    const text       = questionEl ? questionEl.textContent.toLowerCase() : '';
                    const answerText = answerEl   ? answerEl.textContent.toLowerCase()   : '';
                    const matches    = text.includes(query) || answerText.includes(query);
                    item.style.display = (query === '' || matches) ? '' : 'none';
                    if (query === '' || matches) visibleCount++;
                });

                document.querySelectorAll('.faq-category').forEach(catEl => {
                    const hasVisible = [...catEl.querySelectorAll('.faq-item')].some(i => i.style.display !== 'none');
                    catEl.style.display = hasVisible ? '' : 'none';
                });

                const noResults = document.getElementById('no-results');
                if (noResults) {
                    noResults.classList.toggle('hidden', visibleCount > 0 || query === '');
                }
            });
        }
    }

    // ====================================
    // CONTACT FORM MODULE
    // ✅ Fix: null check — no error on pages without contact form
    // ====================================

    function initContactForm() {
        const form      = document.getElementById('contact-form-el');
        const submitBtn = document.getElementById('submit-btn');
        const btnText   = document.getElementById('btn-text');
        const successEl = document.getElementById('success-message');

        if (!form) return; // Not on contact page — stop here

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!submitBtn || !btnText) return;

            // Loading state
            submitBtn.disabled = true;
            btnText.innerHTML  = '<i class="fas fa-spinner fa-spin mr-2"></i><span>Sending...</span>';

            // ✅ Replace setTimeout with actual fetch/AJAX when backend ready
            setTimeout(() => {
                form.style.display = 'none';
                if (successEl) successEl.classList.remove('hidden');
            }, 1500);
        });
    }

    // ====================================
    // INITIALIZATION
    // ====================================

    function init() {
        console.log('🎨 Initializing Ceylon Chronicles Tours...');

        initLoadingState();
        initNavigation();
        initLanguageSwitcher();
        initBackToTop();
        initSmoothScroll();
        initVideoControls();
        initScrollAnimations();
        initSectionIndicators();
        initMagneticButtons();
        initVisibilityHandler();
        logPerformanceMetrics();

        // ✅ Fix: FAQ + Contact properly inside DOMContentLoaded
        initFAQ();
        initContactForm();

        window.addEventListener('load', () => {
            forceGlassRender();
            setTimeout(forceGlassRender, 100);
            setTimeout(forceGlassRender, 300);
        });

        console.log('✅ Ceylon Chronicles Tours ready!');
    }

    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Public API
    window.CeylonChronicles = {
        toggleMenu:       toggleMobileMenu,
        updateLanguage:   updateLanguageDisplay,
        forceGlassRender: forceGlassRender
    };

})();


// SCROLL INDICATOR JS 




   (function() {
            const btn = document.getElementById('backToTop');
            const ring = document.getElementById('scroll-ring');
            const RADIUS = 24;
            const CIRCUMFERENCE = 2 * Math.PI * RADIUS; // 150.796

            if (!btn || !ring) return;

            function updateRing() {
                const scrollTop = window.scrollY;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                const pct = docHeight > 0 ? Math.min(scrollTop / docHeight, 1) : 0;
                const offset = CIRCUMFERENCE * (1 - pct);

                // Update SVG ring
                ring.style.strokeDashoffset = offset;

                // Show / hide button
                if (scrollTop > 300) {
                    btn.classList.remove('opacity-0', 'invisible');
                    btn.classList.add('opacity-100', 'visible');
                } else {
                    btn.classList.remove('opacity-100', 'visible');
                    btn.classList.add('opacity-0', 'invisible');
                }
            }

            // Click → smooth scroll to top
            btn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Scroll listener (passive for performance)
            window.addEventListener('scroll', updateRing, {
                passive: true
            });

            // Init on load
            updateRing();
        })();