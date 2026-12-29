<?php

namespace Orchid\Icons;

class SvgAttributes
{
    /**
     * Root element name.
     */
    private const ROOT_TAG = '<svg';

    /**
     * Attribute names accepted by the parser.
     */
    private const ATTRIBUTE_NAME_PATTERN = '/^[A-Za-z_:][\w:.-]*$/';

    /**
     * Comments and the opening <svg> tag, allowing ">" inside quoted values.
     */
    private const ROOT_TAG_PATTERN = '/
        <!-- .*? (?: --> | $ )
        | <svg (?:
            \s (?: [^<>"\'] | "[^"]*" | \'[^\']*\' )*
        )?
        \/? >
    /sx';

    /**
     * A single attribute, with an optionally quoted value.
     */
    private const ATTRIBUTE_PATTERN = '/
        \s+ ([^\s=<>\/]+)
        (?:
            \s* = \s*
            (?:
                "(?<double>[^"]*)"
                | \'(?<single>[^\']*)\'
                | (?<unquoted>[^\s<>"\']+)
            )
        )?
    /x';

    /**
     * Apply attributes to the root <svg> element.
     *
     * Returns an empty string when the markup has no valid opening <svg> tag.
     *
     * @param iterable<string, string> $attributes
     */
    public static function apply(string $svg, iterable $attributes): string
    {
        $filtered = array_filter(
            is_array($attributes) ? $attributes : iterator_to_array($attributes, true),
            static fn (string|int $name): bool => preg_match(
                self::ATTRIBUTE_NAME_PATTERN,
                (string) $name,
            ) === 1,
            ARRAY_FILTER_USE_KEY,
        );

        $root = self::findRootTag($svg);

        if ($root === null) {
            return '';
        }

        if ($filtered === []) {
            return $svg;
        }

        [$tag, $position] = $root;

        return substr_replace($svg, self::withAttributes($tag, $filtered), $position, strlen($tag));
    }

    /**
     * @return array{string, int}|null
     */
    private static function findRootTag(string $svg): ?array
    {
        $offset = 0;

        while (preg_match(self::ROOT_TAG_PATTERN, $svg, $matches, PREG_OFFSET_CAPTURE, $offset) === 1) {
            [$tag, $position] = $matches[0];

            if (str_starts_with($tag, self::ROOT_TAG)) {
                return [$tag, $position];
            }

            $offset = $position + strlen($tag);
        }

        return null;
    }

    /**
     * @param array<string, string> $attributes
     */
    private static function withAttributes(string $tag, array $attributes): string
    {
        $selfClosing = str_ends_with($tag, '/>');
        $closing = $selfClosing ? '/>' : '>';
        $body = substr($tag, strlen(self::ROOT_TAG), -strlen($closing));

        preg_match_all(
            self::ATTRIBUTE_PATTERN,
            $body,
            $matches,
            PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL,
        );

        $parsed = [];

        foreach ($matches as $match) {
            $value = $match['double'] ?? $match['single'] ?? $match['unquoted'];

            $parsed[$match[1]] = $value === null
                ? null
                : str_replace('"', '&quot;', $value);
        }

        foreach ($attributes as $name => $value) {
            $parsed[$name] = self::escapeAttribute($value);
        }

        $html = self::ROOT_TAG;

        foreach ($parsed as $name => $value) {
            $html .= $value === null
                ? ' '.$name
                : ' '.$name.'="'.$value.'"';
        }

        return $html.($selfClosing ? ' />' : '>');
    }

    private static function escapeAttribute(string $value): string
    {
        return htmlspecialchars($value, ENT_COMPAT | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
    }
}
