<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\PurchaseCreditsBundle\Tests\Translation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Loader\XliffFileLoader;
use Symfony\Component\Translation\Translator;

// The balance sentence covers every balance, a negative one included (a manual ledger line can take a user below zero)
class BalancePluralTest extends TestCase
{
    // Each locale against a negative, a zero, a single and two plural balances
    public static function balances(): iterable
    {
        foreach (['en', 'fr', 'es', 'it', 'no', 'pt', 'sv', 'nl', 'de', 'fi', 'da', 'pl', 'el', 'cs', 'hu', 'ro', 'sk', 'bg', 'hr', 'sl', 'et', 'lv', 'lt', 'is'] as $locale) {
            foreach ([-3, 0, 1, 2, 5] as $count) {
                yield $locale . ' ' . $count => [$locale, $count];
            }
        }
    }

    #[DataProvider('balances')]
    public function testEveryBalanceHasASentence(string $locale, int $count): void
    {
        $sentence = $this->translate('label.balance', $locale, $count);

        $this->assertNotSame('label.balance', $sentence);
        $this->assertStringNotContainsString('|', $sentence);
    }

    // Polish has a form of its own for 2 to 4 and 22 to 24, which a plain singular and plural would miss
    public static function polishForms(): iterable
    {
        yield 'balance of 1' => ['label.balance', 1, 'Masz 1 kredyt'];
        yield 'balance of 2' => ['label.balance', 2, 'Masz 2 kredyty'];
        yield 'balance of 5' => ['label.balance', 5, 'Masz 5 kredytów'];
        yield 'balance of 12' => ['label.balance', 12, 'Masz 12 kredytów'];
        yield 'balance of 22' => ['label.balance', 22, 'Masz 22 kredyty'];
        yield 'pack of 1' => ['label.pack_title', 1, '1 kredyt'];
        yield 'pack of 3' => ['label.pack_title', 3, '3 kredyty'];
        yield 'pack of 10' => ['label.pack_title', 10, '10 kredytów'];
    }

    #[DataProvider('polishForms')]
    public function testPolishPicksTheFormOfTheCount(string $key, int $count, string $expected): void
    {
        $this->assertSame($expected, $this->translate($key, 'pl', $count));
    }

    // The other locales with more than two forms, each against the counts that switch from one form to the next
    public static function packForms(): iterable
    {
        $forms = [
            'cs' => [1 => '1 kredit', 2 => '2 kredity', 5 => '5 kreditů', 22 => '22 kreditů'],
            'sk' => [1 => '1 kredit', 2 => '2 kredity', 5 => '5 kreditov', 22 => '22 kreditov'],
            'ro' => [1 => '1 credit', 2 => '2 credite', 19 => '19 credite', 20 => '20 de credite', 101 => '101 credite'],
            'hr' => [1 => '1 kredit', 2 => '2 kredita', 5 => '5 kredita', 21 => '21 kredit'],
            'sl' => [1 => '1 kredit', 2 => '2 kredita', 3 => '3 krediti', 5 => '5 kreditov', 101 => '101 kredit'],
            'lv' => [1 => '1 kredīts', 2 => '2 kredīti', 21 => '21 kredīts'],
            'lt' => [1 => '1 kreditas', 2 => '2 kreditai', 10 => '10 kreditų', 21 => '21 kreditas'],
        ];
        foreach ($forms as $locale => $counts) {
            foreach ($counts as $count => $expected) {
                yield $locale . ' ' . $count => [$locale, $count, $expected];
            }
        }
    }

    #[DataProvider('packForms')]
    public function testEachLocalePicksTheFormOfTheCount(string $locale, int $count, string $expected): void
    {
        $this->assertSame($expected, $this->translate('label.pack_title', $locale, $count));
    }

    // The sentence the shipped catalogue gives for a count
    private function translate(string $key, string $locale, int $count): string
    {
        $translator = new Translator($locale);
        $translator->addLoader('xliff', new XliffFileLoader());
        $translator->addResource('xliff', \dirname(__DIR__, 2) . '/translations/purchasecredits.' . $locale . '.xlf', $locale, 'purchasecredits');

        return $translator->trans($key, ['%count%' => $count], 'purchasecredits');
    }
}
