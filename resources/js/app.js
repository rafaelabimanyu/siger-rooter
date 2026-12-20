const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function flashFeedback(el) {
    if (!(el instanceof HTMLElement) || prefersReducedMotion()) {
        return;
    }
    el.classList.remove('siger-feedback-flash');
    void el.offsetWidth;
    el.classList.add('siger-feedback-flash');
}

function closeDialogSmooth(dialog) {
    if (!(dialog instanceof HTMLDialogElement) || !dialog.open) {
        return;
    }
    if (prefersReducedMotion()) {
        dialog.close();
        return;
    }
    if (dialog.getAttribute('data-closing') === 'true') {
        return;
    }
    dialog.setAttribute('data-closing', 'true');
    let closed = false;
    const finish = () => {
        if (closed) {
            return;
        }
        closed = true;
        dialog.removeAttribute('data-closing');
        if (dialog.open) {
            dialog.close();
        }
    };
    dialog.addEventListener('animationend', finish, { once: true });
    window.setTimeout(finish, 320);
}

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveals();
    initDrawers();
    initStickyMobileBar();
    initLiveDots();
    initQuickSearchModal();
    initLightbox();
    initFaqAccordions();
    initSopFlowProgress();
    initDiagnosticWizard();
    initQuickConsultationBar();
    initAreaQuickDispatch();
    initZoneTabs();
    initAreaDirectorySearch();
    initWaAnalytics();
    initContactFormValidation();
    initConfirmDialogs();
    initImageUploaders();
    initFaqRepeaters();
    initArticleEditor();
    initConsentGate();
});

function initScrollReveals() {
    if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
        return;
    }

    const groups = Array.from(document.querySelectorAll('[data-reveal-group]'));
    groups.forEach((group) => {
        const items = Array.from(group.querySelectorAll(':scope > [data-reveal-item], :scope > article, :scope > li, :scope > div[data-reveal-item]'));
        items.forEach((item, idx) => {
            if (!item.hasAttribute('data-reveal-item')) {
                item.setAttribute('data-reveal-item', '');
            }
            const delayMs = Math.min(idx * 70, 350);
            item.style.setProperty('--reveal-delay', `${delayMs}ms`);
        });
    });

    const targets = Array.from(document.querySelectorAll('[data-reveal], [data-reveal-item]')).filter(
        (el) => el instanceof HTMLElement && el.closest('.hidden') === null
    );

    if (targets.length === 0) {
        return;
    }

    const vh = window.innerHeight || 800;
    const toObserve = [];

    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.92) {
            el.setAttribute('data-revealed', 'true');
        } else {
            toObserve.push(el);
        }
    });

    document.documentElement.classList.add('siger-reveal-ready');

    if (toObserve.length === 0) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight * 0.95) {
                    entry.target.setAttribute('data-revealed', 'true');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.06, rootMargin: '0px 0px -5% 0px' }
    );

    toObserve.forEach((el) => observer.observe(el));
}

function initLiveDots() {
    const dots = Array.from(document.querySelectorAll('[data-live-dot]'));
    if (dots.length === 0) {
        return;
    }

    if (typeof IntersectionObserver !== 'undefined') {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle('is-offscreen', !entry.isIntersecting || document.hidden);
                });
            },
            { threshold: 0 }
        );
        dots.forEach((dot) => observer.observe(dot));
    }

    document.addEventListener('visibilitychange', () => {
        dots.forEach((dot) => {
            if (document.hidden) {
                dot.classList.add('is-offscreen');
            } else {
                dot.classList.remove('is-offscreen');
            }
        });
    });
}

