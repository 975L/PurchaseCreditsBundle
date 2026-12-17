<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\PurchaseCreditsBundle\Tests\Controller\Management;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\PurchaseCreditsBundle\Controller\Management\CreditPackCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

// The site's currency is stored in lower case, as Stripe takes it: the price field hands EasyAdmin its ISO code in upper case, or the packs' screen answers 500
class CreditPackFieldsTest extends TestCase
{
    // A lower-case currency read from the config reaches the price field in upper case
    public function testThePriceTakesTheCurrencyInUpperCase(): void
    {
        $configService = $this->createStub(ConfigServiceInterface::class);
        $configService->method('get')->willReturn('eur');
        $controller = new CreditPackCrudController($configService, $this->createStub(TranslatorInterface::class));

        $price = array_values(array_filter(iterator_to_array($controller->configureFields(Crud::PAGE_INDEX), false), static fn (FieldInterface $field): bool => 'price' === $field->getAsDto()->getProperty()))[0];

        $this->assertSame('EUR', $price->getAsDto()->getCustomOption(MoneyField::OPTION_CURRENCY));
    }
}
