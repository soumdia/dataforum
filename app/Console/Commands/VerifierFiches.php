<?php

namespace App\Console\Commands;

use App\Support\CodeRunner;
use Database\Seeders\FichesSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Exécute le code de chaque variante des fichiers de fiches et compare
 * la sortie obtenue à la sortie enregistrée (sample_output).
 * Les graphiques produits par le code sont copiés dans public/figures/fiches.
 */
class VerifierFiches extends Command
{
    protected $signature = 'dataforum:verifier-fiches
        {slugs?* : Slugs des fiches à vérifier (toutes par défaut)}
        {--lot= : Ne vérifier que les fichiers dont le nom contient cette valeur}
        {--langage= : python ou r}
        {--timeout=300 : Durée maximale par variante, en secondes}
        {--afficher : Afficher la sortie complète obtenue}';

    protected $description = 'Exécute le code Python et R des fiches, vérifie la sortie annoncée et régénère les graphiques.';

    public function handle(): int
    {
        $files = glob(database_path('seeders/fiches/*.php')) ?: [];
        sort($files);
        if ($lot = $this->option('lot')) {
            $files = array_values(array_filter($files, fn (string $file) => str_contains(basename($file), $lot)));
        }

        $slugs = $this->argument('slugs');
        $language = $this->option('langage');
        $runner = CodeRunner::forDirectory('verification-fiches');
        $results = ['ok' => 0, 'ecart' => 0, 'erreur' => 0, 'non_executee' => 0];

        foreach ($files as $file) {
            $batch = require $file;

            foreach ($batch['fiches'] ?? [] as $fiche) {
                if ($slugs !== [] && ! in_array($fiche['slug'], $slugs, true)) {
                    continue;
                }

                foreach ($fiche['variants'] as $variant) {
                    if ($language && $variant['language'] !== $language) {
                        continue;
                    }

                    $label = "{$fiche['slug']} / {$variant['slug']}";

                    // Code rédigé sans exécution (outils absents de la machine de vérification).
                    if (($variant['executed'] ?? true) === false) {
                        $results['non_executee']++;
                        $this->line("NON EXÉCUTÉE  {$label}");

                        continue;
                    }

                    if (isset($variant['figure'])) {
                        $runner->forget($variant['figure']);
                    }

                    $run = $runner->run($variant['language'], $variant['code'], Str::slug($label), (float) $this->option('timeout'));

                    if (! $run['successful']) {
                        $results['erreur']++;
                        $this->error("ERREUR  {$label} (code {$run['exit_code']})");
                        $this->line(Str::limit(trim($run['error']), 1500));

                        continue;
                    }

                    if (isset($variant['figure'])) {
                        if (empty($variant['figure_alt'])) {
                            $results['erreur']++;
                            $this->error("ERREUR  {$label} : « figure_alt » manquant (texte alternatif du graphique).");

                            continue;
                        }

                        if (! $runner->collect($variant['figure'], FichesSeeder::figurePath($fiche['slug'], $variant['slug']))) {
                            $results['erreur']++;
                            $this->error("ERREUR  {$label} : le graphique « {$variant['figure']} » n’a pas été produit.");

                            continue;
                        }
                    }

                    $actual = CodeRunner::normalize($run['output']);
                    $expected = CodeRunner::normalize($variant['sample_output']);

                    if ($actual === $expected) {
                        $results['ok']++;
                        $this->info("OK      {$label}".(isset($variant['figure']) ? ' (graphique mis à jour)' : ''));
                    } else {
                        $results['ecart']++;
                        $this->warn("ÉCART   {$label}");
                        $this->showDiff($expected, $actual);
                    }

                    if ($this->option('afficher')) {
                        $this->line($actual);
                    }
                }
            }
        }

        $this->newLine();
        $this->line(sprintf(
            '%d conforme(s), %d écart(s), %d erreur(s), %d non exécutée(s) (code à tester).',
            $results['ok'], $results['ecart'], $results['erreur'], $results['non_executee'],
        ));

        return $results['ecart'] + $results['erreur'] === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function showDiff(string $expected, string $actual): void
    {
        $expectedLines = explode("\n", $expected);
        $actualLines = explode("\n", $actual);
        $max = max(count($expectedLines), count($actualLines));
        $shown = 0;

        for ($i = 0; $i < $max && $shown < 12; $i++) {
            $e = $expectedLines[$i] ?? '∅';
            $a = $actualLines[$i] ?? '∅';
            if ($e !== $a) {
                $this->line(sprintf('  ligne %d attendu : %s', $i + 1, $e));
                $this->line(sprintf('  ligne %d obtenu  : %s', $i + 1, $a));
                $shown++;
            }
        }
    }
}
