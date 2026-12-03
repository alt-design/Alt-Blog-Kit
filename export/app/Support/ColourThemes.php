<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class ColourThemes
{
    public const DEFAULT = 'ultramarine';

    private const TOKENS = ['paper', 'surface', 'ink', 'ink-muted', 'rule', 'accent', 'accent-text', 'on-accent'];

    public function __construct(private string $css) {}

    public static function fromThemeFile(): self
    {
        return new self(File::get(resource_path('css/theme.css')));
    }

    /**
     * Each theme's colours as the site renders them, read from the theme file.
     *
     * @return array<string, array{light: array<string, string>, dark: array<string, string>}>
     */
    public function all(): array
    {
        $light = $this->declarationsIn('@theme');
        $dark = [...$light, ...$this->declarationsIn('[data-theme="dark"]')];

        return collect([self::DEFAULT => [], ...$this->palettes()])
            ->map(fn (array $palette) => [
                'light' => $this->colours($light, $palette),
                'dark' => $this->colours($dark, $palette),
            ])
            ->all();
    }

    /**
     * Whether the colour theme setting has no effect, because no colour in either mode reads a theme.
     */
    public function usesOwnBrandColours(): bool
    {
        $declarations = [...array_values($this->declarationsIn('@theme')), ...array_values($this->declarationsIn('[data-theme="dark"]'))];

        return collect($declarations)->doesntContain(fn (string $value) => str_contains($value, 'var(--palette-'));
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function palettes(): array
    {
        preg_match_all('/^\s*\[data-palette="(\w+)"\] \{([^}]*)\}/m', $this->css, $matches, PREG_SET_ORDER);

        return collect($matches)
            ->mapWithKeys(fn (array $match) => [$match[1] => $this->declarations($match[2])])
            ->all();
    }

    /**
     * @param  array<string, string>  $declarations
     * @param  array<string, string>  $palette
     * @return array<string, string>
     */
    private function colours(array $declarations, array $palette): array
    {
        return collect(self::TOKENS)
            ->mapWithKeys(fn (string $token) => [
                $token => preg_replace_callback(
                    '/var\(--(palette-[\w-]+), ([^)]+)\)/',
                    fn (array $match) => $palette[$match[1]] ?? $match[2],
                    $declarations["color-{$token}"],
                ),
            ])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    private function declarationsIn(string $selector): array
    {
        preg_match('/^\s*'.preg_quote($selector, '/').' \{([^}]*)\}/m', $this->css, $match);

        return $this->declarations($match[1] ?? '');
    }

    /**
     * @return array<string, string>
     */
    private function declarations(string $block): array
    {
        preg_match_all('/--([\w-]+):\s*([^;]+);/', $block, $matches);

        return array_combine($matches[1], array_map('trim', $matches[2]));
    }
}
