/**
 * Aqua Smart — Interactive Presentation, Live Telemetry & Admin UI Controller
 */

export function initAquaSmart() {
    initResponsiveNavbar();
    initDialogFallbacks();
    initAccessibleFormValidation();
    initPasswordToggles();
    initAdminRangeOutputs();
    initTelemetrySimulation();
    initFilterStageExplorer();
    initMobileFeaturePreview();
    initImpactCalculator();
    initSectionScrollSpy();
}

/* --------------------------------------------------------------------------
   1. Responsive Site Navigation (MWG navbar pattern)
   -------------------------------------------------------------------------- */
function initResponsiveNavbar() {
    const header = document.querySelector('.site-header');
    const inner = header?.querySelector('.header-inner');
    const menu = document.getElementById('site-menu');
    if (!header || !inner || !menu) return;

    let lastHeaderWidth = 0;

    function syncNavLayout(forceMeasure = false) {
        const currentWidth = header.getBoundingClientRect().width;
        const wasWide = header.classList.contains('is-wide');

        if (!forceMeasure && !wasWide && currentWidth <= lastHeaderWidth) {
            return;
        }
        lastHeaderWidth = currentWidth;

        const wasOpen =
            menu.hasAttribute('popover') &&
            (menu.matches(':popover-open') || menu.classList.contains(':popover-open'));

        header.classList.add('is-measuring');
        header.classList.add('is-wide');
        menu.removeAttribute('popover');

        const fitsInline = inner.scrollWidth <= inner.clientWidth + 1;

        if (!fitsInline) {
            header.classList.remove('is-wide');
            menu.setAttribute('popover', 'auto');
            if (wasOpen && typeof menu.showPopover === 'function') {
                try {
                    menu.showPopover();
                } catch {
                    // Ignore synchronous reopen refusal
                }
            }
        }

        requestAnimationFrame(() => {
            header.classList.remove('is-measuring');
        });
    }

    menu.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');
        if (link && menu.hasAttribute('popover') && typeof menu.hidePopover === 'function') {
            try {
                menu.hidePopover();
            } catch {
                // Already closed
            }
        }
    });

    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(() => syncNavLayout(false));
        ro.observe(header);
        ro.observe(menu);
    } else {
        window.addEventListener('resize', () => syncNavLayout(true));
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => syncNavLayout(true));
    }
    syncNavLayout(true);
}

/* --------------------------------------------------------------------------
   2. Native <dialog> Progressive Enhancement Fallbacks (all dialogs)
   -------------------------------------------------------------------------- */
function initDialogFallbacks() {
    const dialogs = document.querySelectorAll('dialog.aqua-dialog');
    if (!dialogs.length) return;

    if (!('commandForElement' in HTMLButtonElement.prototype)) {
        document.querySelectorAll('button[commandfor]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('commandfor');
                const dialog = targetId ? document.getElementById(targetId) : null;
                if (!dialog || dialog.tagName !== 'DIALOG') return;
                const cmd = btn.getAttribute('command');
                if (cmd === 'show-modal' && !dialog.open) {
                    dialog.showModal();
                } else if (cmd === 'close' && dialog.open) {
                    dialog.close();
                }
            });
        });
    }

    if (!('closedBy' in HTMLDialogElement.prototype)) {
        const isOutside = (e, el) => {
            const r = el.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        };

        dialogs.forEach((dialog) => {
            if (dialog.getAttribute('closedby') !== 'any') return;
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => {
                pressedOutside = isOutside(e, dialog);
            });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && isOutside(e, dialog)) {
                    dialog.close();
                }
            });
        });
    }

    dialogs.forEach((dialog) => {
        dialog.addEventListener('close', () => {
            dialog.returnValue = '';
        });
    });

    // Contact / Pilot Request Form — submits to Laravel MySQL backend via fetch with graceful fallback
    const form = document.getElementById('pilot-request-form');
    const feedback = document.getElementById('pilot-form-feedback');
    if (form && feedback) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const csrf = form.querySelector('input[name="_token"]')?.value || '';
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                    },
                    body: formData,
                });

                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const firstErr = payload?.errors
                        ? Object.values(payload.errors).flat()[0]
                        : payload?.message || "Maydonlarni tekshirib qayta yuboring.";
                    feedback.hidden = false;
                    feedback.style.borderColor = 'rgba(220, 38, 38, 0.38)';
                    feedback.style.background = 'rgba(254, 226, 226, 0.92)';
                    feedback.style.color = '#991b1b';
                    feedback.textContent = firstErr;
                } else {
                    feedback.hidden = false;
                    feedback.style.borderColor = '';
                    feedback.style.background = '';
                    feedback.style.color = '';
                    feedback.textContent =
                        payload.message || "Murojaatingiz qabul qilindi! Aqua Smart jamoasi tez orada bog'lanadi.";
                    form.reset();
                }
            } catch {
                // Offline fallback for live venue demos without server reachability
                const name = form.querySelector('#contact-name')?.value.trim() || 'Mehmon';
                feedback.hidden = false;
                feedback.style.borderColor = '';
                feedback.style.background = '';
                feedback.style.color = '';
                feedback.textContent = `Rahmat, ${name}! Murojaatingiz demo rejimida qabul qilindi.`;
                form.reset();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
}

