@extends('layouts.app')

@section('title', 'Profile — ' . $profile['name'])

@section('content')
    {{-- 1. BIO & GREEN-TAPED ARCHIVAL PORTRAIT --}}
    <section class="editorial-section" style="padding-top: clamp(32px, 4vw, 56px);">
        <div class="section-header-split" style="margin-bottom: 36px;">
            <h1 class="section-heading-md">{{ $profile['name'] }}</h1>
            <p class="section-intro-copy">
                {{ $profile['role'] }} · {{ $profile['location'] }}.
            </p>
        </div>

        <div class="profile-bio-grid">
            <p class="profile-big-statement">
                {{ $profile['long_bio'] }}
            </p>

            <div class="taped-frame-wrap">
                <div class="masking-tape-top" aria-hidden="true"></div>
                <div class="taped-card">
                    @if (file_exists(public_path('images/profile.jpg')))
                        <img src="{{ asset('images/profile.jpg') }}" alt="Portrait of {{ $profile['name'] }}">
                    @else
                        <div style="padding:26px; display:flex; flex-direction:column; justify-content:space-between; height:100%; background:linear-gradient(155deg, #f8f7f2 0%, #ebe8dd 100%);">
                            <div style="display:flex; justify-content:space-between; font-size:11px; font-weight:600; letter-spacing:0.08em; color:#595959;">
                                <span>PROFILE PLATE</span>
                                <span>2023 – 2026</span>
                            </div>
                            <div>
                                <div style="font-size:clamp(44px, 4.8vw, 66px); letter-spacing:-0.05em; line-height:0.95; font-weight:600;">
                                    N.I.<br><em style="font-family:var(--font-serif); font-weight:400;">Tsuraya</em>
                                </div>
                                <p style="margin:14px 0 0; font-size:13px; color:#595959; line-height:1.45;">
                                    S1 Teknologi Informasi<br>Universitas Darma Persada<br>Data · Design · Lens
                                </p>
                            </div>
                            <div style="border-top:1px solid #d4d0c5; padding-top:10px; font-size:11.5px; color:#757575; display:flex; justify-content:space-between;">
                                <span>Bekasi, ID</span>
                                <span>{{ $profile['instagram_handle'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 2. 3-COLUMN CV GRID (Education, Experience, Recognition) --}}
    <section class="editorial-section" style="padding-top: 20px;">
        <div class="cv-columns">
            <div>
                <h2 class="cv-col-title">Education</h2>
                <ul class="cv-list">
                    @foreach ($profile['education'] as $item)
                        <li>
                            <span class="cv-item-title">{{ $item['title'] }}</span>
                            <span class="cv-item-detail">{{ $item['detail'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="cv-col-title">Experience</h2>
                <ul class="cv-list">
                    @foreach ($profile['experience'] as $item)
                        <li>
                            <span class="cv-item-title">{{ $item['title'] }}</span>
                            <span class="cv-item-detail">{{ $item['detail'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="cv-col-title">Recognition &amp; Stack</h2>
                <ul class="cv-list">
                    @foreach ($profile['recognition'] as $item)
                        <li>
                            <span class="cv-item-title">{{ $item['title'] }}</span>
                            <span class="cv-item-detail">{{ $item['detail'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="cert-grid" aria-label="Verified Dicoding Certifications">
            @foreach ($profile['certificates'] as $cert)
                <a href="{{ $cert['url'] }}" target="_blank" rel="noopener" class="cert-link">
                    <span>{{ $cert['title'] }}</span>
                    <span class="cert-code">{{ $cert['code'] }} &nearr;</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. PROJECT INQUIRY SECTION (Bottom-Border Form + Taped Print) --}}
    <section class="editorial-section" id="inquiry">
        <div class="inquiry-grid">
            <div>
                <h2 class="section-heading-md">Project Inquiry</h2>
                <p class="section-intro-copy" style="margin-top: 10px; color: var(--muted-dark);">
                    Open for collaborations in data analytics, interactive dashboards, graphic design, and photography assignments.
                </p>

                @if (session('inquiry_success'))
                    @php $feedback = session('inquiry_success'); @endphp
                    <div class="inquiry-banner" role="status">
                        <strong>Thank you, {{ $feedback['sender'] }}.</strong> Your inquiry summary is ready.
                        <a href="{{ $feedback['mailto_url'] }}" style="text-decoration:underline; font-weight:600; margin-left:6px;">
                            Send directly via email app &rarr;
                        </a>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="inquiry-banner" style="border-color:#b91c1c; background:#fef2f2; color:#991b1b;">
                        Please complete all required fields marked with (*) using a valid email address.
                    </div>
                @endif

                <form action="{{ route('profile.inquiry') }}" method="POST" class="inquiry-form">
                    @csrf
                    <div class="inquiry-row-2">
                        <div class="editorial-field">
                            <label for="first_name">First name *</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                        </div>

                        <div class="editorial-field">
                            <label for="last_name">Last name *</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                        </div>
                    </div>

                    <div class="inquiry-row-2">
                        <div class="editorial-field">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="editorial-field">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+62 ...">
                        </div>
                    </div>

                    <div class="editorial-field">
                        <label for="project_type">Project Type (Data Science / Photography / Graphic Design) *</label>
                        <textarea id="project_type" name="project_type" rows="3" required>{{ old('project_type') }}</textarea>
                    </div>

                    <button type="submit" class="send-request-btn">Send Request</button>
                </form>
            </div>

            <div class="taped-frame-wrap">
                <div class="masking-tape-top" aria-hidden="true"></div>
                <div class="taped-card">
                    <img src="{{ asset('images/photography/street-clocks.jpg') }}" alt="Street photography work by Nabillah Indah Tsuraya">
                </div>
            </div>
        </div>
    </section>
@endsection
