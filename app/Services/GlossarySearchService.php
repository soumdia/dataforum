<?php

namespace App\Services;

use App\Models\GlossaryTerm;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class GlossarySearchService
{
    public function search(string $query, int $limit = 12): Collection
    {
        $normalizedQuery = $this->normalize($query);

        if (mb_strlen($normalizedQuery) < 2) {
            return collect();
        }

        return GlossaryTerm::query()
            ->with(['fiches' => fn ($query) => $query->where('fiches.status', 'publie')])
            ->get()
            ->filter(function (GlossaryTerm $term) use ($normalizedQuery): bool {
                return collect([$term->term, $term->definition, ...($term->synonyms ?? [])])
                    ->contains(fn (string $value): bool => $this->matches($value, $normalizedQuery));
            })
            ->sortBy(fn (GlossaryTerm $term): int => $this->normalize($term->term) === $normalizedQuery ? 0 : 1)
            ->take($limit)
            ->values();
    }

    public function all(int $limit = 100): Collection
    {
        return GlossaryTerm::query()
            ->with(['fiches' => fn ($query) => $query->where('fiches.status', 'publie')])
            ->orderBy('term')
            ->limit($limit)
            ->get();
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

    private function matches(string $value, string $query): bool
    {
        $normalizedValue = $this->normalize($value);

        if (mb_strlen($query) >= 3 && str_contains($normalizedValue, $query)) {
            return true;
        }

        return collect(explode(' ', $normalizedValue))
            ->contains(fn (string $word): bool => str_starts_with($word, $query));
    }
}
