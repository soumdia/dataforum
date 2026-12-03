<?php

namespace Database\Seeders;

use App\Models\Projet;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Charge les projets complets depuis database/seeders/projets/*.php.
 * Voir database/seeders/projets/LISEZMOI.md pour le format.
 */
class ProjetsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::definitions() as $position => $definition) {
            if (! is_file(public_path('datasets/'.$definition['dataset']))) {
                throw new RuntimeException("Jeu de données introuvable pour le projet {$definition['slug']} : {$definition['dataset']}");
            }

            $projet = Projet::query()->updateOrCreate(
                ['slug' => $definition['slug']],
                [
                    'title' => $definition['title'],
                    'summary' => $definition['summary'],
                    'context' => $definition['context'],
                    'objective' => $definition['objective'],
                    'dataset' => $definition['dataset'],
                    'problem_type' => $definition['problem_type'],
                    'level' => $definition['level'],
                    'duration_minutes' => $definition['duration_minutes'] ?? null,
                    'skills' => $definition['skills'] ?? [],
                    'conclusion' => $definition['conclusion'],
                    'next_steps' => $definition['next_steps'] ?? [],
                    'tested_versions' => $definition['tested_versions'] ?? [],
                    'position' => $position,
                ],
            );

            $projet->etapes()->delete();
            foreach ($definition['steps'] as $index => $step) {
                $number = $index + 1;
                $projet->etapes()->create([
                    'position' => $number,
                    'title' => $step['title'],
                    'goal' => $step['goal'],
                    'interpretation' => $step['interpretation'],
                    'python_code' => $step['python']['code'],
                    'python_output' => $step['python']['output'] ?? null,
                    'python_figure' => isset($step['python']['figure']) ? self::figurePath($definition['slug'], $number, 'python') : null,
                    'r_code' => $step['r']['code'],
                    'r_output' => $step['r']['output'] ?? null,
                    'r_figure' => isset($step['r']['figure']) ? self::figurePath($definition['slug'], $number, 'r') : null,
                    'figure_alt' => $step['figure_alt'] ?? null,
                    'fiche_slugs' => $step['fiches'] ?? [],
                ]);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function definitions(): array
    {
        $files = glob(database_path('seeders/projets/*.php')) ?: [];
        sort($files);

        return array_map(static fn (string $file): array => require $file, $files);
    }

    public static function figurePath(string $projectSlug, int $step, string $language): string
    {
        return 'figures/projets/'.$projectSlug.'-etape-'.$step.'-'.$language.'.png';
    }
}
