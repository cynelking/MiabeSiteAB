@extends('layouts.app')

@section('content')
    <section class="page-intro" data-reveal>
        <div class="section-kicker">Administration</div>
        <div class="section-head">
            <h1 class="section-title">Gestion des utilisateurs</h1>
            <div class="count">{{ $users->total() }} compte(s)</div>
        </div>
        <p>L&rsquo;admin peut changer les r&ocirc;les et suspendre les comptes sans supprimer l&rsquo;historique applicatif.</p>
    </section>

    <div class="admin-nav" data-reveal>
        <a class="btn ghost" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn ghost" href="{{ route('admin.content.index') }}">Contenus</a>
        <a class="btn ghost" href="{{ route('admin.highlights.index') }}">Publicit&eacute;s</a>
    </div>

    <div class="card-enhanced" data-reveal>
        <div class="admin-table">
            <div class="admin-row admin-row-head">
                <div>Utilisateur</div>
                <div>R&ocirc;le</div>
                <div>Statut</div>
                <div>Action</div>
            </div>
            @foreach ($users as $user)
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="admin-row">
                    @csrf
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <div class="item-meta">{{ $user->email }}</div>
                    </div>
                    <div>
                        <select class="input" name="role">
                            @foreach (['client', 'artisan', 'vendor', 'admin'] as $role)
                                <option value="{{ $role }}" @selected(($user->role?->value ?? $user->role) === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="preference-item compact">
                            <input type="checkbox" name="is_suspended" value="1" @checked($user->is_suspended)>
                            <span>
                                <strong>{{ $user->is_suspended ? 'Suspendu' : 'Actif' }}</strong>
                                <small>Bloquer ce compte.</small>
                            </span>
                        </label>
                    </div>
                    <div>
                        @if (auth()->id() !== $user->id)
                            <button class="btn primary" type="submit">Enregistrer</button>
                        @else
                            <span class="pill">Compte courant</span>
                        @endif
                    </div>
                </form>
            @endforeach
        </div>
    </div>

    {{ $users->links() }}
@endsection
