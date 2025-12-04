<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use PerevodyDeneg\Transliterator\Transliterator;

// Create transliterator instance
$transliterator = new Transliterator();

echo "=== Russian to Latin Transliterator Demo ===\n\n";

// Basic examples
echo "1. Basic transliteration:\n";
echo "   'Привет мир' → '" . $transliterator->transliterate('Привет мир') . "'\n";
echo "   'Иван Петров' → '" . $transliterator->transliterate('Иван Петров') . "'\n\n";

// Banking examples (for international transfers)
echo "2. Banking normalization (uppercase, no spaces):\n";
echo "   'Александр Иванович Петров' → '" . $transliterator->normalizeForBanking('Александр Иванович Петров') . "'\n";
echo "   'Екатерина Сергеевна Смирнова' → '" . $transliterator->normalizeForBanking('Екатерина Сергеевна Смирнова') . "'\n\n";

// URL slug examples
echo "3. URL slug generation:\n";
echo "   'Новости компании' → '" . $transliterator->toSlug('Новости компании') . "'\n";
echo "   'Переводы денег' → '" . $transliterator->toSlug('Переводы денег') . "'\n\n";

// Advanced options
echo "4. Advanced options:\n";
echo "   Preserve spaces, lowercase: 'ИВАН ПЕТРОВ' → '" . $transliterator->transliterate('ИВАН ПЕТРОВ', true, true) . "'\n";
echo "   Remove spaces: 'Иван Петров' → '" . $transliterator->transliterate('Иван Петров', false) . "'\n\n";

// Complex names
echo "5. Complex Russian names:\n";
$names = [
    'Щербаков',
    'Юрий Алексеев',
    'Яковлев',
    'Рожков'
];

foreach ($names as $name) {
    echo "   '$name' → '" . $transliterator->transliterate($name) . "'\n";
}

echo "\n=== Demo completed successfully! ===\n";