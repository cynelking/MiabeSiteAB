@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Administration</div>
        <div class="section-head">
            <h1 class="section-title">R&eacute;gie publicitaire et mises en avant</h1>
            <div class="count">{{ $highlights->total() }} campagne(s)</div>
        </div>
        <p>Mettez en avant des produits, des publications, des artisans ou des vendeurs sur la page d&rsquo;accueil avec une carte premium.</p>
    </section>

    <div class="admin-nav" data-reveal>
        <a class="btn ghost" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn ghost" href="{{ route('admin.users.index') }}">Utilisateurs</a>
        <a class="btn ghost" href="{{ route('admin.content.index') }}">Contenus</a>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Demandes re&ccedil;ues</div>
            <div class="admin-list" style="margin-top: 16px;">
                @foreach ($promotionRequests as $promotionRequest)
                    <form method="POST" action="{{ route('admin.promotion-requests.update', $promotionRequest) }}" class="admin-list-item admin-inline-form">
                        @csrf
                        <div>
                            <strong>{{ $promotionRequest->title }}</strong>
                            <div class="item-meta">{{ $promotionRequest->user?->name ?? 'Utilisateur' }} &bull; {{ ucfirst($promotionRequest->target_type) }} &bull; {{ $promotionRequest->created_at?->diffForHumans() }}</div>
                            <div class="item-text">{{ $promotionRequest->description }}</div>
                            @if ($promotionRequest->approvedHighlight)
                                <div class="item-meta" style="margin-top: 6px;">Mise en avant cr&eacute;&eacute;e : #{{ $promotionRequest->approvedHighlight->id }}</div>
                            @endif
                        </div>
                        <select class="input" name="status">
                            @foreach (['pending', 'approved', 'rejected'] as $status)
                                <option value="{{ $status }}" @selected($promotionRequest->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <textarea class="textarea admin-note" name="admin_note" placeholder="Note pour le demandeur">{{ $promotionRequest->admin_note }}</textarea>
                        <button class="btn primary" type="submit">Traiter</button>
                    </form>
                @endforeach
            </div>
            {{ $promotionRequests->links() }}
        </div>

        <div class="card-enhanced">
            <div class="item-name">Nouvelle mise en avant</div>
            <form method="POST" action="{{ route('admin.highlights.store') }}" class="form" style="margin-top: 18px;">
                @csrf
                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="target_type">Type</label>
                        <select class="input" id="target_type" name="target_type" required>
                            <option value="product">Produit</option>
                            <option value="post">Publication</option>
                            <option value="artisan">Artisan</option>
                            <option value="vendor">Vendeur</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="label" for="target_id">ID cible</label>
                        <input class="input" id="target_id" name="target_id" type="number" min="1" required>
                    </div>
                </div>
                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="title">Titre</label>
                        <input class="input" id="title" name="title" type="text">
                    </div>
                    <div class="field">
                        <label class="label" for="cta_label">CTA</label>
                        <input class="input" id="cta_label" name="cta_label" type="text" placeholder="Voir le produit">
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="subtitle">Sous-titre</label>
                    <input class="input" id="subtitle" name="subtitle" type="text">
                </div>
                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="media_url">Image/vid&eacute;o personnalis&eacute;e</label>
                        <input class="input" id="media_url" name="media_url" type="text" placeholder="storage/highlights/visuel.jpg">
                    </div>
                    <div class="field">
                        <label class="label" for="priority">Priorit&eacute;</label>
                        <input class="input" id="priority" name="priority" type="number" min="1" value="100">
                    </div>
                </div>
                <label class="preference-item compact">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>
                        <strong>Activer maintenant</strong>
                        <small>Publier cette mise en avant sur la home.</small>
                    </span>
                </label>
                <button class="btn primary" type="submit">Cr&eacute;er la campagne</button>
            </form>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Raccourcis de s&eacute;lection</div>
            <div class="admin-selection">
                <div>
                    <strong>Produits</strong>
                    @foreach ($products as $product)
                        <div class="item-meta">#{{ $product->id }} &bull; {{ $product->name }}</div>
                    @endforeach
                </div>
                <div>
                    <strong>Publications</strong>
                    @foreach ($posts as $post)
                        <div class="item-meta">#{{ $post->id }} &bull; {{ \Illuminate\Support\Str::limit($post->caption ?? 'Publication', 42) }}</div>
                    @endforeach
                </div>
                <div>
                    <strong>Artisans</strong>
                    @foreach ($artisans as $artisan)
                        <div class="item-meta">#{{ $artisan->id }} &bull; {{ $artisan->name }}</div>
                    @endforeach
                </div>
                <div>
                    <strong>Vendeurs</strong>
                    @foreach ($vendors as $vendor)
                        <div class="item-meta">#{{ $vendor->id }} &bull; {{ $vendor->name }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="grid cols-2 list" data-reveal>
        @foreach ($highlights as $highlight)
            <div class="card-enhanced">
                <img src="{{ $highlight->display_media_url }}" alt="{{ $highlight->display_title }}" class="promo-media" style="margin-bottom: 16px;">
                <form method="POST" action="{{ route('admin.highlights.update', $highlight) }}" class="form">
                    @csrf
                    <div class="field">
                        <label class="label">Titre</label>
                        <input class="input" name="title" type="text" value="{{ $highlight->title }}">
                    </div>
                    <div class="field">
                        <label class="label">Sous-titre</label>
                        <input class="input" name="subtitle" type="text" value="{{ $highlight->subtitle }}">
                    </div>
                    <div class="grid cols-2">
                        <div class="field">
                            <label class="label">CTA</label>
                            <input class="input" name="cta_label" type="text" value="{{ $highlight->cta_label }}">
                        </div>
                        <div class="field">
                            <label class="label">Priorit&eacute;</label>
                            <input class="input" name="priority" type="number" min="1" value="{{ $highlight->priority }}">
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">Visuel personnalis&eacute;</label>
                        <input class="input" name="media_url" type="text" value="{{ $highlight->media_url }}">
                    </div>
                    <label class="preference-item compact">
                        <input type="checkbox" name="is_active" value="1" @checked($highlight->is_active)>
                        <span>
                            <strong>{{ $highlight->is_active ? 'Active' : 'Inactive' }}</strong>
                            <small>{{ $highlight->display_title }}</small>
                        </span>
                    </label>
                    <div class="card-actions">
                        <button class="btn primary" type="submit">Mettre &agrave; jour</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.highlights.destroy', $highlight) }}" style="margin-top: 12px;">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">Supprimer</button>
                </form>
            </div>
        @endforeach
    </div>

    {{ $highlights->links() }}
@endsection
