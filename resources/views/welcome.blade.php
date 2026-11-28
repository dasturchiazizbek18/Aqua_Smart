<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#a4e1f2">
    <meta name="description" content="Aqua Smart — Maishiy kir suvlarni tabiiy qatlamlar orqali qayta tozalovchi hamda suv sarfini masofadan nazorat qiluvchi aqlli tizim.">
    <title>Aqua Smart — Tiniq suv, aqlli nazorat</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpath fill='%230b84c4' d='M32 6C21 21 12 31 12 42a20 20 0 0 0 40 0c0-11-9-21-20-36z'/%3E%3Cpath fill='none' stroke='%23ffffff' stroke-width='4' stroke-linecap='round' d='M23 30c-3 5-4 10-2 15'/%3E%3C/svg%3E">

    <!-- Fonts (gracefully falls back to system UI when offline) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="aqua-body">
    <a class="skip-link" href="#main-content">Asosiy kontentga o'tish</a>

    @php
        $waterLevel = $device->water_level ?? 78;
        $filterEff = $device->filter_efficiency ?? 94;
        $pipeStatus = $device->pipe_status ?? 'stable';
        $ultrasonicStatus = $device->ultrasonic_status ?? 'sinovda';
        $moistureStatus = $device->moisture_status ?? 'faol';
        $filterModStatus = $device->filter_module_status ?? 'tayyor';
        $wifiStatus = $device->wifi_status ?? 'ulangan';
    @endphp

    <!-- ==================== FLOATING PILL NAVBAR ==================== -->
    <header class="site-header">
        <div class="header-inner">
            <a class="site-logo" href="#asosiy" aria-label="Aqua Smart bosh sahifa">
                <svg width="24" height="24" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <path d="M18 3C11.5 12 6.5 17.8 6.5 23.6C6.5 29.9 11.65 34.5 18 34.5C24.35 34.5 29.5 29.9 29.5 23.6C29.5 17.8 24.5 12 18 3Z" fill="#0B84C4"/>
                    <path d="M13.6 16.2C11.9 19.3 11.4 22.3 12.4 25.4" stroke="#E0F7FF" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
                <span>Aqua Smart</span>
            </a>

            <nav class="site-nav" aria-label="Asosiy navigatsiya">
                <button
                    class="menu-button"
                    type="button"
                    popovertarget="site-menu"
                    popovertargetaction="toggle"
                    aria-controls="site-menu"
                    aria-label="Menyu"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <span>Menyu</span>
                </button>

                <ul id="site-menu" class="site-menu" popover="auto">
                    <li><a href="#muammo">Muammo</a></li>
                    <li><a href="#yechim">Yechim</a></li>
                    <li><a href="#ilova">Ilova</a></li>
                    <li><a href="#kim-uchun">Kim uchun</a></li>
                    <li><a href="#reja">Reja</a></li>
                    <li><a href="#savollar">FAQ</a></li>
                    <li class="menu-mobile-only">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" style="color:var(--aqua-blue-deep);font-weight:700;">
                            {{ auth()->check() ? 'Admin boshqaruv paneli →' : 'Admin panelga kirish →' }}
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="header-actions">
                <a
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                    class="btn-nav-ghost header-desktop-secondary"
                >
                    {{ auth()->check() ? 'Admin' : 'Kirish' }}
                </a>
                <button
                    type="button"
                    class="btn-nav-dark"
                    command="show-modal"
                    commandfor="contact-dialog"
                >
                    Bog'lanish
                </button>
            </div>
        </div>
    </header>

    <main id="main-content">
        <!-- ==================== SLIDE 1 — HERO SECTION ==================== -->
        <section id="asosiy" class="hero-section">
            <div class="aqua-container">
                <div
                    id="hero-telemetry-panel"
                    class="hero-grid"
                    data-water-level="{{ $waterLevel }}"
                    data-filter-efficiency="{{ $filterEff }}"
                    data-pipe-status="{{ $pipeStatus }}"
                >
                    <!-- 1. Left Top: Badge, Headline & Description -->
                    <div class="hero-intro">
                        <div class="hero-badge">EKOLOGIK STARTAP LOYIHASI</div>

                        <h1 class="hero-title">
                            Tiniq suv, <span class="hero-title-accent">aqlli</span><br>
                            nazorat
                        </h1>

                        <p class="hero-desc">
                            Maishiy kir suvlarni tabiiy qatlamlar orqali qayta tozalovchi hamda suv sarfini masofadan nazorat qiluvchi aqlli tizim.
                        </p>
                    </div>

                    <!-- 2. Top-Right (Mobile) / Center-Right (Desktop): Glossy Blue Water Drop -->
                    <div class="hero-drop-visual">
                        <svg class="hero-drop-svg" viewBox="0 0 220 260" fill="none" role="img" aria-label="Aqua Smart tiniq suv tomchisi">
                            <defs>
                                <linearGradient id="aquaDropGrad" x1="35" y1="20" x2="185" y2="245" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#199DE0"/>
                                    <stop offset="55%" stop-color="#0B84C4"/>
                                    <stop offset="100%" stop-color="#066FA8"/>
                                </linearGradient>
                            </defs>
                            <path d="M110 12C69 70 30 118 30 164C30 209.5 65.8 246 110 246C154.2 246 190 209.5 190 164C190 118 151 70 110 12Z" fill="url(#aquaDropGrad)"/>
                            <path d="M84 96C67 124 61 153 69 182" stroke="#E9F9FF" stroke-width="11" stroke-linecap="round" opacity="0.92"/>
                        </svg>
                    </div>

                    <!-- 3. CTA Buttons + 4 Highlights -->
                    <div class="hero-actions-wrap">
                        <div class="hero-cta-row">
                            <a href="#yechim" class="btn-primary">Tizim bilan tanishish</a>
                            <a href="#kim-uchun" class="btn-secondary">Kim uchun?</a>
                        </div>

                        <div class="hero-highlights" aria-label="Asosiy ko'rsatkichlar">
                            <span class="hero-highlight-chip">✓ 4 bosqichli tabiiy filtr</span>
                            <span class="hero-highlight-chip">✓ 24/7 IoT sizish nazorati</span>
                            <span class="hero-highlight-chip">✓ 10 daqiqada texnik xizmat</span>
                            <span class="hero-highlight-chip">✓ Kimyoviy moddalarsiz</span>
                        </div>
                    </div>

                    <!-- 4. Telemetry Pair (Floats around Drop on Desktop, Clean 2-Col Cards on Mobile) -->
                    <div class="hero-metrics-pair">
                        <div class="floating-reservoir-card" aria-label="Rezervuar suv zaxirasi">
                            <div class="floating-reservoir-tag">REZERVUAR</div>
                            <div id="hero-water-level" class="floating-reservoir-val">{{ $waterLevel }}%</div>
                            <div class="floating-reservoir-sub">Toza suv zaxirasi</div>
                            <div class="floating-bar-track" aria-hidden="true">
                                <div id="hero-water-bar" class="floating-bar-fill" style="inline-size: {{ $waterLevel }}%;"></div>
                            </div>
                        </div>

                        <div class="floating-eff-pill">
                            <span class="status-dot status-dot--pulse" aria-hidden="true"></span>
                            <span>Filtr samaradorligi <strong id="hero-filter-eff">{{ $filterEff }}%</strong></span>
                        </div>
                    </div>

                    <!-- 5. Live Status + Interactive Event Simulator -->
                    <div class="hero-live-bar">
                        <div id="pipe-status-bar" class="pipe-status-bar" data-state="{{ $pipeStatus === 'leak' ? 'leak' : 'ok' }}" role="status" aria-live="polite">
                            <span class="pipe-status-left">
                                <span id="pipe-status-dot" class="status-dot {{ $pipeStatus === 'leak' ? 'status-dot--danger' : '' }}" aria-hidden="true"></span>
                                <span id="pipe-status-text">Quvurlar holati barqaror</span>
                            </span>
                            <span id="hero-filter-note" style="font-size:0.74rem;opacity:0.85;">
                                {{ $device ? $device->code : 'AQ-001' }} · {{ $wifiStatus === 'ulangan' ? 'onlayn' : 'oflayn' }}
                            </span>
                        </div>

                        <div class="telemetry-sim-bar">
                            <span class="telemetry-sim-label">Jonli demo:</span>
                            <div class="telemetry-sim-actions">
                                <button type="button" id="sim-add-water" class="btn-micro">+ Suv qo'shish</button>
                                <button type="button" id="sim-toggle-leak" class="btn-micro btn-micro--danger" data-active="{{ $pipeStatus === 'leak' ? 'true' : 'false' }}">Sizishni sinash</button>
                                <button type="button" id="sim-refresh-filter" class="btn-micro">Filtrni yangilash</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 2 — 01 MUAMMO TAHLILI (EXPANDED, NO EXCLUDED IMAGE) ==================== -->
        <section id="muammo" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">01 · Muammo tahlili</div>
                <h2 class="section-title">Nima uchun suv nazorati zarur?</h2>
                <p class="section-lead">
                    Markaziy Osiyo va O'zbekistonda toza ichimlik suvi zaxiralari yildan-yilga kamayib bormoqda. Shunga qaramay, xonadonlar va ta'lim muassasalarida qayta foydalanish mumkin bo'lgan katta hajmdagi suv har kuni nazoratsiz isrof qilinmoqda.
                </p>

                <div class="problem-cards-3" style="margin-block-start:1.35rem;">
                    <article class="aqua-card problem-stat-card">
                        <div class="stat-big stat-big--cyan">45%</div>
                        <h3 class="problem-stat-title">Nazoratsiz suv sarfi</h3>
                        <p class="problem-stat-text">
                            Hovli, gulzor va maktab maydonlarini sug'orishda toza ichimlik suvi hisobsiz ishlatiladi. Aniq o'lchov va qayta foydalanish tizimi yo'qligi sababli kunlik zaxiraning deyarli yarmi samarasiz ketadi.
                        </p>
                        <div class="stat-footnote">Aqlli nazorat bilan suv sarfini 45% gacha tejash mumkin</div>
                    </article>

                    <article class="aqua-card problem-stat-card">
                        <div class="stat-big stat-big--green">24/7</div>
                        <h3 class="problem-stat-title">Yashirin suv isrofi</h3>
                        <p class="problem-stat-text">
                            Quvur sizishini vaqtida sezish qiyin. Rakovina ostidagi yoki quvur bo'g'inlaridagi mayda tomchilash haftalab davom etib, ham kommunal to'lovni oshiradi, ham ta'mirga zarar yetkazadi.
                        </p>
                        <div class="stat-footnote">1 tomchi/soniya sizish = yiliga 10 000+ L yo'qotish</div>
                    </article>

                    <article class="aqua-card problem-stat-card">
                        <div class="stat-big stat-big--amber">3×</div>
                        <h3 class="problem-stat-title">Qimmat sanoat filtrlari</h3>
                        <p class="problem-stat-text">
                            Mavjud uskunalar oila byudjetiga og'irlik qiladi. Xorijiy sanoat filtrlarining qimmat kartrijlari, kimyoviy reagentlari va mutaxassis chaqirish xarajatlari ularni ommaviy qo'llashga to'sqinlik qiladi.
                        </p>
                        <div class="stat-footnote">Texnik xizmat va ehtiyot qismlar 3 barobar qimmat</div>
                    </article>
                </div>

                <!-- Extra Problem Impact Summary Bar -->
                <div class="aqua-card impact-strip">
                    <div class="impact-strip-item">
                        <span class="pillar-check" aria-hidden="true">!</span>
                        <div>
                            <strong>Ichimlik suvi bilan sug'orish muammosi</strong>
                            Ko'plab hovli va maktablarda daraxt hamda gullar qimmat toza ichimlik suvi bilan sug'oriladi.
                        </div>
                    </div>
                    <div class="impact-strip-item">
                        <span class="pillar-check" aria-hidden="true">!</span>
                        <div>
                            <strong>Nazoratning yo'qligi</strong>
                            Foydalanuvchi kunlik suv sarfi, rezervuar to'lishi yoki sizish holatini masofadan ko'ra olmaydi.
                        </div>
                    </div>
                    <div class="impact-strip-item">
                        <span class="pillar-check" aria-hidden="true">!</span>
                        <div>
                            <strong>Mahalliy va arzon yechim zarurati</strong>
                            O'zbekiston sharoitida oddiy materiallar va arzon IoT sensorlar bilan yig'iladigan tizim kerak.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 3 — 02 INNOVATSION YECHIM (EXPANDED) ==================== -->
        <section id="yechim" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">02 · Innovatsion yechim</div>
                <h2 class="section-title">Tabiiy filtr va aqlli nazorat uyg'unligi</h2>
                <p class="section-lead">
                    Aqua Smart kir suvni kimyoviy moddalarsiz tozalaydi va har bir litr sarfini raqamli nazorat ostiga oladi. Tizim ikki kuchli yo'nalishni — tabiatning o'z tozalash mexanizmini hamda zamonaviy IoT sensorlarini bitta ixcham qurilmada birlashtiradi.
                </p>

                <div class="aqua-card filter-detail-strip" style="margin-block-start:1.4rem;">
                    <!-- Interactive 4-Layer Filter Column Diagram (Slide 3) -->
                    <div>
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-block-end:0.6rem;">
                            <span style="font-size:0.76rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;">Tabiiy filtr qatlamlari (bosib tekshiring)</span>
                            <span style="font-family:var(--font-mono);font-size:0.8rem;font-weight:700;color:var(--aqua-green);">Tiniqlik: <strong id="filter-readout-purity">35%</strong></span>
                        </div>

                        <svg viewBox="0 0 340 270" width="100%" role="img" aria-label="To'rt qatlamli tabiiy filtr ustuni">
                            <path d="M122 10 V36" stroke="#8a6c4e" stroke-width="8" stroke-linecap="round"/>
                            <text x="190" y="26" fill="#526e84" font-size="11" font-weight="600">← Kir suv oqimi</text>

                            <path d="M76 38 H168 V176 L138 206 V220 H106 V206 L76 176 Z" fill="#f2fbfe" stroke="#8fb8cc" stroke-width="2"/>

                            <g class="filter-layer-svg" data-svg-stage="1" data-active="true">
                                <rect class="layer-outline" x="80" y="42" width="84" height="32" rx="4" fill="#d8cfc8" stroke="#8a796d"/>
                                <ellipse cx="97" cy="58" rx="10" ry="6" fill="#8a796d"/>
                                <ellipse cx="122" cy="56" rx="12" ry="7" fill="#736358"/>
                                <ellipse cx="146" cy="59" rx="10" ry="6" fill="#8a796d"/>
                                <text x="190" y="62" fill="#0b2033" font-size="11.5" font-weight="700">← Yirik va mayda tosh</text>
                            </g>

                            <g class="filter-layer-svg" data-svg-stage="2" data-active="false">
                                <rect class="layer-outline" x="80" y="78" width="84" height="30" rx="4" fill="#1e293b" stroke="#0f172a"/>
                                <circle cx="94" cy="91" r="4" fill="#475569"/>
                                <circle cx="110" cy="96" r="4.2" fill="#0f172a"/>
                                <circle cx="126" cy="89" r="4" fill="#334155"/>
                                <circle cx="142" cy="96" r="4.2" fill="#0f172a"/>
                                <circle cx="154" cy="90" r="3.5" fill="#475569"/>
                                <text x="190" y="97" fill="#0b2033" font-size="11.5" font-weight="700">← Faollashtirilgan ko'mir</text>
                            </g>

                            <g class="filter-layer-svg" data-svg-stage="3" data-active="false">
                                <rect class="layer-outline" x="80" y="112" width="84" height="30" rx="4" fill="#fef0b5" stroke="#d9a617"/>
                                <line x1="88" y1="124" x2="156" y2="124" stroke="#ca8a04" stroke-width="1.5" stroke-dasharray="2 5"/>
                                <line x1="92" y1="133" x2="152" y2="133" stroke="#ca8a04" stroke-width="1.5" stroke-dasharray="2 4"/>
                                <text x="190" y="131" fill="#92400e" font-size="11.5" font-weight="700">← Tozalangan qum</text>
                            </g>

                            <g class="filter-layer-svg" data-svg-stage="4" data-active="false">
                                <path class="layer-outline" d="M80 146 H164 V172 L138 198 H106 L80 172 Z" fill="#ffffff" stroke="#0b84c4"/>
                                <circle cx="105" cy="168" r="11" fill="#e0f4fc"/>
                                <circle cx="122" cy="171" r="13" fill="#e0f4fc"/>
                                <circle cx="139" cy="168" r="11" fill="#e0f4fc"/>
                                <text x="190" y="173" fill="#076fa8" font-size="11.5" font-weight="700">← Paxta va tiniq suv</text>
                            </g>

                            <circle cx="122" cy="229" r="3" fill="#0b84c4"/>
                            <rect x="88" y="236" width="68" height="30" rx="7" fill="#e0f5fc" stroke="#0b84c4" stroke-width="1.6"/>
                            <rect x="92" y="246" width="60" height="16" rx="4" fill="#0b84c4" opacity="0.55"/>
                            <text x="190" y="255" fill="#0b8464" font-size="11.5" font-weight="700">← Tiniq toza suv</text>
                        </svg>
                    </div>

                    <!-- 3 Core Solution Pillars from Slide 3 (Expanded) -->
                    <div>
                        <div style="padding:0.95rem 1.1rem;border-radius:var(--radius-md);background:rgba(255,255,255,0.88);border:1px solid var(--border-blue);margin-block-end:1rem;">
                            <div id="filter-readout-title" style="font-weight:800;font-size:0.98rem;color:var(--aqua-navy);margin-block-end:0.2rem;">
                                1-bosqich: Katta toshlar qatlami
                            </div>
                            <p id="filter-readout-desc" style="margin:0;font-size:0.86rem;color:var(--text-secondary);">
                                Yirik chiqindi va barglarni dastlabki bosqichda ushlab qoladi.
                            </p>
                        </div>

                        <div class="filter-pillars">
                            <div class="pillar-row">
                                <span class="pillar-check" aria-hidden="true">✓</span>
                                <div>
                                    <strong style="color:var(--aqua-navy);">Ekologik tozalash:</strong>
                                    Tabiiy qatlamlar (tosh, faollashtirilgan ko'mir, qum va zich paxta) suvni kimyoviy moddalarsiz zararsiz tiniqlashtiradi, natijada o'simliklar uchun xavfsiz suv olinadi.
                                </div>
                            </div>
                            <div class="pillar-row">
                                <span class="pillar-check" aria-hidden="true">✓</span>
                                <div>
                                    <strong style="color:var(--aqua-navy);">Avtomatik o'lchov:</strong>
                                    Ultrasonik va namlik sensorlari suv sathi, rezervuardagi zaxira foizi hamda quvurdagi har qanday sizishni tinimsiz kuzatib turadi.
                                </div>
                            </div>
                            <div class="pillar-row">
                                <span class="pillar-check" aria-hidden="true">✓</span>
                                <div>
                                    <strong style="color:var(--aqua-navy);">Hamyonbop narx:</strong>
                                    Oddiy va mahalliy topiladigan detallar hisobiga tizimni yig'ish ham, filtr qatlamlarini yangilab turish ham juda arzon.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- End-to-End Water Reuse Cycle Strip -->
                <div class="aqua-card cycle-strip" aria-label="Suvni qayta ishlash sikli">
                    <div class="cycle-node">
                        <div class="cycle-step-num">QADAM 01 · YIG'ISH</div>
                        <strong style="color:var(--aqua-navy);font-size:0.92rem;">Qo'l yuvish suvi oqimi</strong>
                        <p style="margin:0.25rem 0 0;font-size:0.82rem;color:var(--text-secondary);">Rakovina chiqishidan kelgan kulrang suv maxsus filtr ustuniga yo'naltiriladi.</p>
                    </div>
                    <div class="cycle-node">
                        <div class="cycle-step-num">QADAM 02 · FILTRLASH</div>
                        <strong style="color:var(--aqua-navy);font-size:0.92rem;">4 qatlamli tabiiy tozalash</strong>
                        <p style="margin:0.25rem 0 0;font-size:0.82rem;color:var(--text-secondary);">Gravitatsiya kuchi bilan elektr energiyasiz 94% gacha tiniqlashtiriladi.</p>
                    </div>
                    <div class="cycle-node">
                        <div class="cycle-step-num">QADAM 03 · NAZORAT</div>
                        <strong style="color:var(--aqua-navy);font-size:0.92rem;">Sensor va Wi-Fi tahlil</strong>
                        <p style="margin:0.25rem 0 0;font-size:0.82rem;color:var(--text-secondary);">Toza suv sathi o'lchanadi, quvurlar sizishga tekshiriladi va telefonga uzatiladi.</p>
                    </div>
                    <div class="cycle-node">
                        <div class="cycle-step-num">QADAM 04 · FOYDALANISH</div>
                        <strong style="color:var(--aqua-navy);font-size:0.92rem;">Bog' va hovlini sug'orish</strong>
                        <p style="margin:0.25rem 0 0;font-size:0.82rem;color:var(--text-secondary);">Yig'ilgan tiniq suv gul, daraxt va maktab yashil hududini sug'orishga beriladi.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 4 — 03 TEXNIK JARAYON (EXPANDED 3+1 BENTO) ==================== -->
        <section id="jarayon" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">03 · Texnik jarayon</div>
                <h2 class="section-title">To'rt bosqichli tabiiy filtrlash tizimi</h2>
                <p class="section-lead">
                    Har bir qatlam aniq zarracha o'lchamiga moslab ketma-ket joylashtirilgan. Shu tufayli filtr tez tiqilib qolmaydi va uzoq muddat yuqori samaradorlikni saqlaydi.
                </p>

                <div class="bento-stages-grid">
                    <button type="button" class="stage-card" data-filter-stage="1" aria-pressed="true">
                        <div class="stage-card-head">
                            <span class="stage-num-badge stage-num-badge--1">1</span>
                            <span class="stage-purity">35% tiniqlik</span>
                        </div>
                        <h3 class="stage-title">1. Katta toshlar qatlami</h3>
                        <p class="stage-desc">
                            Yirik chiqindi va barglarni dastlabki bosqichda ushlab qoladi. Kirayotgan suv oqimini bir tekis taqsimlab, pastdagi nozik qatlamlarni yuvilib ketishdan himoya qiladi.
                        </p>
                        <div class="stage-meta">Qalinlik: ~8 sm · Yuvib qayta ishlatiladi</div>
                    </button>

                    <button type="button" class="stage-card" data-filter-stage="2" aria-pressed="false">
                        <div class="stage-card-head">
                            <span class="stage-num-badge stage-num-badge--2">2</span>
                            <span class="stage-purity">62% tiniqlik</span>
                        </div>
                        <h3 class="stage-title">2. Faollashtirilgan ko'mir qatlami</h3>
                        <p class="stage-desc">
                            Suvdagi yoqimsiz hid, sovun qoldiqlari, organik aralashmalar va zararli moddalarni yutib (adsorbsiya qilib), suvni chuqur zararsizlantiradi.
                        </p>
                        <div class="stage-meta">Qalinlik: ~7 sm · Maxsus filtr ko'miri</div>
                    </button>

                    <button type="button" class="stage-card" data-filter-stage="3" aria-pressed="false">
                        <div class="stage-card-head">
                            <span class="stage-num-badge stage-num-badge--3">3</span>
                            <span class="stage-purity">85% tiniqlik</span>
                        </div>
                        <h3 class="stage-title">3. Tozalangan qum qatlami</h3>
                        <p class="stage-desc">
                            Suvdagi loyqalik va mayda cho'kindilarni samarali ajratadi. Maxsus yuvilgan mayda qum sovun qoldiqlari va mikroskopik loy zarrachalarini tutib qoladi.
                        </p>
                        <div class="stage-meta">Qalinlik: ~10 sm · Yangilash: 3–4 haftada</div>
                    </button>

                    <button type="button" class="stage-card bento-stage-full" data-filter-stage="4" aria-pressed="false">
                        <div class="stage-card-head">
                            <span class="stage-num-badge stage-num-badge--4">4</span>
                            <span class="stage-purity">94% tiniqlik</span>
                        </div>
                        <h3 class="stage-title">4. Zich paxta qatlami</h3>
                        <p class="stage-desc">
                            Eng mayda kirni yutib foydalanishga tayyor tiniq suv beradi. Yakuniy to'siq sifatida qum zarrachalari rezervuar ichiga o'tib ketishining oldini oladi va sug'orish tizimi (tomchilatib sug'orish shlanglari) tiqilib qolmasligini kafolatlaydi.
                        </p>
                        <div class="stage-meta">Almashtirish vaqti: 10 daqiqa · 100% mahalliy tabiiy paxta · Kimyoviy moddalarsiz</div>
                    </button>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDES 5 & 7 — QURILMA ARXITEKTURASI + RAQAMLI BOSHQARUV (EXPANDED, NO EXCLUDED TANK IMAGE) ==================== -->
        <section id="ilova" class="aqua-section">
            <div class="aqua-container">
                <div class="split-feature-grid">
                    <!-- Left: Slide 7 — 06 Raqamli boshqaruv (Deep Navy Contrast Card) -->
                    <div class="aqua-card--navy navy-control-card">
                        <div>
                            <div style="display:inline-block;padding:0.26rem 0.72rem;border-radius:9999px;background:rgba(56,189,248,0.14);color:#7dd3fc;font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-block-end:0.85rem;">
                                06 · Raqamli boshqaruv
                            </div>
                            <h2 class="navy-control-title">Smartfon orqali to'liq nazorat</h2>
                            <p class="navy-control-lead">
                                Foydalanuvchi uyda yoki maktabda bo'lmasa ham suv tizimi holatini telefoni hamda veb-admin paneli orqali real vaqtda kuzatib turadi.
                            </p>

                            <div class="navy-feature-list">
                                <button type="button" class="navy-feature-btn" data-phone-target="level" aria-pressed="true">
                                    <span style="color:#38bdf8;font-weight:800;">●</span>
                                    <span>
                                        <strong>Jonli ko'rsatkich:</strong> Tozalangan suv idishi necha foiz to'lganini va kunlik qayta ishlangan suv hajmini aniq ko'rish.
                                    </span>
                                </button>

                                <button type="button" class="navy-feature-btn" data-phone-target="alert" aria-pressed="false">
                                    <span style="color:#34d399;font-weight:800;">●</span>
                                    <span>
                                        <strong>Favqulodda signal:</strong> Quvurda suv sizishi aniqlansa 1 soniya ichida darhol ogohlantirish olish va avariyaning oldini olish.
                                    </span>
                                </button>

                                <button type="button" class="navy-feature-btn" data-phone-target="filter" aria-pressed="false">
                                    <span style="color:#fbbf24;font-weight:800;">●</span>
                                    <span>
                                        <strong>Filtr eslatmasi:</strong> Paxta va qumni almashtirish vaqti kelganida avtomatik bildirishnoma olib turish.
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Live Synced App Readout Inside Dark Card -->
                        <div class="navy-live-strip" id="phone-screen-main">
                            <div class="navy-mini-metric">
                                <div style="font-size:0.72rem;color:var(--text-on-navy-muted);text-transform:uppercase;letter-spacing:0.06em;">Asosiy rezervuar</div>
                                <div id="phone-water-level" style="font-size:1.85rem;font-weight:800;color:#38bdf8;line-height:1.15;">{{ $waterLevel }}%</div>
                                <div id="phone-filter-eff-text" style="font-size:0.76rem;color:var(--text-on-navy-muted);margin-block-start:0.15rem;">
                                    Filtr samaradorligi {{ $filterEff }}%
                                </div>
                            </div>

                            <div id="phone-pipe-pill" class="navy-mini-metric" data-highlight="false" data-alert="{{ $pipeStatus === 'leak' ? 'true' : 'false' }}">
                                <div style="font-size:0.72rem;color:var(--text-on-navy-muted);text-transform:uppercase;letter-spacing:0.06em;">Quvurlar monitoringi</div>
                                <div id="phone-pipe-text" style="font-size:0.9rem;font-weight:700;color:#ffffff;margin-block-start:0.3rem;">
                                    {{ $pipeStatus === 'leak' ? 'Favqulodda: Suv sizishi aniqlandi!' : 'Quvurlar holati barqaror' }}
                                </div>
                                <div id="phone-filter-pill" style="font-size:0.75rem;color:#34d399;margin-block-start:0.25rem;" data-highlight="false">
                                    Wi-Fi aloqasi: {{ $wifiStatus }} · 24/7 faol
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Slide 5 — 04 Qurilma arxitekturasi (Expanded Table + Technical Specs) -->
                    <div class="aqua-card prototype-card">
                        <div>
                            <div class="section-tag" style="margin-block-end:0.65rem;">04 · Qurilma arxitekturasi</div>
                            <h2 id="prototype-table-caption" class="section-title" style="font-size:1.55rem;margin-block-end:0.45rem;">
                                Prototipning asosiy tarkibiy qismlari
                            </h2>
                            <p style="margin:0 0 1rem;font-size:0.88rem;color:var(--text-secondary);">
                                Barcha elektron va mexanik modullar oson almashtiriladigan hamda past kuchlanishda xavfsiz ishlaydigan qilib loyihalangan.
                            </p>

                            <div tabindex="0" role="region" aria-labelledby="prototype-table-caption" class="table-wrapper">
                                <table class="aqua-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Komponent</th>
                                            <th scope="col">Asosiy vazifasi</th>
                                            <th scope="col">Holati</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">Ultrasonik datchik</th>
                                            <td>Suv balandligini ±3 mm aniqlikda kontaktsiz o'lchaydi</td>
                                            <td><span class="status-tag status-tag--amber">{{ ucfirst($ultrasonicStatus) }}</span></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Namlik sensori</th>
                                            <td>Quvurdan suv sizishini 1 soniya ichida darhol sezadi</td>
                                            <td><span id="table-moisture-status" class="status-tag {{ $moistureStatus === 'ogohlantirish' ? 'status-tag--danger' : 'status-tag--green' }}">{{ ucfirst($moistureStatus) }}</span></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Tabiiy filtr moduli</th>
                                            <td>Tosh, faollashtirilgan ko'mir, qum va zich paxta orqali tozalaydi</td>
                                            <td><span class="status-tag status-tag--cyan">{{ ucfirst(str_replace('_', ' ', $filterModStatus)) }}</span></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">LCD va Wi-Fi</th>
                                            <td>Ko'rsatkichlarni ekranda ko'rsatadi va telefonga uzatadi</td>
                                            <td><span class="status-tag status-tag--cyan">{{ ucfirst($wifiStatus) }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Live Water Flow Sparkline + Hardware Specs -->
                        <div>
                            <div class="mini-chart-box">
                                <div class="telemetry-chart-top">
                                    <span style="font-size:0.78rem;font-weight:700;color:var(--aqua-navy);">Suv sarfi (jonli)</span>
                                    <div class="telemetry-chart-meta">
                                        <span id="live-flow-rate" class="telemetry-rate">3.5 L/daq</span>
                                        <button type="button" id="btn-toggle-chart" class="btn-micro">To'xtatish</button>
                                    </div>
                                </div>

                                <svg class="telemetry-chart-svg" viewBox="0 0 420 84" preserveAspectRatio="none" role="img" aria-label="Jonli suv sarfi grafigi">
                                    <defs>
                                        <linearGradient id="aquaLightChartFill" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#0b84c4" stop-opacity="0.28"/>
                                            <stop offset="100%" stop-color="#0b84c4" stop-opacity="0.02"/>
                                        </linearGradient>
                                    </defs>
                                    <polygon id="live-chart-area" fill="url(#aquaLightChartFill)" points="10,84 10,60 410,25 410,84"/>
                                    <polyline
                                        id="live-chart-line"
                                        fill="none"
                                        stroke="#0b84c4"
                                        stroke-width="2.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        points="10,60 43,56 76,58 110,45 143,48 176,34 210,39 243,28 276,33 310,22 343,27 376,18 410,23"
                                    />
                                    <circle id="live-chart-end-dot" cx="410" cy="23" r="4.2" fill="#0b84c4"/>
                                </svg>
                            </div>

                            <div class="specs-mini-grid" aria-label="Texnik xususiyatlar">
                                <div class="spec-chip">
                                    <span>Quvvat sarfi</span>
                                    <strong>5V · 1.5W USB</strong>
                                </div>
                                <div class="spec-chip">
                                    <span>Aloqa moduli</span>
                                    <strong>Wi-Fi 2.4 GHz</strong>
                                </div>
                                <div class="spec-chip">
                                    <span>O'lchash aniqligi</span>
                                    <strong>±3 mm</strong>
                                </div>
                                <div class="spec-chip">
                                    <span>Reaksiya tezligi</span>
                                    <strong>&lt; 1 soniya</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 6 — 05 RAQOBAT USTUNLIGI + TAQQOSLASH JADVALI ==================== -->
        <section id="ustunlik" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">05 · Raqobat ustunligi</div>
                <h2 class="section-title">Aqua Smart nimasi bilan ajralib turadi?</h2>
                <p class="section-lead">
                    Oddiy filtrlardan farqli ravishda, Aqua Smart nafaqat suvni arzon va tabiiy tozalaydi, balki aqlli xavfsizlik va masofaviy nazoratni ham birlashtiradi.
                </p>

                <div class="advantages-grid">
                    <article class="aqua-card advantage-card">
                        <div class="advantage-metric stat-big--cyan">10 daq</div>
                        <h3 class="advantage-title">Oson texnik xizmat</h3>
                        <p class="advantage-desc">
                            Filtr qatlamlarini mutaxassis chaqirmasdan 10 daqiqada yangilash mumkin. Maxsus kalit yoki qimmat zavod kartrijlari talab qilinmaydi.
                        </p>
                    </article>

                    <article class="aqua-card advantage-card">
                        <div class="advantage-metric stat-big--green">1.5 Vt</div>
                        <h3 class="advantage-title">Kam energiya sarfi</h3>
                        <p class="advantage-desc">
                            Datchiklar juda kichik quvvatda ishlaydi va elektr tarmog'ini zo'riqtirmaydi. Hatto oddiy telefon adapteri yoki powerbank orqali ham ishlaydi.
                        </p>
                    </article>

                    <article class="aqua-card advantage-card">
                        <div class="advantage-metric stat-big--amber">2-in-1</div>
                        <h3 class="advantage-title">Ikki tomonlama foyda</h3>
                        <p class="advantage-desc">
                            Ham suvni qayta tozalaydi, ham quvur sizishi kabi avariya holatlaridan zudlik bilan ogohlantirib mulkni himoya qiladi.
                        </p>
                    </article>

                    <article class="aqua-card advantage-card">
                        <div class="advantage-metric stat-big--cyan">3–5 oy</div>
                        <h3 class="advantage-title">Tez o'zini oqlash</h3>
                        <p class="advantage-desc">
                            Kommunal suv xarajatlarini kamaytirish va yashirin sizishlarni to'xtatish hisobiga qisqa muddatda to'liq foyda beradi.
                        </p>
                    </article>
                </div>

                <!-- Judge-Ready Comparison Table -->
                <div class="table-card" style="margin-block-start:1.35rem;">
                    <div tabindex="0" role="region" aria-labelledby="compare-table-caption" class="table-wrapper">
                        <table class="aqua-table aqua-table--compare">
                            <caption id="compare-table-caption" class="sr-only-caption">Aqua Smart va an'anaviy sanoat filtrlari taqqoslanishi</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Mezon</th>
                                    <th scope="col">Aqua Smart</th>
                                    <th scope="col">An'anaviy sanoat filtrlari</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">O'rnatish va tannarx</th>
                                    <td><strong style="color:var(--aqua-green);">3 barobar arzon</strong> (mahalliy detallar)</td>
                                    <td>Qimmat import uskunalar</td>
                                </tr>
                                <tr>
                                    <th scope="row">Filtrni almashtirish</th>
                                    <td><strong style="color:var(--aqua-blue-deep);">10 daqiqa</strong>, ustasiz (qum va paxta)</td>
                                    <td>Qimmat kartrij va servis ustasi kerak</td>
                                </tr>
                                <tr>
                                    <th scope="row">Tozalash usuli</th>
                                    <td>100% tabiiy qatlamlar, kimyosiz</td>
                                    <td>Kimyoviy reagentlar va membranalar</td>
                                </tr>
                                <tr>
                                    <th scope="row">IoT va sizish nazorati</th>
                                    <td><strong style="color:var(--aqua-green);">Mavjud (24/7 telefon + admin panel)</strong></td>
                                    <td>Ko'pchiligida mavjud emas</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 8 — 07 MAQSADLI BOZOR (EXPANDED, NO EXCLUDED IMAGE) ==================== -->
        <section id="kim-uchun" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">07 · Maqsadli bozor</div>
                <h2 class="section-title">Loyiha kimlar uchun mo'ljallangan?</h2>
                <p class="section-lead">
                    Xonadon va maktablarda qayta foydalanish uchun qulay, hamyonbop va tez joriy etiladigan ekologik yechim.
                </p>

                <div class="market-grid">
                    <article class="aqua-card market-card">
                        <div class="market-head">
                            <span class="market-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 style="margin:0;font-size:1.2rem;font-weight:800;color:var(--aqua-navy);">Xususiy xonadonlar</h3>
                                <span style="font-size:0.78rem;font-weight:700;color:var(--aqua-green);">Hovli uylar va bog'li oilalar</span>
                            </div>
                        </div>

                        <ul class="market-points">
                            <li><strong>Bog' va tomorqa:</strong> Tozalangan suvni gul, sabzavot va mevali daraxtlarni sug'orishga yo'naltirish.</li>
                            <li><strong>Kommunal tejamkorlik:</strong> Oylik ichimlik suvi sarfini 30–40% gacha sezilarli kamaytirish.</li>
                            <li><strong>Uy xavfsizligi:</strong> Kechasi yoki safarda bo'lganda quvur sizishi haqida telefonga darhol xabar olish.</li>
                        </ul>
                    </article>

                    <article class="aqua-card market-card">
                        <div class="market-head">
                            <span class="market-icon market-icon--cyan" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L2 8l10 5 10-5-10-5zM6 10.5v5.5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5"/>
                                </svg>
                            </span>
                            <div>
                                <h3 style="margin:0;font-size:1.2rem;font-weight:800;color:var(--aqua-navy);">Maktab va o'quv markazlari</h3>
                                <span style="font-size:0.78rem;font-weight:700;color:var(--aqua-blue-deep);">Ta'lim muassasalari va STEM sinflar</span>
                            </div>
                        </div>

                        <ul class="market-points">
                            <li><strong>Yashil hudud:</strong> Yuzlab o'quvchilarning qo'l yuvish suvlarini qayta ishlab maktab hovlisini sug'orish.</li>
                            <li><strong>Amaliy laboratoriya:</strong> O'quvchilarga ekologiya, fizika va IoT injeneriyani jonli tajribada ko'rsatish.</li>
                            <li><strong>Ekologik tarbiya:</strong> Yosh avlodda suvni tejash va tabiatni asrash madaniyatini shakllantirish.</li>
                        </ul>
                    </article>
                </div>

                <!-- Interactive Water Savings Calculator (Expanded with Trees Metric) -->
                <div class="aqua-card calc-card">
                    <div class="calc-grid">
                        <div>
                            <div class="section-tag" style="margin-block-end:0.55rem;">Interaktiv tejamkorlik hisoblagichi</div>
                            <h3 style="margin:0 0 0.85rem;font-size:1.2rem;font-weight:800;color:var(--aqua-navy);">
                                Qancha suvni qayta ishlash mumkin?
                            </h3>

                            <div class="calc-mode-group" role="group" aria-label="Obyekt turini tanlang">
                                <button type="button" class="calc-mode-btn" data-calc-mode="home" aria-pressed="true">Xonadon</button>
                                <button type="button" class="calc-mode-btn" data-calc-mode="school" aria-pressed="false">Maktab</button>
                            </div>

                            <div style="display:flex;justify-content:space-between;align-items:center;margin-block-end:0.35rem;font-size:0.9rem;">
                                <label id="calc-people-label" for="calc-people-range" style="font-weight:600;color:var(--text-secondary);">Oila a'zolari soni</label>
                                <span id="calc-people-val" style="font-family:var(--font-mono);font-weight:800;color:var(--aqua-blue-deep);">5</span>
                            </div>
                            <input id="calc-people-range" class="aqua-range" type="range" min="2" max="12" step="1" value="5">
                        </div>

                        <div class="calc-results" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
                            <div class="calc-result-box">
                                <div class="telemetry-label">Oylik qayta ishlangan</div>
                                <div id="calc-monthly-liters" style="font-size:1.35rem;font-weight:800;color:var(--aqua-blue-deep);margin-block-start:0.2rem;">2 520 L</div>
                            </div>
                            <div class="calc-result-box">
                                <div class="telemetry-label">Yillik suv zaxirasi</div>
                                <div id="calc-yearly-liters" style="font-size:1.35rem;font-weight:800;color:var(--aqua-green);margin-block-start:0.2rem;">30 240 L</div>
                            </div>
                            <div class="calc-result-box">
                                <div class="telemetry-label">Sug'orish quvvati</div>
                                <div id="calc-trees-count" style="font-size:1.25rem;font-weight:800;color:var(--aqua-navy);margin-block-start:0.2rem;">~18 ta daraxt</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 9 — 08 HARAKATLAR REJASI (EXPANDED, NO EXCLUDED IMAGE) ==================== -->
        <section id="reja" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">08 · Harakatlar rejasi</div>
                <h2 class="section-title">Startapni amalga oshirish bosqichlari</h2>
                <p class="section-lead">
                    Sinovdan keng joriy etishgacha bo'lgan aniq va bosqichma-bosqich amalga oshirish strategiyasi.
                </p>

                <div class="roadmap-grid">
                    <article class="aqua-card roadmap-step">
                        <div class="roadmap-code roadmap-code--cyan">01 · BOSQICH · 1–2 OY</div>
                        <h3 class="roadmap-title">Maktabda sinov</h3>
                        <p class="roadmap-desc">
                            Birinchi namunani maktab binosida o'rnatib natijalarni tahlil qilish.
                        </p>
                        <ul class="roadmap-list">
                            <li><span>•</span> <span>Qo'l yuvish xonasiga dastlabki prototipni ulash</span></li>
                            <li><span>•</span> <span>Filtr tiniqligi va datchik aniqligini 30 kun kuzatish</span></li>
                            <li><span>•</span> <span>O'qituvchi va o'quvchilar fikr-mulohazalarini yig'ish</span></li>
                        </ul>
                        <div class="roadmap-kpi">Maqsad: 94%+ tozalash barqarorligini isbotlash</div>
                    </article>

                    <article class="aqua-card roadmap-step">
                        <div class="roadmap-code roadmap-code--green">02 · BOSQICH · 3–4 OY</div>
                        <h3 class="roadmap-title">Dizayn va korpus</h3>
                        <p class="roadmap-desc">
                            Qurilmani mustahkam va suv o'tkazmaydigan qutiga joylash.
                        </p>
                        <ul class="roadmap-list">
                            <li><span>•</span> <span>Elektronika uchun germetik (IP65) himoya korpusi</span></li>
                            <li><span>•</span> <span>Tez ochiladigan modulli filtr kartrij konstruksiyasi</span></li>
                            <li><span>•</span> <span>Mobil ilova va veb-panelda push-bildirishnomalar</span></li>
                        </ul>
                        <div class="roadmap-kpi">Maqsad: 10 daqiqada xizmat ko'rsatiladigan tayyor model</div>
                    </article>

                    <article class="aqua-card roadmap-step">
                        <div class="roadmap-code roadmap-code--amber">03 · BOSQICH · 5–12 OY</div>
                        <h3 class="roadmap-title">Bozorga chiqish</h3>
                        <p class="roadmap-desc">
                            Mahalliy xonadonlar va maktablarga ilk tizimlarni yetkazish.
                        </p>
                        <ul class="roadmap-list">
                            <li><span>•</span> <span>Ilk 10 ta maktab va 30 ta xonadonga o'rnatish</span></li>
                            <li><span>•</span> <span>Mahalliy ekologiya loyihalari va grantlar bilan hamkorlik</span></li>
                            <li><span>•</span> <span>Kafolatli servis va arzon almashtirish to'plamlari</span></li>
                        </ul>
                        <div class="roadmap-kpi">Maqsad: Yiliga 500 000+ litr suvni tejash</div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ==================== BONUS — KO'P BERILADIGAN SAVOLLAR (FAQ FOR JUDGES) ==================== -->
        <section id="savollar" class="aqua-section">
            <div class="aqua-container">
                <div class="section-tag">Ko'p beriladigan savollar</div>
                <h2 class="section-title">Loyiha haqida muhim savollar va javoblar</h2>

                <div class="faq-list">
                    <details class="faq-item" open>
                        <summary>Tozalangan suvni ichish mumkinmi yoki u nima uchun ishlatiladi?</summary>
                        <div class="faq-answer">
                            Aqua Smart orqali tozalangan suv <strong>texnik toza suv</strong> hisoblanadi — u ichish uchun emas, balki bog', tomorqa, gulzorlar va maktab hovlisidagi daraxtlarni sug'orish uchun mo'ljallangan. Shu orqali qimmatli ichimlik suvi sug'orishga isrof qilinmaydi.
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary>Filtr qatlamlarini qancha vaqtda yangilash kerak va qanchaga tushadi?</summary>
                        <div class="faq-answer">
                            Eng yuqoridagi katta tosh yuvib qayta ishlatiladi. Zich paxta qatlamini har 1–2 haftada, faollashtirilgan ko'mir va tozalangan qumni esa har 3–4 haftada almashtirish tavsiya etiladi. Jarayon atigi <strong>10 daqiqa</strong> vaqt oladi va barcha materiallar mahalliy bozorda juda arzon topiladi.
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary>Elektr toki yoki Wi-Fi uzilib qolsa tizim to'xtab qoladimi?</summary>
                        <div class="faq-answer">
                            Yo'q. Tabiiy filtrlash jarayoni tabiiy bosim (gravitatsiya) hisobiga elektr energiyasisiz ham to'liq ishlayveradi. Elektron datchiklar esa atigi 5V kuchlanishda ishlagani sababli kichik powerbank yordamida ham bir necha kun davomida uzluksiz nazorat qilib turadi.
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary>Suv sizishi aniqlanganda tizim qanday reaksiya beradi?</summary>
                        <div class="faq-answer">
                            Quvur ulanishi ostiga o'rnatilgan namlik sensori 1 soniya ichida namlikni sezadi, LCD ekranda hamda telefon/admin panelida darhol favqulodda ogohlantirish signalini yoqadi. Keyingi bosqichda avtomatik klapan yordamida suvni o'zi yopish funksiyasi ham qo'shilishi rejalashtirilgan.
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <!-- ==================== SLIDE 10 — CLOSING MISSION BANNER ==================== -->
        <section class="aqua-section" aria-label="Loyiha maqsadi">
            <div class="aqua-container">
                <div class="closing-banner">
                    <div class="closing-logo-wrap" aria-hidden="true">
                        <svg width="38" height="38" viewBox="0 0 36 36" fill="none">
                            <path d="M18 3C11.5 12 6.5 17.8 6.5 23.6C6.5 29.9 11.65 34.5 18 34.5C24.35 34.5 29.5 29.9 29.5 23.6C29.5 17.8 24.5 12 18 3Z" fill="#22D3EE"/>
                            <path d="M13.6 16.2C11.9 19.3 11.4 22.3 12.4 25.4" stroke="#E0F9FF" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 style="margin:0 0 0.6rem;font-size:clamp(1.7rem,3vw,2.3rem);font-weight:800;color:#ffffff;">Aqua Smart</h2>
                    <p style="margin:0 auto 1.6rem;max-inline-size:38rem;color:var(--text-on-navy-muted);font-size:1.02rem;">
                        Bizning maqsadimiz — har bir tomchi suvni asrash va undan oqilona foydalanish!
                    </p>
                    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:0.8rem;">
                        <button type="button" class="btn-secondary" command="show-modal" commandfor="contact-dialog">
                            Hamkorlik va sinov uchun bog'lanish
                        </button>
                        <a href="#asosiy" class="btn-nav-ghost" style="background:rgba(255,255,255,0.12);color:#ffffff;border-color:rgba(255,255,255,0.25);">
                            Yuqoriga qaytish
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="site-footer">
        <div class="aqua-container footer-inner">
            <span>Har bir tomchi suvni asrang</span>
            <span>Aqua Smart © 2026</span>
        </div>
    </footer>

    <!-- ==================== CONTACT / PILOT MODAL ==================== -->
    <dialog id="contact-dialog" class="aqua-dialog" closedby="any" aria-labelledby="contact-dialog-title">
        <div class="dialog-header">
            <h1 id="contact-dialog-title" class="dialog-title">Aqua Smart bilan bog'lanish</h1>
            <button type="button" class="dialog-close" command="close" commandfor="contact-dialog" aria-label="Oynani yopish">
                ✕
            </button>
        </div>

        <div class="dialog-body">
            <p style="margin:0 0 1.15rem;font-size:0.9rem;color:var(--text-secondary);">
                Maktab yoki xonadonda sinov o'rnatish, investitsiya yoki loyiha taqdimoti bo'yicha murojaat qoldiring.
            </p>

            <form id="pilot-request-form" method="POST" action="{{ route('pilot-requests.store') }}" aria-labelledby="contact-dialog-title">
                @csrf
                <div class="form-field">
                    <label class="form-label" for="contact-name">Ismingiz <span aria-hidden="true">*</span></label>
                    <input id="contact-name" name="name" type="text" class="form-input" placeholder="Masalan: Azizbek" autocomplete="name" required autofocus data-error="contact-name-error">
                    <div id="contact-name-error" class="field-error">Iltimos, ismingizni kiriting.</div>
                </div>

                <div class="form-field">
                    <label class="form-label" for="contact-phone">Telefon yoki Telegram <span aria-hidden="true">*</span></label>
                    <input id="contact-phone" name="phone" type="text" class="form-input" placeholder="+998 90 123 45 67 yoki @username" autocomplete="tel" autocorrect="off" autocapitalize="none" spellcheck="false" required data-error="contact-phone-error">
                    <div id="contact-phone-error" class="field-error">Bog'lanish uchun telefon raqami yoki Telegram kiriting.</div>
                </div>

                <div class="form-field">
                    <label class="form-label" for="contact-org">Yo'nalish</label>
                    <select id="contact-org" name="org" class="form-input">
                        <option value="school">Maktab / O'quv markazi uchun sinov</option>
                        <option value="home">Xususiy xonadon uchun tizim</option>
                        <option value="investor">Investor / Hamkorlik taklifi</option>
                    </select>
                </div>

                <div class="form-field">
                    <label class="form-label" for="contact-note">Qisqa izoh (ixtiyoriy)</label>
                    <textarea id="contact-note" name="note" rows="2" class="form-input" placeholder="Obyekt manzili yoki savolingiz..."></textarea>
                </div>

                <div id="pilot-form-feedback" class="form-feedback" @if (!session('pilot_status')) hidden @endif role="status" aria-live="polite" style="margin-block-end:1rem;">{{ session('pilot_status') }}</div>

                <div style="display:flex;justify-content:flex-end;gap:0.65rem;">
                    <button type="button" class="btn-secondary" command="close" commandfor="contact-dialog">Bekor qilish</button>
                    <button type="submit" class="btn-primary">Yuborish</button>
                </div>
            </form>
        </div>
    </dialog>
</body>
</html>
