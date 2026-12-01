@extends('layouts.app')

@section('title', 'État de votre compte — Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="account-status-title">
        <div class="auth-card">
            @if ($accountStatus === 'en_attente')
                <p class="eyebrow">Demande reçue</p>
                <h1 id="account-status-title">Votre compte est en attente de validation</h1>
                <p class="auth-intro">L’équipe examine les demandes manuellement. Le délai dépend du volume de demandes ; vous serez informé·e par e-mail dès qu’une décision sera prise.</p>
                @if (config('dataforum.review_delay_days'))
                    <p class="auth-notice"><strong>Délai indicatif :</strong> {{ config('dataforum.review_delay_days') }} jours ouvrés au maximum.</p>
                @endif
                <p class="auth-notice">En attendant, les fiches et les outils réservés aux membres ne sont pas accessibles.</p>
            @elseif ($accountStatus === 'refuse')
                <p class="eyebrow">Demande examinée</p>
                <h1 id="account-status-title">Votre demande n’a pas été acceptée</h1>
                @if ($rejectionReason)
                    <p class="auth-notice"><strong>Motif :</strong> {{ $rejectionReason }}</p>
                @endif
                <p class="auth-intro">La décision et son motif vous ont également été envoyés par e-mail.</p>
            @else
                <p class="eyebrow">Accès temporairement indisponible</p>
                <h1 id="account-status-title">Votre compte est suspendu</h1>
                <p class="auth-intro">L’accès aux ressources de Data Forum est suspendu. Consultez le message qui vous a été envoyé par e-mail pour les informations de contact.</p>
            @endif
            @if (config('dataforum.contact_email'))
                <p class="auth-intro">Une question ? Écrivez à <a class="text-link" href="mailto:{{ config('dataforum.contact_email') }}">{{ config('dataforum.contact_email') }}</a>.</p>
            @endif
            <p class="auth-links"><a href="{{ route('account.data') }}">Exporter mes données ou supprimer mon compte</a></p>
            <form method="POST" action="{{ route('logout') }}" class="auth-form">
                @csrf
                <button class="button button-secondary auth-submit" type="submit">Se déconnecter</button>
            </form>
        </div>
    </section>
@endsection