/* --------------------------------------------------------------------------
   3. Accessible Form Validation Sync (MWG validate-input-after-interaction)
   -------------------------------------------------------------------------- */
function initAccessibleFormValidation() {
    const fields = document.querySelectorAll('form input, form select, form textarea');
    if (!fields.length) return;

    const linkError = (el, shown) => {
        const errorId = el.dataset.error;
        if (!errorId) return;
        const ids = (el.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== errorId);
        if (shown) ids.push(errorId);
        if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
        else el.removeAttribute('aria-describedby');
    };

    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('visually-hidden');
    document.body.append(announcer);

    let announceTimer;
    let announcedField;
    const flagged = new WeakSet();
    const announced = new WeakSet();

    const syncAria = (el, announce = false) => {
        if (!el?.matches?.('input, select, textarea')) return;
        const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
        const invalid = supportsUserInvalid
            ? el.matches(':user-invalid')
            : el.classList.contains('user-invalid-fallback');

        if (invalid) {
            if (announce && !announced.has(el) && el.dataset.error) {
                const errNode = document.getElementById(el.dataset.error);
                if (errNode) {
                    clearTimeout(announceTimer);
                    announcer.textContent = '';
                    announcedField = el;
                    announceTimer = setTimeout(() => {
                        announcer.textContent = errNode.textContent.trim();
                    }, 450);
                }
                announced.add(el);
            }
            el.setAttribute('aria-invalid', 'true');
            linkError(el, true);
            flagged.add(el);
        } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
            el.setAttribute('aria-invalid', 'false');
            linkError(el, false);
            flagged.delete(el);
            announced.delete(el);
            if (announcedField === el) {
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        }
    };

    fields.forEach((el) => syncAria(el));

    document.addEventListener('blur', (e) => syncAria(e.target, true), true);
    document.addEventListener('input', (e) => {
        if (e.target.hasAttribute?.('aria-invalid')) syncAria(e.target);
    });
    document.addEventListener('change', (e) => syncAria(e.target, true), true);
    document.addEventListener(
        'invalid',
        (e) => {
            announced.add(e.target);
            syncAria(e.target);
        },
        true
    );
    document.addEventListener(
        'reset',
        (e) => {
            if (e.target?.elements) {
                setTimeout(() => [...e.target.elements].forEach((el) => syncAria(el)));
            }
        },
        true
    );
}

/* --------------------------------------------------------------------------
   4. Accessible Password Visibility Toggle (Login Page)
   -------------------------------------------------------------------------- */
function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.togglePassword;
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.textContent = isHidden ? 'Yashirish' : "Ko'rish";
        });
    });
}

/* --------------------------------------------------------------------------
   5. Admin Slider Value Outputs
   -------------------------------------------------------------------------- */
function initAdminRangeOutputs() {
    document.querySelectorAll('input[type="range"][data-range-output]').forEach((range) => {
        const out = document.getElementById(range.dataset.rangeOutput);
        if (!out) return;
        const suffix = range.dataset.rangeSuffix || '';
        const update = () => {
            out.textContent = `${range.value}${suffix}`;
        };
        range.addEventListener('input', update);
        update();
    });
}

/* --------------------------------------------------------------------------
   6. Live Telemetry Dashboard & Synced Phone + Sensor Table Simulation
   -------------------------------------------------------------------------- */
