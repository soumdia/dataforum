<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

/**
 * Exécute le code de chaque variante des fichiers de fiches et compare
 * la sortie obtenue à la sortie enregistrée (sample_output).
 */
class VerifierFiches extends Command
{
    protected $signature = 'dataforum:verifier-fiches
        {slugs?* : Slugs des fiches à vérifier (toutes par défaut)}
        {--lot= : Ne vérifier que les fichiers dont le nom contient cette valeur}
        {--langage= : python ou r}
        {--timeout=300 : Durée maximale par variante, en secondes}
        {--afficher : Afficher la sortie complète obtenue}';

    protected $description = 'Exécute le code Python et R des fiches et vérifie qu’il produit la sortie annoncée.';

    public function handle(): int
    {
        $interpreters = [
            'python' => config('dataforum.interpreters.python'),
            'r' => config('dataforum.interpreters.r'),
        ];

        $files = glob(database_path('seeders/fiches/*.php')) ?: [];
        sort($files);
        if ($lot = $this->option('lot')) {
            $files = array_values(array_filter($files, fn (string $file) => str_contains(basename($file), $lot)));
        }

        $slugs = $this->argument('slugs');
        $language = $this->option('langage');
        $workDir = storage_path('framework/testing/verification-fiches');
        if (! is_dir($workDir)) {
            mkdir($workDir, 0775, true);
        }

        $results = ['ok' => 0, 'ecart' => 0, 'erreur' => 0, 'ignore' => 0];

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
                    $binary = $interpreters[$variant['language']] ?? null;

                    if (! $binary) {
                        $this->warn("IGNORÉ  {$label} : aucun interpréteur pour « {$variant['language']} ».");
                        $results['ignore']++;

                        continue;
                    }

                    $extension = $variant['language'] === 'python' ? 'py' : 'R';
                    $script = $workDir.DIRECTORY_SEPARATOR.Str::slug($label).'.'.$extension;
                    file_put_contents($script, $variant['code']);

                    $command = $variant['language'] === 'python'
                        ? [$binary, '-X', 'utf8', '-I', $script]
                        : [$binary, '--vanilla', $script];

                    $process = new Process($command, $workDir, [
                        'PYTHONIOENCODING' => 'utf-8',
                        'PYTHONHASHSEED' => '0',
                        'OMP_NUM_THREADS' => '1',
                        'LANG' => 'fr_FR.UTF-8',
                    ], null, (float) $this->option('timeout'));
                    $process->run();

                    $actual = $this->normalize($process->getOutput());
                    $expected = $this->normalize($variant['sample_output']);

                    if (! $process->isSuccessful()) {
                        $results['erreur']++;
                        $this->error("ERREUR  {$label} (code {$process->getExitCode()})");
                        $this->line(Str::limit(trim($process->getErrorOutput()), 1500));

                        continue;
                    }

                    if ($actual === $expected) {
                        $results['ok']++;
                        $this->info("OK      {$label}");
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
            '%d conforme(s), %d écart(s), %d erreur(s), %d ignorée(s).',
            $results['ok'], $results['ecart'], $results['erreur'], $results['ignore'],
        ));

        return $results['ecart'] + $results['erreur'] === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function normalize(string $output): string
    {
        $output = str_replace(["\r\n", "\r"], "\n", $output);
        $lines = array_map('rtrim', explode("\n", $output));

        return trim(implode("\n", $lines), "\n");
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