function initDrawers() {
    let lastFocusedElement = null;
    let activeDrawer = null;
    const closeTimers = new WeakMap();

    const getFocusable = (container) =>
        Array.from(
            container.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )
        ).filter((el) => el instanceof HTMLElement && el.offsetParent !== null);

    document.querySelectorAll('[data-drawer-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-drawer-open');
            const drawer = targetId ? document.getElementById(targetId) : null;
            if (!drawer) {
                return;
            }

            const pendingTimer = closeTimers.get(drawer);
            if (pendingTimer) {
                window.clearTimeout(pendingTimer);
                closeTimers.delete(drawer);
            }

            lastFocusedElement = trigger;
            activeDrawer = drawer;
            drawer.removeAttribute('data-closing');
            drawer.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            trigger.setAttribute('aria-expanded', 'true');

            if (prefersReducedMotion()) {
                drawer.setAttribute('data-open', 'true');
            } else {
                void drawer.offsetWidth;
                drawer.setAttribute('data-open', 'true');
            }

            const closeBtn = drawer.querySelector('[data-drawer-close]');
            if (closeBtn instanceof HTMLElement) {
                closeBtn.focus();
            }
        });
    });

    const closeDrawer = (drawer) => {
        if (!drawer || drawer.classList.contains('hidden')) {
            return;
        }

        let finished = false;
        const finalize = () => {
            if (finished) {
                return;
            }
            finished = true;
            drawer.classList.add('hidden');
            drawer.removeAttribute('data-open');
            drawer.removeAttribute('data-closing');
            const timer = closeTimers.get(drawer);
            if (timer) {
                window.clearTimeout(timer);
                closeTimers.delete(drawer);
            }
        };

        document.body.classList.remove('overflow-hidden');
        if (activeDrawer === drawer) {
            activeDrawer = null;
        }
        const id = drawer.getAttribute('id');
        if (id) {
            const trigger = document.querySelector(`[data-drawer-open="${id}"]`);
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }
        }
        if (lastFocusedElement instanceof HTMLElement) {
            lastFocusedElement.focus();
            lastFocusedElement = null;
        }

        const panel = drawer.querySelector('.siger-drawer-panel');
        if (prefersReducedMotion() || !drawer.classList.contains('siger-drawer-root') || !(panel instanceof HTMLElement)) {
            finalize();
            return;
        }

        drawer.removeAttribute('data-open');
        drawer.setAttribute('data-closing', 'true');

        const onEnd = (event) => {
            if (event.target === panel && event.propertyName === 'transform') {
                panel.removeEventListener('transitionend', onEnd);
                finalize();
            }
        };
        panel.addEventListener('transitionend', onEnd);
        const timer = window.setTimeout(() => {
            panel.removeEventListener('transitionend', onEnd);
            finalize();
        }, 420);
        closeTimers.set(drawer, timer);
    };

    document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-drawer-close');
            if (targetId) {
                closeDrawer(document.getElementById(targetId));
            }
        });
    });

    document.querySelectorAll('#mobile-drawer, #admin-drawer').forEach((drawer) => {
        drawer.addEventListener('click', (event) => {
            if (event.target === drawer || (event.target instanceof HTMLElement && event.target.hasAttribute('data-drawer-scrim'))) {
                closeDrawer(drawer);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Tab' && activeDrawer && !activeDrawer.classList.contains('hidden')) {
            const focusables = getFocusable(activeDrawer);
            if (focusables.length > 0) {
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
            return;
        }

        if (event.key !== 'Escape') {
            return;
        }

        ['mobile-drawer', 'admin-drawer'].forEach((id) => {
            const drawer = document.getElementById(id);
            if (drawer && !drawer.classList.contains('hidden')) {
                closeDrawer(drawer);
            }
        });
    });
}

function initStickyMobileBar() {
    const stickyBar = document.querySelector('[data-mobile-sticky-bar]');
    const sentinel = document.querySelector('[data-hero-sentinel]');
    if (!(stickyBar instanceof HTMLElement) || !(sentinel instanceof HTMLElement) || typeof IntersectionObserver === 'undefined') {
        return;
    }

    const setVisible = (visible) => {
        if (prefersReducedMotion()) {
            stickyBar.classList.remove('translate-y-full');
        } else {
            stickyBar.classList.toggle('translate-y-full', !visible);
        }
        stickyBar.classList.toggle('opacity-0', !visible);
        stickyBar.classList.toggle('pointer-events-none', !visible);
        stickyBar.setAttribute('aria-hidden', visible ? 'false' : 'true');
    };

    setVisible(false);

    const observer = new IntersectionObserver(
        (entries) => {
            const entry = entries[0];
            if (!entry) {
                return;
            }
            setVisible(!entry.isIntersecting);
        },
        { threshold: 0 }
    );

    observer.observe(sentinel);
}

function initQuickConsultationBar() {
    const bar = document.querySelector('[data-quick-consult]');
    if (!bar) {
        return;
    }

    const waNumber = bar.getAttribute('data-wa-number') || '628137011973';
    const rawCities = bar.getAttribute('data-cities-json');
    const cities = rawCities ? JSON.parse(rawCities) : [];

    const serviceSelect = bar.querySelector('[data-qc-service]');
    const citySelect = bar.querySelector('[data-qc-city]');
    const districtSelect = bar.querySelector('[data-qc-district]');
    const previewEl = bar.querySelector('[data-qc-preview]');
    const etaEl = bar.querySelector('[data-qc-eta]');
    const submitLink = bar.querySelector('[data-qc-submit]');
    const areaLink = bar.querySelector('[data-qc-area-link]');

    const getActiveCity = () => cities.find((c) => c.slug === (citySelect?.value || '')) || cities[0];

    const populateDistricts = (citySlug) => {
        const city = cities.find((c) => c.slug === citySlug) || cities[0];
        if (!city || !districtSelect) {
            return;
        }

        districtSelect.innerHTML = '';
        (city.districts || []).forEach((district) => {
            const option = document.createElement('option');
            option.value = `${district.name}, ${city.short_name}`;
            option.textContent = district.name;
            option.setAttribute('data-url', district.url || city.url);
            districtSelect.appendChild(option);
        });

        updatePreview();
    };

    const updatePreview = (animate = false) => {
        if (!serviceSelect || !districtSelect || !previewEl || !submitLink) {
            return;
        }

        const activeCity = getActiveCity();
        const serviceName = serviceSelect.value || 'Saluran Air Mampet';
        const areaLabel = districtSelect.value || 'Lampung';
        const message = `Halo Siger Rooter, saya di ${areaLabel}. Kendala: ${serviceName}. Mohon info survei gratis dan estimasi all-in.`;

        previewEl.textContent = `"${message}"`;
        submitLink.setAttribute('href', `https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`);
        if (citySelect) {
            submitLink.setAttribute('data-area-slug', citySelect.value || '');
        }

        if (etaEl && activeCity) {
            const zoneNum = Number(activeCity.zone || 1);
            const etaText = activeCity.eta || '30-60 menit';
            const suffix = activeCity.is_base ? ' (basis operasional Metro Selatan)' : '';
            etaEl.textContent = `Zona ${zoneNum} · Estimasi tiba ${etaText}${suffix}`;
        }

        if (animate) {
            flashFeedback(etaEl);
            flashFeedback(previewEl);
        }

        const selectedDistrict = districtSelect.options[districtSelect.selectedIndex];
        if (areaLink && selectedDistrict) {
            const districtUrl = selectedDistrict.getAttribute('data-url');
            if (districtUrl) {
                areaLink.setAttribute('href', districtUrl);
                areaLink.textContent = `Lihat detail layanan ${selectedDistrict.textContent} \u2192`;
            }
        }
    };

    citySelect?.addEventListener('change', () => {
        populateDistricts(citySelect.value);
        flashFeedback(etaEl);
        flashFeedback(previewEl);
    });
    serviceSelect?.addEventListener('change', () => updatePreview(true));
    districtSelect?.addEventListener('change', () => updatePreview(true));

    if (citySelect && citySelect.value) {
        populateDistricts(citySelect.value);
    } else if (cities.length > 0) {
        populateDistricts(cities[0].slug);
    }
}

function initAreaQuickDispatch() {
    document.querySelectorAll('[data-area-quick-dispatch]').forEach((box) => {
        const waNumber = box.getAttribute('data-wa-number') || '628137011973';
        const areaName = box.getAttribute('data-area-name') || 'Lampung';
        const selectEl = box.querySelector('[data-aqd-service]');
        const previewEl = box.querySelector('[data-aqd-preview]');
        const submitEl = box.querySelector('[data-aqd-submit]');

        if (!(selectEl instanceof HTMLSelectElement) || !(submitEl instanceof HTMLAnchorElement)) {
            return;
        }

        const update = (animate = false) => {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const serviceName = selectEl.value || 'Saluran Air Mampet';
            const serviceSlug = selectedOption?.getAttribute('data-service-slug') || '';
            const message = `Halo Siger Rooter, saya di ${areaName}. Kendala: ${serviceName}. Mohon info survei gratis dan estimasi all-in.`;

            if (previewEl) {
                previewEl.textContent = `"${message}"`;
            }
            submitEl.setAttribute('href', `https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`);
            submitEl.setAttribute('data-service-slug', serviceSlug);

            if (animate) {
                flashFeedback(previewEl);
            }
        };

        selectEl.addEventListener('change', () => update(true));
        update(false);
    });
}

function initZoneTabs() {
    document.querySelectorAll('[data-zone-tabs]').forEach((root) => {
        const tabs = Array.from(root.querySelectorAll('[data-zone-tab]'));
        const panels = Array.from(root.querySelectorAll('[data-zone-panel]'));
        const indicator = root.querySelector('[data-zone-indicator]');
        if (tabs.length === 0 || panels.length === 0) {
            return;
        }

        const canSlideIndicator = () => {
            if (!(indicator instanceof HTMLElement) || tabs.length < 2) {
                return false;
            }
            const firstTop = tabs[0].offsetTop;
            return tabs.every((t) => Math.abs(t.offsetTop - firstTop) <= 4) && tabs[0].offsetWidth > 0;
        };

        const syncIndicator = (activeTab) => {
            if (!(indicator instanceof HTMLElement)) {
                return false;
            }
            if (!canSlideIndicator()) {
                indicator.style.opacity = '0';
                return false;
            }
            const parentW = indicator.parentElement ? indicator.parentElement.offsetWidth : 0;
            const left = activeTab.offsetLeft;
            const right = Math.max(0, parentW - (left + activeTab.offsetWidth));
            indicator.style.opacity = '1';
            indicator.style.clipPath = `inset(0 ${right}px 0 ${left}px round var(--radius-button))`;
            return true;
        };

        const activate = (targetKey, animatePanel = true) => {
            const activeTab = tabs.find((t) => t.getAttribute('data-zone-tab') === targetKey) || tabs[0];
            const usingIndicator = syncIndicator(activeTab);

            tabs.forEach((tab) => {
                const isActive = tab === activeTab;
                tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                tab.setAttribute('tabindex', isActive ? '0' : '-1');
                tab.classList.toggle('bg-moss', isActive && !usingIndicator);
                tab.classList.toggle('bg-transparent', isActive && usingIndicator);
                tab.classList.toggle('text-ink-inverse', isActive);
                tab.classList.toggle('border-moss', isActive);
                tab.classList.toggle('bg-paper', !isActive);
                tab.classList.toggle('text-ink', !isActive);
                tab.classList.toggle('border-hairline', !isActive);
            });

            panels.forEach((panel) => {
                const isMatch = panel.getAttribute('data-zone-panel') === targetKey;
                panel.classList.toggle('hidden', !isMatch);
                if (isMatch && animatePanel && !prefersReducedMotion()) {
                    panel.classList.remove('siger-panel-enter');
                    void panel.offsetWidth;
                    panel.classList.add('siger-panel-enter');
                }
            });
        };

        tabs.forEach((tab, idx) => {
            tab.addEventListener('click', () => {
                const key = tab.getAttribute('data-zone-tab');
                if (key) {
                    activate(key, true);
                }
            });

            tab.addEventListener('keydown', (event) => {
                if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
                    return;
                }
                event.preventDefault();
                const nextIdx = event.key === 'ArrowRight'
                    ? (idx + 1) % tabs.length
                    : (idx - 1 + tabs.length) % tabs.length;
                const nextTab = tabs[nextIdx];
                if (nextTab instanceof HTMLElement) {
                    const key = nextTab.getAttribute('data-zone-tab');
                    if (key) {
                        activate(key, true);
                    }
                    nextTab.focus();
                }
            });
        });

        const initialActive = tabs.find((t) => t.getAttribute('aria-selected') === 'true') || tabs[0];
        if (initialActive) {
            const key = initialActive.getAttribute('data-zone-tab');
            if (key) {
                activate(key, false);
            }
        }

        let resizeRaf = 0;
        window.addEventListener('resize', () => {
            if (resizeRaf) {
                cancelAnimationFrame(resizeRaf);
            }
            resizeRaf = requestAnimationFrame(() => {
                const current = tabs.find((t) => t.getAttribute('aria-selected') === 'true') || tabs[0];
                if (current) {
                    const key = current.getAttribute('data-zone-tab');
                    if (key) {
                        activate(key, false);
                    }
                }
            });
        });
    });
}

function initFaqAccordions() {
    document.querySelectorAll('[data-faq-accordion] details').forEach((details) => {
        const summary = details.querySelector('summary');
        const body = details.querySelector('[data-faq-body]');
        if (!(summary instanceof HTMLElement) || !(body instanceof HTMLElement)) {
            return;
        }

        let currentAnim = null;
        let animState = null;

        summary.addEventListener('click', (event) => {
            if (prefersReducedMotion() || typeof body.animate !== 'function') {
                return;
            }

            event.preventDefault();

            const wantsOpen = animState === 'closing' ? true : (animState === 'opening' ? false : !details.open);
            const currentHeight = body.offsetHeight;

            if (currentAnim) {
                currentAnim.cancel();
                currentAnim = null;
            }

            if (wantsOpen) {
                details.open = true;
                animState = 'opening';
                const targetHeight = body.scrollHeight;
                currentAnim = body.animate(
                    [
                        { height: `${animState === 'opening' ? currentHeight : 0}px`, opacity: currentHeight > 0 ? 0.65 : 0.35 },
                        { height: `${targetHeight}px`, opacity: 1 },
                    ],
                    { duration: 250, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
                );
                currentAnim.onfinish = () => {
                    currentAnim = null;
                    animState = null;
                };
                currentAnim.oncancel = () => {
                    currentAnim = null;
                };
            } else {
                animState = 'closing';
                currentAnim = body.animate(
                    [
                        { height: `${currentHeight}px`, opacity: 1 },
                        { height: '0px', opacity: 0.2 },
                    ],
                    { duration: 190, easing: 'ease-in' }
                );
                currentAnim.onfinish = () => {
                    details.open = false;
                    currentAnim = null;
                    animState = null;
                };
                currentAnim.oncancel = () => {
                    currentAnim = null;
                };
            }
        });
    });
}

function initSopFlowProgress() {
    const container = document.querySelector('[data-sop-progress]');
    if (!(container instanceof HTMLElement)) {
        return;
    }

    const trackFill = container.querySelector('[data-sop-track-fill]');
    const steps = Array.from(container.querySelectorAll('[data-sop-step]'));
    if (!(trackFill instanceof HTMLElement) || steps.length === 0) {
        return;
    }

    if (prefersReducedMotion()) {
        trackFill.style.setProperty('--sop-progress', '1');
        steps.forEach((step) => step.setAttribute('data-sop-active', 'true'));
        return;
    }

    let inView = true;
    let rafId = 0;

    const update = () => {
        rafId = 0;
        const rect = container.getBoundingClientRect();
        const vh = window.innerHeight || 800;
        const anchorY = vh * 0.62;
        const raw = (anchorY - rect.top) / Math.max(rect.height, 1);
        const progress = Math.min(1, Math.max(0.22, raw));
        trackFill.style.setProperty('--sop-progress', progress.toFixed(3));

        steps.forEach((step, idx) => {
            const threshold = (idx + 0.35) / steps.length;
            step.setAttribute('data-sop-active', progress >= threshold || idx === 0 ? 'true' : 'false');
        });
    };

    const schedule = () => {
        if (!inView || rafId) {
            return;
        }
        rafId = requestAnimationFrame(update);
    };

    if (typeof IntersectionObserver !== 'undefined') {
        const observer = new IntersectionObserver(
            (entries) => {
                inView = entries[0]?.isIntersecting ?? true;
                if (inView) {
                    schedule();
                }
            },
            { rootMargin: '120px 0px 120px 0px' }
        );
        observer.observe(container);
    }

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });
    update();
}

