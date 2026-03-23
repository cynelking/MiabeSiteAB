@extends('layouts.app')

@section('content')
    <div class="auth-wrap">
        <section class="auth-panel">
            <div class="section-kicker">Inscription</div>
            <h1 class="auth-panel-title">Cr&eacute;ez un compte qui donne confiance d&egrave;s le premier regard.</h1>
            <p class="auth-panel-copy">La nouvelle structure visuelle valorise mieux votre profil, votre boutique ou votre r&ocirc;le sur la plateforme.</p>

            <div class="auth-points">
                <div class="auth-point">
                    <strong>Clients</strong>
                    Recherchez, comparez et gardez une vue plus claire sur vos futurs contacts.
                </div>
                <div class="auth-point">
                    <strong>Artisans</strong>
                    Mettez en avant vos comp&eacute;tences, votre cat&eacute;gorie et votre zone d&rsquo;intervention.
                </div>
                <div class="auth-point">
                    <strong>Vendeurs</strong>
                    Donnez plus de poids &agrave; votre boutique et &agrave; vos produits d&egrave;s l&rsquo;inscription.
                </div>
            </div>
        </section>

        <div class="auth-card">
            <div class="auth-head">
                <h2 class="auth-title">Cr&eacute;er un compte</h2>
                <p class="auth-subtitle">Compl&eacute;tez les informations essentielles pour d&eacute;marrer.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="form">
                @csrf

                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="name">Nom complet *</label>
                        <input class="input" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Jean Dupont">
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="phone">T&eacute;l&eacute;phone</label>
                        <input class="input" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+212 6 XX XX XX XX">
                        @error('phone') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="email">E-mail *</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@exemple.com">
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="grid cols-2">
                    <div class="field">
                        <label class="label" for="password">Mot de passe *</label>
                        <input class="input" id="password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimum 8 caract&egrave;res">
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="password_confirmation">Confirmation *</label>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="R&eacute;p&eacute;tez le mot de passe">
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="role">Votre r&ocirc;le *</label>
                    <select class="input" id="role" name="role" required onchange="toggleRoleFields(this.value)">
                        <option value="">Choisir votre r&ocirc;le</option>
                        <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client</option>
                        <option value="artisan" {{ old('role') == 'artisan' ? 'selected' : '' }}>Artisan</option>
                        <option value="vendor" {{ old('role') == 'vendor' ? 'selected' : '' }}>Vendeur</option>
                    </select>
                    @error('role') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div id="client-fields" class="role-fields">
                    <div class="field">
                        <label class="label" for="address">Adresse</label>
                        <input class="input" id="address" name="address" type="text" value="{{ old('address') }}" placeholder="Votre adresse">
                        @error('address') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div id="artisan-fields" class="role-fields" style="display:none;">
                    <div class="field">
                        <label class="label" for="category">Cat&eacute;gorie principale</label>
                        <input class="input" id="category" name="category" type="text" value="{{ old('category') }}" placeholder="Plombier, electricien, menuisier...">
                        @error('category') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="bio">Bio courte</label>
                        <textarea class="input textarea" id="bio" name="bio" maxlength="160" rows="3" placeholder="Experience, specialites, zone d'intervention...">{{ old('bio') }}</textarea>
                        @error('bio') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="skills">Comp&eacute;tences</label>
                        <input class="input" id="skills" name="skills" type="text" value="{{ old('skills') }}" placeholder="Plomberie, chauffage, renovation">
                        @error('skills') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div id="vendor-fields" class="role-fields" style="display:none;">
                    <div class="field">
                        <label class="label" for="shop_name">Nom de la boutique *</label>
                        <input class="input" id="shop_name" name="shop_name" type="text" value="{{ old('shop_name') }}" placeholder="Maison Atelier">
                        @error('shop_name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="shop_description">Description de la boutique</label>
                        <textarea class="input textarea" id="shop_description" name="description" rows="3" placeholder="Produits proposes, horaires, avantages...">{{ old('description') }}</textarea>
                        @error('description') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button class="btn primary" type="submit">Cr&eacute;er mon compte</button>
            </form>

            <div class="divider"></div>

            <button type="button" class="btn ghost">Continuer avec Google</button>

            <div class="auth-foot">
                <span class="muted">D&eacute;j&agrave; inscrit ?</span>
                <a class="link" href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
    </div>

    <script>
        function toggleRoleFields(role) {
            const clientFields = document.getElementById('client-fields');
            const artisanFields = document.getElementById('artisan-fields');
            const vendorFields = document.getElementById('vendor-fields');
            const shopName = document.getElementById('shop_name');

            clientFields.style.display = role ? 'block' : 'none';
            artisanFields.style.display = role === 'artisan' ? 'block' : 'none';
            vendorFields.style.display = role === 'vendor' ? 'block' : 'none';
            shopName.required = role === 'vendor';
        }

        toggleRoleFields(document.getElementById('role').value);
    </script>
@endsection
