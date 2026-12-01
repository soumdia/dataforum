@extends('legal.layout')

@section('title', 'Politique de confidentialité — Data Forum')
@section('description', 'Quelles données Data Forum conserve, pourquoi, et comment les exporter ou les supprimer.')
@section('legal-title', 'Politique de confidentialité')

@section('legal-body')
    <h2>Le principe</h2>
    <p>Data Forum ne vous demande jamais vos données de travail. Vous lisez les fiches, vous copiez le code et vous l’exécutez chez vous. Rien de ce que vous saisissez n’est transmis à un service tiers.</p>

    <h2>Ce que nous conservons</h2>
    <ul>
        <li><strong>Votre compte</strong> : nom, adresse e-mail, mot de passe chiffré, statut (étudiant, professionnel, enseignant), établissement ou entreprise et motivation, pour décider de la validation de votre inscription.</li>
        <li><strong>Vos préférences</strong> : thème, langage de code et niveau d’explication.</li>
        <li><strong>Votre activité</strong> : fiches favorites, dernières fiches consultées et progression dans les parcours. Ces informations ne sont visibles que par vous.</li>
        <li><strong>Vos contributions</strong> : propositions de fiches ou de variantes, commentaires de relecture et signalements d’erreur.</li>
    </ul>

    <h2>Pourquoi</h2>
    <p>Ces données servent uniquement à faire fonctionner le service : ouvrir l’accès aux membres validés, retrouver vos préférences et votre progression, et relire les contributions. Base légale : l’exécution du service que vous demandez en créant un compte.</p>

    <h2>Combien de temps</h2>
    <p>Les données sont conservées tant que votre compte existe. Une demande d’inscription refusée est supprimée après [durée à définir].</p>

    <h2>Cookies et stockage local</h2>
    <p>Le site utilise uniquement des cookies nécessaires : la session de connexion et la protection contre les requêtes falsifiées (CSRF). Votre choix de thème est aussi mémorisé dans votre navigateur. Aucun traceur publicitaire ni outil de mesure tiers n’est utilisé sans votre consentement.</p>

    <h2>Vos droits</h2>
    <p>Depuis la page <a class="text-link" href="{{ route('account.data') }}">Mes données</a>, vous pouvez à tout moment télécharger l’ensemble de vos données au format JSON ou supprimer votre compte. Les fiches déjà publiées restent en ligne, sans attribution à votre compte supprimé.</p>
    <p>Vous pouvez aussi demander l’accès, la rectification ou la limitation du traitement en écrivant à [adresse e-mail de contact], et introduire une réclamation auprès de la CNIL.</p>

    <h2>Hébergement</h2>
    <p>Les données sont hébergées dans l’Union européenne.</p>
@endsection
