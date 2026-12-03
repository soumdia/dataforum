<?php

namespace App\Console\Commands;

use App\Support\CodeRunner;
use Database\Seeders\ProjetsSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Exécute chaque projet d'un seul tenant (toutes les étapes enchaînées, comme
 * le ferait l'utilisateur), puis compare la sortie de chaque étape à celle publiée.
 */
class VerifierProjets extends Command
{
    private const MARKER = '@@DATAFORUM-ETAPE@@';

    protected $signature = 'dataforum:verifier-projets
        {slugs?* : Slugs des projets à vérifier (tous par défaut)}
        {--langage= : python ou r}
        {--timeout=900 : Durée maximale par script, en secondes}
        {--afficher : Afficher la sortie obtenue pour chaque étape}';

    protected $description = 'Exécute le code Python et R des projets, vérifie les sorties et régénère les graphiques.';

    public function handle(): int
    {
        $runner = CodeRunner::forDirectory('verification-projets');
        $slugs = $this->argument('slugs');
        $languages = $this->option('langage') ? [$this->option('langage')] : ['python', 'r'];
        $results = ['ok' => 0, 'ecart' => 0, 'erreur' => 0];

        foreach (ProjetsSeeder::definitions() as $projet) {
            if ($slugs !== [] && ! in_array($projet['slug'], $slugs, true)) {
                continue;
            }

            foreach ($languages as $language) {
                $marker = $language === 'python'
                    ? 'print("'.self::MARKER.'", flush=True)'
                    : 'cat("'.self::MARKER.'\n")';

                $code = collect($projet['steps'])
                    ->map(fn (array $step): string => rtrim($step[$language]['code'])."\n".$marker)
                    ->implode("\n");

                foreach ($projet['steps'] as $step) {
                    if (isset($step[$language]['figure'])) {
                        $runner->forget($step[$language]['figure']);
                    }
                }

                $run = $runner->run($language, $code, Str::slug($projet['slug'].'-'.$language), (float) $this->option('timeout'));
                $label = "{$projet['slug']} / {$language}";

                if (! $run['successful']) {
                    $results['erreur']++;
                    $this->error("ERREUR  {$label} (code {$run['exit_code']})");
                    $this->line(Str::limit(trim($run['error']), 2000));

                    continue;
                }

                $outputs = explode(self::MARKER, str_replace(["\r\n", "\r"], "\n", $run['output']));

                foreach ($projet['steps'] as $index => $step) {
                    $number = $index + 1;
                    $stepLabel = "{$label} / étape {$number}";
                    $actual = CodeRunner::normalize($outputs[$index] ?? '');
                    $expected = CodeRunner::normalize($step[$language]['output'] ?? '');

                    if (isset($step[$language]['figure'])) {
                        if (empty($step['figure_alt'])) {
                            $results['erreur']++;
                            $this->error("ERREUR  {$stepLabel} : « figure_alt » manquant.");

                            continue;
                        }

                        if (! $runner->collect($step[$language]['figure'], ProjetsSeeder::figurePath($projet['slug'], $number, $language))) {
                            $results['erreur']++;
                            $this->error("ERREUR  {$stepLabel} : le graphique « {$step[$language]['figure']} » n’a pas été produit.");

                            continue;
                        }
                    }

                    if ($actual === $expected) {
                        $results['ok']++;
                        $this->info("OK      {$stepLabel}");
                    } else {
                        $results['ecart']++;
                        $this->warn("ÉCART   {$stepLabel}");
                        $this->line('  attendu : '.Str::limit(str_replace("\n", ' ⏎ ', $expected), 400));
                        $this->line('  obtenu  : '.Str::limit(str_replace("\n", ' ⏎ ', $actual), 400));
                    }

                    if ($this->option('afficher')) {
                        $this->line("--- {$stepLabel}\n{$actual}");
                    }
                }
            }
        }

        $this->newLine();
        $this->line(sprintf('%d étape(s) conforme(s), %d écart(s), %d erreur(s).', $results['ok'], $results['ecart'], $results['erreur']));

        return $results['ecart'] + $results['erreur'] === 0 ? self::SUCCESS : self::FAILURE;
    }
}
