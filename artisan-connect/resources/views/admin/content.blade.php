@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Administration</div>
        <div class="section-head">
            <h1 class="section-title">Gestion des contenus et activit&eacute;s</h1>
            <div class="count">Mod&eacute;ration</div>
        </div>
        <p>L&rsquo;admin peut d&eacute;sactiver des produits, supprimer des publications et piloter les statuts de commandes et de devis.</p>
    </section>

    <div class="admin-nav" data-reveal>
        <a class="btn ghost" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn ghost" href="{{ route('admin.users.index') }}">Utilisateurs</a>
        <a class="btn ghost" href="{{ route('admin.highlights.index') }}">Publicit&eacute;s</a>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Produits</div>
            <div class="admin-list">
                @foreach ($products as $product)
                    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="admin-list-item admin-inline-form">
                        @csrf
                        <div>
                            <strong>{{ $product->name }}</strong>
                            <div class="item-meta">{{ $product->vendor?->name ?? 'Vendeur' }} &bull; {{ number_format((float) $product->price, 2) }} DH</div>
                        </div>
                        <label class="preference-item compact">
                            <input type="checkbox" name="is_active" value="1" @checked($product->is_active)>
                            <span>
                                <strong>{{ $product->is_active ? 'Actif' : 'Inactif' }}</strong>
                                <small>Visible au catalogue.</small>
                            </span>
                        </label>
                        <button class="btn primary" type="submit">Mettre &agrave; jour</button>
                    </form>
                @endforeach
            </div>
            {{ $products->links() }}
        </div>

        <div class="card-enhanced">
            <div class="item-name">Publications</div>
            <div class="admin-list">
                @foreach ($posts as $post)
                    <div class="admin-list-item">
                        <div>
                            <strong>{{ $post->author?->name ?? 'Utilisateur' }}</strong>
                            <div class="item-meta">{{ \Illuminate\Support\Str::limit($post->caption ?? 'Publication sans texte.', 110) }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn danger" type="submit">Supprimer</button>
                        </form>
                    </div>
                @endforeach
            </div>
            {{ $posts->links() }}
        </div>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Commandes</div>
            <div class="admin-list">
                @foreach ($orders as $order)
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="admin-list-item admin-inline-form">
                        @csrf
                        <div>
                            <strong>Commande #{{ $order->id }}</strong>
                            <div class="item-meta">{{ $order->client?->name ?? 'Client' }} &bull; {{ number_format((float) $order->total, 2) }} DH</div>
                        </div>
                        <select class="input" name="status">
                            @foreach (['draft', 'placed', 'confirmed', 'delivered', 'canceled'] as $status)
                                <option value="{{ $status }}" @selected(($order->status?->value ?? $order->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button class="btn primary" type="submit">Valider</button>
                    </form>
                @endforeach
            </div>
            {{ $orders->links() }}
        </div>

        <div class="card-enhanced">
            <div class="item-name">Demandes de devis</div>
            <div class="admin-list">
                @foreach ($bookings as $booking)
                    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="admin-list-item admin-inline-form">
                        @csrf
                        <div>
                            <strong>{{ $booking->client?->name ?? 'Client' }} vers {{ $booking->artisan?->name ?? 'Artisan' }}</strong>
                            <div class="item-meta">{{ \Illuminate\Support\Str::limit($booking->notes ?? 'Aucune note.', 90) }}</div>
                        </div>
                        <select class="input" name="status">
                            @foreach (['pending', 'accepted', 'refused', 'canceled', 'completed'] as $status)
                                <option value="{{ $status }}" @selected(($booking->status?->value ?? $booking->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button class="btn primary" type="submit">Valider</button>
                    </form>
                @endforeach
            </div>
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
