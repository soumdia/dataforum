@extends('layouts.app')

@section('title', 'Signalements | Data Forum')

@section('content')
    <section class="container contribution-page" aria-labelledby="committee-reports-title">
        <header class="contribution-heading">
            <p class="eyebrow">Espace de revue</p>
            <h1 id="committee-reports-title">Signalements d’erreurs</h1>
            <p>Les membres signalent ici une erreur, un contenu obsolète ou une explication peu claire. Corrigez la fiche depuis la revue éditoriale, puis clôturez le signalement.</p>
        </header>

        @include('committee.partials.nav')

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="contribution-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2 class="contribution-subtitle">À traiter ({{ $openReports->count() }})</h2>
        <div class="contribution-list">
            @forelse ($openReports as $report)
                <article class="contribution-panel">
                    <p class="eyebrow">{{ $report->kind_label }} · {{ $report->section_label }} · {{ $report->created_at->format('d/m/Y H:i') }}</p>
                    <h3>
                        @if ($report->fiche)
                            <a href="{{ route('fiches.show', $report->fiche) }}#{{ $report->section === 'autre' ? 'principe' : $report->section }}">{{ $report->fiche->title }}</a>
                        @else
                            Fiche retirée
                        @endif
                    </h3>
                    <p class="report-message">{{ $report->message }}</p>
                    <p class="form-hint">Signalé par {{ $report->author?->name ?? 'un membre' }}</p>
                    <form class="report-resolve" method="POST" action="{{ route('committee.reports.update', $report) }}">
                        @csrf
                        @method('PATCH')
                        <label class="contribution-field">
                            <span>Ce qui a été fait</span>
                            <input type="text" name="resolution_note" required minlength="5" maxlength="1000" placeholder="Par exemple : paramètre corrigé dans la variante Python.">
                        </label>
                        <div class="member-actions">
                            <button class="button button-primary" type="submit" name="status" value="traite">Marquer comme corrigé</button>
                            <button class="button button-secondary" type="submit" name="status" value="rejete">Classer sans suite</button>
                            @if ($report->fiche)
                                <a class="button button-quiet" href="{{ route('committee.fiches.edit', $report->fiche) }}">Modifier la fiche</a>
                            @endif
                        </div>
                    </form>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Aucun signalement en attente</h3>
                    <p>Les nouveaux signalements apparaîtront ici.</p>
                </div>
            @endforelse
        </div>

        @if ($handledReports->isNotEmpty())
            <h2 class="contribution-subtitle">Derniers signalements clôturés</h2>
            <div class="table-scroll">
                <table class="parameter-table">
                    <thead>
                        <tr><th scope="col">Fiche</th><th scope="col">Statut</th><th scope="col">Résolution</th><th scope="col">Par</th><th scope="col">Le</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($handledReports as $report)
                            <tr>
                                <td>{{ $report->fiche?->title ?? 'Fiche retirée' }}</td>
                                <td>{{ $report->status_label }}</td>
                                <td>{{ $report->resolution_note }}</td>
                                <td>{{ $report->handler?->name ?? 'Compte supprimé' }}</td>
                                <td>{{ $report->handled_at?->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