function initTelemetrySimulation() {
    const panel = document.getElementById('hero-telemetry-panel');
    if (!panel) return;

    const initialLevel = Number(panel.dataset.waterLevel ?? 78);
    const initialEff = Number(panel.dataset.filterEfficiency ?? 94);
    const initialLeak = panel.dataset.pipeStatus === 'leak';

    const state = {
        waterLevel: Number.isFinite(initialLevel) ? initialLevel : 78,
        efficiency: Number.isFinite(initialEff) ? initialEff : 94,
        leakActive: initialLeak,
        chartPlaying: !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        series: [28, 31, 30, 42, 39, 52, 47, 58, 53, 64, 59, 68, initialLeak ? 84 : 63],
    };

    const elHeroLevel = document.getElementById('hero-water-level');
    const elHeroBar = document.getElementById('hero-water-bar');
    const elHeroEff = document.getElementById('hero-filter-eff');
    const elHeroEffNote = document.getElementById('hero-filter-note');
    const elPipeBar = document.getElementById('pipe-status-bar');
    const elPipeDot = document.getElementById('pipe-status-dot');
    const elPipeText = document.getElementById('pipe-status-text');
    const elFlowRate = document.getElementById('live-flow-rate');

    const elChartLine = document.getElementById('live-chart-line');
    const elChartArea = document.getElementById('live-chart-area');
    const elChartEndDot = document.getElementById('live-chart-end-dot');
    const btnToggleChart = document.getElementById('btn-toggle-chart');

    const elTableMoisture = document.getElementById('table-moisture-status');
    const elSchematicLevel = document.getElementById('schematic-level-text');
    const elSchematicRect = document.getElementById('schematic-water-rect');
    const elPhoneLevel = document.getElementById('phone-water-level');
    const elPhonePipe = document.getElementById('phone-pipe-pill');
    const elPhonePipeText = document.getElementById('phone-pipe-text');
    const elPhoneEff = document.getElementById('phone-filter-eff-text');

    const btnAddWater = document.getElementById('sim-add-water');
    const btnToggleLeak = document.getElementById('sim-toggle-leak');
    const btnResetFilter = document.getElementById('sim-refresh-filter');

    function renderChart() {
        if (!elChartLine || !elChartArea) return;
        const width = 420;
        const height = 84;
        const padX = 10;
        const padY = 10;
        const step = (width - padX * 2) / (state.series.length - 1);

        const coords = state.series.map((val, idx) => {
            const x = padX + idx * step;
            const clamped = Math.max(12, Math.min(92, val));
            const y = height - padY - ((clamped - 10) / 85) * (height - padY * 2);
            return [Number(x.toFixed(1)), Number(y.toFixed(1))];
        });

        const pointsStr = coords.map(([x, y]) => `${x},${y}`).join(' ');
        const areaStr = `${padX},${height} ${pointsStr} ${width - padX},${height}`;

        elChartLine.setAttribute('points', pointsStr);
        elChartArea.setAttribute('points', areaStr);

        if (elChartEndDot && coords.length) {
            const [lastX, lastY] = coords[coords.length - 1];
            elChartEndDot.setAttribute('cx', String(lastX));
            elChartEndDot.setAttribute('cy', String(lastY));
        }

        if (elFlowRate) {
            const litersPerMin = (state.series[state.series.length - 1] / 18).toFixed(1);
            elFlowRate.textContent = `${litersPerMin} L/daq`;
        }
    }

    function syncUI() {
        const levelStr = `${state.waterLevel}%`;
        const effStr = `${state.efficiency}%`;

        if (elHeroLevel) elHeroLevel.textContent = levelStr;
        if (elHeroBar) elHeroBar.style.inlineSize = levelStr;
        if (elHeroEff) elHeroEff.textContent = effStr;

        if (elHeroEffNote && state.efficiency >= 99) {
            elHeroEffNote.textContent = 'Filtr yangilandi · 99%';
        }

        if (elPhoneLevel) elPhoneLevel.textContent = levelStr;
        if (elPhoneEff) elPhoneEff.textContent = `Filtr samaradorligi ${effStr}`;

        if (elPipeBar && elPipeText && elPipeDot) {
            elPipeBar.dataset.state = state.leakActive ? 'leak' : 'ok';
            elPipeDot.classList.toggle('status-dot--danger', state.leakActive);
            elPipeText.textContent = state.leakActive
                ? 'DIQQAT: Quvurda suv sizishi aniqlandi!'
                : 'Quvurlar holati barqaror';
        }

        if (elTableMoisture) {
            elTableMoisture.textContent = state.leakActive ? 'Ogohlantirish!' : 'Faol';
            elTableMoisture.classList.toggle('status-tag--danger', state.leakActive);
            elTableMoisture.classList.toggle('status-tag--green', !state.leakActive);
        }

        if (elPhonePipe && elPhonePipeText) {
            elPhonePipe.dataset.alert = String(state.leakActive);
            elPhonePipeText.textContent = state.leakActive
                ? 'Favqulodda: Suv sizishi aniqlandi!'
                : 'Quvurlar holati barqaror';
        }

        if (btnToggleLeak) {
            btnToggleLeak.dataset.active = String(state.leakActive);
            btnToggleLeak.textContent = state.leakActive ? 'Sizishni tuzatish' : 'Sizishni sinash';
        }

        if (btnToggleChart) {
            btnToggleChart.textContent = state.chartPlaying ? "To'xtatish" : 'Davom ettirish';
        }

        renderChart();
    }

    window.setInterval(() => {
        if (!state.chartPlaying) return;
        const last = state.series[state.series.length - 1];
        const delta = state.leakActive
            ? Math.round(Math.random() * 12 + 2)
            : Math.round((Math.random() - 0.45) * 10);
        const next = Math.max(22, Math.min(88, last + delta));
        state.series.shift();
        state.series.push(next);
        renderChart();
    }, 2400);

    if (btnToggleChart) {
        btnToggleChart.addEventListener('click', () => {
            state.chartPlaying = !state.chartPlaying;
            syncUI();
        });
    }

    if (btnAddWater) {
        btnAddWater.addEventListener('click', () => {
            state.waterLevel = state.waterLevel >= 96 ? 62 : Math.min(98, state.waterLevel + 6);
            state.series.shift();
            state.series.push(Math.min(86, state.series[state.series.length - 1] + 9));
            syncUI();
        });
    }

    if (btnToggleLeak) {
        btnToggleLeak.addEventListener('click', () => {
            state.leakActive = !state.leakActive;
            if (state.leakActive) {
                state.series.shift();
                state.series.push(86);
            }
            syncUI();
        });
    }

    if (btnResetFilter) {
        btnResetFilter.addEventListener('click', () => {
            state.efficiency = state.efficiency === 99 ? 94 : 99;
            state.leakActive = false;
            syncUI();
        });
    }

    syncUI();
}

