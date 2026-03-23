@extends('layouts.app')

@section('content')
    <div class="auth-wrap">
        <section class="auth-panel">
            <div class="section-kicker">V&eacute;rification</div>
            <h1 class="auth-panel-title">Activez votre compte avant d&rsquo;utiliser toutes les fonctionnalit&eacute;s.</h1>
            <p class="auth-panel-copy">La validation de l&rsquo;e-mail permet de s&eacute;curiser les interactions, la messagerie et l&rsquo;activit&eacute; sociale sur la plateforme.</p>

            <div class="auth-points">
                <div class="auth-point">
                    <strong>S&eacute;curit&eacute;</strong>
                    La plateforme limite les faux comptes et les usages abusifs.
                </div>
                <div class="auth-point">
                    <strong>Confiance</strong>
                    Les interactions sensibles sont r&eacute;serv&eacute;es aux comptes confirm&eacute;s.
                </div>
                <div class="auth-point">
                    <strong>Messagerie</strong>
                    Les &eacute;changes directs sont mieux prot&eacute;g&eacute;s apr&egrave;s validation.
                </div>
            </div>
        </section>

        <div class="auth-card">
            <div class="auth-head">
                <h2 class="auth-title">V&eacute;rifier l&rsquo;adresse e-mail</h2>
                <p class="auth-subtitle">Consultez votre bo&icirc;te mail puis cliquez sur le lien de confirmation re&ccedil;u.</p>
            </div>

            <div class="item-text">
                Si vous n&rsquo;avez rien re&ccedil;u, vous pouvez demander un nouvel envoi.
            </div>

            @if (Route::has('verification.send'))
                <form method="POST" action="{{ route('verification.send') }}" class="form" style="margin-top:18px;">
                    @csrf
                    <button class="btn primary" type="submit">Renvoyer l&rsquo;e-mail de v&eacute;rification</button>
                </form>
            @endif

            <div class="divider"></div>

            <div class="auth-foot">
                <span class="muted">Compte d&eacute;j&agrave; valid&eacute; ?</span>
                <a class="link" href="{{ route('account') }}">Aller au compte</a>
            </div>
        </div>
    </div>
@endsection
