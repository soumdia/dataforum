<?php

namespace App\Services;

use App\Models\Fiche;
use App\Models\SearchSynonym;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class FicheSearchService
{
    public function search(string $query, array $filters = [], int $limit = 24): Collection
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return collect();
        }

        $results = $this->runSearch($query, $filters, $limit);

        if ($results->isNotEmpty()) {
            return $results;
        }

        foreach ($this->synonymsFor($query) as $synonym) {
            $results = $this->runSearch($synonym, $filters, $limit);

            if ($results->isNotEmpty()) {
                return $results;
            }
        }

        return $results;
    }

    private function runSearch(string $query, array $filters, int $limit): Collection
    {
        $search = Fiche::search($query);

        if (config('scout.driver') === 'meilisearch') {
            $hasLanguage = filled($filters['language'] ?? null);
            $hasLibrary = filled($filters['library'] ?? null);

            if ($hasLanguage && $hasLibrary) {
                $search->where('language_libraries', "{$filters['language']}|{$filters['library']}");
            }

            foreach ([
                'step' => 'steps',
                'objective' => 'objectives',
                'level' => 'level',
            ] as $filter => $attribute) {
                if (filled($filters[$filter] ?? null)) {
                    $search->where($attribute, $filters[$filter]);
                }
            }

            if ($hasLanguage && ! $hasLibrary) {
                $search->where('languages', $filters['language']);
            }

            if ($hasLibrary && ! $hasLanguage) {
                $search->where('libraries', $filters['library']);
            }

            if (array_key_exists('verified', $filters) && $filters['verified'] !== null && $filters['verified'] !== '') {
                $search->where('verified', filter_var($filters['verified'], FILTER_VALIDATE_BOOLEAN));
            }
        }

        $results = $search
            ->take($limit)
            ->query(fn ($builder) => $builder->with('taxonomies'))
            ->get();

        return $results
            ->filter(fn (Fiche $fiche): bool => $this->matchesFilters($fiche, $filters))
            ->values();
    }

    private function matchesFilters(Fiche $fiche, array $filters): bool
    {
        $searchable = $fiche->toSearchableArray();

        if (filled($filters['language'] ?? null) && filled($filters['library'] ?? null)) {
            $variant = "{$filters['language']}|{$filters['library']}";

            if (! in_array($variant, $searchable['language_libraries'], true)) {
                return false;
            }
        }

        $attributes = [
            'language' => 'languages',
            'library' => 'libraries',
            'step' => 'steps',
            'objective' => 'objectives',
        ];

        foreach ($attributes as $filter => $attribute) {
            if (
                filled($filters[$filter] ?? null)
                && ! in_array($filters[$filter], $searchable[$attribute], true)
            ) {
                return false;
            }
        }

        if (filled($filters['level'] ?? null) && $searchable['level'] !== $filters['level']) {
            return false;
        }

        if (array_key_exists('verified', $filters) && $filters['verified'] !== null && $filters['verified'] !== '') {
            if ($searchable['verified'] !== filter_var($filters['verified'], FILTER_VALIDATE_BOOLEAN)) {
                return false;
            }
        }

        return true;
    }

    private function synonymsFor(string $query): Collection
    {
        $normalizedQuery = $this->normalize($query);

        return SearchSynonym::query()->get()->flatMap(function (SearchSynonym $entry) use ($normalizedQuery): array {
            $terms = collect([$entry->term, ...($entry->synonyms ?? [])]);

            if (! $terms->contains(fn (string $term): bool => $this->normalize($term) === $normalizedQuery)) {
                return [];
            }

            return $terms
                ->reject(fn (string $term): bool => $this->normalize($term) === $normalizedQuery)
                ->values()
                ->all();
        });
    }

    private function normalize(string $value): string
    {
        return Str::of($value)
            ->lower()
            ->ascii()
            ->replaceMatches('/[^a-z0-9]+/', ' ')
            ->trim()
            ->toString();
    }
}
