@extends('layouts.app')

@section('content')
    <div class="auth-wrap">
        <section class="auth-panel">
            <div class="section-kicker">Connexion</div>
            <h1 class="auth-panel-title">Entrez dans un espace plus clair, plus fiable et plus professionnel.</h1>
            <p class="auth-panel-copy">Retrouvez vos publications, votre activit&eacute; et vos contacts dans une interface modernis&eacute;e et mieux structur&eacute;e.</p>

            <div class="auth-points">
                <div class="auth-point">
                    <strong>Navigation simplifi&eacute;e</strong>
                    Acc&eacute;dez plus vite aux artisans, produits, boutiques et publications.
                </div>
                <div class="auth-point">
                    <strong>Image de marque plus forte</strong>
                    Votre espace para&icirc;t plus s&eacute;rieux d&egrave;s la premi&egrave;re interaction.
                </div>
                <div class="auth-point">
                    <strong>Exp&eacute;rience homog&egrave;ne</strong>
                    Le design reste coh&eacute;rent sur tout le parcours utilisateur.
                </div>
            </div>
        </section>

        <div class="auth-card">
            <div class="auth-head">
                <h2 class="auth-title">Connexion</h2>
                <p class="auth-subtitle">Identifiez-vous pour retrouver votre compte MiabeSiteAB et acc&eacute;der &agrave; un espace plus s&ucirc;r.</p>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="link">Mot de passe oubli&eacute; ?</a>
            @endif

            <form method="POST" action="{{ route('login') }}" class="form">
                @csrf
                <div class="field">
                    <label class="label" for="email">Adresse e-mail</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@exemple.com">
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label class="label" for="password">Mot de passe</label>
                    <input class="input" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Saisissez votre mot de passe">
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <label class="field">
                    <span class="label">Session</span>
                    <span class="muted"><input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> Se souvenir de moi</span>
                </label>

                <button class="btn primary" type="submit">Se connecter</button>
            </form>

            <div class="divider"></div>

            <button class="btn ghost" type="button">Continuer avec Google</button>

            <div class="auth-foot">
                <span class="muted">Pas encore de compte ?</span>
                <a class="link" href="{{ route('register') }}">Cr&eacute;er un compte</a>
            </div>
        </div>
    </div>
@endsection
