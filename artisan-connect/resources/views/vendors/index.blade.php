@extends('layouts.app')

@section('content')
    <section class="page-intro">
        <div class="section-kicker">Vendeurs</div>
        <div class="section-head">
            <h1 class="section-title">Des boutiques pr&eacute;sent&eacute;es comme de vrais espaces commerciaux.</h1>
            <div class="count">{{ $vendors->total() }} vendeur(s)</div>
        </div>
        <p>Le nom de la boutique, la description et l&rsquo;adresse sont mieux hi&eacute;rarchis&eacute;s pour un rendu plus premium et plus commercial.</p>
    </section>

    <div class="list grid cols-3">
        @forelse ($vendors as $vendor)
            <a href="{{ route('vendors.show', $vendor) }}" class="card-enhanced">
                <div class="card-header">
                    <img src="{{ $vendor->display_avatar_url }}" alt="{{ $vendor->name }}" class="avatar">
                    <div class="flex-1 min-w-0">
                        <div class="card-title">{{ $vendor->vendorProfile?->shop_name ?? $vendor->name }}</div>
                        <div class="item-meta">{{ $vendor->name }}</div>
                    </div>
                    <span class="badge green">Vendeur v&eacute;rifi&eacute;</span>
                </div>
                <div class="item-text">{{ Str::limit($vendor->vendorProfile?->description ?? 'Boutique en cours de presentation.', 130) }}</div>
                <div class="item-top">
                    <div class="item-meta">{{ $vendor->vendorProfile?->address ?? 'Adresse non renseign&eacute;e' }}</div>
                    <div class="pill">Boutique active</div>
                </div>
                <div class="card-actions">
                    <span class="btn ghost">Contacter</span>
                    <span class="btn primary">Voir la boutique</span>
                </div>
            </a>
        @empty
            <div class="card-enhanced empty-state">
                <h3 class="card-title">Aucun vendeur pour le moment</h3>
                <p class="item-text">Les premi&egrave;res boutiques appara&icirc;tront bient&ocirc;t ici.</p>
            </div>
        @endforelse
    </div>

    {{ $vendors->links() }}
@endsection
