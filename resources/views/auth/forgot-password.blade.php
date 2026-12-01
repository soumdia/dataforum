@extends('layouts.app')

@section('title', 'Réinitialisation du mot de passe — Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="auth-title">
        <div class="auth-card">
            <p class="eyebrow">Sécurité du compte</p>
            <h1 id="auth-title">Mot de passe oublié ?</h1>
            <p class="auth-intro">Saisissez l’adresse e-mail de votre compte. Nous vous enverrons un lien de réinitialisation.</p>

            @if (session('status'))
                <p class="auth-notice" role="status">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                @csrf
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email') <p class="auth-error">{{ $message }}</p> @enderror
                <button class="button button-primary auth-submit" type="submit">Envoyer le lien</button>
            </form>
            <p class="auth-links"><a href="{{ route('login') }}">Retour à la connexion</a></p>
        </div>
    </section>
@endsection
