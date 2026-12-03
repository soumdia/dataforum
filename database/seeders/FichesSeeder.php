<?php

namespace Database\Seeders;

use App\Models\Fiche;
use App\Models\FicheLink;
use App\Models\Taxonomy;
use App\Models\Variante;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Charge les fiches depuis database/seeders/fiches/*.php.
 *
 * Chaque fichier retourne ['taxonomies' => [...], 'fiches' => [...], 'links' => [...]].
 * Ces fiches forment le contenu de référence : elles sont publiées dès l'installation.
 * Les fiches déjà publiées ou relues ne sont jamais écrasées par un nouvel ensemencement.
 */
class FichesSeeder extends Seeder
{
    public const LEVELS = ['debutant', 'intermediaire', 'avance'];

    public function run(): void
    {
        $batches = self::loadBatches();

        $taxonomies = collect($batches)
            ->flatMap(fn (array $batch) => $batch['taxonomies'] ?? [])
            ->unique('slug')
            ->mapWithKeys(fn (array $definition) => [
                $definition['slug'] => Taxonomy::firstOrCreate(
                    ['slug' => $definition['slug']],
                    ['type' => $definition['type'], 'name' => $definition['name']],
                ),
            ]);

        $definitions = collect($batches)->flatMap(fn (array $batch) => $batch['fiches'] ?? []);

        $duplicates = $definitions->pluck('slug')->duplicates();
        if ($duplicates->isNotEmpty()) {
            throw new RuntimeException('Slugs de fiche en double : '.$duplicates->implode(', '));
        }

        $fiches = [];
        $preservedFiches = [];

        foreach ($definitions as $definition) {
            $fiche = Fiche::query()->firstOrNew(['slug' => $definition['slug']]);
            $preserveEditorialContent = $fiche->exists
                && ($fiche->status === 'publie' || $fiche->revisions()->exists());
            $preservedFiches[$definition['slug']] = $preserveEditorialContent;

            if (! $preserveEditorialContent) {
                $level = $definition['level'] ?? 'debutant';
                if (! in_array($level, self::LEVELS, true)) {
                    throw new RuntimeException("Niveau inconnu pour {$definition['slug']} : {$level}");
                }

                $fiche->fill([
                    'title' => $definition['title'],
                    'summary' => $definition['summary'],
                    'principle' => $definition['principle'],
                    'when_to_use' => $definition['when_to_use'],
                    'when_to_avoid' => $definition['when_to_avoid'],
                    'result_reading' => $definition['result_reading'],
                    'report_sentence' => $definition['report_sentence'] ?? null,
                    'common_errors' => $definition['common_errors'],
                    'level' => $level,
                    // Le contenu de référence (fiches fournies avec la plateforme) est publié
                    // d'emblée : seules les contributions des membres passent par le comité.
                    'status' => 'publie',
                    'reviewed_at' => $fiche->reviewed_at ?? now(),
                    'program_part' => $definition['program_part'],
                    'visualization' => $definition['visualization'] ?? null,
                    'code_executed' => collect($definition['variants'])->every(fn (array $variant): bool => ($variant['executed'] ?? true) !== false),
                ])->save();

                $fiche->taxonomies()->sync(
                    collect($definition['taxonomies'])->map(function (string $slug) use ($taxonomies, $definition) {
                        if (! $taxonomies->has($slug)) {
                            throw new RuntimeException("Taxonomie inconnue « {$slug} » dans la fiche {$definition['slug']}.");
                        }

                        return $taxonomies[$slug]->id;
                    })->all(),
                );

                $variantSlugs = [];
                foreach ($definition['variants'] as $position => $variantDefinition) {
                    $variantSlugs[] = $variantDefinition['slug'];
                    $variant = Variante::updateOrCreate(
                        ['fiche_id' => $fiche->id, 'slug' => $variantDefinition['slug']],
                        [
                            'language' => $variantDefinition['language'],
                            'libraries' => $variantDefinition['libraries'],
                            'code' => $variantDefinition['code'],
                            'target_versions' => $variantDefinition['target_versions'],
                            'sample_output' => $variantDefinition['sample_output'] ?? null,
                            'figure_path' => isset($variantDefinition['figure'])
                                ? self::figurePath($definition['slug'], $variantDefinition['slug'])
                                : null,
                            'figure_alt' => $variantDefinition['figure_alt'] ?? null,
                            'executed' => $variantDefinition['executed'] ?? true,
                            'tested_versions' => $variantDefinition['tested_versions'] ?? [],
                            'position' => $position,
                        ],
                    );

                    $variant->explanations()->delete();
                    $variant->explanations()->createMany(
                        collect($variantDefinition['explanations'])
                            ->map(fn (array $item, int $index) => [...$item, 'position' => $index])
                            ->all(),
                    );

                    $variant->parameters()->delete();
                    $variant->parameters()->createMany(
                        collect($variantDefinition['parameters'])
                            ->map(fn (array $item, int $index) => [...$item, 'position' => $index])
                            ->all(),
                    );
                }

                $fiche->variants()->whereNotIn('slug', $variantSlugs)->delete();
            }

            $fiches[$fiche->slug] = $fiche;
        }

        $links = collect($batches)->flatMap(fn (array $batch) => $batch['links'] ?? [])->values();

        foreach ($links as $position => [$source, $target, $type]) {
            if (! isset($fiches[$source], $fiches[$target])) {
                continue;
            }

            if ($preservedFiches[$source] || $preservedFiches[$target]) {
                continue;
            }

            FicheLink::updateOrCreate(
                [
                    'fiche_id' => $fiches[$source]->id,
                    'related_fiche_id' => $fiches[$target]->id,
                    'type' => $type,
                ],
                ['position' => $position],
            );
        }
    }

    /**
     * @return array<int, array{taxonomies?: array, fiches?: array, links?: array}>
     */
    public static function loadBatches(): array
    {
        $files = glob(database_path('seeders/fiches/*.php')) ?: [];
        sort($files);

        return array_map(static fn (string $file): array => require $file, $files);
    }

    /**
     * Emplacement public du graphique produit par une variante (généré par
     * « php artisan dataforum:verifier-fiches », qui exécute le code).
     */
    public static function figurePath(string $ficheSlug, string $variantSlug): string
    {
        return 'figures/fiches/'.$ficheSlug.'-'.$variantSlug.'.png';
    }
}
