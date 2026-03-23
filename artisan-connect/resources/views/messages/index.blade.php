@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Messagerie</div>
        <div class="section-head">
            <h1 class="section-title">Une messagerie int&eacute;gr&eacute;e pour &eacute;changer sans quitter la plateforme.</h1>
            <div class="count">{{ $contacts->count() }} conversation(s)</div>
        </div>
        <p>Les clients peuvent contacter directement les artisans et vendeurs depuis l&rsquo;application.</p>
    </section>

    <div class="message-layout" data-reveal>
        <aside class="message-sidebar">
            <div class="card-enhanced">
                <div class="item-name">Conversations</div>
                <div class="message-list">
                    @forelse ($contacts as $contact)
                        <a href="{{ route('messages.show', $contact) }}" class="message-user {{ $activeContact && $activeContact->id === $contact->id ? 'active' : '' }}">
                            <img src="{{ $contact->display_avatar_url }}" alt="{{ $contact->name }}" class="avatar">
                            <div>
                                <div class="card-title">{{ $contact->name }}</div>
                                <div class="item-meta">{{ $contact->role?->value ?? $contact->role }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="item-text">Aucune conversation pour le moment.</div>
                    @endforelse
                </div>
            </div>

            <div class="feature-card">
                <h3>Annuaire de contact</h3>
                <div class="message-list compact">
                    @foreach ($directory as $contact)
                        <a href="{{ route('messages.show', $contact) }}" class="message-user compact {{ $activeContact && $activeContact->id === $contact->id ? 'active' : '' }}">
                            <img src="{{ $contact->display_avatar_url }}" alt="{{ $contact->name }}" class="avatar">
                            <div>
                                <div class="card-title">{{ $contact->name }}</div>
                                <div class="item-meta">{{ $contact->role?->value ?? $contact->role }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <section class="card-enhanced message-thread">
            @if ($activeContact)
                <div class="message-thread-head">
                    <div class="card-header">
                        <img src="{{ $activeContact->display_avatar_url }}" alt="{{ $activeContact->name }}" class="avatar avatar-lg">
                        <div>
                            <div class="card-title">{{ $activeContact->name }}</div>
                            <div class="item-meta">{{ $activeContact->role?->value ?? $activeContact->role }}</div>
                        </div>
                    </div>
                </div>

                <div class="message-bubbles">
                    @forelse ($thread as $message)
                        <div class="message-bubble {{ $message->sender_id === auth()->id() ? 'is-own' : '' }}">
                            <div class="message-bubble-body">{{ $message->body }}</div>
                            <div class="item-meta">{{ $message->created_at?->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div class="item-text">Commencez la conversation avec {{ $activeContact->name }}.</div>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('messages.send', $activeContact) }}" class="form">
                    @csrf
                    <div class="field">
                        <label class="label" for="body">Votre message</label>
                        <textarea class="input textarea" id="body" name="body" rows="4" placeholder="Ecrivez votre message..."></textarea>
                        @error('body') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn primary" type="submit">Envoyer</button>
                </form>
            @else
                <div class="empty-state">
                    <h3 class="card-title">Aucun contact s&eacute;lectionn&eacute;</h3>
                    <p class="item-text">Choisissez un artisan ou un vendeur pour d&eacute;marrer une conversation.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
