@extends('layouts.app')

@section('title', 'Inscription — Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="auth-title">
        <div class="auth-card">
            <p class="eyebrow">Rejoindre la communauté</p>
            <h1 id="auth-title">Créer un compte</h1>
            <p class="auth-intro">Les comptes sont vérifiés par l’équipe avant l’accès aux ressources membres.</p>

            <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                @csrf
                <label for="name">Nom complet</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="status">Votre statut</label>
                <select id="status" name="status" required>
                    <option value="">Choisir un statut</option>
                    <option value="etudiant" @selected(old('status') === 'etudiant')>Étudiant·e</option>
                    <option value="professionnel" @selected(old('status') === 'professionnel')>Professionnel·le</option>
                    <option value="enseignant" @selected(old('status') === 'enseignant')>Enseignant·e</option>
                </select>
                @error('status') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="organization">Établissement ou entreprise</label>
                <input id="organization" name="organization" type="text" value="{{ old('organization') }}" autocomplete="organization" required>
                @error('organization') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="motivation">En une phrase, pourquoi souhaitez-vous rejoindre Data Forum ?</label>
                <textarea id="motivation" name="motivation" rows="3" maxlength="500" required>{{ old('motivation') }}</textarea>
                @error('motivation') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                @error('password') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>

                <button class="button button-primary auth-submit" type="submit">Envoyer ma demande</button>
            </form>

            <p class="auth-links">Déjà membre ? <a href="{{ route('login') }}">Se connecter</a></p>
        </div>
    </section>
@endsection
