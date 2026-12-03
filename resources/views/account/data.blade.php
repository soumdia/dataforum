@extends('layouts.app')

@section('title', 'Données et compte | Data Forum')
@section('content')
    <section class="container auth-page" aria-labelledby="account-data-title">
        <div class="auth-card">
            <p class="eyebrow">Données personnelles</p>
            <h1 id="account-data-title">Gérer mes données</h1>
            <p class="auth-intro">Téléchargez une copie de vos informations ou supprimez votre compte.</p>

            <section aria-labelledby="export-title">
                <h2 id="export-title">Exporter mes données</h2>
                <p>Le fichier JSON contient votre profil, vos préférences, votre activité, vos contributions et vos notifications.</p>
                <a class="button button-secondary auth-submit" href="{{ route('account.export') }}">Télécharger mon export JSON</a>
            </section>

            <section aria-labelledby="delete-title">
                <h2 id="delete-title">Supprimer mon compte</h2>
                <p class="auth-notice">Cette action est définitive. Vos brouillons et données privées seront supprimés. Les fiches déjà publiées resteront disponibles, sans attribution à votre compte. Exportez vos données avant de continuer si vous souhaitez en conserver une copie.</p>

                <form method="POST" action="{{ route('account.destroy') }}" class="auth-form">
                    @csrf
                    @method('DELETE')

                    <label for="delete-password">Confirmez votre mot de passe</label>
                    <input id="delete-password" name="password" type="password" autocomplete="current-password" required>
                    @error('password') <p class="auth-error">{{ $message }}</p> @enderror

                    <label class="auth-checkbox" for="confirm-deletion">
                        <input id="confirm-deletion" name="confirm_deletion" type="checkbox" value="1" required @checked(old('confirm_deletion'))>
                        <span>Je comprends que la suppression du compte est définitive.</span>
                    </label>
                    @error('confirm_deletion') <p class="auth-error">{{ $message }}</p> @enderror

                    <button class="button button-secondary auth-submit" type="submit">Supprimer mon compte</button>
                </form>
            </section>

            <p class="auth-links"><a href="{{ route('member.home') }}">Retour à mon espace</a></p>
        </div>
    </section>
@endsection