function initAreaDirectorySearch() {
    const container = document.querySelector('[data-area-directory]');
    if (!container) {
        return;
    }

    const raw = container.getAttribute('data-area-directory');
    const cities = raw ? JSON.parse(raw) : [];
    const input = container.querySelector('[data-area-search-input]');
    const resultsEl = container.querySelector('[data-area-search-results]');
    const emptyEl = container.querySelector('[data-area-search-empty]');

    if (!input || !resultsEl) {
        return;
    }

    const index = [];
    cities.forEach((city) => {
        index.push({
            label: city.name,
            sub: `Zona ${city.zone} · ${city.eta}`,
            url: city.url,
            needle: `${city.name} ${city.short_name}`.toLowerCase(),
        });
        (city.districts || []).forEach((district) => {
            index.push({
                label: `Kec. ${district.name}`,
                sub: `${city.short_name} · ${city.eta}`,
                url: district.url,
                needle: `${district.name} ${city.name} ${city.short_name}`.toLowerCase(),
            });
        });
    });

    input.addEventListener('input', () => {
        const query = input.value.trim().toLowerCase();
        resultsEl.innerHTML = '';

        if (query.length < 2) {
            resultsEl.classList.add('hidden');
            resultsEl.classList.remove('grid');
            emptyEl?.classList.add('hidden');
            return;
        }

        const matches = index.filter((item) => item.needle.includes(query)).slice(0, 12);

        if (matches.length === 0) {
            resultsEl.classList.add('hidden');
            resultsEl.classList.remove('grid');
            emptyEl?.classList.remove('hidden');
            return;
        }

        emptyEl?.classList.add('hidden');
        resultsEl.classList.remove('hidden');
        resultsEl.classList.add('grid');

        matches.forEach((item) => {
            const link = document.createElement('a');
            link.href = item.url;
            link.className = 'flex min-h-[44px] flex-col justify-between border border-hairline bg-paper px-3.5 py-2.5 text-left transition-colors hover:border-moss rounded-[var(--radius-button)]';

            const title = document.createElement('span');
            title.className = 'text-sm font-semibold text-ink';
            title.textContent = item.label;

            const sub = document.createElement('span');
            sub.className = 'mt-0.5 text-xs text-ink-muted';
            sub.textContent = item.sub;

            link.appendChild(title);
            link.appendChild(sub);
            resultsEl.appendChild(link);
        });
    });
}

function initWaAnalytics() {
    const endpoint = '/events/wa-click';

    const sendInternalBeacon = (data) => {
        try {
            const body = JSON.stringify(data);
            if (typeof navigator.sendBeacon === 'function') {
                const blob = new Blob([body], { type: 'application/json' });
                navigator.sendBeacon(endpoint, blob);
                return;
            }
            fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body,
                keepalive: true,
            }).catch(() => {});
        } catch {
            // Non-blocking analytics
        }
    };

    document.querySelectorAll('[data-wa-cta]').forEach((link) => {
        link.addEventListener('click', () => {
            const ctaSlot = link.getAttribute('data-wa-cta') || 'unknown';
            const serviceSlug = link.getAttribute('data-service-slug') || '';
            const areaSlug = link.getAttribute('data-area-slug') || '';
            const pagePath = window.location.pathname || '/';

            sendInternalBeacon({
                cta_slot: ctaSlot,
                page_path: pagePath,
                service_slug: serviceSlug,
                area_slug: areaSlug,
            });

            const payload = {
                event: 'wa_click',
                page_path: pagePath,
                service_slug: serviceSlug,
                area_slug: areaSlug,
                cta_slot: ctaSlot,
            };

            if (Array.isArray(window.dataLayer)) {
                window.dataLayer.push(payload);
            }
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'wa_click', payload);
            }
        });
    });

    const formSubmitted = document.querySelector('[data-form-submit-event]');
    if (formSubmitted) {
        const payload = {
            event: 'form_submit',
            page_path: window.location.pathname,
        };
        if (Array.isArray(window.dataLayer)) {
            window.dataLayer.push(payload);
        }
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'form_submit', payload);
        }
    }
}

