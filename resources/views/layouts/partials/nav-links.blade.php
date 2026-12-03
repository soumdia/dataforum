@php($isMember = auth()->check() && auth()->user()->account_status === 'valide' && auth()->user()->hasVerifiedEmail())
@if ($isMember)
    @foreach ([
        ['fiches.index', 'fiches.*', 'Fiches'],
        ['categories.index', 'categories.*', 'Catégories'],
        ['parcours.index', 'parcours.*', 'Parcours'],
        ['projets.index', 'projets.*', 'Projets'],
        ['glossary.index', 'glossary.*', 'Glossaire'],
        ['contributions.create', 'contributions.*', 'Contribuer'],
    ] as [$routeName, $pattern, $label])
        <a href="{{ route($routeName) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
    @can('review-submissions')
        <a href="{{ route('committee.submissions.index') }}" @if (request()->routeIs('committee.*')) aria-current="page" @endif>Comité</a>
    @endcan
    @if (auth()->user()->hasRole('admin'))
        <a href="{{ url('/admin') }}">Tableau de bord</a>
    @endif
@else
    <a href="{{ route('home') }}#explorer">La plateforme</a>
    <a href="{{ route('home') }}#methodologie">Comment ça marche</a>
    <a href="{{ route('home') }}#confidentialite">Confidentialité</a>
    <a href="{{ route('home') }}#glossaire">Glossaire</a>
@endif
