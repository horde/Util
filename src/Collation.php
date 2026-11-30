<?php

declare(strict_types=1);

namespace Horde\Util;

use Collator;

/**
 * Locale-aware string comparison and sorting.
 *
 * Replaces strcoll() and SORT_LOCALE_STRING, which are deprecated since
 * PHP 8.6. Uses ext-intl's Collator when available and falls back to a plain
 * byte-wise comparison otherwise, which is what strcoll() did in the "C"
 * locale. ext-intl is therefore recommended but not required.
 *
 * Copyright 2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @category Horde
 * @license  http://www.horde.org/licenses/lgpl21 LGPL 2.1
 * @package  Util
 */
final class Collation
{
    /**
     * Explicitly configured default locale.
     */
    private static ?string $locale = null;

    /**
     * Collators by locale; '' is the ICU root locale.
     *
     * @var array<string, Collator>
     */
    private static array $collators = [];

    private static bool $intlDisabled = false;

    /**
     * Sets the locale used when none is passed explicitly.
     *
     * By default the locale is derived from the process' LC_COLLATE locale,
     * which Horde's registry sets according to the user's language.
     *
     * @param string|null $locale  A locale like "de_DE", or null to reset.
     */
    public static function setLocale(?string $locale): void
    {
        self::$locale = $locale;
    }

    /**
     * Compares two strings according to a locale's collation rules.
     *
     * @param string $a            First string.
     * @param string $b            Second string.
     * @param string|null $locale  Locale, defaults to the current one.
     *
     * @return int  Less than 0, 0 or greater than 0, like strcoll().
     */
    public static function compare(string $a, string $b, ?string $locale = null): int
    {
        $collator = self::getCollator($locale);
        if ($collator === null) {
            return strcmp($a, $b);
        }
        return $collator->compare($a, $b);
    }

    /**
     * Sorts an array by value, replacing sort($array, SORT_LOCALE_STRING).
     *
     * @param array $array         The array to sort.
     * @param string|null $locale  Locale, defaults to the current one.
     *
     * @return bool  True on success.
     */
    public static function sort(array &$array, ?string $locale = null): bool
    {
        $collator = self::getCollator($locale);
        return $collator === null
            ? sort($array, SORT_STRING)
            : $collator->sort($array);
    }

    /**
     * Sorts an array by value keeping keys, replacing
     * asort($array, SORT_LOCALE_STRING).
     *
     * @param array $array         The array to sort.
     * @param string|null $locale  Locale, defaults to the current one.
     *
     * @return bool  True on success.
     */
    public static function asort(array &$array, ?string $locale = null): bool
    {
        $collator = self::getCollator($locale);
        return $collator === null
            ? asort($array, SORT_STRING)
            : $collator->asort($array);
    }

    /**
     * Disables ext-intl to exercise the fallback.
     *
     * @internal
     */
    public static function disableIntl(bool $disable): void
    {
        self::$intlDisabled = $disable;
    }

    private static function getCollator(?string $locale): ?Collator
    {
        if (self::$intlDisabled || !class_exists(Collator::class)) {
            return null;
        }

        $locale ??= self::$locale ?? self::processLocale();
        if (!isset(self::$collators[$locale])) {
            $collator = Collator::create($locale);
            if ($collator === null) {
                return null;
            }
            self::$collators[$locale] = $collator;
        }

        return self::$collators[$locale];
    }

    /**
     * Derives an ICU locale from the process' LC_COLLATE locale.
     *
     * @return string  E.g. "de_DE", or '' (ICU root) for "C" and "POSIX".
     */
    private static function processLocale(): string
    {
        $current = setlocale(LC_COLLATE, '0');
        if (!is_string($current)) {
            return '';
        }
        $current = preg_replace('/[.@].*$/', '', $current);
        return ($current === 'C' || $current === 'POSIX') ? '' : $current;
    }
}
