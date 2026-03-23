@extends('layouts.app')

@section('content')
    @php
        $isFavorited = auth()->check() ? $product->favorites->contains('user_id', auth()->id()) : false;
        $primaryImage = collect($product->images ?? [])->first();
    @endphp

    <section class="page-intro" data-reveal>
        <div class="section-kicker">Produit</div>
        <div class="section-head">
            <h1 class="section-title">{{ $product->name }}</h1>
            <div class="count">{{ number_format((float) $product->price, 2) }} DH</div>
        </div>
        <p>{{ $product->description ?? 'Produit disponible au catalogue.' }}</p>
    </section>

    <div class="detail-layout" data-reveal>
        <aside class="detail-sidebar">
            <div class="card-enhanced">
                <img src="{{ $primaryImage ? '/storage/' . ltrim($primaryImage, '/') : asset('images/default-avatar.svg') }}" alt="{{ $product->name }}" class="post-media" style="margin-top:0;">
            </div>
        </aside>

        <div class="detail-content">
            <div class="card-enhanced">
                <div class="card-header">
                    <img src="{{ $product->vendor?->display_avatar_url ?? asset('images/default-avatar.svg') }}" alt="{{ $product->vendor?->name ?? 'Vendeur' }}" class="avatar">
                    <div>
                        <div class="card-title">{{ $product->vendor?->vendorProfile?->shop_name ?? $product->vendor?->name ?? 'Vendeur' }}</div>
                        <div class="item-meta">Stock : {{ $product->stock }}</div>
                    </div>
                </div>
                <div class="item-text">{{ $product->description ?? 'Aucune description fournie.' }}</div>
                <div class="card-actions">
                    @auth
                        <form method="POST" action="{{ route('cart.add', $product) }}">
                            @csrf
                            <button class="btn primary" type="submit">Ajouter au panier</button>
                        </form>

                        <form method="POST" action="{{ $isFavorited ? route('products.unfavorite', $product) : route('products.favorite', $product) }}">
                            @csrf
                            @if ($isFavorited)
                                @method('DELETE')
                            @endif
                            <button class="btn ghost" type="submit">{{ $isFavorited ? 'Retirer des favoris' : 'Ajouter aux favoris' }}</button>
                        </form>

                        <a class="btn ghost" href="{{ route('messages.show', $product->vendor) }}">Contacter le vendeur</a>
                    @else
                        <a class="btn primary" href="{{ route('login') }}">Se connecter pour acheter</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