function initContactFormValidation() {
    const form = document.querySelector('[data-contact-form]');
    if (!form) {
        return;
    }

    const submitBtn = form.querySelector('[data-contact-submit]');
    const fields = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea'))
        .filter((field) => field.name !== 'website_hp');

    const validateField = (field) => {
        const errorEl = document.getElementById(`${field.id}-client-error`);
        const serverErrorEl = document.getElementById(`${field.id}-error`);
        if (!errorEl) {
            return true;
        }

        const value = field.value.trim();
        let message = '';

        if (field.hasAttribute('required') && value === '') {
            message = 'Kolom ini wajib diisi.';
        } else if (field.name === 'customer_phone' && value !== '') {
            const digits = value.replace(/[^0-9]/g, '');
            if (digits.length < 9 || digits.length > 16) {
                message = 'Masukkan nomor WhatsApp yang valid (minimal 9 digit).';
            }
        }

        if (serverErrorEl) {
            serverErrorEl.classList.add('hidden');
        }

        errorEl.textContent = message;
        errorEl.classList.toggle('hidden', message === '');

        if (message !== '') {
            field.setAttribute('aria-invalid', 'true');
            field.setAttribute('aria-describedby', `${field.id}-client-error`);
            field.classList.add('!border-status-danger-text');

            return false;
        }

        field.removeAttribute('aria-invalid');
        field.removeAttribute('aria-describedby');
        field.classList.remove('!border-status-danger-text');

        return true;
    };

    fields.forEach((field) => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            if (field.getAttribute('aria-invalid') === 'true' || document.getElementById(`${field.id}-error`)) {
                validateField(field);
            }
        });
        field.addEventListener('change', () => validateField(field));
    });

    form.addEventListener('submit', (event) => {
        let firstInvalid = null;

        fields.forEach((field) => {
            const ok = validateField(field);
            if (!ok && !firstInvalid) {
                firstInvalid = field;
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();

            return;
        }

        if (submitBtn instanceof HTMLButtonElement) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim permintaan...';
        }
    });
}

function initConfirmDialogs() {
    const dialog = document.getElementById('confirm-dialog');
    if (!(dialog instanceof HTMLDialogElement)) {
        return;
    }

    const messageEl = document.getElementById('confirm-dialog-message');
    const cancelBtn = document.getElementById('confirm-dialog-cancel');
    const acceptBtn = document.getElementById('confirm-dialog-accept');
    let pendingForm = null;

    document.querySelectorAll('[data-confirm-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }
            event.preventDefault();
            pendingForm = form;
            const customMsg = form.getAttribute('data-confirm-message');
            if (messageEl && customMsg) {
                messageEl.textContent = customMsg;
            }
            dialog.showModal();
        });
    });

    cancelBtn?.addEventListener('click', () => {
        pendingForm = null;
        dialog.close();
    });

    acceptBtn?.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.dataset.confirmed = 'true';
            pendingForm.submit();
        }
        dialog.close();
    });
}

