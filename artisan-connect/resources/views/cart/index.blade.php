@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Panier</div>
        <div class="section-head">
            <h1 class="section-title">Votre panier d&rsquo;achat.</h1>
            <div class="count">{{ $items->count() }} article(s)</div>
        </div>
        <p>Revoyez les quantit&eacute;s, confirmez la livraison et passez commande directement depuis l&rsquo;application.</p>
    </section>

    <div class="detail-layout" data-reveal>
        <div class="detail-content">
            <div class="grid cols-2">
                @forelse ($items as $item)
                    <div class="card-enhanced">
                        <div class="card-title">{{ $item->product?->name ?? 'Produit' }}</div>
                        <div class="item-text">{{ $item->product?->vendor?->vendorProfile?->shop_name ?? $item->product?->vendor?->name ?? 'Vendeur' }}</div>
                        <div class="item-top">
                            <div class="pill">{{ number_format((float) ($item->product?->price ?? 0), 2) }} DH</div>
                            <div class="item-meta">Qt&eacute; {{ $item->quantity }}</div>
                        </div>
                        <div class="card-actions">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="form">
                                @csrf
                                @method('PATCH')
                                <input class="input" type="number" min="1" name="quantity" value="{{ $item->quantity }}">
                                <button class="btn ghost" type="submit">Mettre &agrave; jour</button>
                            </form>
                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn danger" type="submit">Retirer</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="card-enhanced empty-state">
                        <h3 class="card-title">Panier vide</h3>
                        <p class="item-text">Ajoutez des produits depuis les pages d&eacute;tail.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="detail-sidebar">
            <div class="card-enhanced">
                <div class="item-name">Validation</div>
                <div class="item-text">Total estim&eacute; : <strong>{{ number_format((float) $total, 2) }} DH</strong></div>
                <form method="POST" action="{{ route('cart.checkout') }}" class="form" style="margin-top:16px;">
                    @csrf
                    <div class="field">
                        <label class="label" for="delivery_address">Adresse de livraison</label>
                        <input class="input" id="delivery_address" name="delivery_address" type="text">
                    </div>
                    <div class="field">
                        <label class="label" for="delivery_phone">T&eacute;l&eacute;phone</label>
                        <input class="input" id="delivery_phone" name="delivery_phone" type="text">
                    </div>
                    <button class="btn primary" type="submit">Passer la commande</button>
                </form>
            </div>
        </aside>
    </div>
@endsection
