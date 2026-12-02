<?php

declare(strict_types=1);

namespace AssoConnect\PHPDateBundle\Translatable;

use AssoConnect\PHPDate\AbsoluteDate;
use DateTimeZone;
use IntlDateFormatter;
use IntlDatePatternGenerator;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class AbsoluteDateTranslatable implements TranslatableInterface
{
    private AbsoluteDate $absoluteDate;
    private int $dateType;
    private string $pattern;
    private DateTimeZone $timezone;

    /**
     * Cache
     * @var IntlDateFormatter[]
     */
    private static array $formatters = [];

    public function __construct(
        AbsoluteDate $absoluteDate,
        int $dateType = IntlDateFormatter::SHORT,
        string $pattern = ''
    ) {
        $this->absoluteDate = $absoluteDate;
        $this->dateType = $dateType;
        $this->pattern = $pattern;
        $this->timezone = new DateTimeZone('UTC');
    }

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        if (null === $locale) {
            $locale = $translator->getLocale();
        }

        $key = implode('.', [$locale, $this->dateType, $this->pattern]);
        if (!isset(self::$formatters[$key])) {
            $formatter = new IntlDateFormatter(
                $locale,
                $this->dateType,
                IntlDateFormatter::NONE,
                $this->timezone,
                null,
                $this->pattern
            );

            if (IntlDateFormatter::SHORT === $this->dateType && '' === $this->pattern) {
                $pattern = $this->buildShortPattern($locale);
                if (null !== $pattern) {
                    $formatter->setPattern($pattern);
                }
            }

            self::$formatters[$key] = $formatter;
        }

        $formatted = self::$formatters[$key]->format($this->absoluteDate->startsAt($this->timezone));

        if (false === $formatted) {
            throw new \RuntimeException(sprintf('Cannot format %s', $this->absoluteDate->__toString()));
        }

        return $formatted;
    }

    /**
     * 2-digit day and month, 4-digit year, in the locale's order and separators;
     * null keeps ICU's short pattern when the generator rejects the locale (e.g. fr_FR@euro)
     */
    private function buildShortPattern(string $locale): ?string
    {
        try {
            $pattern = (new IntlDatePatternGenerator($locale))->getBestPattern('ddMMyyyy');
        } catch (\IntlException) {
            return null;
        }

        return false === $pattern ? null : $pattern;
    }
}
