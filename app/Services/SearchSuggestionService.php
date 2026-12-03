<?php

namespace App\Services;

use App\Models\Fiche;
use App\Models\GlossaryTerm;
use App\Models\SearchSynonym;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Propositions « Vouliez-vous dire… » quand une recherche ne donne rien.
 *
 * Le vocabulaire vient uniquement du contenu publié du site (titres de fiches,
 * glossaire, synonymes) : aucune requête n’est envoyée à un service externe.
 */
class SearchSuggestionService
{
    /**
     * @return list<string>
     */
    public function didYouMean(string $query, int $limit = 3): array
    {
        $normalizedQuery = $this->normalize($query);

        if (mb_strlen($normalizedQuery) < 2) {
            return [];
        }

        $phrases = $this->phrases();
        $words = $this->vocabulary($phrases);
        $suggestions = [];

        // 1. Correction mot à mot : « randon forest » devient « random forest ».
        $tokens = preg_split('/\s+/', $normalizedQuery) ?: [];
        $corrected = array_map(fn (string $token): string => $this->closestWord($token, $words) ?? $token, $tokens);
        $correctedQuery = implode(' ', $corrected);

        if ($correctedQuery !== $normalizedQuery) {
            $exact = $phrases->first(fn (string $phrase): bool => $this->normalize($phrase) === $correctedQuery);
            $suggestions[] = $exact ?? $correctedQuery;
        }

        // 2. Expressions entières les plus proches (titres, termes, synonymes).
        $scored = $phrases
            ->map(function (string $phrase) use ($normalizedQuery): array {
                $candidate = $this->normalize($phrase);
                $distance = levenshtein(mb_substr($normalizedQuery, 0, 255), mb_substr($candidate, 0, 255));

                return [
                    'phrase' => $phrase,
                    'ratio' => $distance / max(mb_strlen($normalizedQuery), mb_strlen($candidate), 1),
                ];
            })
            ->filter(fn (array $item): bool => $item['ratio'] > 0 && $item['ratio'] <= 0.34)
            ->sortBy('ratio')
            ->pluck('phrase');

        foreach ($scored as $phrase) {
            $suggestions[] = $phrase;
        }

        return collect($suggestions)
            ->unique(fn (string $suggestion): string => $this->normalize($suggestion))
            ->reject(fn (string $suggestion): bool => $this->normalize($suggestion) === $normalizedQuery)
            ->take($limit)
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, string>
     */
    private function phrases(): Collection
    {
        return collect(Cache::remember('dataforum.search.vocabulary', now()->addMinutes(10), function (): array {
            $titles = Fiche::query()->published()->pluck('title')
                // « Random Forest (forêt aléatoire) » et « ACP : analyse… » donnent chacun deux expressions.
                ->flatMap(fn (string $title): array => array_values(array_filter(array_map('trim', preg_split('/[:()]/u', $title) ?: []))));
            $glossary = GlossaryTerm::query()->get(['term', 'synonyms'])
                ->flatMap(fn (GlossaryTerm $term): array => [$term->term, ...($term->synonyms ?? [])]);
            $synonyms = SearchSynonym::query()->get(['term', 'synonyms'])
                ->flatMap(fn (SearchSynonym $synonym): array => [$synonym->term, ...($synonym->synonyms ?? [])]);

            return $titles->merge($glossary)->merge($synonyms)
                ->map(fn ($phrase): string => trim((string) $phrase))
                ->filter(fn (string $phrase): bool => mb_strlen($phrase) >= 3 && mb_strlen($phrase) <= 80)
                ->unique()
                ->values()
                ->all();
        }));
    }

    /**
     * @param  Collection<int, string>  $phrases
     * @return array<string, true>
     */
    private function vocabulary(Collection $phrases): array
    {
        $words = [];
        foreach ($phrases as $phrase) {
            foreach (preg_split('/[^\p{L}\p{N}]+/u', $this->normalize($phrase)) ?: [] as $word) {
                if (mb_strlen($word) >= 3) {
                    $words[$word] = true;
                }
            }
        }

        return $words;
    }

    /**
     * @param  array<string, true>  $words
     */
    private function closestWord(string $token, array $words): ?string
    {
        if (isset($words[$token]) || mb_strlen($token) < 4) {
            return null;
        }

        $maxDistance = mb_strlen($token) >= 7 ? 2 : 1;
        $best = null;
        $bestDistance = PHP_INT_MAX;

        foreach (array_keys($words) as $word) {
            if (abs(mb_strlen($word) - mb_strlen($token)) > $maxDistance) {
                continue;
            }
            $distance = levenshtein($token, $word);
            if ($distance <= $maxDistance && $distance < $bestDistance) {
                $best = $word;
                $bestDistance = $distance;
            }
        }

        return $best;
    }

    private function normalize(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', Str::lower(Str::ascii($value))) ?? '');
    }
}
