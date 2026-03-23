@extends('layouts.app')

@section('content')
    @php($preferences = $user->preferences ?? [])
    @php($role = $user->role?->value ?? $user->role)

    <section class="page-intro" data-reveal>
        <div class="section-kicker">Compte</div>
        <div class="section-head">
            <h1 class="section-title">Un espace personnel plus lisible et plus utile.</h1>
            <div class="count">{{ $user->role?->value ?? $user->role }}</div>
        </div>
        <p>Retrouvez vos informations principales, votre profil m&eacute;tier, vos param&egrave;tres et votre activit&eacute; dans une vue synth&eacute;tique.</p>
    </section>

    <div class="stats-band" data-reveal>
        <div class="metric">
            <strong>{{ $accountStats['posts'] }}</strong>
            <span>Publications</span>
        </div>
        <div class="metric">
            <strong>{{ $accountStats['products'] }}</strong>
            <span>Produits</span>
        </div>
        <div class="metric">
            <strong>{{ $accountStats['bookings_client'] }}</strong>
            <span>Demandes client</span>
        </div>
        <div class="metric">
            <strong>{{ $accountStats['bookings_artisan'] }}</strong>
            <span>Demandes artisan</span>
        </div>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="card-header">
                <img src="{{ $user->display_avatar_url }}" alt="{{ $user->name }}" class="avatar avatar-lg">
                <div>
                    <h2 class="card-title">{{ $user->name }}</h2>
                    <div class="pill">{{ $user->role?->value ?? $user->role }}</div>
                </div>
            </div>
            <div class="item-text">
                <div><span class="muted">Email :</span> {{ $user->email }}</div>
                <div><span class="muted">T&eacute;l&eacute;phone :</span> {{ $user->phone ?? 'Non renseign&eacute;' }}</div>
                <div><span class="muted">Adresse :</span> {{ $profile?->address ?? 'Non renseign&eacute;e' }}</div>
            </div>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Profil m&eacute;tier</div>
            <div class="item-text">
                @if ($user->artisanProfile)
                    <div><span class="muted">Cat&eacute;gorie :</span> {{ $user->artisanProfile->category ?? 'Non renseign&eacute;e' }}</div>
                    <div><span class="muted">Bio :</span> {{ $user->artisanProfile->bio ?? 'Aucune bio' }}</div>
                @elseif ($user->vendorProfile)
                    <div><span class="muted">Boutique :</span> {{ $user->vendorProfile->shop_name ?? 'Non renseign&eacute;e' }}</div>
                    <div><span class="muted">Description :</span> {{ $user->vendorProfile->description ?? 'Aucune description' }}</div>
                @else
                    <div><span class="muted">Profil :</span> Espace client actif</div>
                @endif
            </div>
        </div>
    </div>

    <div class="card-enhanced list" data-reveal>
        <div class="item-name">Photo de profil</div>
        <p class="item-text">Ajoutez une photo visible sur votre profil, dans la messagerie et sur vos publications.</p>
        <form method="POST" action="{{ route('account.avatar') }}" enctype="multipart/form-data" class="form">
            @csrf
            <div class="field">
                <label class="label" for="avatar">Photo</label>
                <input class="input" id="avatar" name="avatar" type="file" accept="image/*" required>
                @error('avatar') <div class="error">{{ $message }}</div> @enderror
            </div>
            <button class="btn primary" type="submit">Mettre &agrave; jour la photo</button>
        </form>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Param&egrave;tres du profil</div>
            <p class="item-text">Modifiez vos informations principales sans quitter votre page profil.</p>
            <form method="POST" action="{{ route('account.profile') }}" class="form" style="margin-top: 18px;">
                @csrf
                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="name">Nom complet</label>
                        <input class="input" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="phone">T&eacute;l&eacute;phone</label>
                        <input class="input" id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}">
                        @error('phone') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>
                <button class="btn primary" type="submit">Enregistrer le profil</button>
            </form>
        </div>

        <div class="card-enhanced">
            <div class="item-name">S&eacute;curit&eacute;</div>
            <p class="item-text">Changez votre mot de passe directement depuis l&rsquo;espace compte.</p>
            <form method="POST" action="{{ route('account.password') }}" class="form" style="margin-top: 18px;">
                @csrf
                <div class="field">
                    <label class="label" for="current_password">Mot de passe actuel</label>
                    <input class="input" id="current_password" name="current_password" type="password" required>
                    @error('current_password') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="password">Nouveau mot de passe</label>
                        <input class="input" id="password" name="password" type="password" required>
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="password_confirmation">Confirmation</label>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                </div>
                <button class="btn ghost" type="submit">Mettre &agrave; jour le mot de passe</button>
            </form>
        </div>
    </div>

    <div class="card-enhanced list" data-reveal>
        <div class="item-name">Param&egrave;tres et pr&eacute;f&eacute;rences</div>
        <p class="item-text">Centralisez ici vos options de notifications, de visibilit&eacute; et de communication.</p>
        <form method="POST" action="{{ route('account.preferences') }}" class="form" style="margin-top: 18px;">
            @csrf
            <div class="preference-grid">
                <label class="preference-item">
                    <input type="checkbox" name="notify_likes" value="1" @checked(old('notify_likes', $preferences['notify_likes'] ?? true))>
                    <span>
                        <strong>Likes</strong>
                        <small>Recevoir une notification quand une publication est aim&eacute;e.</small>
                    </span>
                </label>
                <label class="preference-item">
                    <input type="checkbox" name="notify_comments" value="1" @checked(old('notify_comments', $preferences['notify_comments'] ?? true))>
                    <span>
                        <strong>Commentaires</strong>
                        <small>Suivre les nouveaux commentaires sur vos publications.</small>
                    </span>
                </label>
                <label class="preference-item">
                    <input type="checkbox" name="notify_messages" value="1" @checked(old('notify_messages', $preferences['notify_messages'] ?? true))>
                    <span>
                        <strong>Messages</strong>
                        <small>&Ecirc;tre alert&eacute; lors d&rsquo;une nouvelle discussion ou r&eacute;ponse.</small>
                    </span>
                </label>
                <label class="preference-item">
                    <input type="checkbox" name="notify_bookings" value="1" @checked(old('notify_bookings', $preferences['notify_bookings'] ?? true))>
                    <span>
                        <strong>Demandes de devis</strong>
                        <small>Recevoir les demandes de service et mises &agrave; jour de booking.</small>
                    </span>
                </label>
                <label class="preference-item">
                    <input type="checkbox" name="notify_orders" value="1" @checked(old('notify_orders', $preferences['notify_orders'] ?? true))>
                    <span>
                        <strong>Commandes</strong>
                        <small>Suivre les commandes, validations et activit&eacute; commerciale.</small>
                    </span>
                </label>
                <label class="preference-item">
                    <input type="checkbox" name="newsletter" value="1" @checked(old('newsletter', $preferences['newsletter'] ?? false))>
                    <span>
                        <strong>Actualit&eacute;s produit</strong>
                        <small>Recevoir les nouveaut&eacute;s, conseils et annonces de la plateforme.</small>
                    </span>
                </label>
            </div>

            <div class="grid cols-2" style="margin-top: 20px;">
                <div class="field">
                    <label class="label" for="profile_visibility">Visibilit&eacute; du profil</label>
                    <select class="input" id="profile_visibility" name="profile_visibility">
                        <option value="public" @selected(old('profile_visibility', $preferences['profile_visibility'] ?? 'public') === 'public')>Public</option>
                        <option value="private" @selected(old('profile_visibility', $preferences['profile_visibility'] ?? 'public') === 'private')>Priv&eacute;</option>
                    </select>
                    @error('profile_visibility') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="settings-note">
                    <div>
                        <strong>Conseil</strong>
                        <p>Le profil public facilite les contacts, les devis et la d&eacute;couverte de vos produits ou services.</p>
                    </div>
                </div>
            </div>

            <button class="btn primary" type="submit">Enregistrer les param&egrave;tres</button>
        </form>
    </div>

    <div class="grid cols-2 list" data-reveal>
        <div class="card-enhanced">
            <div class="item-name">Historique des commandes</div>
            <div class="comment-list" style="margin-top: 16px;">
                @forelse ($orders as $order)
                    <div class="comment-item">
                        <div class="item-meta">Commande #{{ $order->id }} &bull; {{ $order->created_at?->diffForHumans() }}</div>
                        <div class="item-text" style="margin-top: 4px;">
                            Total : {{ number_format((float) $order->total, 2) }} DH
                            <br>
                            Statut : {{ $order->status?->value ?? $order->status }}
                            <br>
                            Articles : {{ $order->items->count() }}
                        </div>
                    </div>
                @empty
                    <div class="item-text">Aucune commande pour le moment.</div>
                @endforelse
            </div>
        </div>

        <div class="card-enhanced">
            <div class="item-name">Ventes et demandes associ&eacute;es</div>
            <div class="comment-list" style="margin-top: 16px;">
                @forelse ($vendorSales as $sale)
                    <div class="comment-item">
                        <div class="item-meta">{{ $sale->order?->client?->name ?? 'Client' }} &bull; {{ $sale->created_at?->diffForHumans() }}</div>
                        <div class="item-text" style="margin-top: 4px;">
                            Produit : {{ $sale->product?->name ?? 'Produit' }}
                            <br>
                            Quantit&eacute; : {{ $sale->quantity }}
                            <br>
                            Total ligne : {{ number_format((float) $sale->line_total, 2) }} DH
                        </div>
                    </div>
                @empty
                    <div class="item-text">Aucune vente enregistr&eacute;e pour le moment.</div>
                @endforelse
            </div>
        </div>
    </div>

    @if (in_array($role, ['artisan', 'vendor'], true))
        <div class="grid cols-2 list" data-reveal>
            <div class="card-enhanced">
                <div class="item-name">Demander une mise en avant</div>
                <p class="item-text">Envoyez une demande publicitaire &agrave; l&rsquo;administrateur pour mettre en avant votre profil, un produit ou une publication.</p>
                <form method="POST" action="{{ route('account.promotion-requests.store') }}" class="form" style="margin-top: 18px;">
                    @csrf
                    <div class="grid cols-2">
                        <div class="field">
                            <label class="label" for="target_type">Cible</label>
                            <select class="input" id="target_type" name="target_type" required>
                                <option value="profile">Mon profil</option>
                                @if ($role === 'vendor')
                                    <option value="product">Un produit</option>
                                @endif
                                <option value="post">Une publication</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="label" for="target_id">ID du contenu</label>
                            <input class="input" id="target_id" name="target_id" type="number" min="1" placeholder="Laisser vide pour le profil">
                        </div>
                    </div>
                    <div class="field">
                        <label class="label" for="promotion_title">Titre de campagne</label>
                        <input class="input" id="promotion_title" name="title" type="text" required>
                    </div>
                    <div class="field">
                        <label class="label" for="promotion_description">Description</label>
                        <textarea class="textarea" id="promotion_description" name="description" required placeholder="Expliquez ce que vous souhaitez mettre en avant et pourquoi."></textarea>
                    </div>
                    <div class="grid cols-2">
                        <div class="field">
                            <label class="label" for="promotion_media_url">Visuel souhait&eacute; (optionnel)</label>
                            <input class="input" id="promotion_media_url" name="media_url" type="text" placeholder="/storage/... ou URL">
                        </div>
                        <div class="field">
                            <label class="label" for="promotion_cta_label">Texte du bouton (optionnel)</label>
                            <input class="input" id="promotion_cta_label" name="cta_label" type="text" placeholder="Voir le produit">
                        </div>
                    </div>
                    <div class="settings-note">
                        <div>
                            <strong>Rep&egrave;res rapides</strong>
                            @if ($role === 'vendor')
                                <p>Produits: @forelse ($promotionProducts as $product)<span>#{{ $product->id }} {{ $product->name }}</span>@if (! $loop->last), @endif @empty aucun produit actif @endforelse</p>
                            @endif
                            <p>Publications: @forelse ($promotionPosts as $post)<span>#{{ $post->id }}</span>@if (! $loop->last), @endif @empty aucune publication @endforelse</p>
                        </div>
                    </div>
                    <button class="btn primary" type="submit">Envoyer &agrave; l&rsquo;admin</button>
                </form>
            </div>

            <div class="card-enhanced">
                <div class="item-name">Mes demandes de mise en avant</div>
                <div class="admin-list" style="margin-top: 16px;">
                    @forelse ($promotionRequests as $promotionRequest)
                        <div class="admin-list-item">
                            <div>
                                <strong>{{ $promotionRequest->title }}</strong>
                                <div class="item-meta">{{ ucfirst($promotionRequest->target_type) }} &bull; {{ $promotionRequest->created_at?->diffForHumans() }}</div>
                                <div class="item-text">{{ \Illuminate\Support\Str::limit($promotionRequest->description, 110) }}</div>
                                @if ($promotionRequest->admin_note)
                                    <div class="item-meta" style="margin-top: 6px;">Note admin : {{ $promotionRequest->admin_note }}</div>
                                @endif
                            </div>
                            <span class="pill">{{ ucfirst($promotionRequest->status) }}</span>
                        </div>
                    @empty
                        <div class="item-text">Aucune demande envoy&eacute;e pour le moment.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
@endsection
