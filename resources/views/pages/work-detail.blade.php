@extends('layouts.app')

@section('title', $work['title'] . ' — ' . $profile['name'])

@section('content')
    <section class="detail-split">
        {{-- Sticky Left Metadata Column --}}
        <div class="detail-sticky-col">
            <div>
                <h1 class="detail-title">{{ $work['title'] }}</h1>

                <div class="detail-meta-list">
                    <div>
                        <span class="meta-label">Project type</span>
                        <p class="meta-value">{{ $work['project_type'] }}</p>
                    </div>

                    <div>
                        <span class="meta-label">Key Deliverables</span>
                        <p class="meta-value">{{ $work['deliverables'] }}</p>
                    </div>

                    <div>
                        <span class="meta-label">Date</span>
                        <p class="meta-value">{{ $work['date'] }}</p>
                    </div>

                    <div>
                        <span class="meta-label">Tools &amp; Stack</span>
                        <p class="meta-value">{{ $work['tools'] }}</p>
                    </div>
                </div>
            </div>

            <div>
                <p class="detail-summary">{{ $work['summary'] }}</p>

                <div class="detail-action-links">
                    @if (!empty($work['external_url']))
                        <a href="{{ $work['external_url'] }}" target="_blank" rel="noopener" class="editorial-cta">
                            @include('components.circle-icon', ['type' => 'plus'])
                            <span class="label-underline">{{ $work['external_label'] ?? 'Open Project' }}</span>
                        </a>
                    @endif

                    @if (!empty($work['secondary_url']))
                        <a href="{{ $work['secondary_url'] }}" target="_blank" rel="noopener" class="editorial-cta">
                            @include('components.circle-icon', ['type' => 'arrow-right'])
                            <span class="label-underline">{{ $work['secondary_label'] ?? 'Secondary Link' }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Vertical Gallery Stack + Lightbox Triggers --}}
        <div class="detail-gallery-col">
            @foreach ($work['gallery'] as $idx => $plate)
                <button
                    type="button"
                    class="detail-plate-btn"
                    data-lightbox-index="{{ $idx }}"
                    data-lightbox-src="{{ asset($plate['src']) }}"
                    data-lightbox-alt="{{ $plate['alt'] }}"
                    data-lightbox-caption="{{ $plate['caption'] }}"
                >
                    <img src="{{ asset($plate['src']) }}" alt="{{ $plate['alt'] }}">
                    <span class="detail-plate-caption">
                        <span>{{ $plate['caption'] }}</span>
                        <span style="font-size:11px; text-transform:uppercase; letter-spacing:0.05em;">Zoom &nearr;</span>
                    </span>
                </button>
            @endforeach

            @if (!empty($work['embed_url']))
                <div class="embed-panel">
                    <div class="embed-panel-bar">
                        <span>Interactive Canva Photography Deck (12 Slides)</span>
                        <a href="{{ $work['external_url'] }}" target="_blank" rel="noopener" style="text-decoration:underline;">
                            Open Full Screen &nearr;
                        </a>
                    </div>
                    <iframe
                        src="{{ $work['embed_url'] }}"
                        title="{{ $work['title'] }} Interactive Canva Deck"
                        class="embed-frame"
                        loading="lazy"
                        allowfullscreen
                    ></iframe>
                </div>
            @endif
        </div>
    </section>

    {{-- Bottom Prev / Next Project Navigation --}}
    <nav class="project-neighbors-bar" aria-label="Adjacent Works Navigation">
        <a href="{{ route('works.show', $prevWork['slug']) }}" class="editorial-cta">
            @include('components.circle-icon', ['type' => 'arrow-left'])
            <span class="label-underline">{{ $prevWork['title'] }}</span>
        </a>

        <a href="{{ route('works.show', $nextWork['slug']) }}" class="editorial-cta" style="text-align:right;">
            <span class="label-underline">{{ $nextWork['title'] }}</span>
            @include('components.circle-icon', ['type' => 'arrow-right'])
        </a>
    </nav>

    {{-- Full-Screen #FFFFFF Editorial Lightbox --}}
    <div class="lightbox-modal" id="editorialLightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Image Lightbox">
        <div class="lightbox-topbar">
            <span id="lightboxIndex">01 / 01</span>
            <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close Lightbox">&times;</button>
        </div>

        <div class="lightbox-stage">
            <button type="button" class="circle-icon-btn" id="lightboxPrev" aria-label="Previous Image">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <line x1="9.5" y1="6" x2="2.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
                    <polyline points="5.5,3 2.5,6 5.5,9" stroke="currentColor" stroke-width="1.2" fill="none"/>
                </svg>
            </button>

            <img id="lightboxImage" src="" alt="">

            <button type="button" class="circle-icon-btn" id="lightboxNext" aria-label="Next Image">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <line x1="2.5" y1="6" x2="9.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
                    <polyline points="6.5,3 9.5,6 6.5,9" stroke="currentColor" stroke-width="1.2" fill="none"/>
                </svg>
            </button>
        </div>

        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>
@endsection
