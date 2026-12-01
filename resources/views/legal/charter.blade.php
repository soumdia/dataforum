@extends('legal.layout')

@section('title', 'Charte des contributeurs — Data Forum')
@section('description', 'Les règles à respecter pour proposer une fiche ou une variante sur Data Forum.')
@section('legal-title', 'Charte des contributeurs')

@section('legal-body')
    <p>Chaque fiche, qu’elle soit écrite par l’équipe ou par la communauté, suit la même charte. Le comité de validation s’y réfère pour relire votre proposition.</p>

    <h2>Aucune donnée d’entreprise</h2>
    <p>Votre code ne contient ni donnée réelle d’entreprise, ni donnée personnelle, ni mot de passe, clé d’API, jeton, adresse e-mail, adresse IP ou chemin de fichier interne. Le formulaire bloque automatiquement les éléments détectés, mais cette vérification ne remplace pas la vôtre.</p>
    <p>Utilisez les jeux de données publics habituels : Iris, Titanic, <code>decathlon</code> de FactoMineR, <code>mtcars</code> ou California Housing.</p>

    <h2>Un contenu original</h2>
    <p>Vous proposez un contenu que vous avez écrit, ou dont la licence permet la réutilisation sous Creative Commons BY-SA (textes) et MIT (code). Citez vos sources, en particulier la documentation officielle des librairies utilisées.</p>

    <h2>Un code qui fonctionne</h2>
    <p>Le code a été exécuté et fonctionne avec les versions que vous indiquez (Python, R et librairies). Indiquez la sortie obtenue.</p>

    <h2>Écrit pour un débutant</h2>
    <ul>
        <li>Tout est en français, y compris les commentaires du code. Les noms de fonctions et de paramètres restent tels quels.</li>
        <li>Un terme anglais est traduit entre parenthèses à sa première apparition : « overfitting (surapprentissage) ».</li>
        <li>Chaque paramètre utilisé est expliqué ; aucune étape n’est sautée.</li>
        <li>Les phrases sont courtes et s’appuient sur des exemples concrets.</li>
    </ul>

    <h2>Le respect des autres</h2>
    <p>Les échanges avec le comité restent courtois. Un refus ou une demande de corrections est toujours motivé : il porte sur le contenu, jamais sur la personne.</p>
@endsection
