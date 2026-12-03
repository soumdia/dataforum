<?php

use App\Http\Controllers\AccountDataController;
use App\Http\Controllers\AccountStatusController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClearReadingHistoryController;
use App\Http\Controllers\CommitteeFicheReviewController;
use App\Http\Controllers\CommitteeReportController;
use App\Http\Controllers\CommitteeSubmissionController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\FicheController;
use App\Http\Controllers\FicheReportController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\MemberHomeController;
use App\Http\Controllers\ParcoursController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UpdateFavoriteController;
use App\Http\Controllers\UpdatePreferencesController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/mentions-legales', 'legal.mentions')->name('legal.mentions');
Route::view('/confidentialite', 'legal.privacy')->name('legal.privacy');
Route::view('/conditions-utilisation', 'legal.terms')->name('legal.terms');
Route::view('/charte-contributeurs', 'legal.charter')->name('legal.charter');

Route::middleware('auth')->group(function () {
    Route::get('/compte/statut', AccountStatusController::class)->name('account.status');
    Route::get('/compte/donnees', [AccountDataController::class, 'show'])->name('account.data');
    Route::get('/compte/export', [AccountDataController::class, 'export'])->name('account.export');
    Route::delete('/compte', [AccountDataController::class, 'destroy'])->name('account.destroy');
});

Route::get('/espace-membre', MemberHomeController::class)
    ->middleware(['auth', 'approved'])
    ->name('member.home');

Route::patch('/compte/preferences', UpdatePreferencesController::class)
    ->middleware('auth')
    ->name('account.preferences.update');

Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/contribuer', [ContributionController::class, 'create'])->name('contributions.create');
    Route::get('/contribuer/doublons', [ContributionController::class, 'duplicates'])
        ->middleware('throttle:30,1')
        ->name('contributions.duplicates');
    Route::post('/contribuer', [ContributionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contributions.store');
    Route::get('/mes-contributions', [ContributionController::class, 'index'])->name('contributions.index');
    Route::get('/mes-contributions/{soumission}', [ContributionController::class, 'show'])->name('contributions.show');
    Route::get('/mes-contributions/{soumission}/modifier', [ContributionController::class, 'edit'])->name('contributions.edit');
    Route::patch('/mes-contributions/{soumission}', [ContributionController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('contributions.update');
    Route::get('/parcours', [ParcoursController::class, 'index'])->name('parcours.index');
    Route::post('/parcours/recommandation', [ParcoursController::class, 'store'])->name('parcours.store');
    Route::get('/parcours/{parcours:slug}', [ParcoursController::class, 'show'])->name('parcours.show');
    Route::patch('/parcours/{parcours:slug}/etapes/{etape}', [ParcoursController::class, 'updateStep'])
        ->name('parcours.steps.update');
    Route::get('/recherche', [SearchController::class, 'index'])->name('search.index');
    Route::get('/recherche/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
    Route::get('/fiches', [FicheController::class, 'index'])->name('fiches.index');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{taxonomy:slug}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/fiches/{fiche:slug}', [FicheController::class, 'show'])->name('fiches.show');
    Route::post('/fiches/{fiche:slug}/signalements', [FicheReportController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('fiches.reports.store');
    Route::patch('/fiches/{fiche:slug}/favori', UpdateFavoriteController::class)->name('fiches.favorite');
    Route::delete('/compte/historique', ClearReadingHistoryController::class)->name('account.reading-history.destroy');
    Route::get('/glossaire', [GlossaryController::class, 'index'])->name('glossary.index');
    Route::get('/glossaire/{term:slug}', [GlossaryController::class, 'show'])->name('glossary.show');
    Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
    Route::get('/projets/{projet:slug}', [ProjetController::class, 'show'])->name('projets.show');
    Route::get('/projets/{projet:slug}/script/{langage}', [ProjetController::class, 'script'])->name('projets.script');
    Route::get('/jeux-de-donnees', [ProjetController::class, 'datasets'])->name('datasets.index');
});

Route::middleware(['auth', 'approved', 'can:review-submissions'])
    ->prefix('comite')
    ->name('committee.')
    ->group(function () {
        Route::get('/fiches', [CommitteeFicheReviewController::class, 'index'])
            ->name('fiches.index');
        Route::get('/fiches/{fiche:slug}', [CommitteeFicheReviewController::class, 'show'])
            ->name('fiches.show');
        Route::get('/fiches/{fiche:slug}/modifier', [CommitteeFicheReviewController::class, 'edit'])
            ->name('fiches.edit');
        Route::patch('/fiches/{fiche:slug}/modifier', [CommitteeFicheReviewController::class, 'update'])
            ->middleware('throttle:10,1')
            ->name('fiches.update');
        Route::patch('/fiches/{fiche:slug}', [CommitteeFicheReviewController::class, 'review'])
            ->name('fiches.review');
        Route::get('/signalements', [CommitteeReportController::class, 'index'])
            ->name('reports.index');
        Route::patch('/signalements/{report}', [CommitteeReportController::class, 'update'])
            ->name('reports.update');
        Route::get('/soumissions', [CommitteeSubmissionController::class, 'index'])
            ->name('submissions.index');
        Route::get('/soumissions/{soumission}', [CommitteeSubmissionController::class, 'show'])
            ->name('submissions.show');
        Route::patch('/soumissions/{soumission}', [CommitteeSubmissionController::class, 'review'])
            ->name('submissions.review');
    });

Route::view('/styleguide', 'styleguide')
    ->middleware(['auth', 'approved'])
    ->middleware('can:view-styleguide')
    ->name('styleguide');
