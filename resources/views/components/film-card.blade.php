@props(['film'])

<article class="film-card">
    <div class="film-card__poster">
        @if($film->poster_url)
            <img src="{{ $film->poster_url }}" alt="Locandina di {{ $film->title }}" loading="lazy">
        @else
            <div class="film-card__poster-placeholder">{{ $film->title }}</div>
        @endif
        @if($film->vote_average)
            <span class="film-card__rating">{{ number_format($film->vote_average, 1) }}</span>
        @endif
    </div>
    <div class="film-card__body">
        <h3 class="film-card__title">{{ $film->title }}</h3>
        <p class="film-card__meta">
            <span>{{ $film->release_date?->format('Y') }}</span>
            <span>{{ $film->director }}</span>
        </p>
        @if($film->overview)
            <details class="film-card__overview">
                <summary>Leggi la trama</summary>
                <p>{{ $film->overview }}</p>
            </details>
        @endif
    </div>
</article>