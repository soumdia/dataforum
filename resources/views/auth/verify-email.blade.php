@extends('layouts.app')

@section('title', 'Vérifier votre adresse e-mail — Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="auth-title">
        <div class="auth-card">
            <p class="eyebrow">Sécurité du compte</p>
            <h1 id="auth-title">Vérifiez votre adresse e-mail</h1>
            <p class="auth-intro">Nous vous avons envoyé un lien de vérification. Cliquez dessus pour confirmer votre adresse avant d’accéder aux ressources membres.</p>

            @if (session('status') === 'verification-link-sent')
                <p class="auth-notice" role="status">Un nouveau lien de vérification vient de vous être envoyé.</p>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="auth-form">
                @csrf
                <button class="button button-primary auth-submit" type="submit">Renvoyer le lien</button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="auth-form">
                @csrf
                <button class="button button-secondary auth-submit" type="submit">Se déconnecter</button>
            </form>
        </div>
    </section>
@endsection
