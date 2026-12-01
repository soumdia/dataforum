<nav class="submission-filters committee-nav" aria-label="Espace du comité">
    <a href="{{ route('committee.submissions.index') }}" @class(['is-active' => request()->routeIs('committee.submissions.*')]) @if (request()->routeIs('committee.submissions.*')) aria-current="page" @endif>Contributions</a>
    <a href="{{ route('committee.fiches.index') }}" @class(['is-active' => request()->routeIs('committee.fiches.*')]) @if (request()->routeIs('committee.fiches.*')) aria-current="page" @endif>Revue éditoriale</a>
    <a href="{{ route('committee.reports.index') }}" @class(['is-active' => request()->routeIs('committee.reports.*')]) @if (request()->routeIs('committee.reports.*')) aria-current="page" @endif>
        Signalements
        @php($openReportsCount = \App\Models\FicheReport::query()->open()->count())
        @if ($openReportsCount > 0)
            <span class="nav-count">{{ $openReportsCount }}<span class="sr-only"> en attente</span></span>
        @endif
    </a>
</nav>
