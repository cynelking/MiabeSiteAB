@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Notifications</div>
        <div class="section-head">
            <h1 class="section-title">Votre centre d&rsquo;activit&eacute;.</h1>
            <div class="count">{{ $notifications->total() }} notification(s)</div>
        </div>
        <p>Retrouvez ici les likes, commentaires, messages, demandes de devis et commandes.</p>
    </section>

    <div class="list" data-reveal>
        @forelse ($notifications as $notification)
            <div class="card-enhanced">
                <div class="item-top">
                    <div>
                        <div class="card-title">{{ $notification->data['title'] ?? 'Notification' }}</div>
                        <div class="item-text">{{ $notification->data['body'] ?? '' }}</div>
                    </div>
                    <div class="item-meta">{{ $notification->created_at?->diffForHumans() }}</div>
                </div>
                <div class="card-actions">
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button class="btn primary small" type="submit">{{ $notification->read_at ? 'Ouvrir' : 'Marquer comme lu' }}</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card-enhanced empty-state">
                <h3 class="card-title">Aucune notification</h3>
                <p class="item-text">Les nouvelles interactions appara&icirc;tront ici.</p>
            </div>
        @endforelse
    </div>

    {{ $notifications->links() }}
@endsection
