@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Boutique</div>
        <div class="section-head">
            <h1 class="section-title">{{ $vendor->vendorProfile?->shop_name ?? $vendor->name }}</h1>
            <div class="count">{{ $vendor->products->count() }} produit(s)</div>
        </div>
        <p>{{ $vendor->vendorProfile?->description ?? 'Boutique en cours de pr&eacute;sentation.' }}</p>
    </section>

    <div class="detail-layout" data-reveal>
        <aside class="detail-sidebar">
            <div class="card-enhanced">
                <div class="card-header">
                    <img src="{{ $vendor->display_avatar_url }}" alt="{{ $vendor->name }}" class="avatar avatar-lg">
                    <div>
                        <div class="card-title">{{ $vendor->name }}</div>
                        <div class="pill">Vendeur</div>
                    </div>
                </div>
                <div class="item-text">
                    <div><span class="muted">Boutique :</span> {{ $vendor->vendorProfile?->shop_name ?? 'Non renseign&eacute;e' }}</div>
                    <div><span class="muted">Adresse :</span> {{ $vendor->vendorProfile?->address ?? 'Non renseign&eacute;e' }}</div>
                </div>
                <div class="card-actions">
                    @auth
                        <a class="btn ghost" href="{{ route('messages.show', $vendor) }}">Contacter</a>
                    @else
                        <a class="btn ghost" href="{{ route('login') }}">Se connecter</a>
                    @endauth
                </div>
            </div>
        </aside>

        <div class="detail-content">
            <div class="grid cols-2">
                @forelse ($vendor->products as $product)
                    <a href="{{ route('products.show', $product) }}" class="card-enhanced">
                        <div class="item-name">{{ $product->name }}</div>
                        <div class="item-text">{{ \Illuminate\Support\Str::limit($product->description ?? 'Produit disponible.', 100) }}</div>
                        <div class="item-top">
                            <div class="pill">{{ number_format((float) $product->price, 2) }} DH</div>
                            <div class="item-meta">Stock {{ $product->stock }}</div>
                        </div>
                    </a>
                @empty
                    <div class="card-enhanced empty-state">
                        <h3 class="card-title">Aucun produit actif</h3>
                        <p class="item-text">La boutique n&rsquo;a pas encore publi&eacute; son catalogue.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
