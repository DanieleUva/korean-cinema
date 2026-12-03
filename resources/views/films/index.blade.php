@extends('layouts.app')

@section('title', 'Cinema coreano — la mia collezione')

@section('content')
<header class="hero" style="--hero-image: url('{{ $heroFilm?->backdrop_url }}')">
    <div class="hero__inner">
        <h1 class="hero__title">Cinema coreano</h1>
        <p class="hero__subtitle">Da quando ho scoperto Park Chan-wook e Bong Joon-ho, un anno fa, non ho più smesso di cercare il prossimo film coreano da vedere. Questa è la raccolta di quelli che amo di più.</p>
    </div>
</header>

<section class="director-section">
    <div class="director-section__intro">
        <h2 id="park-chan-wook">Park Chan-wook</h2>
        <p>Il maestro della vendetta come forma d'arte: composizioni perfettamente simmetriche, colori saturi e una violenza tanto elegante quanto disturbante. Dalla trilogia della vendetta a Decision to Leave, ogni suo film è un esercizio di controllo visivo.</p>
    </div>
    <div class="film-strip">
        @foreach($parkChanWook as $film)
            <x-film-card :film="$film" />
        @endforeach
    </div>
</section>

<section class="director-section">
    <div class="director-section__intro">
        <h2 id="bong-joon-ho">Bong Joon-ho</h2>
        <p>Il regista che trasforma le differenze di classe in thriller, commedia nera e dramma familiare, spesso nello stesso film. Dietro ogni inquadratura c'è una critica sociale precisa, mai gridata.</p>
    </div>
    <div class="film-strip">
        @foreach($bongJoonHo as $film)
            <x-film-card :film="$film" />
        @endforeach
    </div>
</section>

<section class="collection-section">
    <h2 id="altri-registi">Altri registi da scoprire</h2>
    <div class="film-grid">
        @foreach($altri as $film)
            <x-film-card :film="$film" />
        @endforeach
    </div>
</section>

<footer class="site-footer">
    <p>Dati e locandine forniti da <a href="https://www.themoviedb.org" target="_blank" rel="noopener">TMDB</a>. Questo sito non è approvato né certificato da TMDB.</p>
</footer>
@endsection