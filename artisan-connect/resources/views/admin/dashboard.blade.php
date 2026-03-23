@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Administration</div>
        <div class="section-head">
            <h1 class="section-title">Pilotage complet de la plateforme.</h1>
            <div class="count">Admin</div>
        </div>
        <p>Supervisez les utilisateurs, mod&eacute;rez les contenus, suivez les commandes et pilotez les mises en avant commerciales.</p>
    </section>

    <div class="admin-nav" data-reveal>
        <a class="btn primary" href="{{ route('admin.users.index') }}">G&eacute;rer les utilisateurs</a>
        <a class="btn ghost" href="{{ route('admin.content.index') }}">G&eacute;rer les contenus</a>
        <a class="btn ghost" href="{{ route('admin.highlights.index') }}">G&eacute;rer les publicit&eacute;s</a>
    </div>

    <div class="stats-band" data-reveal>
        <div class="metric"><strong>{{ $stats['users'] }}</strong><span>Utilisateurs</span></div>
        <div class="metric"><strong>{{ $stats['suspended_users'] }}</strong><span>Comptes suspendus</span></div>
        <div class="metric"><strong>{{ $stats['products'] }}</strong><span>Produits</span></div>
        <div class="metric"><strong>{{ $stats['posts'] }}</strong><span>Publications</span></div>
        <div class="metric"><strong>{{ $stats['orders'] }}</strong><span>Commandes</span></div>
        <div class="metric"><strong>{{ $stats['bookings'] }}</strong><span>Demandes de devis</span></div>
        <div class="metric"><strong>{{ $stats['highlights'] }}</strong><span>Mises en avant actives</span></div>
        <div class="metric"><strong>{{ $stats['promotion_requests'] }}</strong><span>Demandes publicitaires</span></div>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Utilisateurs r&eacute;cents</div>
            <div class="admin-list">
                @foreach ($recentUsers as $user)
                    <div class="admin-list-item">
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <div class="item-meta">{{ $user->email }} &bull; {{ $user->role?->value ?? $user->role }}</div>
                        </div>
                        <span class="pill {{ $user->is_suspended ? 'danger' : '' }}">{{ $user->is_suspended ? 'Suspendu' : 'Actif' }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Publications r&eacute;centes</div>
            <div class="admin-list">
                @foreach ($recentPosts as $post)
                    <div class="admin-list-item">
                        <div>
                            <strong>{{ $post->author?->name ?? 'Utilisateur' }}</strong>
                            <div class="item-meta">{{ \Illuminate\Support\Str::limit($post->caption ?? 'Publication sans texte.', 90) }}</div>
                        </div>
                        <a class="btn ghost" href="{{ route('posts.index') }}">Voir</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Demandes publicitaires r&eacute;centes</div>
            <div class="admin-list">
                @foreach ($recentPromotionRequests as $promotionRequest)
                    <div class="admin-list-item">
                        <div>
                            <strong>{{ $promotionRequest->title }}</strong>
                            <div class="item-meta">{{ $promotionRequest->user?->name ?? 'Utilisateur' }} &bull; {{ ucfirst($promotionRequest->status) }}</div>
                        </div>
                        <a class="btn ghost" href="{{ route('admin.highlights.index') }}">Traiter</a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Commandes r&eacute;centes</div>
            <div class="admin-list">
                @foreach ($recentOrders as $order)
                    <div class="admin-list-item">
                        <div>
                            <strong>Commande #{{ $order->id }}</strong>
                            <div class="item-meta">{{ $order->client?->name ?? 'Client' }} &bull; {{ $order->status?->value ?? $order->status }}</div>
                        </div>
                        <span class="badge">{{ number_format((float) $order->total, 2) }} DH</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Demandes de devis r&eacute;centes</div>
            <div class="admin-list">
                @foreach ($recentBookings as $booking)
                    <div class="admin-list-item">
                        <div>
                            <strong>{{ $booking->client?->name ?? 'Client' }} vers {{ $booking->artisan?->name ?? 'Artisan' }}</strong>
                            <div class="item-meta">{{ $booking->status?->value ?? $booking->status }}</div>
                        </div>
                        <span class="pill">{{ optional($booking->scheduled_at)->format('d/m/Y') ?? 'A planifier' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
