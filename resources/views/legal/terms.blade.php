@extends('legal.layout')

@section('title', 'Conditions d’utilisation | Data Forum')
@section('description', 'Les règles d’accès et d’utilisation de Data Forum.')
@section('legal-title', 'Conditions d’utilisation')

@section('legal-body')
    <h2>Accès au contenu</h2>
    <p>Le contenu de Data Forum est réservé aux membres. Après votre inscription, votre compte reste en attente jusqu’à sa validation par l’administrateur principal. Tant qu’il n’est pas validé, vous ne pouvez ni lire les fiches, ni chercher, ni contribuer.</p>
    <p>L’administrateur peut refuser une inscription en indiquant un motif, ou suspendre un compte qui ne respecte pas ces conditions. Vous êtes prévenu par e-mail.</p>

    <h2>Votre compte</h2>
    <p>Vous êtes responsable de la confidentialité de votre mot de passe. Un compte est personnel : ne le partagez pas.</p>

    <h2>Utiliser le contenu</h2>
    <p>Les textes des fiches sont sous licence Creative Commons BY-SA 4.0 et le code sous licence MIT. Vous pouvez les copier et les adapter, y compris dans un cadre professionnel ou un mémoire.</p>
    <p>Les fiches sont relues avec soin, mais elles restent des supports d’apprentissage : vérifiez toujours les résultats obtenus sur vos propres données.</p>

    <h2>Contribuer</h2>
    <p>En proposant une fiche ou une variante, vous acceptez la <a class="text-link" href="{{ route('legal.charter') }}">charte des contributeurs</a> et la diffusion de votre contenu sous les licences ci-dessus après sa validation par le comité.</p>

    <h2>Comportement attendu</h2>
    <p>Les commentaires et contributions restent courtois et factuels. Le spam, la publicité et tout contenu contenant des données d’entreprise ou personnelles sont interdits.</p>

    <h2>Modification des conditions</h2>
    <p>Ces conditions peuvent évoluer. Les membres sont prévenus par e-mail de tout changement important.</p>
@endsection