/* --------------------------------------------------------------------------
   7. Interactive 4-Layer Filtration Stage Explorer (Slides 3 & 4)
   -------------------------------------------------------------------------- */
function initFilterStageExplorer() {
    const stageData = {
        '1': {
            title: '1-bosqich: Katta toshlar qatlami',
            detail: 'Yirik chiqindi, barglar va mexanik qoldiqlarni dastlabki kirishda ushlab qoladi.',
            purity: '35%',
        },
        '2': {
            title: "2-bosqich: Faollashtirilgan ko'mir qatlami",
            detail: "Suvdagi yoqimsiz hid, sovun qoldiqlari va organik aralashmalarni chuqur adsorbsiya qilib zararsizlantiradi.",
            purity: '62%',
        },
        '3': {
            title: '3-bosqich: Tozalangan qum qatlami',
            detail: "Suvdagi loyqalik, sovun ko'pigi qoldiqlari va mayda cho'kindilarni samarali ajratadi.",
            purity: '85%',
        },
        '4': {
            title: '4-bosqich: Zich paxta qatlami',
            detail: "Eng mayda zarrachalarni yutib, bog' va texnik foydalanishga tayyor tiniq suv beradi.",
            purity: '94%',
        },
    };

    const buttons = document.querySelectorAll('[data-filter-stage]');
    const svgLayers = document.querySelectorAll('[data-svg-stage]');
    const readoutTitle = document.getElementById('filter-readout-title');
    const readoutDesc = document.getElementById('filter-readout-desc');
    const readoutPurity = document.getElementById('filter-readout-purity');

    if (!buttons.length) return;

    function selectStage(stageId) {
        const info = stageData[stageId];
        if (!info) return;

        buttons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(btn.dataset.filterStage === stageId));
        });

        svgLayers.forEach((layer) => {
            layer.dataset.active = String(layer.dataset.svgStage === stageId);
        });

        if (readoutTitle) readoutTitle.textContent = info.title;
        if (readoutDesc) readoutDesc.textContent = info.detail;
        if (readoutPurity) readoutPurity.textContent = info.purity;
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => selectStage(btn.dataset.filterStage));
    });

    svgLayers.forEach((layer) => {
        layer.addEventListener('click', () => selectStage(layer.dataset.svgStage));
    });

    selectStage('1');
}

