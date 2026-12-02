<?php

declare(strict_types=1);

namespace AssoConnect\PHPDateBundle\Tests\Translatable;

use AssoConnect\PHPDate\AbsoluteDate;
use AssoConnect\PHPDateBundle\Translatable\AbsoluteDateTranslatable;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

class AbsoluteDateTranslatableTest extends TestCase
{
    public function testTransWorks(): void
    {
        $translator = self::createStub(TranslatorInterface::class);

        $date = new AbsoluteDate('1987-09-07');

        $translatable = new AbsoluteDateTranslatable($date, \IntlDateFormatter::SHORT);
        self::assertSame('07/09/1987', $translatable->trans($translator, 'fr_FR'));
        self::assertSame('09/07/1987', $translatable->trans($translator, 'en_US'));
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function provideShortFormat(): iterable
    {
        yield 'fr' => ['2027-02-27', 'fr', '27/02/2027'];
        yield 'fr_FR' => ['2027-02-27', 'fr_FR', '27/02/2027'];
        yield 'en_US' => ['2027-02-27', 'en_US', '02/27/2027'];
        yield 'en' => ['2027-02-27', 'en', '02/27/2027'];
        yield 'en_GB' => ['2027-02-27', 'en_GB', '27/02/2027'];
        yield 'es' => ['2027-02-27', 'es', '27/02/2027'];
        yield 'es_ES' => ['2027-02-27', 'es_ES', '27/02/2027'];
        yield 'es_MX' => ['2027-02-27', 'es_MX', '27/02/2027'];
        yield 'es_CL dash separator' => ['2027-02-27', 'es_CL', '27-02-2027'];
        yield 'de dot separator' => ['2027-02-27', 'de', '27.02.2027'];
        yield 'nl dash separator' => ['2027-02-27', 'nl', '27-02-2027'];
        yield 'it' => ['2027-02-27', 'it', '27/02/2027'];
        yield 'es single-digit day and month' => ['2027-03-05', 'es', '05/03/2027'];
        yield 'en_US single-digit day and month' => ['2027-03-05', 'en_US', '03/05/2027'];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideShortFormat')]
    public function testShortFormat(string $date, string $locale, string $expected): void
    {
        $translatable = new AbsoluteDateTranslatable(new AbsoluteDate($date), \IntlDateFormatter::SHORT);

        self::assertSame($expected, $translatable->trans(self::createStub(TranslatorInterface::class), $locale));
    }

    public function testShortFormatFallsBackToIcuPatternWhenGeneratorRejectsLocale(): void
    {
        $translator = self::createStub(TranslatorInterface::class);
        $translatable = new AbsoluteDateTranslatable(new AbsoluteDate('2027-02-27'), \IntlDateFormatter::SHORT);

        // IntlDatePatternGenerator throws on fr_FR@euro while IntlDateFormatter accepts it
        self::assertSame('27/02/2027', $translatable->trans($translator, 'fr_FR@euro'));
        self::assertSame('27/02/2027', $translatable->trans($translator, 'fr_FR@euro'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideExplicitPattern(): iterable
    {
        yield 'es' => ['es', '2027-02-27'];
        yield 'en_US' => ['en_US', '2027-02-27'];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideExplicitPattern')]
    public function testExplicitPatternWins(string $locale, string $expected): void
    {
        $translatable = new AbsoluteDateTranslatable(
            new AbsoluteDate('2027-02-27'),
            \IntlDateFormatter::SHORT,
            'yyyy-MM-dd'
        );

        self::assertSame($expected, $translatable->trans(self::createStub(TranslatorInterface::class), $locale));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideMediumFormat(): iterable
    {
        yield 'es' => ['es', '5 mar 2027'];
        yield 'en_US' => ['en_US', 'Mar 5, 2027'];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideMediumFormat')]
    public function testMediumFormatKeepsIcuPattern(string $locale, string $expected): void
    {
        $translatable = new AbsoluteDateTranslatable(new AbsoluteDate('2027-03-05'), \IntlDateFormatter::MEDIUM);

        self::assertSame($expected, $translatable->trans(self::createStub(TranslatorInterface::class), $locale));
    }
}