function initImageUploaders() {
    const uploaders = Array.from(document.querySelectorAll('[data-image-uploader]'));
    if (uploaders.length === 0) {
        return;
    }

    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_RAW_BYTES = 20 * 1024 * 1024;
    const TARGET_MAX_BYTES = 1400 * 1024;
    const MAX_EDGE = 1920;

    const formatBytes = (bytes) => {
        if (bytes < 1024) {
            return `${bytes} B`;
        }
        if (bytes < 1024 * 1024) {
            return `${Math.round(bytes / 1024)} KB`;
        }
        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    };

    const loadImageFromFile = (file) =>
        new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => resolve({ img, url });
            img.onerror = () => {
                URL.revokeObjectURL(url);
                reject(new Error('Berkas gambar tidak dapat dibaca oleh browser.'));
            };
            img.src = url;
        });

    const canvasToBlob = (canvas, type, quality) =>
        new Promise((resolve) => {
            canvas.toBlob((blob) => resolve(blob), type, quality);
        });

    const optimizeFileInBrowser = async (file, img) => {
        const longest = Math.max(img.naturalWidth, img.naturalHeight);
        const needsResize = longest > MAX_EDGE;
        const needsCompress = file.size > TARGET_MAX_BYTES;

        if (!needsResize && !needsCompress) {
            return {
                file,
                width: img.naturalWidth,
                height: img.naturalHeight,
                optimized: false,
            };
        }

        const scale = needsResize ? MAX_EDGE / longest : 1;
        const targetW = Math.max(1, Math.round(img.naturalWidth * scale));
        const targetH = Math.max(1, Math.round(img.naturalHeight * scale));

        const canvas = document.createElement('canvas');
        canvas.width = targetW;
        canvas.height = targetH;
        const ctx = canvas.getContext('2d');
        if (!ctx) {
            return {
                file,
                width: img.naturalWidth,
                height: img.naturalHeight,
                optimized: false,
            };
        }

        ctx.drawImage(img, 0, 0, targetW, targetH);

        const baseName = file.name.replace(/\.[^.]+$/, '') || 'foto';
        const attempts = [
            { mime: 'image/webp', ext: 'webp', quality: 0.84 },
            { mime: 'image/webp', ext: 'webp', quality: 0.72 },
            { mime: 'image/jpeg', ext: 'jpg', quality: 0.82 },
            { mime: 'image/jpeg', ext: 'jpg', quality: 0.68 },
        ];

        let bestBlob = null;
        let bestMeta = attempts[0];

        for (const attempt of attempts) {
            const blob = await canvasToBlob(canvas, attempt.mime, attempt.quality);
            if (!blob || blob.type !== attempt.mime) {
                continue;
            }
            bestBlob = blob;
            bestMeta = attempt;
            if (blob.size <= TARGET_MAX_BYTES) {
                break;
            }
        }

        if (!bestBlob || (!needsResize && bestBlob.size >= file.size)) {
            return {
                file,
                width: img.naturalWidth,
                height: img.naturalHeight,
                optimized: false,
            };
        }

        const optimizedFile = new File([bestBlob], `${baseName}.${bestMeta.ext}`, {
            type: bestMeta.mime,
            lastModified: Date.now(),
        });

        return {
            file: optimizedFile,
            width: targetW,
            height: targetH,
            optimized: true,
        };
    };

    uploaders.forEach((root) => {
        const dropzone = root.querySelector('[data-upload-dropzone]');
        const input = root.querySelector('[data-upload-input]');
        const previewImg = root.querySelector('[data-upload-preview]');
        const emptyState = root.querySelector('[data-upload-empty]');
        const badge = root.querySelector('[data-upload-badge]');
        const metaEl = root.querySelector('[data-upload-meta]');
        const resetBtn = root.querySelector('[data-upload-reset]');
        const triggerLabel = root.querySelector('[data-upload-trigger-label]');
        const errorEl = root.querySelector('[data-upload-client-error]');
        const removeCheckbox = root.querySelector('[data-upload-remove]');

        if (!(input instanceof HTMLInputElement) || !(previewImg instanceof HTMLImageElement)) {
            return;
        }

        const currentUrl = root.getAttribute('data-current-url') || '';
        const currentCaption = root.getAttribute('data-current-caption') || '';
        const form = root.closest('form');
        let objectUrl = null;
        let pendingTask = null;

        const revokeObjectUrl = () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
        };

        const setClientError = (msg) => {
            if (!errorEl) {
                return;
            }
            errorEl.textContent = msg;
            errorEl.classList.toggle('hidden', msg === '');
            dropzone?.setAttribute('data-has-error', msg !== '' ? 'true' : 'false');
        };

        const restoreInitial = () => {
            revokeObjectUrl();
            input.value = '';
            setClientError('');

            if (currentUrl !== '') {
                previewImg.src = currentUrl;
                previewImg.classList.remove('hidden');
                emptyState?.classList.add('hidden');
                emptyState?.classList.remove('flex');
                if (badge) {
                    badge.textContent = 'Foto Tersimpan';
                    badge.classList.remove('hidden', 'bg-action', 'border-action');
                    badge.classList.add('inline-flex', 'bg-moss-deep/90', 'border-border-dark-strong');
                }
                if (triggerLabel) {
                    triggerLabel.textContent = 'Ganti Foto';
                }
            } else {
                previewImg.removeAttribute('src');
                previewImg.classList.add('hidden');
                emptyState?.classList.remove('hidden');
                emptyState?.classList.add('flex');
                badge?.classList.add('hidden');
                badge?.classList.remove('inline-flex');
                if (triggerLabel) {
                    triggerLabel.textContent = 'Pilih Foto';
                }
            }

            if (metaEl) {
                metaEl.textContent = currentCaption;
                metaEl.classList.toggle('hidden', currentCaption === '');
            }

            resetBtn?.classList.add('hidden');
            resetBtn?.classList.remove('inline-flex');
        };

        const processSelectedFile = async (selectedFile) => {
            setClientError('');

            if (!ALLOWED_TYPES.includes(selectedFile.type)) {
                restoreInitial();
                setClientError('Format berkas tidak didukung. Gunakan gambar JPG, PNG, atau WebP.');
                return;
            }

            if (selectedFile.size > MAX_RAW_BYTES) {
                restoreInitial();
                setClientError(`Ukuran berkas ${formatBytes(selectedFile.size)} melebihi batas 20 MB.`);
                return;
            }

            if (removeCheckbox instanceof HTMLInputElement) {
                removeCheckbox.checked = false;
            }

            try {
                const { img, url } = await loadImageFromFile(selectedFile);
                revokeObjectUrl();
                objectUrl = url;

                previewImg.src = url;
                previewImg.classList.remove('hidden');
                emptyState?.classList.add('hidden');
                emptyState?.classList.remove('flex');

                if (badge) {
                    badge.textContent = 'Pratinjau Baru · Belum Disimpan';
                    badge.classList.remove('hidden', 'bg-moss-deep/90', 'border-border-dark-strong');
                    badge.classList.add('inline-flex', 'bg-action', 'border-action');
                }
                if (triggerLabel) {
                    triggerLabel.textContent = 'Ganti Foto';
                }
                resetBtn?.classList.remove('hidden');
                resetBtn?.classList.add('inline-flex');

                if (metaEl) {
                    metaEl.textContent = `${selectedFile.name} · ${img.naturalWidth}×${img.naturalHeight} px · ${formatBytes(selectedFile.size)} (memeriksa ukuran...)`;
                    metaEl.classList.remove('hidden');
                }

                const result = await optimizeFileInBrowser(selectedFile, img);

                if (result.optimized && typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(result.file);
                    input.files = dt.files;

                    if (metaEl) {
                        metaEl.textContent = `${result.file.name} · ${result.width}×${result.height} px · ${formatBytes(selectedFile.size)} -> ${formatBytes(result.file.size)} (dioptimasi otomatis, siap diunggah)`;
                    }
                } else if (metaEl) {
                    metaEl.textContent = `${selectedFile.name} · ${result.width}×${result.height} px · ${formatBytes(selectedFile.size)} · Siap diunggah`;
                }
            } catch (err) {
                restoreInitial();
                setClientError(err instanceof Error ? err.message : 'Gagal memuat pratinjau foto.');
            }
        };

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) {
                return;
            }
            pendingTask = processSelectedFile(file).finally(() => {
                pendingTask = null;
            });
        });

        input.addEventListener('invalid', () => {
            setClientError('Pilih berkas foto terlebih dahulu.');
        });

        resetBtn?.addEventListener('click', restoreInitial);

        if (dropzone instanceof HTMLElement) {
            dropzone.addEventListener('dragover', (event) => {
                event.preventDefault();
                dropzone.setAttribute('data-drag-active', 'true');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.removeAttribute('data-drag-active');
            });

            dropzone.addEventListener('drop', (event) => {
                event.preventDefault();
                dropzone.removeAttribute('data-drag-active');
                const droppedFile = event.dataTransfer?.files?.[0];
                if (!droppedFile) {
                    return;
                }
                if (typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(droppedFile);
                    input.files = dt.files;
                }
                pendingTask = processSelectedFile(droppedFile).finally(() => {
                    pendingTask = null;
                });
            });
        }

        if (form instanceof HTMLFormElement) {
            form.addEventListener('submit', (event) => {
                if (pendingTask) {
                    event.preventDefault();
                    const submitter = event.submitter;
                    pendingTask.then(() => {
                        if (submitter instanceof HTMLElement && typeof form.requestSubmit === 'function') {
                            form.requestSubmit(submitter);
                        } else {
                            form.submit();
                        }
                    });
                }
            });
        }

        window.addEventListener('beforeunload', revokeObjectUrl);
    });
}

function initFaqRepeaters() {
    document.querySelectorAll('[data-faq-repeater]').forEach((wrapper) => {
        const addBtn = wrapper.querySelector('[data-faq-add]');
        const list = wrapper.querySelector('[data-faq-list]');
        if (!addBtn || !list) {
            return;
        }

        addBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'grid gap-2.5 border border-hairline bg-ground p-3.5 rounded-[var(--radius-card)]';
            row.setAttribute('data-faq-row', '');

            const qInput = document.createElement('input');
            qInput.type = 'text';
            qInput.name = 'faq_questions[]';
            qInput.placeholder = 'Pertanyaan...';
            qInput.className = 'siger-input';

            const aInput = document.createElement('textarea');
            aInput.name = 'faq_answers[]';
            aInput.rows = 2;
            aInput.placeholder = 'Jawaban singkat dan jujur...';
            aInput.className = 'siger-input';

            row.appendChild(qInput);
            row.appendChild(aInput);
            list.appendChild(row);
            qInput.focus();
        });
    });
}

