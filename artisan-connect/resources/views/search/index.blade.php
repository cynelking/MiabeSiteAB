@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Recherche</div>
        <div class="section-head">
            <h1 class="section-title">R&eacute;sultats pour "{{ $q ?: '...' }}".</h1>
            <div class="count">{{ $artisans->count() + $vendors->count() + $products->count() + $posts->count() }} r&eacute;sultat(s)</div>
        </div>
        <form action="{{ route('search.index') }}" method="GET" class="search-bar" style="margin-top:18px;">
            <input class="search-input" type="search" name="q" value="{{ $q }}" placeholder="Chercher un artisan, un produit, une boutique...">
            <button class="search-btn" type="submit">Rechercher</button>
        </form>
    </section>

    <div class="showcase-grid" data-reveal>
        @foreach ($artisans as $artisan)
            <a href="{{ route('artisans.show', $artisan) }}" class="showcase-card">
                <strong>{{ $artisan->name }}</strong>
                <p>{{ $artisan->artisanProfile?->category ?? 'Artisan' }}</p>
            </a>
        @endforeach
        @foreach ($vendors as $vendor)
            <a href="{{ route('vendors.show', $vendor) }}" class="showcase-card">
                <strong>{{ $vendor->vendorProfile?->shop_name ?? $vendor->name }}</strong>
                <p>Vendeur</p>
            </a>
        @endforeach
        @foreach ($products as $product)
            <a href="{{ route('products.show', $product) }}" class="showcase-card">
                <strong>{{ $product->name }}</strong>
                <p>{{ number_format((float) $product->price, 2) }} DH</p>
            </a>
        @endforeach
        @foreach ($posts as $post)
            <a href="{{ route('messages.show', $post->author) }}" class="showcase-card">
                <strong>{{ $post->author?->name ?? 'Publication' }}</strong>
                <p>{{ \Illuminate\Support\Str::limit($post->caption ?? 'Publication sans texte.', 80) }}</p>
            </a>
        @endforeach
    </div>
@endsection
