<?php

namespace App\View\Components;

use App\Models\GlossaryTerm;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\View;

class GlossaryText extends Component
{
    public array $segments;

    public function __construct(string $text, Collection $terms)
    {
        $this->segments = $this->makeSegments($text, $terms);
    }

    public function render(): View
    {
        return view('components.glossary-text');
    }

    private function makeSegments(string $text, Collection $terms): array
    {
        $aliases = [];

        foreach ($terms as $term) {
            if (! $term instanceof GlossaryTerm) {
                continue;
            }

            foreach ([$term->term, ...($term->synonyms ?? [])] as $alias) {
                if (mb_strlen($alias) < 3) {
                    continue;
                }

                $aliases[$this->normalize($alias)] = [
                    'alias' => $alias,
                    'term' => $term,
                ];
            }
        }

        if ($aliases === []) {
            return [['text' => $text, 'term' => null]];
        }

        $aliases = array_values($aliases);
        usort($aliases, static fn (array $left, array $right): int => strlen($right['alias']) <=> strlen($left['alias']));
        $pattern = '~(?<![\p{L}\p{N}_])('.implode('|', array_map(
            static fn (array $item): string => preg_quote($item['alias'], '~'),
            $aliases,
        )).')(?![\p{L}\p{N}_])~iu';

        if (preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE) === false || $matches[1] === []) {
            return [['text' => $text, 'term' => null]];
        }

        $aliasMap = [];
        foreach ($aliases as $item) {
            $aliasMap[$this->normalize($item['alias'])] = $item['term'];
        }

        $segments = [];
        $cursor = 0;

        foreach ($matches[1] as [$matchedText, $offset]) {
            if ($offset > $cursor) {
                $segments[] = ['text' => substr($text, $cursor, $offset - $cursor), 'term' => null];
            }

            $segments[] = [
                'text' => $matchedText,
                'term' => $aliasMap[$this->normalize($matchedText)] ?? null,
            ];
            $cursor = $offset + strlen($matchedText);
        }

        if ($cursor < strlen($text)) {
            $segments[] = ['text' => substr($text, $cursor), 'term' => null];
        }

        return $segments;
    }

    private function normalize(string $value): string
    {
        return Str::of($value)->lower()->ascii()->toString();
    }
}
