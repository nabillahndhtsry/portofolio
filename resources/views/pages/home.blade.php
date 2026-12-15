@extends('layouts.app')

@section('title', $profile['name'] . ' — Data Science, Design & Photography')

@section('content')
    {{-- 1. HERO SECTION WITH UNFOLDING GREEN PAPER CONTAINER (#71CB90) --}}
    <section class="hero-section">
        <div class="hero-left">
            <h1 class="hero-headline">
                Insights &amp; frames<br>
                that speak <em>volumes</em>
            </h1>

            <p class="hero-bio">
                Portfolio of {{ $profile['name'] }} — an Information Technology undergraduate blending
                <strong>Data Science</strong>, <strong>Graphic Design</strong>, and <strong>Photography</strong>
                into structured, expressive visual work.
            </p>

            <div>
                <a href="{{ route('works') }}" class="editorial-cta">
                    @include('components.circle-icon', ['type' => 'plus'])
                    <span class="label-underline">View Selected Works</span>
                </a>
            </div>
        </div>

        <div class="hero-right">
            <div class="paper-stage">
                <div class="paper-tape-seal" aria-hidden="true"></div>

                {{-- 3D Hinged Unfolding Paper Container --}}
                <div class="paper-folio" id="heroPaperFolio" role="region" aria-label="Interactive Unfolding Paper Showcase">
                    {{-- SLIDE 01: Smooth #71CB90 Emerald-Mint Unfolding Paper Broadside --}}
                    <div class="paper-slide-grid" data-paper-slide="0">
                        <div class="paper-panel paper-flap-left">
                            <div class="paper-face-front paper-sheet paper-theme-green">
                                <span class="sheet-eyebrow">FOLIO 01 / 04</span>
                                <div>
                                    <div class="sheet-editorial-word" style="font-size:clamp(24px, 2.7vw, 38px); text-align:center; white-space:nowrap;">
                                        DATA
                                    </div>
                                    <div class="sheet-editorial-serif" style="font-size:clamp(24px, 2.7vw, 38px); margin-top:4px; text-align:center; color:#ffffff;">
                                        &amp; Code
                                    </div>
                                </div>
                                <span class="sheet-eyebrow">PYTHON · SQL · ML</span>
                            </div>
                            <div class="paper-face-back paper-face-back--green">
                                <span class="sheet-eyebrow">SEALED FOLIO</span>
                                <span style="font-family:var(--font-serif); font-style:italic; font-size:20px;">Click to unfold sheet &rarr;</span>
                                <span class="sheet-eyebrow">2026 EDITION</span>
                            </div>
                        </div>

                        <div class="paper-panel paper-center">
                            <div class="paper-sheet paper-theme-green" style="justify-content:center; gap:10px;">
                                <!-- <span class="sheet-eyebrow" style="position:absolute; top:20px; left:22px;">NABILLAH INDAH TSURAYA</span> -->
                                <div style="text-align:center;">
                                    <div class="sheet-editorial-word" style="font-size:clamp(24px, 2.7vw, 38px);">
                                        DESIGN
                                    </div>
                                    
                                </div>
                                <div style="position:absolute; bottom:20px; left:22px; right:22px; display:flex; justify-content:space-between; font-size:11px; font-weight:600; letter-spacing:0.06em; text-transform:uppercase; opacity:0.85;">
                                    <span>UNIVERSITAS DARMA PERSADA</span>
                                    <span>BEKASI · ID</span>
                                </div>
                            </div>
                            <div class="paper-crease-overlay"></div>
                        </div>

                        <div class="paper-panel paper-flap-right">
                            <div class="paper-face-front paper-sheet paper-theme-green" style="align-items:flex-end; text-align:right;">
                                <span class="sheet-eyebrow">OPEN SPREAD</span>
                                <div>
                                    <div class="sheet-editorial-word" style="font-size:clamp(24px, 2.7vw, 38px); text-align:center; white-space:nowrap;">
                                        Photography
                                    </div>
                                    
                                </div>
                                <a href="{{ route('works') }}" style="font-family:var(--font-serif); font-style:italic; text-decoration:underline; font-size:15px;">Explore Index &rarr;</a>
                            </div>
                            <div class="paper-face-back paper-face-back--green">
                                <span class="sheet-eyebrow">INDEX</span>
                                <span style="font-size:13px; line-height:1.45;">Data Science · Photography · Graphic Design</span>
                                <span class="sheet-eyebrow">@nabillahtsry</span>
                            </div>
                        </div>
                    </div>

                    {{-- SLIDE 02: Data Science Unfolded Broadside (E-Commerce & MindBalance) --}}
                    <div class="paper-slide-grid" data-paper-slide="1" hidden>
                        <div class="paper-panel paper-flap-left">
                            <div class="paper-face-front paper-sheet paper-theme-ivory">
                                <span class="sheet-eyebrow">DATA SCIENCE · 01</span>
                                <div>
                                    <div class="sheet-metric-num">1.26M</div>
                                    <p style="margin:6px 0 0; font-size:12.5px; color:#595959;">Top Revenue Category (health_beauty) &amp; RFM Peak 13,440</p>
                                </div>
                                <a href="{{ route('works.show', 'ecommerce-performance-dashboard') }}" style="font-size:12px; font-weight:600; text-decoration:underline;">E-Commerce App &rarr;</a>
                            </div>
                            <div class="paper-face-back">
                                <span class="sheet-eyebrow">DATA FOLIO</span>
                                <span style="font-family:var(--font-serif); font-style:italic; font-size:18px;">Unfolding Analytics</span>
                            </div>
                        </div>

                        <div class="paper-panel paper-center">
                            <div class="paper-sheet paper-theme-ivory" style="padding:18px;">
                                <div style="display:flex; justify-content:space-between; font-size:11px; font-weight:600; color:#595959;">
                                    <span>STREAMLIT · TENSORFLOW</span>
                                    <span>2026</span>
                                </div>
                                <div style="flex:1; display:flex; align-items:center; margin:10px 0; overflow:hidden; border:1px solid #d7d2c6; background:#121417;">
                                    <img src="{{ asset('images/projects/ecommerce-revenue-hd.svg') }}" alt="Top Product Categories by Revenue" class="sheet-thumb" style="object-fit:contain;">
                                </div>
                                <div style="display:flex; justify-content:space-between; align-items:baseline;">
                                    <strong style="font-size:14px; letter-spacing:-0.02em;">E-Commerce &amp; MindBalance</strong>
                                    <span style="font-family:var(--font-serif); font-style:italic; font-size:14px;">Selected Dashboards</span>
                                </div>
                            </div>
                            <div class="paper-crease-overlay"></div>
                        </div>

                        <div class="paper-panel paper-flap-right">
                            <div class="paper-face-front paper-sheet paper-theme-ivory">
                                <span class="sheet-eyebrow">CAPSTONE · 02</span>
                                <div>
                                    <div class="sheet-metric-num">75.7%</div>
                                    <p style="margin:6px 0 0; font-size:12.5px; color:#595959;">MindBalance Test Accuracy · 11,000 Survey Rows · 21 Features</p>
                                </div>
                                <a href="{{ route('works.show', 'mindbalance') }}" style="font-size:12px; font-weight:600; text-decoration:underline;">MindBalance Case &rarr;</a>
                            </div>
                            <div class="paper-face-back">
                                <span class="sheet-eyebrow">CC26-PRU471</span>
                                <span style="font-size:12px;">TensorFlow + Streamlit</span>
                            </div>
                        </div>
                    </div>

                    {{-- SLIDE 03: Photography Contact Sheet Spread --}}
                    <div class="paper-slide-grid" data-paper-slide="2" hidden>
                        <div class="paper-panel paper-flap-left">
                            <div class="paper-face-front paper-sheet paper-theme-photo" style="padding:14px;">
                                <span class="sheet-eyebrow">FRAME 01 · STREET</span>
                                <div style="flex:1; margin:8px 0; overflow:hidden;">
                                    <img src="{{ asset('images/photography/street-escalator.jpg') }}" alt="Station escalator architectural perspective" class="sheet-thumb">
                                </div>
                                <span style="font-size:11px; color:#a1a1aa;">Station Escalator Geometry</span>
                            </div>
                            <div class="paper-face-back">
                                <span class="sheet-eyebrow">CONTACT SHEET</span>
                                <span style="font-family:var(--font-serif); font-style:italic; font-size:18px;">Urban Frames</span>
                            </div>
                        </div>

                        <div class="paper-panel paper-center">
                            <div class="paper-sheet paper-theme-photo" style="padding:14px;">
                                <div style="display:flex; justify-content:space-between; font-size:11px; letter-spacing:0.06em; color:#a1a1aa;">
                                    <span>CANVA PORTFOLIO · 2024–2026</span>
                                    <span>@nabillahtsry</span>
                                </div>
                                <div style="flex:1; margin:8px 0; overflow:hidden;">
                                    <img src="{{ asset('images/photography/street-night.jpg') }}" alt="Commuter platform twilight photography" class="sheet-thumb">
                                </div>
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <strong style="font-size:13px;">Street · Documentary · Graduation · Wedding</strong>
                                    <a href="{{ route('works.show', 'street-urban-transit') }}" style="font-size:12px; text-decoration:underline;">Open &rarr;</a>
                                </div>
                            </div>
                            <div class="paper-crease-overlay"></div>
                        </div>

                        <div class="paper-panel paper-flap-right">
                            <div class="paper-face-front paper-sheet paper-theme-photo" style="padding:14px;">
                                <span class="sheet-eyebrow">FRAME 02 · STILL LIFE</span>
                                <div style="flex:1; margin:8px 0; overflow:hidden;">
                                    <img src="{{ asset('images/photography/street-clocks.jpg') }}" alt="Vintage analog clocks still life" class="sheet-thumb">
                                </div>
                                <span style="font-size:11px; color:#a1a1aa;">Vintage Analog Timepieces</span>
                            </div>
                            <div class="paper-face-back">
                                <span class="sheet-eyebrow">UPC · PR LEAD</span>
                                <span style="font-size:12px;">Lightroom &amp; Photoshop</span>
                            </div>
                        </div>
                    </div>

                    {{-- SLIDE 04: Graphic Design Reserved Blueprint Sheet --}}
                    <div class="paper-slide-grid" data-paper-slide="3" hidden>
                        <div class="paper-panel paper-flap-left">
                            <div class="paper-face-front paper-sheet paper-theme-blueprint">
                                <span class="sheet-eyebrow">DISCIPLINE 03</span>
                                <p style="font-family:var(--font-serif); font-style:italic; font-size:20px; line-height:1.25; margin:0;">
                                    Poster, Layout &amp; Brand Systems
                                </p>
                                <span class="sheet-eyebrow">KOMINFO · HIMIFDA</span>
                            </div>
                            <div class="paper-face-back">
                                <span class="sheet-eyebrow">BLUEPRINT</span>
                                <span style="font-size:12px;">Grid Specimen</span>
                            </div>
                        </div>

                        <div class="paper-panel paper-center">
                            <div class="paper-sheet paper-theme-blueprint" style="justify-content:center; align-items:center; text-align:center; gap:12px;">
                                <span style="border:1px solid #000; padding:4px 10px; font-size:11px; font-weight:600; letter-spacing:0.08em;">SLOT 05 · COMING SOON</span>
                                <h2 class="sheet-big-title">Graphic Design<br><em style="font-family:var(--font-serif); font-weight:400;">Forthcoming</em></h2>
                                <p style="margin:0; font-size:13px; color:#595959; max-width:240px;">
                                    This editorial archive space is reserved for forthcoming graphic design and visual identity works.
                                </p>
                            </div>
                            <div class="paper-crease-overlay"></div>
                        </div>

                        <div class="paper-panel paper-flap-right">
                            <div class="paper-face-front paper-sheet paper-theme-blueprint" style="align-items:flex-end; text-align:right;">
                                <span class="sheet-eyebrow">TOOLS</span>
                                <div style="font-size:14px; font-weight:600; line-height:1.5;">
                                    Illustrator<br>Photoshop<br>Canva
                                </div>
                                <a href="{{ route('works.show', 'graphic-design-archive') }}" style="font-size:12px; text-decoration:underline;">View Slot &rarr;</a>
                            </div>
                            <div class="paper-face-back">
                                <span class="sheet-eyebrow">DRAFT SHEET</span>
                                <span style="font-size:12px;">Ready for assets</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="paper-floor-shadow" aria-hidden="true"></div>
            </div>

            <div class="hero-paper-controls">
                <button type="button" class="paper-toggle-pill" id="paperFoldToggle">
                    <span id="paperFoldLabel">Fold Sheet</span>
                </button>

                <div class="paper-slide-nav">
                    <span class="paper-slide-counter" id="paperSlideCounter">01 / 04</span>
                    <button type="button" class="circle-icon-btn" id="paperPrevBtn" aria-label="Previous Paper Sheet">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <line x1="9.5" y1="6" x2="2.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
                            <polyline points="5.5,3 2.5,6 5.5,9" stroke="currentColor" stroke-width="1.2" fill="none"/>
                        </svg>
                    </button>
                    <button type="button" class="circle-icon-btn" id="paperNextBtn" aria-label="Next Paper Sheet">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <line x1="2.5" y1="6" x2="9.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
                            <polyline points="6.5,3 9.5,6 6.5,9" stroke="currentColor" stroke-width="1.2" fill="none"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CAPABILITIES SECTION (Staggered Asymmetric 4-Col Editorial Scatter) --}}
    <section class="editorial-section">
        <div class="section-header-split">
            <h2 class="section-heading-md">Capabilities</h2>
            <p class="section-intro-copy">
                Three complementary disciplines connecting quantitative data analysis, editorial graphic design systems, and documentary photography.
            </p>
        </div>

        <div class="capabilities-scatter">
            @foreach ($capabilities as $cap)
                <a href="{{ $cap['url'] }}" class="cap-card {{ $cap['offset'] }}">
                    <div class="cap-thumb">
                        <img src="{{ asset($cap['image']) }}" alt="{{ $cap['alt'] }}">
                    </div>
                    <h3 class="cap-title">{{ $cap['title'] }}</h3>
                    <p class="cap-sub">{{ $cap['subtitle'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. THE APPROACH + HORIZONTAL OVERFLOW CONTACT-SHEET STRIP --}}
    <section class="editorial-section" style="padding-top: 24px;">
        <div class="section-header-split" style="margin-bottom: 36px;">
            <h2 class="section-heading-md">The Approach</h2>
            <p class="section-intro-copy">
                Combining CRISP-DM analytical rigor with visual composition so complex findings and fleeting moments read effortlessly.
            </p>
        </div>

        <p class="approach-statement">
            Data is an act of translation. Turning raw metrics, predictive signals, and street frames into clear visual narratives. Structured logic, human lens.
        </p>

        <div>
            <a href="{{ route('profile') }}" class="editorial-cta">
                @include('components.circle-icon', ['type' => 'plus'])
                <span class="label-underline">The Profile</span>
            </a>
        </div>

        <div class="approach-strip-wrap" aria-label="Selected Visual Contact Sheet">
            <div class="approach-strip">
                @foreach ($approachStrip as $item)
                    <a href="{{ $item['url'] }}" class="strip-frame {{ $item['width_class'] }}">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}">
                        <span class="strip-caption-pill">{{ $item['caption'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
