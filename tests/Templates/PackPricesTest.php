<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\PurchaseCreditsBundle\Tests\Templates;

use c975L\PaymentBundle\Twig\SubscriptionExtension;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

// The prices a buyer compares the packs on, as the block writes them
class PackPricesTest extends TestCase
{
    private string $locale;

    // The French amounts the assertions are written in, whatever the machine's locale
    protected function setUp(): void
    {
        $this->locale = \Locale::getDefault();
        \Locale::setDefault('fr');
    }

    // The machine's locale given back to the other tests
    protected function tearDown(): void
    {
        \Locale::setDefault($this->locale);
    }

    // Whole amounts without their zeros, cents kept, a credit's price rounded to the cent
    public function testZerosAreLeftOutAndCentsKept(): void
    {
        $this->assertSame(['1 €', '5 €', '1 €', '22,50 €', '0,90 €', '10 €', '0,33 €'], $this->prices([
            ['id' => 1, 'credits' => 1, 'price' => 100],
            ['id' => 2, 'credits' => 5, 'price' => 500],
            ['id' => 3, 'credits' => 25, 'price' => 2250],
            ['id' => 4, 'credits' => 30, 'price' => 1000],
        ]));
    }

    // Every amount of the block rendered with these packs, the UiBundle components and the section head left out
    private function prices(array $packs): array
    {
        $source = (string) file_get_contents(\dirname(__DIR__, 2) . '/templates/blocks/Packs.html.twig');
        $twig = new Environment(new ArrayLoader([
            'packs' => (string) preg_replace('/<\/?twig:[^>]*>/', '', $source),
            '@c975LUi/components/Section/_head.html.twig' => '',
        ]), ['strict_variables' => true]);
        $shortPrice = new \ReflectionClass(SubscriptionExtension::class)->newInstanceWithoutConstructor()->shortPrice(...);
        $twig->addFilter(new TwigFilter('payment_short_price', $shortPrice));
        $twig->addFilter(new TwigFilter('trans', static fn (string $id, array $parameters = []): string => $parameters['%price%'] ?? $id));
        $twig->addFilter(new TwigFilter('sanitize_html', static fn (string $html): string => $html));
        $twig->addFunction(new TwigFunction('purchasecredits_packs', static fn (): array => $packs));
        $twig->addFunction(new TwigFunction('purchasecredits_balance', static fn (): ?int => null));
        $twig->addFunction(new TwigFunction('config', static fn (): ?string => null));
        preg_match_all('/\d+(?:,\d+)?\s€/u', $twig->render('packs', ['anchor_id' => 'packs']), $matches);

        return array_map(static fn (string $price): string => (string) preg_replace('/\s/u', ' ', $price), $matches[0]);
    }
}
