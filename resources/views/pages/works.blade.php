@extends('layouts.app')

@section('title', 'Works — ' . $profile['name'])

@section('content')
    <section class="works-header">
        <h1 class="giant-h1">Works</h1>

        <nav class="works-filter" aria-label="Filter Works by Discipline">
            <a href="{{ route('works') }}" class="{{ $selectedCategory === 'all' ? 'is-active' : '' }}">All</a>
            <a href="{{ route('works', ['category' => 'data-science']) }}" class="{{ $selectedCategory === 'data-science' ? 'is-active' : '' }}">Data Science</a>
            <a href="{{ route('works', ['category' => 'photography']) }}" class="{{ $selectedCategory === 'photography' ? 'is-active' : '' }}">Photography</a>
            <a href="{{ route('works', ['category' => 'graphic-design']) }}" class="{{ $selectedCategory === 'graphic-design' ? 'is-active' : '' }}">Graphic Design</a>
        </nav>
    </section>

    <section class="works-grid" aria-label="Selected Portfolio Works">
        @foreach ($works as $work)
            <a href="{{ route('works.show', $work['slug']) }}" class="work-card">
                <div class="work-card-media">
                    <img src="{{ asset($work['cover']) }}" alt="{{ $work['cover_alt'] }}">
                </div>
                <div class="work-card-caption">
                    <span>{{ $work['title'] }}</span>
                    <span class="work-card-index">{{ $work['index'] }}</span>
                </div>
            </a>
        @endforeach
    </section>
@endsection
