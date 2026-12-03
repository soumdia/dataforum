@extends('layouts.app')

@section('title', 'Confirmer votre mot de passe | Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="auth-title">
        <div class="auth-card">
            <h1 id="auth-title">Confirmer votre mot de passe</h1>
            <p class="auth-intro">Pour votre sécurité, veuillez confirmer votre mot de passe avant de poursuivre.</p>
            <form method="POST" action="{{ route('password.confirm.store') }}" class="auth-form">
                @csrf
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
                @error('password') <p class="auth-error">{{ $message }}</p> @enderror
                <button class="button button-primary auth-submit" type="submit">Confirmer</button>
            </form>
        </div>
    </section>
@endsection