function initArticleEditor() {
    const form = document.querySelector('[data-article-editor]');
    if (!form) {
        return;
    }

    const titleInput = form.querySelector('[data-editor-title]');
    const slugInput = form.querySelector('[data-editor-slug]');
    const keywordInput = form.querySelector('[data-editor-keyword]');
    const quickAnswerInput = form.querySelector('[data-editor-quick-answer]');
    const metaTitleInput = form.querySelector('[data-editor-meta-title]');
    const metaDescInput = form.querySelector('[data-editor-meta-desc]');
    const bodyInput = form.querySelector('[data-editor-body]');
    const categorySelect = form.querySelector('[data-editor-category]');
    const subcategorySelect = form.querySelector('[data-editor-subcategory]');
    const serviceSelect = form.querySelector('[data-editor-service]');
    const areaSelect = form.querySelector('[data-editor-area]');
    const coverAltInput = form.querySelector('[data-editor-cover-alt]');

    const serpTitleEl = form.querySelector('[data-serp-title]');
    const serpSlugEl = form.querySelector('[data-serp-slug]');
    const serpDescEl = form.querySelector('[data-serp-desc]');
    const titleCountEl = form.querySelector('[data-title-count]');
    const descCountEl = form.querySelector('[data-desc-count]');
    const scoreBadgeEl = form.querySelector('[data-seo-score]');
    const checklistItems = form.querySelectorAll('[data-seo-items] [data-check]');

    const subcategoriesMap = JSON.parse(form.getAttribute('data-subcategories-map') || '{}');
    const uploadUrl = form.getAttribute('data-upload-url') || '';
    const csrfToken = form.getAttribute('data-csrf') || '';

    let slugManuallyEdited = Boolean(slugInput && slugInput.value.trim() !== '');

    const sanitizeSlug = (raw) => {
        return raw
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/[\s_-]+/g, '-')
            .replace(/(?:-(?:salin-judul|salin|copy|duplikat|duplicate)(?:-\d+)?)+$/i, '')
            .replace(/^-+|-+$/g, '')
            .slice(0, 120);
    };

    const populateSubcategories = () => {
        if (!categorySelect || !subcategorySelect) {
            return;
        }
        const catId = categorySelect.value;
        const selectedSub = subcategorySelect.getAttribute('data-selected') || subcategorySelect.value || '';
        const list = subcategoriesMap[catId] || [];
        subcategorySelect.innerHTML = '<option value="">Pilih Subtopik</option>';

        list.forEach((sub) => {
            const option = document.createElement('option');
            option.value = String(sub.id);
            option.textContent = sub.name;
            if (String(sub.id) === String(selectedSub)) {
                option.selected = true;
            }
            subcategorySelect.appendChild(option);
        });
    };

    categorySelect?.addEventListener('change', () => {
        subcategorySelect?.setAttribute('data-selected', '');
        populateSubcategories();
    });
    populateSubcategories();

    const getEditorHtml = () => {
        if (typeof window.tinymce !== 'undefined') {
            const ed = window.tinymce.get('tinymce-body');
            if (ed) {
                return ed.getContent();
            }
        }
        return bodyInput ? bodyInput.value : '';
    };

    const updateSeoAndSerp = () => {
        const titleVal = (titleInput?.value || '').trim();
        const slugVal = (slugInput?.value || '').trim() || sanitizeSlug(titleVal);
        const effectiveTitle = (metaTitleInput?.value || '').trim() || titleVal;
        const effectiveDesc = (metaDescInput?.value || '').trim();
        const keywordVal = (keywordInput?.value || '').trim().toLowerCase();
        const quickAnswerVal = (quickAnswerInput?.value || '').trim();
        const htmlContent = getEditorHtml();

        if (serpTitleEl) {
            serpTitleEl.textContent = effectiveTitle || 'Judul Artikel | Siger Rooter';
        }
        if (serpSlugEl) {
            serpSlugEl.textContent = slugVal || 'slug-artikel';
        }
        if (serpDescEl) {
            serpDescEl.textContent = effectiveDesc || 'Pratinjau deskripsi di hasil pencarian Google.';
        }
        if (titleCountEl) {
            titleCountEl.textContent = `${effectiveTitle.length}/58`;
            titleCountEl.classList.toggle('text-status-danger-text', effectiveTitle.length > 58);
        }
        if (descCountEl) {
            descCountEl.textContent = `${effectiveDesc.length}/155`;
            descCountEl.classList.toggle('text-status-danger-text', effectiveDesc.length > 160);
        }

        const checks = {
            title: effectiveTitle.length >= 30 && effectiveTitle.length <= 58,
            desc: effectiveDesc.length >= 110 && effectiveDesc.length <= 160,
            keyword: keywordVal !== '' && (titleVal.toLowerCase().includes(keywordVal) || slugVal.includes(sanitizeSlug(keywordVal))),
            quick_answer: quickAnswerVal.length >= 40,
            headings: /<h2[\s>]/i.test(htmlContent),
            internal_link: Boolean((serviceSelect?.value || '') !== '' || (areaSelect?.value || '') !== ''),
            alt: Boolean((coverAltInput?.value || '').trim().length >= 5),
        };

        let passed = 0;
        checklistItems.forEach((item) => {
            const key = item.getAttribute('data-check');
            const isOk = Boolean(key && checks[key]);
            if (isOk) {
                passed++;
            }
            item.classList.toggle('text-status-success-text', isOk);
            item.classList.toggle('font-semibold', isOk);
            item.classList.toggle('text-ink-muted', !isOk);
        });

        if (scoreBadgeEl) {
            scoreBadgeEl.textContent = `${passed}/${checklistItems.length}`;
        }
    };

    titleInput?.addEventListener('input', () => {
        if (!slugManuallyEdited && slugInput) {
            slugInput.value = sanitizeSlug(titleInput.value);
        }
        updateSeoAndSerp();
    });

    slugInput?.addEventListener('input', () => {
        slugManuallyEdited = true;
        updateSeoAndSerp();
    });

    [keywordInput, quickAnswerInput, metaTitleInput, metaDescInput, bodyInput, serviceSelect, areaSelect, coverAltInput].forEach((el) => {
        el?.addEventListener('input', updateSeoAndSerp);
        el?.addEventListener('change', updateSeoAndSerp);
    });

    if (typeof window.tinymce !== 'undefined' && bodyInput) {
        window.tinymce.init({
            selector: '#tinymce-body',
            height: 500,
            menubar: 'file edit view insert format tools table',
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'table', 'wordcount',
            ],
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | table link image | cta_wa callout_box embed_youtube | fullscreen code',
            content_style: 'body { font-family: "Hanken Grotesk", -apple-system, BlinkMacSystemFont, sans-serif; font-size: 16px; line-height: 1.75; color: #253026; background: #FFFFFF; padding: 1rem; } h2, h3 { font-family: "Archivo", sans-serif; color: #253026; } img { max-width: 100%; height: auto; border-radius: 12px; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #E3DDD0; padding: 0.5rem 0.75rem; } blockquote { border: 1px solid #E3DDD0; background: #EAE5D8; border-radius: 12px; padding: 0.9rem 1.1rem; color: #253026; }',
            automatic_uploads: true,
            images_reuse_filename: false,
            images_upload_handler: (blobInfo) => {
                return new Promise((resolve, reject) => {
                    const formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    formData.append('_token', csrfToken);

                    fetch(uploadUrl, {
                        method: 'POST',
                        body: formData,
                        headers: { Accept: 'application/json' },
                    })
                        .then((res) => {
                            if (!res.ok) {
                                return res.json().then((err) => {
                                    throw new Error(err.error || 'Upload gambar gagal');
                                });
                            }
                            return res.json();
                        })
                        .then((json) => {
                            if (json && json.location) {
                                resolve(json.location);
                            } else {
                                reject('URL gambar tidak ditemukan.');
                            }
                        })
                        .catch((err) => reject(err.message || 'Upload gambar gagal.'));
                });
            },
            setup: (editor) => {
                editor.ui.registry.addButton('cta_wa', {
                    text: 'CTA WA',
                    tooltip: 'Sisipkan kotak konsultasi WhatsApp 24/7',
                    onAction: () => editor.insertContent('<p>[cta-konsultasi]</p>'),
                });

                editor.ui.registry.addMenuButton('callout_box', {
                    text: 'Box Catatan',
                    tooltip: 'Sisipkan kotak catatan teknis',
                    fetch: (callback) => {
                        callback([
                            {
                                type: 'menuitem',
                                text: 'Info Penting',
                                onAction: () => editor.insertContent('<p>[Info Penting]Tulis catatan teknis penting di sini...[/Info Penting]</p>'),
                            },
                            {
                                type: 'menuitem',
                                text: 'Peringatan Bahaya',
                                onAction: () => editor.insertContent('<p>[Peringatan Bahaya]Tulis peringatan bahaya bahan kimia atau pipa di sini...[/Peringatan Bahaya]</p>'),
                            },
                            {
                                type: 'menuitem',
                                text: 'Tips Perawatan',
                                onAction: () => editor.insertContent('<p>[Tips Hemat]Tulis tips pencegahan saluran mampet di sini...[/Tips Hemat]</p>'),
                            },
                        ]);
                    },
                });

                editor.ui.registry.addButton('embed_youtube', {
                    text: 'YouTube',
                    tooltip: 'Sematkan video YouTube edukasi',
                    onAction: () => {
                        const url = window.prompt('Masukkan URL YouTube (https://www.youtube.com/watch?v=...):');
                        if (url && url.trim() !== '') {
                            editor.insertContent(`<p>[video: ${url.trim()}]</p>`);
                        }
                    },
                });

                editor.on('change keyup input NodeChange', () => {
                    editor.save();
                    updateSeoAndSerp();
                });
            },
        });
    }

    form.addEventListener('submit', () => {
        if (typeof window.tinymce !== 'undefined') {
            window.tinymce.triggerSave();
        }
    });

    updateSeoAndSerp();
}

