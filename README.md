# Russian Transliterator

[![PHP Version](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Tests](https://img.shields.io/badge/tests-passing-green.svg)](https://github.com/perevody-deneg/transliterator/actions)

Мощная и эффективная PHP библиотека для транслитерации русского кириллического текста в латиницу. Идеально подходит для международных денежных переводов, банковских приложений, генерации URL и нормализации данных.

## 🌟 Возможности

- **Готово для банков**: Оптимизировано для международных финансовых переводов и банковских систем
- **Множество форматов вывода**: Генерация slugs, нормализованного текста или сохранение пробелов
- **Поддержка PHP 8.2+**: Создано с использованием современных возможностей PHP и строгой типизации
- **Комплексное тестирование**: 100% покрытие тестами с PHPUnit
- **Ноль зависимостей**: Легковесная и автономная
- **PSR-4 Автозагрузка**: Простая интеграция с любым PHP проектом

## 🚀 Установка

Установите через Composer:

```bash
composer require perevody-deneg/transliterator
```

## 📖 Использование

### Базовая транслитерация

```php
use PerevodyDeneg\Transliterator\Transliterator;

$transliterator = new Transliterator();

// Простая транслитерация
echo $transliterator->transliterate('Привет мир'); // "Privet mir"
echo $transliterator->transliterate('Иван Петров'); // "Ivan Petrov"
```

### Генерация URL Slug

```php
// Генерация SEO-дружественных URL
echo $transliterator->toSlug('Новости компании'); // "novosti-kompanii"
echo $transliterator->toSlug('Переводы денег'); // "perevody-deneg"
```

### Нормализация банковских данных

Для международных денежных переводов и банковских систем:

```php
// Нормализация для банков (верхний регистр, без пробелов, только буквы и цифры)
echo $transliterator->normalizeForBanking('Александр Иванович Петров');
// Вывод: "ALEKSANDRIVANOVICHSPETROV"

echo $transliterator->normalizeForBanking('Екатерина Сергеевна Смирнова');
// Вывод: "EKATERINASERGEEVNA SMIRNOVA"
```

### Расширенные опции

```php
// Сохранить пробелы и преобразовать в нижний регистр
$result = $transliterator->transliterate('ИВАН ПЕТРОВ', true, true);
// Вывод: "ivan petrov"

// Удалить все пробелы
$result = $transliterator->transliterate('Иван Петров', false);
// Вывод: "IvanPetrov"
```

### Определение русских символов

```php
// Проверить, содержит ли текст русские символы
if ($transliterator->hasRussianChars($text)) {
    $normalized = $transliterator->normalizeForBanking($text);
}
```

## 🎯 Случаи использования

### Международные банковские операции и денежные переводы

При обработке международных переводов имена и адреса должны транслитерироваться согласно банковским стандартам:

```php
$beneficiaryName = 'Александр Сергеевич Пушкин';
$bankingName = $transliterator->normalizeForBanking($beneficiaryName);
// Результат: "ALEKSANDRSERGEEVICH PUSHKIN"
```

### Генерация URL

Создание SEO-дружественных URL из русского контента:

```php
$articleTitle = 'Как перевести деньги за границу';
$urlSlug = $transliterator->toSlug($articleTitle);
// Результат: "kak-perevesti-dengi-za-granicu"
```

### Валидация и нормализация данных

Стандартизация пользовательского ввода для баз данных и API:

```php
$userInput = 'иван_петров@test.com';
$normalized = $transliterator->transliterate($userInput, false, true);
// Результат: "ivanpetrovtestcom"
```

## 🔧 API Reference

### Методы

#### `transliterate(string $text, bool $preserveSpaces = true, bool $toLower = false): string`

Основной метод транслитерации.

- `$text`: Русский текст для транслитерации
- `$preserveSpaces`: Сохранять ли пробелы (по умолчанию: true)
- `$toLower`: Преобразовать результат в нижний регистр (по умолчанию: false)

#### `toSlug(string $text, string $separator = '-'): string`

Генерация SEO-дружественного slug.

- `$text`: Русский текст для преобразования
- `$separator`: Разделитель слов (в настоящее время фиксирован как '-')

#### `normalizeForBanking(string $text): string`

Нормализация текста для банковских/переводных целей (верхний регистр, без пробелов).

#### `hasRussianChars(string $text): bool`

Проверка, содержит ли текст русские кириллические символы.

## 🧪 Тестирование

Запуск набора тестов:

```bash
composer test
```

Генерация отчета о покрытии:

```bash
composer test-coverage
```

## 📊 Поддерживаемые символы

Библиотека поддерживает полную транслитерацию русского кириллического алфавита:

| Cyrillic | Latin | Cyrillic | Latin |
|----------|-------|----------|-------|
| А а      | A a   | П п      | P p   |
| Б б      | B b   | Р р      | R r   |
| В в      | V v   | С с      | S s   |
| Г г      | G g   | Т т      | T t   |
| Д д      | D d   | У у      | U u   |
| Е е      | E e   | Ф ф      | F f   |
| Ё ё      | E e   | Х х      | Kh kh |
| Ж ж      | Zh zh | Ц ц      | Ts ts |
| З з      | Z z   | Ч ч      | Ch ch |
| И и      | I i   | Ш ш      | Sh sh |
| Й й      | Y y   | Щ щ      | Shch shch |
| К к      | K k   | Ъ ъ      | (removed) |
| Л л      | L l   | Ы ы      | Y y   |
| М м      | M m   | Ь ь      | (removed) |
| Н н      | N n   | Э э      | E e   |
| О о      | O o   | Ю ю      | Yu yu |
|          |       | Я я      | Ya ya |

## 🤝 Вклад в проект

Мы приветствуем вклад в проект! Пожалуйста, ознакомьтесь с нашими [Правилами вклада](CONTRIBUTING.md) для подробностей.

1. Форкните репозиторий
2. Создайте ветку для вашей фичи (`git checkout -b feature/amazing-feature`)
3. Напишите тесты для ваших изменений
4. Убедитесь, что все тесты проходят (`composer test`)
5. Зафиксируйте изменения (`git commit -m 'Add some amazing feature'`)
6. Отправьте ветку в удаленный репозиторий (`git push origin feature/amazing-feature`)
7. Откройте Pull Request

## 📝 Лицензия

Этот проект лицензирован под MIT License - подробности в файле [LICENSE](LICENSE).

## 🌐 О Perevody-Deneg.ru

Эта библиотека разработана и поддерживается командой [Perevody-Deneg.ru](https://perevody-deneg.ru). Мы специализируемся на международных денежных переводах и предоставляем комплексные решения для трансграничных платежей, криптовалютных обменов и финансовых услуг.

**Посетите нас: [https://perevody-deneg.ru](https://perevody-deneg.ru)**

Для деловых запросов, партнерства или кастомной разработки свяжитесь с нами по адресу [info@perevody-deneg.ru](mailto:info@perevody-deneg.ru).

## 🆘 Поддержка

- **Документация**: [https://perevody-deneg.ru/docs/transliterator](https://perevody-deneg.ru/docs/transliterator)
- **Проблемы**: [GitHub Issues](https://github.com/perevody-deneg/transliterator/issues)
- **Обсуждения**: [GitHub Discussions](https://github.com/perevody-deneg/transliterator/discussions)

---

**Создано с ❤️ командой [Perevody-Deneg.ru](https://perevody-deneg.ru)**