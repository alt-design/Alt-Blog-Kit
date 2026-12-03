<?php

namespace App\Search;

class PlainText
{
    /**
     * Set fields whose words a reader would expect search to find.
     */
    private const SET_TEXT_FIELDS = ['caption', 'quote', 'attribution', 'title', 'label', 'heading'];

    /**
     * Flatten a Bard field's ProseMirror nodes, sets included, into one string of searchable words.
     */
    public function handle(mixed $value, string $field, mixed $searchable): string
    {
        return trim(preg_replace('/\s+/', ' ', implode(' ', $this->words($value))));
    }

    /**
     * @return array<int, string>
     */
    private function words(mixed $node): array
    {
        if (! is_array($node)) {
            return [];
        }

        if (array_is_list($node)) {
            return collect($node)->flatMap(fn (mixed $child) => $this->words($child))->all();
        }

        return match ($node['type'] ?? null) {
            'text' => [(string) ($node['text'] ?? '')],
            'set' => $this->setWords($node['attrs']['values'] ?? []),
            default => $this->words($node['content'] ?? []),
        };
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<int, string>
     */
    private function setWords(array $values): array
    {
        return collect($values)
            ->only(self::SET_TEXT_FIELDS)
            ->filter(fn (mixed $value) => is_string($value))
            ->values()
            ->all();
    }
}
