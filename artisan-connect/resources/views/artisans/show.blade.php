@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Profil artisan</div>
        <div class="section-head">
            <h1 class="section-title">{{ $artisan->name }}</h1>
            <div class="count">{{ $bookingCount }} demande(s) re&ccedil;ue(s)</div>
        </div>
        <p>{{ $artisan->artisanProfile?->bio ?? 'Profil artisan en cours de compl&eacute;tion.' }}</p>
    </section>

    <div class="detail-layout" data-reveal>
        <aside class="detail-sidebar">
            <div class="card-enhanced">
                <div class="card-header">
                    <img src="{{ $artisan->display_avatar_url }}" alt="{{ $artisan->name }}" class="avatar avatar-lg">
                    <div>
                        <div class="card-title">{{ $artisan->name }}</div>
                        <div class="pill">{{ $artisan->artisanProfile?->category ?? 'Artisan' }}</div>
                    </div>
                </div>
                <div class="item-text">
                    <div><span class="muted">Adresse :</span> {{ $artisan->artisanProfile?->address ?? 'Non renseign&eacute;e' }}</div>
                    <div><span class="muted">Statut :</span> {{ $artisan->artisanProfile?->is_verified ? 'V&eacute;rifi&eacute;' : 'Profil actif' }}</div>
                </div>
                <div class="card-actions">
                    @auth
                        <a class="btn ghost" href="{{ route('messages.show', $artisan) }}">Contacter</a>
                    @else
                        <a class="btn ghost" href="{{ route('login') }}">Se connecter</a>
                    @endauth
                </div>
            </div>

            <div class="feature-card">
                <h3>Comp&eacute;tences</h3>
                <p>{{ collect($artisan->artisanProfile?->skills ?? [])->filter()->join(', ') ?: 'Aucune comp&eacute;tence renseign&eacute;e.' }}</p>
            </div>
        </aside>

        <div class="detail-content">
            <div class="card-enhanced">
                <div class="item-name">Demander un devis</div>
                <p class="item-text">Envoyez une demande structur&eacute;e avec date, adresse et besoin.</p>
                @auth
                    <form method="POST" action="{{ route('bookings.store', $artisan) }}" class="form">
                        @csrf
                        <div class="grid cols-2">
                            <div class="field">
                                <label class="label" for="scheduled_at">Date souhait&eacute;e</label>
                                <input class="input" id="scheduled_at" name="scheduled_at" type="datetime-local">
                            </div>
                            <div class="field">
                                <label class="label" for="service_id">Service</label>
                                <select class="input" id="service_id" name="service_id">
                                    <option value="">Choisir un service</option>
                                    @foreach ($artisan->services as $service)
                                        <option value="{{ $service->id }}">{{ $service->name }} - {{ number_format((float) $service->price, 2) }} DH</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="field">
                            <label class="label" for="address">Adresse</label>
                            <input class="input" id="address" name="address" type="text" placeholder="Lieu d'intervention">
                        </div>
                        <div class="field">
                            <label class="label" for="notes">Votre besoin</label>
                            <textarea class="input textarea" id="notes" name="notes" rows="4" placeholder="D&eacute;crivez votre projet..."></textarea>
                        </div>
                        <button class="btn primary" type="submit">Envoyer la demande</button>
                    </form>
                @else
                    <div class="item"><a class="link" href="{{ route('login') }}">Connectez-vous</a> pour demander un devis.</div>
                @endauth
            </div>

            <div class="grid cols-2 list">
                @forelse ($artisan->services as $service)
                    <div class="card-enhanced">
                        <div class="item-name">{{ $service->name }}</div>
                        <div class="item-text">{{ $service->description ?? 'Service disponible.' }}</div>
                        <div class="item-top">
                            <div class="pill">{{ number_format((float) $service->price, 2) }} DH</div>
                            <div class="item-meta">{{ $service->duration_minutes ? $service->duration_minutes . ' min' : 'Sur devis' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="card-enhanced empty-state">
                        <h3 class="card-title">Aucun service renseign&eacute;</h3>
                        <p class="item-text">Cet artisan n&rsquo;a pas encore d&eacute;taill&eacute; ses prestations.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
