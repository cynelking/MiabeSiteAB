@extends('layouts.app')

@section('content')
    <section class="page-intro">
        <div class="section-kicker">Artisans</div>
        <div class="section-head">
            <h1 class="section-title">Des profils plus nets, plus rassurants, plus faciles &agrave; comparer.</h1>
            <div class="count">{{ $artisans->total() }} r&eacute;sultat(s)</div>
        </div>
        <p>Chaque carte met mieux en avant la sp&eacute;cialit&eacute;, la pr&eacute;sentation et la localisation pour gagner en confiance d&egrave;s le premier regard.</p>
    </section>

    <div class="list grid cols-3">
        @forelse ($artisans as $artisan)
            <a href="{{ route('artisans.show', $artisan) }}" class="card-enhanced">
                <div class="card-header">
                    <img src="{{ $artisan->display_avatar_url }}" alt="{{ $artisan->name }}" class="avatar">
                    <div class="flex-1 min-w-0">
                        <div class="card-title">{{ $artisan->name }}</div>
                        <span class="badge">{{ $artisan->artisanProfile?->category ?? 'Artisan' }}</span>
                    </div>
                    <div class="card-rating">
                        <div class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="star {{ $i <= 4 ? 'filled' : '' }}" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.499z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="item-meta">4.5</span>
                    </div>
                </div>
                <div class="item-text">{{ Str::limit($artisan->artisanProfile?->bio ?? 'Artisan qualifi&eacute; disponible pour vos besoins.', 130) }}</div>
                <div class="item-top">
                    <div class="item-meta">{{ $artisan->artisanProfile?->address ?? 'Adresse non renseign&eacute;e' }}</div>
                    <div class="pill">Disponible</div>
                </div>
                <div class="card-actions">
                    <span class="btn ghost">Contacter</span>
                    <span class="btn primary">Voir le profil</span>
                </div>
            </a>
        @empty
            <div class="card-enhanced empty-state">
                <h3 class="card-title">Aucun artisan pour le moment</h3>
                <p class="item-text">Les profils appara&icirc;tront ici d&egrave;s leur publication.</p>
            </div>
        @endforelse
    </div>

    {{ $artisans->links() }}
@endsection
