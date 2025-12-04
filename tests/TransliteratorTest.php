<?php

declare(strict_types=1);

namespace PerevodyDeneg\Transliterator\Tests;

use PHPUnit\Framework\TestCase;
use PerevodyDeneg\Transliterator\Transliterator;

/**
 * Test suite for Transliterator class
 *
 * @covers \PerevodyDeneg\Transliterator\Transliterator
 */
class TransliteratorTest extends TestCase
{
    private Transliterator $transliterator;

    protected function setUp(): void
    {
        $this->transliterator = new Transliterator();
    }

    /**
     * Test basic transliteration functionality
     */
    public function testBasicTransliteration(): void
    {
        $this->assertEquals('Privet mir', $this->transliterator->transliterate('Привет мир'));
        $this->assertEquals('Ivan Petrov', $this->transliterator->transliterate('Иван Петров'));
        $this->assertEquals('Moskva', $this->transliterator->transliterate('Москва'));
    }

    /**
     * Test transliteration with special characters
     */
    public function testTransliterationWithSpecialChars(): void
    {
        $this->assertEquals('Ivan Ivanov', $this->transliterator->transliterate('Иван Иванов!'));
        $this->assertEquals('Anna Petrova', $this->transliterator->transliterate('Анна-Петрова'));
        $this->assertEquals('Sergey Sidorov', $this->transliterator->transliterate('Сергей Сидоров.'));
    }

    /**
     * Test transliteration with preserveSpaces = false
     */
    public function testTransliterationWithoutSpaces(): void
    {
        $this->assertEquals('IvanPetrov', $this->transliterator->transliterate('Иван Петров', false));
        $this->assertEquals('Privetmir', $this->transliterator->transliterate('Привет мир', false));
    }

    /**
     * Test transliteration with toLower = true
     */
    public function testTransliterationToLower(): void
    {
        $this->assertEquals('ivan petrov', $this->transliterator->transliterate('Иван Петров', true, true));
        $this->assertEquals('privet mir', $this->transliterator->transliterate('Привет Мир', true, true));
    }

    /**
     * Test slug generation
     */
    public function testToSlug(): void
    {
        $this->assertEquals('ivan-petrov', $this->transliterator->toSlug('Иван Петров'));
        $this->assertEquals('privet-mir', $this->transliterator->toSlug('Привет Мир!'));
        $this->assertEquals('moskva-gorod', $this->transliterator->toSlug('Москва Город'));
    }

    /**
     * Test banking normalization
     */
    public function testNormalizeForBanking(): void
    {
        $this->assertEquals('IVANPETROV', $this->transliterator->normalizeForBanking('Иван Петров'));
        $this->assertEquals('ANNAIVANOVA', $this->transliterator->normalizeForBanking('Анна Иванова!'));
        $this->assertEquals('SERGEYSIDOROV', $this->transliterator->normalizeForBanking('Сергей-Сидоров'));
    }

    /**
     * Test Russian character detection
     */
    public function testHasRussianChars(): void
    {
        $this->assertTrue($this->transliterator->hasRussianChars('Привет'));
        $this->assertTrue($this->transliterator->hasRussianChars('Hello Привет'));
        $this->assertFalse($this->transliterator->hasRussianChars('Hello World'));
        $this->assertFalse($this->transliterator->hasRussianChars('Ivan Petrov'));
    }

    /**
     * Test complex names with ё, ю, я, щ, etc.
     */
    public function testComplexTransliteration(): void
    {
        $this->assertEquals('Yuri Alekseev', $this->transliterator->transliterate('Юрий Алексеев'));
        $this->assertEquals('Yakovlev', $this->transliterator->transliterate('Яковлев'));
        $this->assertEquals('Shcherbakov', $this->transliterator->transliterate('Щербаков'));
        $this->assertEquals('Rozhkov', $this->transliterator->transliterate('Рожков'));
    }

    /**
     * Test edge cases
     */
    public function testEdgeCases(): void
    {
        $this->assertEquals('', $this->transliterator->transliterate(''));
        $this->assertEquals('', $this->transliterator->transliterate('!@#$%^&*()'));
        $this->assertEquals('123', $this->transliterator->transliterate('123'));
        $this->assertEquals('Hello 123 World', $this->transliterator->transliterate('Hello 123 World'));
    }

    /**
     * Test specific banking scenarios
     */
    public function testBankingScenarios(): void
    {
        // Common Russian names for banking
        $this->assertEquals('ALEKSANDR IVANOVICH PETROV', $this->transliterator->normalizeForBanking('Александр Иванович Петров'));
        $this->assertEquals('EKATERINA SERGEEVNA SMIRNOVA', $this->transliterator->normalizeForBanking('Екатерина Сергеевна Смирнова'));
        $this->assertEquals('MIKHAIL YURIEVICH VOLKOV', $this->transliterator->normalizeForBanking('Михаил Юрьевич Волков'));
    }

    /**
     * Test URL slug generation with various separators
     */
    public function testSlugWithCustomSeparator(): void
    {
        // Note: current implementation doesn't support custom separators, but this tests the default behavior
        $this->assertEquals('novosti-kompanii', $this->transliterator->toSlug('Новости компании'));
        $this->assertEquals('perevody-deneg', $this->transliterator->toSlug('Переводы денег'));
    }
}