function initConsentGate() {
    const checkbox = document.querySelector('[data-consent-checkbox]');
    const publishBtn = document.querySelector('[data-consent-publish-btn]');
    const statusText = document.querySelector('[data-consent-hint]');

    if (!(checkbox instanceof HTMLInputElement) || !(publishBtn instanceof HTMLButtonElement)) {
        return;
    }

    const sync = () => {
        const consented = checkbox.checked;
        publishBtn.disabled = !consented;
        if (statusText) {
            statusText.textContent = consented
                ? 'Izin pelanggan aktif: foto dapat diterbitkan ke halaman publik.'
                : 'Belum ada izin pelanggan: tombol Terbitkan ke Publik terkunci, simpan sebagai Arsip Internal terlebih dahulu.';
        }
    };

    checkbox.addEventListener('change', sync);
    sync();
}

function initQuickSearchModal() {
    const dialog = document.getElementById('quick-search-dialog');
    if (!(dialog instanceof HTMLDialogElement)) {
        return;
    }

    const input = dialog.querySelector('[data-quick-search-input]');
    const resultsEl = dialog.querySelector('[data-quick-search-results]');
    const closeBtn = dialog.querySelector('[data-quick-search-close]');
    const endpoint = dialog.getAttribute('data-areas-endpoint') || '/data/areas-index.json';
    const services = JSON.parse(dialog.getAttribute('data-services-json') || '[]');
    const waBaseUrl = dialog.getAttribute('data-wa-url') || 'https://wa.me/628137011973';

    let indexItems = null;
    let loading = false;
    let fetchError = false;

    const buildWaFallbackUrl = (query) => {
        const cleaned = query.trim();
        const text = cleaned !== ''
            ? `Halo Siger Rooter, apakah lokasi "${cleaned}" di Lampung bisa dilayani? Mohon info estimasi tiba dan survei gratis.`
            : 'Halo Siger Rooter, mohon info layanan saluran mampet di wilayah saya di Lampung.';
        const base = waBaseUrl.split('?')[0];

        return `${base}?text=${encodeURIComponent(text)}`;
    };

    const renderLoading = () => {
        if (!resultsEl) {
            return;
        }
        resultsEl.innerHTML = '';
        const status = document.createElement('p');
        status.className = 'py-4 text-center text-xs font-medium text-ink-muted';
        status.textContent = 'Memuat daftar 15 kabupaten/kota dan 229 kecamatan Lampung...';
        resultsEl.appendChild(status);
    };

    const loadIndex = async (forceReload = false) => {
        if ((indexItems !== null && !forceReload) || loading) {
            return;
        }
        loading = true;
        fetchError = false;
        renderLoading();

        const items = services.map((svc) => ({
            title: svc.name,
            meta: 'Layanan Mekanis RIDGID',
            url: svc.url,
            needle: `${svc.name} layanan`.toLowerCase(),
        }));

        try {
            const res = await fetch(endpoint, { headers: { Accept: 'application/json' } });
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }
            const cities = await res.json();
            cities.forEach((city) => {
                items.push({
                    title: city.name,
                    meta: `Zona ${city.zone} · ${city.eta}`,
                    url: city.url,
                    needle: `${city.name} ${city.short_name}`.toLowerCase(),
                });
                (city.districts || []).forEach((district) => {
                    items.push({
                        title: `Kec. ${district.name}`,
                        meta: `${city.short_name} · ${city.eta}`,
                        url: district.url,
                        needle: `${district.name} ${city.name} ${city.short_name}`.toLowerCase(),
                    });
                });
            });
        } catch {
            fetchError = true;
        }

        indexItems = items;
        loading = false;
        renderResults(input ? input.value : '');
    };

    const renderResults = (rawQuery) => {
        if (!resultsEl || indexItems === null) {
            return;
        }

        const q = rawQuery.trim().toLowerCase();
        const matches = q === ''
            ? indexItems.slice(0, 8)
            : indexItems.filter((item) => item.needle.includes(q)).slice(0, 12);

        resultsEl.innerHTML = '';

        if (fetchError) {
            const alertBox = document.createElement('div');
            alertBox.className = 'flex flex-wrap items-center justify-between gap-2 border border-status-warning-border bg-status-warning-bg px-3.5 py-2.5 text-xs text-status-warning-text rounded-[var(--radius-button)]';

            const msg = document.createElement('span');
            msg.textContent = 'Daftar kecamatan Lampung gagal dimuat. Menampilkan layanan utama saja.';

            const retryBtn = document.createElement('button');
            retryBtn.type = 'button';
            retryBtn.className = 'inline-flex min-h-[36px] items-center border border-status-warning-border bg-paper px-3 py-1 text-xs font-semibold text-ink hover:border-moss rounded-[var(--radius-tag)]';
            retryBtn.textContent = 'Coba Muat Ulang';
            retryBtn.addEventListener('click', () => loadIndex(true));

            alertBox.appendChild(msg);
            alertBox.appendChild(retryBtn);
            resultsEl.appendChild(alertBox);
        }

        if (matches.length === 0) {
            const box = document.createElement('div');
            box.className = 'border border-hairline bg-ground p-4 text-center rounded-[var(--radius-button)]';

            const empty = document.createElement('p');
            empty.className = 'text-xs leading-relaxed text-ink-muted';
            empty.textContent = 'Lokasi atau layanan belum cocok di daftar kecamatan. Jika Anda mencari nama kelurahan atau desa di Lampung, tim kami tetap melayaninya.';

            const waLink = document.createElement('a');
            waLink.href = buildWaFallbackUrl(rawQuery);
            waLink.target = '_blank';
            waLink.rel = 'noopener noreferrer';
            waLink.setAttribute('data-wa-cta', 'quick_search_fallback');
            waLink.className = 'mt-3 inline-flex min-h-[44px] items-center justify-center bg-action px-4 py-2 text-xs font-semibold text-paper transition-colors hover:bg-action-hover rounded-[var(--radius-button)]';
            waLink.textContent = 'Tanya Lokasi via WA';

            box.appendChild(empty);
            box.appendChild(waLink);
            resultsEl.appendChild(box);
            return;
        }

        matches.forEach((item) => {
            const a = document.createElement('a');
            a.href = item.url;
            a.className = 'flex min-h-[44px] items-center justify-between gap-3 border border-hairline bg-ground px-3.5 py-2.5 text-sm transition-colors hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]';

            const left = document.createElement('span');
            left.className = 'font-semibold text-ink';
            left.textContent = item.title;

            const right = document.createElement('span');
            right.className = 'text-xs text-ink-muted shrink-0';
            right.textContent = item.meta;

            a.appendChild(left);
            a.appendChild(right);
            resultsEl.appendChild(a);
        });
    };

    const openModal = () => {
        if (!dialog.open) {
            dialog.showModal();
        }
        loadIndex();
        if (input instanceof HTMLInputElement) {
            input.focus();
            input.select();
        }
    };

    document.querySelectorAll('[data-quick-search-open]').forEach((btn) => {
        btn.addEventListener('click', openModal);
    });

    closeBtn?.addEventListener('click', () => closeDialogSmooth(dialog));
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeDialogSmooth(dialog);
    });
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeDialogSmooth(dialog);
        }
    });

    input?.addEventListener('input', () => renderResults(input.value));

    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            openModal();
        }
    });
}