/* --------------------------------------------------------------------------
   8. Smartphone Remote Control Highlight (Slide 7)
   -------------------------------------------------------------------------- */
function initMobileFeaturePreview() {
    const featureBtns = document.querySelectorAll('[data-phone-target]');
    const phoneMain = document.getElementById('phone-screen-main');
    const phonePipe = document.getElementById('phone-pipe-pill');
    const phoneFilter = document.getElementById('phone-filter-pill');

    if (!featureBtns.length) return;

    function highlightTarget(target) {
        featureBtns.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(btn.dataset.phoneTarget === target));
        });

        if (phoneMain) phoneMain.style.borderColor = target === 'level' ? '#22d3ee' : '';
        if (phonePipe) phonePipe.dataset.highlight = String(target === 'alert');
        if (phoneFilter) phoneFilter.dataset.highlight = String(target === 'filter');
    }

    featureBtns.forEach((btn) => {
        btn.addEventListener('click', () => highlightTarget(btn.dataset.phoneTarget));
    });

    highlightTarget('level');
}

/* --------------------------------------------------------------------------
   9. Interactive Water Savings Impact Calculator (Slide 8)
   -------------------------------------------------------------------------- */
function initImpactCalculator() {
    const modeBtns = document.querySelectorAll('[data-calc-mode]');
    const range = document.getElementById('calc-people-range');
    const countLabel = document.getElementById('calc-people-label');
    const countVal = document.getElementById('calc-people-val');
    const monthlyOut = document.getElementById('calc-monthly-liters');
    const yearlyOut = document.getElementById('calc-yearly-liters');
    const treesOut = document.getElementById('calc-trees-count');

    if (!modeBtns.length || !range) return;

    let mode = 'home';

    function updateCalc() {
        const people = Number(range.value);
        const litersPerPersonDay = mode === 'home' ? 28 : 9;
        const daysPerMonth = mode === 'home' ? 30 : 24;
        const reclaimedMonthly = Math.round(people * litersPerPersonDay * daysPerMonth * 0.6);
        const reclaimedYearly = reclaimedMonthly * (mode === 'home' ? 12 : 9);
        const treesSupported = Math.max(4, Math.round(reclaimedMonthly / 140));

        if (countVal) countVal.textContent = String(people);
        if (monthlyOut) monthlyOut.textContent = `${reclaimedMonthly.toLocaleString('uz-UZ')} L`;
        if (yearlyOut) yearlyOut.textContent = `${reclaimedYearly.toLocaleString('uz-UZ')} L`;
        if (treesOut) treesOut.textContent = `~${treesSupported} ta daraxt`;
    }

    modeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            mode = btn.dataset.calcMode;
            modeBtns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));

            if (mode === 'home') {
                range.min = '2';
                range.max = '12';
                range.step = '1';
                range.value = '5';
                if (countLabel) countLabel.textContent = "Oila a'zolari soni";
            } else {
                range.min = '100';
                range.max = '1500';
                range.step = '50';
                range.value = '450';
                if (countLabel) countLabel.textContent = "O'quvchilar soni";
            }
            updateCalc();
        });
    });

    range.addEventListener('input', updateCalc);
    updateCalc();
}

/* --------------------------------------------------------------------------
   10. Active Section Scroll-Spy (Header nav + Right pitch rail)
   -------------------------------------------------------------------------- */
function initSectionScrollSpy() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('#site-menu a[href^="#"], .pitch-rail a[href^="#"]');
    if (!sections.length || !navLinks.length || typeof IntersectionObserver === 'undefined') return;

    const setActive = (id) => {
        navLinks.forEach((link) => {
            const match = link.getAttribute('href') === `#${id}`;
            if (match) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    setActive(entry.target.id);
                    break;
                }
            }
        },
        { rootMargin: '-28% 0px -58% 0px', threshold: 0.01 }
    );

    sections.forEach((sec) => observer.observe(sec));
}
