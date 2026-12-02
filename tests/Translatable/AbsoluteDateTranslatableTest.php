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
        $translator = $this->createMock(TranslatorInterface::class);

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
        yield 'es' => ['2027-02-27', 'es', '27/02/2027'];
        yield 'es single-digit day and month' => ['2027-03-05', 'es', '05/03/2027'];
        yield 'es_ES' => ['2027-03-05', 'es_ES', '05/03/2027'];
        yield 'es_MX already padded' => ['2027-03-05', 'es_MX', '05/03/2027'];
        yield 'es_CL dash separator' => ['2027-03-05', 'es_CL', '05-03-2027'];
        yield 'en' => ['2027-07-15', 'en', '07/15/2027'];
        yield 'en_US' => ['2027-03-05', 'en_US', '03/05/2027'];
        yield 'fr' => ['2027-03-05', 'fr', '05/03/2027'];
        yield 'fr_FR' => ['2027-03-05', 'fr_FR', '05/03/2027'];
        yield 'en_AU untouched' => ['2027-03-05', 'en_AU', '5/3/27'];
        yield 'esu is not Spanish' => ['2027-03-05', 'esu', '3/5/27'];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideShortFormat')]
    public function testShortFormat(string $date, string $locale, string $expected): void
    {
        $translatable = new AbsoluteDateTranslatable(new AbsoluteDate($date), \IntlDateFormatter::SHORT);

        self::assertSame($expected, $translatable->trans(self::createStub(TranslatorInterface::class), $locale));
    }

    public function testExplicitPatternWinsForSpanish(): void
    {
        $date = new AbsoluteDate('2027-03-05');
        $translatable = new AbsoluteDateTranslatable($date, \IntlDateFormatter::SHORT, 'd/M/yy');

        self::assertSame('5/3/27', $translatable->trans(self::createStub(TranslatorInterface::class), 'es'));
    }

    public function testOtherDateTypesAreUntouchedForSpanish(): void
    {
        $translatable = new AbsoluteDateTranslatable(new AbsoluteDate('2027-03-05'), \IntlDateFormatter::MEDIUM);

        self::assertSame('5 mar 2027', $translatable->trans(self::createStub(TranslatorInterface::class), 'es'));
    }
}
