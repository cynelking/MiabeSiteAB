@extends('layouts.app')

@section('content')
    <section class="page-intro social-hero">
        <div class="section-kicker">R&eacute;seau social</div>
        <div class="section-head">
            <h1 class="section-title">Un fil d&rsquo;actualit&eacute; plus vivant, avec interactions et partage.</h1>
            <div class="count">{{ $posts->total() }} post(s)</div>
        </div>
        <p>Les clients peuvent maintenant aimer, commenter, mettre en favori et partager les publications des artisans et vendeurs.</p>
    </section>

    @php
        $role = auth()->check() ? (auth()->user()->role?->value ?? auth()->user()->role) : null;
        $canPublish = in_array($role, ['artisan', 'vendor', 'admin'], true);
    @endphp

    <div class="social-layout">
        <aside class="social-sidebar">
            @if (auth()->check() && $canPublish)
                <div class="card composer-card">
                    <div class="card-inner">
                        <div class="item-name">Publier une actualit&eacute;</div>
                        <p class="item-text composer-copy">Ajoutez un message, une photo ou une vid&eacute;o pour alimenter votre visibilit&eacute; et vos &eacute;changes avec le r&eacute;seau.</p>

                        <form class="form" method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="field">
                                <label class="label" for="caption">Texte</label>
                                <textarea class="input textarea" id="caption" name="caption" placeholder="Partager une nouveaut&eacute;, une r&eacute;alisation ou une promotion...">{{ old('caption') }}</textarea>
                                @error('caption')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="label" for="media">Photo ou vid&eacute;o</label>
                                <input class="input" id="media" name="media" type="file" accept="image/*,video/*">
                                @error('media')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <button class="btn primary" type="submit">Publier</button>
                        </form>
                    </div>
                </div>
            @elseif (auth()->check() && ! $canPublish)
                <div class="item">
                    Vous ne pouvez pas publier, mais vous pouvez interagir avec les publications du r&eacute;seau.
                </div>
            @else
                <div class="item">
                    <a class="link" href="{{ route('login') }}">Connectez-vous</a> pour interagir avec les publications.
                </div>
            @endif

            <div class="feature-card">
                <h3>Fonctionnalit&eacute;s activ&eacute;es</h3>
                <p>Like, favori, commentaire, partage et messagerie sont disponibles pour les utilisateurs connect&eacute;s.</p>
            </div>
        </aside>

        <div class="social-feed">
            @forelse ($posts as $post)
                @php
                    $liked = auth()->check() ? $post->likes->contains('user_id', auth()->id()) : false;
                    $favorited = auth()->check() ? $post->favorites->contains('user_id', auth()->id()) : false;
                    $shareTarget = $post->originalPost ?? $post;
                @endphp
                <article class="card-enhanced social-post">
                    <div class="social-post-head">
                        <div class="card-header">
                            <img src="{{ $post->author?->display_avatar_url ?? asset('images/default-avatar.svg') }}" alt="{{ $post->author?->name ?? 'Utilisateur' }}" class="avatar">
                            <div class="flex-1 min-w-0">
                                <div class="card-title">{{ $post->author?->name ?? 'Utilisateur' }}</div>
                                <div class="item-meta">{{ $post->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>

                        <span class="pill">
                            {{ ($shareTarget->media_type?->value ?? $shareTarget->media_type) === 'video' ? 'Vid&eacute;o' : 'Publication' }}
                        </span>
                    </div>

                    @if ($post->shared_post_id && $post->originalPost)
                        <div class="shared-post-banner">
                            <strong>{{ $post->author?->name ?? 'Utilisateur' }}</strong> a partag&eacute; une publication de
                            <strong>{{ $post->originalPost->author?->name ?? 'Utilisateur' }}</strong>.
                        </div>
                    @endif

                    @if ($post->caption)
                        <div class="item-text social-caption">{{ $post->caption }}</div>
                    @endif

                    @if ($shareTarget->caption && $post->shared_post_id)
                        <div class="shared-post-body">
                            <div class="item-meta">{{ $shareTarget->author?->name ?? 'Utilisateur' }}</div>
                            <div class="item-text" style="margin-top: 6px;">{{ $shareTarget->caption }}</div>
                        </div>
                    @endif

                    @if ($shareTarget->display_media_url)
                        @php
                            $type = $shareTarget->media_type?->value ?? $shareTarget->media_type;
                        @endphp
                        @if ($type === 'image')
                            <img class="post-media social-media-frame" src="{{ $shareTarget->display_media_url }}" alt="M&eacute;dia du post" loading="lazy">
                        @elseif ($type === 'video')
                            <video class="post-media social-media-frame" controls preload="metadata">
                                <source src="{{ $shareTarget->display_media_url }}" type="video/mp4">
                            </video>
                        @endif
                    @endif

                    <div class="social-stats">
                        <span>{{ $post->likes_count }} j&rsquo;aime</span>
                        <span>{{ $post->comments_count }} commentaire(s)</span>
                        <span>{{ $post->favorites_count }} favori(s)</span>
                    </div>

                    @auth
                        <div class="social-actions">
                            <form method="POST" action="{{ $liked ? route('posts.unlike', $post) : route('posts.like', $post) }}">
                                @csrf
                                @if ($liked)
                                    @method('DELETE')
                                @endif
                                <button class="btn ghost small" type="submit">{{ $liked ? 'Retirer le like' : 'Liker' }}</button>
                            </form>

                            <form method="POST" action="{{ $favorited ? route('posts.unfavorite', $post) : route('posts.favorite', $post) }}">
                                @csrf
                                @if ($favorited)
                                    @method('DELETE')
                                @endif
                                <button class="btn ghost small" type="submit">{{ $favorited ? 'Retirer des favoris' : 'Mettre en favori' }}</button>
                            </form>

                            <details class="social-share">
                                <summary class="btn ghost small">Partager</summary>
                                <form method="POST" action="{{ route('posts.share', $post) }}" class="form social-share-form">
                                    @csrf
                                    <textarea class="input textarea" name="caption" rows="3" placeholder="Ajouter un commentaire au partage..."></textarea>
                                    <button class="btn primary small" type="submit">Publier le partage</button>
                                </form>
                            </details>

                            @if ($post->user_id === auth()->id())
                                <form method="POST" action="{{ route('posts.destroy', $post) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger small" type="submit">Supprimer</button>
                                </form>
                            @endif
                        </div>

                        <div class="social-comments">
                            <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="form">
                                @csrf
                                <div class="field">
                                    <label class="label" for="comment-{{ $post->id }}">Commenter</label>
                                    <textarea class="input textarea" id="comment-{{ $post->id }}" name="body" rows="3" placeholder="Ecrire un commentaire..."></textarea>
                                </div>
                                <button class="btn primary small" type="submit">Publier le commentaire</button>
                            </form>

                            @if ($post->comments->isNotEmpty())
                                <div class="comment-list">
                                    @foreach ($post->comments->take(4) as $comment)
                                        <div class="comment-item">
                                            <div class="item-meta">{{ $comment->user?->name ?? 'Utilisateur' }} &bull; {{ $comment->created_at?->diffForHumans() }}</div>
                                            <div class="item-text" style="margin-top: 4px;">{{ $comment->body }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="item">
                            <a class="link" href="{{ route('login') }}">Connectez-vous</a> pour interagir avec cette publication.
                        </div>
                    @endauth
                </article>
            @empty
                <div class="card-enhanced empty-state">
                    <h3 class="card-title">Aucun post pour le moment</h3>
                    <p class="item-text">Le flux s&rsquo;affichera ici d&egrave;s les premi&egrave;res publications.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{ $posts->links() }}
@endsection
