@extends('layouts.app')

@section('title', 'Connexion — Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="auth-title">
        <div class="auth-card">
            <p class="eyebrow">Espace membre</p>
            <h1 id="auth-title">Se connecter</h1>
            <p class="auth-intro">Connectez-vous pour retrouver les ressources de Data Forum.</p>

            @if (session('status'))
                <p class="auth-notice" role="status">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                @csrf
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password') <p class="auth-error">{{ $message }}</p> @enderror

                <label class="auth-checkbox" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    <span>Rester connecté</span>
                </label>

                <button class="button button-primary auth-submit" type="submit">Se connecter</button>
            </form>

            <p class="auth-links"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
            <p class="auth-links">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
        </div>
    </section>
@endsection