function initLightbox() {
    const dialog = document.getElementById('siger-lightbox');
    const triggers = Array.from(document.querySelectorAll('[data-lightbox-trigger]'));
    if (!(dialog instanceof HTMLDialogElement) || triggers.length === 0) {
        return;
    }

    const stageEl = dialog.querySelector('[data-lightbox-stage]');
    const titleEl = dialog.querySelector('[data-lightbox-heading]');
    const captionEl = dialog.querySelector('[data-lightbox-text]');
    const closeBtn = dialog.querySelector('[data-lightbox-close]');
    const prevBtn = dialog.querySelector('[data-lightbox-prev]');
    const nextBtn = dialog.querySelector('[data-lightbox-next]');
    let currentIndex = 0;

    const showIndex = (idx) => {
        currentIndex = (idx + triggers.length) % triggers.length;
        const trigger = triggers[currentIndex];
        if (!trigger) {
            return;
        }
        const src = trigger.getAttribute('data-lightbox-src') || '';
        const alt = trigger.getAttribute('data-lightbox-title') || '';
        if (stageEl && src !== '') {
            let imgEl = stageEl.querySelector('[data-lightbox-img]');
            if (!(imgEl instanceof HTMLImageElement)) {
                imgEl = document.createElement('img');
                imgEl.setAttribute('data-lightbox-img', '');
                imgEl.className = 'max-h-[70vh] w-auto object-contain rounded-[var(--radius-card)]';
                stageEl.innerHTML = '';
                stageEl.appendChild(imgEl);
            }
            imgEl.src = src;
            imgEl.alt = alt;
        }
        if (titleEl) {
            titleEl.textContent = alt;
        }
        if (captionEl) {
            captionEl.textContent = trigger.getAttribute('data-lightbox-caption') || '';
        }
    };

    dialog.addEventListener('close', () => {
        if (stageEl) {
            stageEl.innerHTML = '';
        }
    });

    triggers.forEach((trigger, idx) => {
        trigger.addEventListener('click', () => {
            showIndex(idx);
            if (!dialog.open) {
                dialog.showModal();
            }
        });
    });

    closeBtn?.addEventListener('click', () => closeDialogSmooth(dialog));
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeDialogSmooth(dialog);
    });
    prevBtn?.addEventListener('click', () => showIndex(currentIndex - 1));
    nextBtn?.addEventListener('click', () => showIndex(currentIndex + 1));

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeDialogSmooth(dialog);
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            showIndex(currentIndex - 1);
        } else if (event.key === 'ArrowRight') {
            showIndex(currentIndex + 1);
        }
    });
}

function initDiagnosticWizard() {
    const wizard = document.querySelector('[data-diagnostic-wizard]');
    if (!wizard) {
        return;
    }

    const waNumber = wizard.getAttribute('data-wa-number') || '628137011973';
    const diagnostics = JSON.parse(wizard.getAttribute('data-diagnostics') || '[]');
    const cities = JSON.parse(wizard.getAttribute('data-cities') || '[]');

    const serviceButtons = wizard.querySelectorAll('[data-diag-service]');
    const symptomsContainer = wizard.querySelector('[data-diag-symptoms]');
    const citySelect = wizard.querySelector('[data-diag-city]');
    const districtSelect = wizard.querySelector('[data-diag-district]');

    const titleEl = wizard.querySelector('[data-diag-result-title]');
    const recEl = wizard.querySelector('[data-diag-result-rec]');
    const noteEl = wizard.querySelector('[data-diag-result-note]');
    const etaEl = wizard.querySelector('[data-diag-result-eta]');
    const waBtn = wizard.querySelector('[data-diag-wa-btn]');
    const serviceLink = wizard.querySelector('[data-diag-service-link]');
    const areaLink = wizard.querySelector('[data-diag-area-link]');

    let activeDiagnostic = diagnostics[0] || null;
    let activeSymptom = activeDiagnostic?.symptoms?.[0] || '';

    const updateOutput = (animate = false) => {
        if (!activeDiagnostic) {
            return;
        }
        const city = cities.find((c) => c.slug === citySelect?.value) || cities[0];
        const districtOption = districtSelect?.options[districtSelect.selectedIndex];
        const districtName = districtOption ? districtOption.textContent : '';
        const areaText = city ? `${districtName}, ${city.short_name}` : 'Lampung';

        if (titleEl) titleEl.textContent = activeDiagnostic.title;
        if (recEl) recEl.textContent = activeDiagnostic.recommendation;
        if (noteEl) noteEl.textContent = activeDiagnostic.safety_note;
        if (etaEl && city) etaEl.textContent = `Zona ${city.zone} · ${city.eta}`;
        if (animate) {
            flashFeedback(etaEl);
            flashFeedback(titleEl);
        }
        if (serviceLink) serviceLink.setAttribute('href', `/layanan/${activeDiagnostic.slug}`);
        if (areaLink && districtOption) {
            areaLink.setAttribute('href', districtOption.getAttribute('data-url') || (city ? city.url : '/area'));
        }
        if (waBtn) {
            const msg = `Halo Siger Rooter, saya di ${areaText}. Titik masalah: ${activeDiagnostic.title}. Gejala: ${activeSymptom}. Mohon info survei gratis dan estimasi all-in.`;
            waBtn.setAttribute('href', `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`);
            waBtn.setAttribute('data-service-slug', activeDiagnostic.slug);
            waBtn.setAttribute('data-area-slug', city ? city.slug : '');
        }
    };

    const renderSymptoms = (animate = false) => {
        if (!symptomsContainer || !activeDiagnostic) {
            return;
        }
        symptomsContainer.innerHTML = '';
        activeSymptom = activeDiagnostic.symptoms[0] || '';

        activeDiagnostic.symptoms.forEach((symptom, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('aria-pressed', idx === 0 ? 'true' : 'false');
            btn.className = `flex min-h-[44px] w-full items-center border px-4 py-2.5 text-left text-sm transition-colors rounded-[var(--radius-button)] ${idx === 0 ? 'border-action bg-sand font-semibold text-ink' : 'border-hairline bg-paper text-ink-muted hover:border-moss hover:text-ink'}`;
            btn.textContent = symptom;
            btn.addEventListener('click', () => {
                activeSymptom = symptom;
                symptomsContainer.querySelectorAll('button').forEach((b) => {
                    const isSelf = b === btn;
                    b.setAttribute('aria-pressed', isSelf ? 'true' : 'false');
                    b.className = `flex min-h-[44px] w-full items-center border px-4 py-2.5 text-left text-sm transition-colors rounded-[var(--radius-button)] ${isSelf ? 'border-action bg-sand font-semibold text-ink' : 'border-hairline bg-paper text-ink-muted hover:border-moss hover:text-ink'}`;
                });
                updateOutput(true);
            });
            symptomsContainer.appendChild(btn);
        });
        updateOutput(animate);
    };

    const populateDistricts = (animate = false) => {
        const city = cities.find((c) => c.slug === citySelect?.value) || cities[0];
        if (!city || !districtSelect) {
            return;
        }
        districtSelect.innerHTML = '';
        (city.districts || []).forEach((d) => {
            const opt = document.createElement('option');
            opt.value = d.slug;
            opt.textContent = d.name;
            opt.setAttribute('data-url', d.url);
            districtSelect.appendChild(opt);
        });
        updateOutput(animate);
    };

    serviceButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const slug = btn.getAttribute('data-diag-service');
            activeDiagnostic = diagnostics.find((d) => d.slug === slug) || diagnostics[0];
            serviceButtons.forEach((b) => {
                const isSelf = b === btn;
                b.setAttribute('aria-pressed', isSelf ? 'true' : 'false');
                b.className = `flex min-h-[48px] items-center justify-between border px-4 py-2.5 text-left text-sm font-semibold transition-colors rounded-[var(--radius-button)] ${isSelf ? 'border-moss bg-moss text-ink-inverse' : 'border-hairline bg-paper text-ink hover:border-moss'}`;
            });
            renderSymptoms(true);
        });
    });

    citySelect?.addEventListener('change', () => populateDistricts(true));
    districtSelect?.addEventListener('change', () => updateOutput(true));

    populateDistricts(false);
    renderSymptoms(false);
}
