<?php

namespace App\Support;

use Symfony\Component\Process\Process;

/**
 * Exécute un script Python ou R dans un dossier de travail où les jeux de
 * données publics (public/datasets/*.csv) sont disponibles, comme chez l'utilisateur.
 */
class CodeRunner
{
    public function __construct(private readonly string $workDir) {}

    public static function forDirectory(string $name): self
    {
        $workDir = storage_path('framework/testing/'.$name);
        if (! is_dir($workDir)) {
            mkdir($workDir, 0775, true);
        }

        foreach (glob(public_path('datasets/*.csv')) ?: [] as $dataset) {
            copy($dataset, $workDir.DIRECTORY_SEPARATOR.basename($dataset));
        }

        return new self($workDir);
    }

    public function workDir(): string
    {
        return $this->workDir;
    }

    /**
     * @return array{successful: bool, exit_code: int|null, output: string, error: string}
     */
    public function run(string $language, string $code, string $scriptName, float $timeout = 300): array
    {
        $binary = config('dataforum.interpreters.'.($language === 'python' ? 'python' : 'r'));
        if (! $binary) {
            return ['successful' => false, 'exit_code' => null, 'output' => '', 'error' => "Aucun interpréteur configuré pour « {$language} »."];
        }

        $script = $this->workDir.DIRECTORY_SEPARATOR.$scriptName.($language === 'python' ? '.py' : '.R');
        file_put_contents($script, $code);

        $command = $language === 'python'
            ? [$binary, '-X', 'utf8', '-I', $script]
            : [$binary, '--vanilla', $script];

        $process = new Process($command, $this->workDir, [
            'PYTHONIOENCODING' => 'utf-8',
            'PYTHONHASHSEED' => '0',
            'OMP_NUM_THREADS' => '1',
            'MPLBACKEND' => 'Agg',
            'LANG' => 'fr_FR.UTF-8',
        ], null, $timeout);
        $process->run();

        return [
            'successful' => $process->isSuccessful(),
            'exit_code' => $process->getExitCode(),
            'output' => $process->getOutput(),
            'error' => $process->getErrorOutput(),
        ];
    }

    /**
     * Copie un fichier produit par le script vers public/, et le retire du dossier de travail.
     */
    public function collect(string $fileName, string $publicPath): bool
    {
        $source = $this->workDir.DIRECTORY_SEPARATOR.$fileName;
        if (! is_file($source)) {
            return false;
        }

        $target = public_path($publicPath);
        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0775, true);
        }

        copy($source, $target);
        unlink($source);

        return true;
    }

    public function forget(string $fileName): void
    {
        $path = $this->workDir.DIRECTORY_SEPARATOR.$fileName;
        if (is_file($path)) {
            unlink($path);
        }
    }

    public static function normalize(string $output): string
    {
        $output = str_replace(["\r\n", "\r"], "\n", $output);
        $lines = array_map('rtrim', explode("\n", $output));

        return trim(implode("\n", $lines), "\n");
    }
}
