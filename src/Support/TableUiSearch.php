<?php

namespace InEngine\TableUI\Support;

use Illuminate\Support\Str;

/**
 * Free-text search over the text a table row shows: every word has to occur somewhere in the row, in any order.
 * Case and accents do not matter, and phone numbers match however they are punctuated.
 */
final class TableUiSearch
{
    private const MIN_PHONE_DIGITS = 4;

    /** Lowercase text with an accent-free copy, so that "jose" and "José" find each other. */
    public static function normalize(string $text): string
    {
        $lower = mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', $text)));
        $ascii = strtolower(Str::ascii($lower));

        return $ascii === $lower ? $lower : $lower."\n".$ascii;
    }

    /**
     * @param  string  $haystack  Row text from {@see normalize()}
     * @param  list<string>  $phones  Digits of the phone numbers in the row
     */
    public static function matches(string $query, string $haystack, array $phones = []): bool
    {
        $query = trim($query);
        if ($query === '' || self::matchesPhone($query, $phones)) {
            return true;
        }

        foreach (preg_split('/\s+/u', mb_strtolower($query)) ?: [] as $word) {
            $ascii = strtolower(Str::ascii($word));
            if (! str_contains($haystack, $word) && ($ascii === '' || ! str_contains($haystack, $ascii))) {
                return false;
            }
        }

        return true;
    }

    /** @param  list<string>  $phones */
    private static function matchesPhone(string $query, array $phones): bool
    {
        if ($phones === [] || preg_match('/^[\d\s()+.\-]+$/', $query) !== 1) {
            return false;
        }

        $digits = self::digits($query);
        if (strlen($digits) < self::MIN_PHONE_DIGITS) {
            return false;
        }
        // "+1 312 …" also has to find numbers kept without the country code.
        $needles = str_starts_with(trim($query), '+1') ? [$digits, substr($digits, 1)] : [$digits];

        foreach ($phones as $phone) {
            foreach ($needles as $needle) {
                if (str_contains($phone, $needle)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function digits(string $text): string
    {
        return (string) preg_replace('/\D+/', '', $text);
    }
}
