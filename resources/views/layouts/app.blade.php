<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $profile['name'] . ' — Portfolio')</title>
    <meta name="description" content="@yield('meta_description', $profile['short_bio'])">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Old+Standard+TT:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}">
</head>
<body id="top">
    <header class="site-header">
        <a href="{{ route('home') }}" class="brand-wordmark" aria-label="{{ $profile['name'] }} Home">
            <span class="brand-sans">{{ $profile['brand_primary'] }}</span>
            <span class="brand-serif">{{ $profile['brand_secondary'] }}</span>
        </a>

        <nav class="site-nav" aria-label="Primary Navigation">
            <a href="{{ route('home') }}" class="{{ $activeRoute === 'home' ? 'is-active' : '' }}">HOME</a>
            <a href="{{ route('profile') }}" class="{{ $activeRoute === 'profile' ? 'is-active' : '' }}">PROFILE</a>
            <a href="{{ route('works') }}" class="{{ $activeRoute === 'works' ? 'is-active' : '' }}">WORKS</a>
        </nav>

        <div class="header-status">{{ $profile['status'] }}</div>

        <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Open Navigation Menu">
            <svg width="24" height="16" viewBox="0 0 24 16" fill="none" aria-hidden="true">
                <line x1="0" y1="1" x2="24" y2="1" stroke="#000000" stroke-width="1.6"/>
                <line x1="0" y1="8" x2="24" y2="8" stroke="#000000" stroke-width="1.6"/>
                <line x1="0" y1="15" x2="24" y2="15" stroke="#000000" stroke-width="1.6"/>
            </svg>
        </button>
    </header>

    <div class="mobile-drawer" id="mobileDrawer" aria-label="Mobile Navigation">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <span class="brand-wordmark">
                <!-- <span class="brand-sans">{{ $profile['brand_primary'] }}</span> -->
                <span class="brand-serif">{{ $profile['brand_secondary'] }}</span>
            </span>
            <button type="button" id="mobileMenuClose" aria-label="Close Menu" style="font-size:30px; line-height:1;">&times;</button>
        </div>

        <nav style="display:flex; flex-direction:column; gap:20px; font-size:36px; letter-spacing:-0.03em;">
            <a href="{{ route('home') }}">HOME</a>
            <a href="{{ route('profile') }}">PROFILE</a>
            <a href="{{ route('works') }}">WORKS</a>
        </nav>

        <div style="font-size:13px; color:#595959;">
            <div>{{ $profile['status'] }}</div>
            <div style="margin-top:6px;">{{ $profile['email'] }}</div>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-top-grid">
            <div>
                <h2 class="footer-heading">Start a Conversation</h2>
                <a href="mailto:{{ $profile['email'] }}" class="editorial-cta editorial-cta--dark-bg">
                    @include('components.circle-icon', ['type' => 'plus'])
                    <span class="label-underline">Email Me</span>
                </a>
            </div>

            <nav class="footer-nav" aria-label="Footer Navigation">
                <a href="{{ route('home') }}" class="{{ $activeRoute === 'home' ? 'is-active' : '' }}">HOME</a>
                <a href="{{ route('profile') }}" class="{{ $activeRoute === 'profile' ? 'is-active' : '' }}">PROFILE</a>
                <a href="{{ route('works') }}" class="{{ $activeRoute === 'works' ? 'is-active' : '' }}">WORKS</a>
            </nav>

            <div class="footer-contact-list">
                <span>{{ $profile['phone'] }}</span>
                <a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a>
                <span>{{ $profile['location'] }}</span>
            </div>

            <div class="footer-links-col">
                <div class="footer-ext-links">
                    <a href="https://cdcc488d6x2661.streamlit.app/" target="_blank" rel="noopener">E-Commerce Dashboard</a>
                    <a href="https://mindbalance-capstone-cc26pru471.streamlit.app/" target="_blank" rel="noopener">MindBalance Capstone</a>
                    <a href="{{ $profile['canva_url'] }}" target="_blank" rel="noopener">Canva Photography</a>
                </div>

                <div class="footer-social-row">
                    <a href="{{ $profile['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram {{ $profile['instagram_handle'] }}" title="Instagram {{ $profile['instagram_handle'] }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                        </svg>
                    </a>
                    <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener" aria-label="GitHub {{ $profile['github_handle'] }}" title="GitHub {{ $profile['github_handle'] }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2C6.48 2 2 6.58 2 12.26c0 4.54 2.87 8.39 6.84 9.75.5.09.68-.22.68-.49 0-.24-.01-.88-.01-1.73-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.49-1.11-1.49-.91-.64.07-.63.07-.63 1 .07 1.53 1.06 1.53 1.06.9 1.57 2.35 1.12 2.92.86.09-.67.35-1.12.63-1.38-2.22-.26-4.55-1.14-4.55-5.08 0-1.12.39-2.04 1.03-2.76-.1-.26-.45-1.31.1-2.73 0 0 .84-.28 2.75 1.05A9.38 9.38 0 0 1 12 6.84c.85 0 1.71.12 2.51.34 1.91-1.33 2.75-1.05 2.75-1.05.55 1.42.2 2.47.1 2.73.64.72 1.03 1.64 1.03 2.76 0 3.95-2.34 4.82-4.57 5.07.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.49A10.27 10.27 0 0 0 22 12.26C22 6.58 17.52 2 12 2Z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <a href="#top" class="footer-giant-wordmark" aria-label="Back to top">
            <span class="brand-sans">{{ $profile['brand_primary'] }}</span><span class="brand-serif">{{ $profile['brand_secondary'] }}</span>
        </a>

        <div class="footer-bottom">
            <span>&copy; 2026 {{ $profile['name'] }}.</span>
        </div>
    </footer>

    <script src="{{ asset('js/editorial.js') }}"></script>
</body>
</html>
