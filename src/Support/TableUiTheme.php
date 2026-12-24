<?php

namespace InEngine\TableUI\Support;

/**
 * Maps {@see config('tableui.theme')} tokens to CSS custom properties that reference the host app's Tailwind palette.
 *
 * Each value may be:
 *
 * - A **palette + shade** token (e.g. {@code gray-600}, {@code rose-950}) → {@code var(--color-gray-600)} in Tailwind v4.
 * - A **semantic / custom** theme color name from the host app (e.g. {@code primary}, {@code secondary}, {@code brand}) → {@code var(--color-primary)} when defined in {@code @theme}.
 * - Optionally prefixed like a Tailwind color utility: {@code text-gray-600}, {@code bg-primary} — the leading utility prefix is stripped before resolving {@code --color-*}.
 */
final class TableUiTheme
{
    /**
     * After optional utility-prefix stripping: lowercase segments separated by single hyphens (letters start each segment; digits allowed after first segment).
     *
     * @see https://tailwindcss.com/docs/customizing-colors
     */
    private const TOKEN_PATTERN = '/^[a-z]+(?:-[a-z0-9]+)*$/i';

    /**
     * Strip one leading Tailwind color utility prefix so config may store {@code text-indigo-600} or {@code bg-primary}.
     *
     * @var list<string>
     */
    private const COLOR_UTILITY_PREFIXES = [
        'text',
        'bg',
        'border',
        'ring',
        'fill',
        'stroke',
        'from',
        'to',
        'via',
        'caret',
        'decoration',
        'divide',
        'outline',
        'shadow',
        'accent',
    ];

    public static function sanitizeColorToken(mixed $token, string $fallback): string
    {
        if (! is_string($token)) {
            return $fallback;
        }

        $trimmed = trim($token);

        if ($trimmed === '') {
            return $fallback;
        }

        $trimmed = preg_replace('/^dark:/i', '', $trimmed) ?? $trimmed;
        $trimmed = self::stripLeadingUtilityPrefix($trimmed);

        if ($trimmed === '' || preg_match(self::TOKEN_PATTERN, $trimmed) !== 1) {
            return $fallback;
        }

        return strtolower($trimmed);
    }

    /**
     * Optional theme keys (config, snake_case) that hold a color. Unset ones keep the stylesheet's default, light and dark.
     */
    private const COLORS = ['on_primary', 'danger', 'surface', 'header', 'text', 'muted', 'border', 'stripe', 'hover', 'control'];

    /** Optional theme keys that hold a CSS length. */
    private const LENGTHS = ['radius', 'control_radius', 'cell_x', 'cell_y', 'font_size'];

    /**
     * Inline {@code style} fragment for the root {@code .table-ui} wrapper (CSS variables only).
     */
    public static function inlineStyleAttribute(): string
    {
        $theme = config('tableui.theme');

        if (! is_array($theme)) {
            return '';
        }

        $variables = [
            'primary' => self::color($theme['primary'] ?? null) ?? 'var(--color-gray-600)',
            'secondary' => self::color($theme['secondary'] ?? null) ?? 'var(--color-blue-600)',
        ];
        foreach (self::COLORS as $key) {
            $variables[$key] = self::color($theme[$key] ?? null);
        }
        foreach (self::LENGTHS as $key) {
            $variables[$key] = self::length($theme[$key] ?? null);
        }

        $style = [];
        foreach (array_filter($variables, is_string(...)) as $key => $value) {
            $style[] = '--table-ui-'.str_replace('_', '-', $key).': '.$value.';';
        }

        return implode(' ', $style);
    }

    /** CSS for a color: a Tailwind token, a hex or functional color, or {@code var(--name)}. Null when it is none of these. */
    public static function color(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }
        $value = trim($value);

        if (strtolower($value) === 'transparent'
            || preg_match('/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value) === 1
            || preg_match('/^var\(--[a-z0-9_-]+\)$/i', $value) === 1
            || preg_match('/^(?:rgba?|hsla?|hwb|lab|lch|oklab|oklch)\([a-z0-9\s.,%\/+-]+\)$/i', $value) === 1) {
            return $value;
        }

        $token = self::sanitizeColorToken($value, '');

        return $token === '' ? null : 'var(--color-'.$token.')';
    }

    private static function length(mixed $value): ?string
    {
        if (! is_scalar($value) || is_bool($value)) {
            return null;
        }
        $value = trim((string) $value);

        return preg_match('/^(?:0|\d*\.?\d+(?:px|rem|em)|var\(--[a-z0-9_-]+\))$/i', $value) === 1 ? $value : null;
    }

    private static function stripLeadingUtilityPrefix(string $value): string
    {
        $pattern = '/^('.implode('|', self::COLOR_UTILITY_PREFIXES).')-(.+)$/i';

        if (preg_match($pattern, $value, $matches) === 1) {
            return $matches[2];
        }

        return $value;
    }
}
