@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Favoris</div>
        <div class="section-head">
            <h1 class="section-title">Vos publications et produits favoris.</h1>
            <div class="count">{{ $postFavorites->count() + $productFavorites->count() }} favori(s)</div>
        </div>
        <p>Gardez &agrave; port&eacute;e de main les contenus et produits que vous souhaitez retrouver rapidement.</p>
    </section>

    <div class="grid cols-2" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Publications</div>
            <div class="comment-list" style="margin-top:16px;">
                @forelse ($postFavorites as $favorite)
                    <a href="{{ route('posts.index') }}" class="comment-item">
                        <div class="item-meta">{{ $favorite->post?->author?->name ?? 'Publication' }}</div>
                        <div class="item-text" style="margin-top:4px;">{{ \Illuminate\Support\Str::limit($favorite->post?->caption ?? 'Sans texte', 100) }}</div>
                    </a>
                @empty
                    <div class="item-text">Aucune publication favorite.</div>
                @endforelse
            </div>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Produits</div>
            <div class="comment-list" style="margin-top:16px;">
                @forelse ($productFavorites as $favorite)
                    <a href="{{ route('products.show', $favorite->product) }}" class="comment-item">
                        <div class="item-meta">{{ $favorite->product?->vendor?->vendorProfile?->shop_name ?? $favorite->product?->vendor?->name ?? 'Produit' }}</div>
                        <div class="item-text" style="margin-top:4px;">{{ $favorite->product?->name ?? 'Produit indisponible' }}</div>
                    </a>
                @empty
                    <div class="item-text">Aucun produit favori.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
