@extends('layouts.app')

@section('content')
    <section class="page-intro">
        <div class="section-kicker">Produits</div>
        <div class="section-head">
            <h1 class="section-title">Un catalogue plus propre pour mieux vendre et mieux acheter.</h1>
            <div class="count">{{ $products->total() }} produit(s)</div>
        </div>
        <p>Le prix, le stock et la boutique sont plac&eacute;s au bon niveau pour rendre l&rsquo;offre plus claire et plus d&eacute;sirable.</p>
    </section>

    <div class="list grid cols-3">
        @forelse ($products as $product)
            <a href="{{ route('products.show', $product) }}" class="card-enhanced">
                <div class="card-header">
                    <img src="{{ asset('images/default-avatar.svg') }}" alt="{{ $product->name }}" class="avatar">
                    <div class="flex-1 min-w-0">
                        <div class="card-title">{{ $product->name }}</div>
                        <div class="item-meta">{{ $product->vendor?->vendorProfile?->shop_name ?? $product->vendor?->name ?? 'Vendeur' }}</div>
                    </div>
                    <span class="badge">{{ number_format((float) $product->price, 2) }} DH</span>
                </div>
                <div class="item-text">{{ Str::limit($product->description ?? 'Produit disponible prochainement.', 120) }}</div>
                <div class="item-top">
                    <div class="item-meta">Stock disponible</div>
                    <div class="pill">{{ $product->stock }} unit&eacute;(s)</div>
                </div>
                <div class="card-actions">
                    <span class="btn ghost">Ajouter au panier</span>
                    <span class="btn primary">Voir les d&eacute;tails</span>
                </div>
            </a>
        @empty
            <div class="card-enhanced empty-state">
                <h3 class="card-title">Aucun produit pour le moment</h3>
                <p class="item-text">Le catalogue sera affich&eacute; ici d&egrave;s l&rsquo;ajout des premiers produits.</p>
            </div>
        @endforelse
    </div>

    {{ $products->links() }}
@endsection
