@extends('layouts.app')

@section('title', 'Choisir un nouveau mot de passe — Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="auth-title">
        <div class="auth-card">
            <p class="eyebrow">Sécurité du compte</p>
            <h1 id="auth-title">Choisir un nouveau mot de passe</h1>
            <form method="POST" action="{{ route('password.update') }}" class="auth-form">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" autocomplete="email" required autofocus>
                @error('email') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="password">Nouveau mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                @error('password') <p class="auth-error">{{ $message }}</p> @enderror

                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                <button class="button button-primary auth-submit" type="submit">Réinitialiser</button>
            </form>
        </div>
    </section>
@endsection
