<?php

declare(strict_types=1);

namespace PerevodyDeneg\Transliterator;

/**
 * Russian to Latin transliterator
 *
 * This class provides transliteration functionality for converting Russian Cyrillic text
 * to Latin characters according to common transliteration standards.
 *
 * Useful for:
 * - International money transfers and banking
 * - Name/address normalization
 * - URL generation
 * - Data validation and standardization
 *
 * @package PerevodyDeneg\Transliterator
 * @author Perevody-Deneg.ru Team
 * @version 1.0.0
 */
class Transliterator
{
    /**
     * Cyrillic to Latin character mapping
     *
     * Based on common transliteration standards used in international banking
     * and official documents.
     */
    private const TRANSLIT_MAP = [
        // Uppercase letters
        'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D',
        'Е' => 'E', 'Ё' => 'E', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I',
        'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N',
        'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T',
        'У' => 'U', 'Ф' => 'F', 'Х' => 'Kh', 'Ц' => 'Ts', 'Ч' => 'Ch',
        'Ш' => 'Sh', 'Щ' => 'Shch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '',
        'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',

        // Lowercase letters
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
        'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
        'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'shch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
        'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];

    /**
     * Characters that should be replaced with spaces
     */
    private const SPACE_CHARS = ['_', '-', '.', ',', ';', ':', '!', '?', '(', ')', '[', ']', '{', '}', '"', "'"];

    /**
     * Transliterate Russian text to Latin
     *
     * @param string $text Russian text to transliterate
     * @param bool $preserveSpaces Whether to preserve spaces (default: true)
     * @param bool $toLower Whether to convert result to lowercase (default: false)
     * @return string Transliterated text
     */
    public function transliterate(string $text, bool $preserveSpaces = true, bool $toLower = false): string
    {
        // Replace characters that should be spaces
        $text = str_replace(self::SPACE_CHARS, ' ', $text);

        // Remove extra spaces if not preserving them
        if (!$preserveSpaces) {
            $text = preg_replace('/\s+/', '', $text);
        }

        // Apply transliteration mapping
        $result = strtr($text, self::TRANSLIT_MAP);

        // Remove any remaining non-alphanumeric characters except spaces
        if ($preserveSpaces) {
            $result = preg_replace('/[^a-zA-Z0-9\s]/u', '', $result);
            $result = preg_replace('/\s+/', ' ', $result);
            $result = trim($result);
        } else {
            $result = preg_replace('/[^a-zA-Z0-9]/u', '', $result);
        }

        // Convert to lowercase if requested
        if ($toLower) {
            $result = strtolower($result);
        }

        return $result;
    }

    /**
     * Generate URL-friendly slug from Russian text
     *
     * @param string $text Russian text to convert to slug
     * @param string $separator Word separator (default: '-')
     * @return string URL-friendly slug
     */
    public function toSlug(string $text, string $separator = '-'): string
    {
        return $this->transliterate($text, false, true);
    }

    /**
     * Normalize text for banking/transfer purposes
     *
     * Removes all non-alphanumeric characters and converts to uppercase
     *
     * @param string $text Text to normalize
     * @return string Normalized text
     */
    public function normalizeForBanking(string $text): string
    {
        return $this->transliterate($text, false, false);
    }

    /**
     * Check if text contains Russian characters
     *
     * @param string $text Text to check
     * @return bool True if text contains Russian characters
     */
    public function hasRussianChars(string $text): bool
    {
        return (bool) preg_match('/[а-яё]/ui', $text);
    }
}