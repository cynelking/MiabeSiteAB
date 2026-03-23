@extends('layouts.app')

@section('content')
    <section class="hero-banner" data-reveal>
        <div class="hero-shell">
            <div class="hero-content">
                <div class="section-kicker">Plateforme m&eacute;tier nouvelle g&eacute;n&eacute;ration</div>
                <h1 class="hero-title">Le point de rencontre entre savoir-faire local, boutiques et projets r&eacute;els.</h1>
                <p class="hero-subtitle">
                    Trouvez un artisan fiable, achetez des produits utiles, suivez les nouveaut&eacute;s du r&eacute;seau et
                    travaillez avec une exp&eacute;rience plus moderne, plus claire et plus professionnelle.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('search.index') }}" class="btn primary">D&eacute;marrer une recherche</a>
                    <a href="/posts" class="btn ghost">Voir les derni&egrave;res publications</a>
                </div>

                <form class="search-bar" method="GET" action="{{ route('search.index') }}">
                    <input class="search-input js-rotating-placeholder" type="search" name="q" placeholder="Rechercher un artisan, un produit ou une boutique">
                    <button class="search-btn" type="submit">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="m21 21-4.3-4.3M18 10.5a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"></path>
                        </svg>
                        Rechercher
                    </button>
                </form>

                <div class="hero-note">
                    Profils, commerces, produits et activit&eacute; du r&eacute;seau sont pr&eacute;sent&eacute;s dans une seule
                    interface plus claire, pens&eacute;e pour rassurer et mieux convertir.
                </div>

                <div class="hero-metrics">
                    <div class="metric">
                        <strong class="metric-number" data-count="{{ $artisanCount }}">{{ $artisanCount }}</strong>
                        <span>Artisans actifs</span>
                    </div>
                    <div class="metric">
                        <strong class="metric-number" data-count="{{ $productCount }}">{{ $productCount }}</strong>
                        <span>Produits en ligne</span>
                    </div>
                    <div class="metric">
                        <strong class="metric-number" data-count="{{ $postCount }}">{{ $postCount }}</strong>
                        <span>Publications r&eacute;seau</span>
                    </div>
                </div>
            </div>

            <aside class="hero-panel">
                <div class="hero-panel-grid">
                    <div class="hero-panel-card">
                        <strong>{{ number_format($artisanCount) }} artisans</strong>
                        Un annuaire plus lisible pour comparer rapidement profils, sp&eacute;cialit&eacute;s et disponibilit&eacute;s.
                    </div>
                    <div class="hero-panel-card">
                        <strong>{{ number_format($vendorCount) }} vendeurs</strong>
                        Des boutiques mieux pr&eacute;sent&eacute;es pour inspirer confiance et mieux convertir.
                    </div>
                    <div class="hero-panel-card">
                        <strong>{{ number_format($productCount) }} produits</strong>
                        Un catalogue plus net avec prix, stock et provenance clairement visibles.
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="page-intro" data-reveal>
        <div class="section-kicker">Acc&egrave;s rapide</div>
        <div class="section-head">
            <h2 class="section-title">Trois espaces pens&eacute;s pour l&rsquo;action.</h2>
            <div class="count">Simple, clair, efficace</div>
        </div>
        <p>Chaque univers a sa propre hi&eacute;rarchie visuelle pour am&eacute;liorer la lecture, la confiance et la conversion.</p>
    </section>

    <div class="grid cols-3 feature-grid" data-reveal>
        <a href="/artisans" class="card-enhanced">
            <div class="card-header">
                <img src="{{ asset('images/default-avatar.svg') }}" alt="Artisan" class="avatar">
                <div>
                    <h3 class="card-title">Trouver un artisan</h3>
                    <div class="pill">Profils, sp&eacute;cialit&eacute;s, disponibilit&eacute;</div>
                </div>
            </div>
            <p class="item-text">Des fiches plus lisibles pour juger l&rsquo;expertise, la pr&eacute;sentation et la localisation en un coup d&rsquo;oeil.</p>
            <div class="card-actions">
                <span class="btn primary">Explorer l&rsquo;annuaire</span>
            </div>
        </a>

        <a href="/products" class="card-enhanced">
            <div class="card-header">
                <img src="{{ asset('images/default-avatar.svg') }}" alt="Produit" class="avatar">
                <div>
                    <h3 class="card-title">Acheter des produits</h3>
                    <div class="pill">Prix, stock, boutique</div>
                </div>
            </div>
            <p class="item-text">Une structure de catalogue plus professionnelle pour mieux mettre en avant l&rsquo;offre commerciale.</p>
            <div class="card-actions">
                <span class="btn primary">Voir le catalogue</span>
            </div>
        </a>

        <a href="/posts" class="card-enhanced">
            <div class="card-header">
                <img src="{{ asset('images/default-avatar.svg') }}" alt="R&eacute;seau social" class="avatar">
                <div>
                    <h3 class="card-title">Suivre le r&eacute;seau</h3>
                    <div class="pill">Actus, r&eacute;alisations, promotions</div>
                </div>
            </div>
            <p class="item-text">Un feed plus &eacute;ditorial pour donner de la vie &agrave; la plateforme sans perdre la lisibilit&eacute;.</p>
            <div class="card-actions">
                <span class="btn primary">Ouvrir le feed</span>
            </div>
        </a>
    </div>

    <section class="page-intro" data-reveal>
        <div class="section-kicker">S&eacute;lection</div>
        <div class="section-head">
            <h2 class="section-title">Aper&ccedil;u du r&eacute;seau.</h2>
            <div class="count">{{ $featuredArtisans->count() + $featuredVendors->count() + $featuredProducts->count() }} cartes mises en avant</div>
        </div>
        <p>La page d&rsquo;accueil expose d&eacute;sormais de vrais contenus pour renforcer l&rsquo;impression de produit fini.</p>
    </section>

    <div class="showcase-grid" data-reveal>
        @foreach ($featuredArtisans as $artisan)
            <div class="showcase-card">
                <strong>{{ $artisan->name }}</strong>
                <p>{{ $artisan->artisanProfile?->category ?? 'Artisan' }}</p>
                <p class="muted">{{ Str::limit($artisan->artisanProfile?->bio ?? 'Profil en cours de d&eacute;veloppement.', 90) }}</p>
            </div>
        @endforeach
        @foreach ($featuredVendors as $vendor)
            <div class="showcase-card">
                <strong>{{ $vendor->vendorProfile?->shop_name ?? $vendor->name }}</strong>
                <p>Boutique</p>
                <p class="muted">{{ Str::limit($vendor->vendorProfile?->description ?? 'Boutique en cours de pr&eacute;sentation.', 90) }}</p>
            </div>
        @endforeach
        @foreach ($featuredProducts as $product)
            <div class="showcase-card">
                <strong>{{ $product->name }}</strong>
                <p>{{ number_format((float) $product->price, 2) }} DH</p>
                <p class="muted">{{ Str::limit($product->description ?? 'Produit disponible prochainement.', 90) }}</p>
            </div>
        @endforeach
    </div>

    @if ($campaignHighlights->isNotEmpty())
        <section class="page-intro" data-reveal>
            <div class="section-kicker">Mises en avant</div>
            <div class="section-head">
                <h2 class="section-title">Produits, profils et contenus sponsoris&eacute;s par l&rsquo;administration.</h2>
                <div class="count">{{ $campaignHighlights->count() }} campagne(s)</div>
            </div>
            <p>Ces espaces permettent &agrave; l&rsquo;admin de pousser un produit, une publication, une boutique ou un artisan sur la page d&rsquo;accueil.</p>
        </section>

        <div class="grid cols-3 feature-grid" data-reveal>
            @foreach ($campaignHighlights as $highlight)
                <a href="{{ $highlight->display_url }}" class="card-enhanced promo-card">
                    <img src="{{ $highlight->display_media_url }}" alt="{{ $highlight->display_title }}" class="promo-media">
                    <div class="promo-copy">
                        <div class="pill">Sponsorise</div>
                        <h3 class="card-title">{{ $highlight->display_title }}</h3>
                        <p class="item-text">{{ \Illuminate\Support\Str::limit($highlight->display_subtitle, 120) }}</p>
                        <span class="btn primary">{{ $highlight->display_cta_label }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    <div class="stats-band" data-reveal>
        <div class="metric">
            <strong>Professionnel</strong>
            <span>Une identit&eacute; plus premium et plus rassurante</span>
        </div>
        <div class="metric">
            <strong>Dynamique</strong>
            <span>Sections plus vivantes et structure plus fluide</span>
        </div>
        <div class="metric">
            <strong>Responsive</strong>
            <span>Lecture claire sur desktop comme mobile</span>
        </div>
        <div class="metric">
            <strong>Coh&eacute;rent</strong>
            <span>Une seule grammaire visuelle sur tout le site</span>
        </div>
    </div>

    <section class="page-intro" data-reveal>
        <div class="section-kicker">Pourquoi MiabeSiteAB</div>
        <div class="section-head">
            <h2 class="section-title">Une plateforme plus utile qu&rsquo;un simple annuaire.</h2>
            <div class="count">Exp&eacute;rience unifi&eacute;e</div>
        </div>
        <p>Les visiteurs trouvent plus vite les bons profils, les vendeurs pr&eacute;sentent mieux leurs produits et les artisans disposent d&rsquo;un espace plus s&eacute;rieux pour inspirer confiance.</p>
    </section>

    <div class="grid cols-3 feature-grid" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Pr&eacute;sentation plus nette</div>
            <p class="item-text">Des blocs plus lisibles, des cartes mieux hi&eacute;rarchis&eacute;es et une navigation plus claire d&egrave;s l&rsquo;arriv&eacute;e sur le site.</p>
        </div>
        <div class="card-enhanced">
            <div class="item-name">Parcours plus direct</div>
            <p class="item-text">Recherche, contact, panier, favoris et feed s&rsquo;encha&icirc;nent plus naturellement sans perdre l&rsquo;utilisateur.</p>
        </div>
        <div class="card-enhanced">
            <div class="item-name">Image plus professionnelle</div>
            <p class="item-text">Le produit para&icirc;t plus construit, plus fiable et plus cr&eacute;dible pour une vraie mise en ligne ou une d&eacute;mo client.</p>
        </div>
    </div>
@endsection
