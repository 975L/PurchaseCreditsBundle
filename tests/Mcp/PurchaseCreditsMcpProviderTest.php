<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\PurchaseCreditsBundle\Tests\Mcp;

use c975L\ConfigBundle\Contract\UserInterface;
use c975L\ConfigBundle\Mcp\McpGuard;
use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\PurchaseCreditsBundle\Entity\CreditPack;
use c975L\PurchaseCreditsBundle\Entity\CreditTransaction;
use c975L\PurchaseCreditsBundle\Mcp\PurchaseCreditsAdminTools;
use c975L\PurchaseCreditsBundle\Mcp\PurchaseCreditsMcpProvider;
use c975L\PurchaseCreditsBundle\Repository\CreditPackRepository;
use c975L\PurchaseCreditsBundle\Repository\CreditTransactionRepository;
use c975L\PurchaseCreditsBundle\Service\CreditServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Mcp\Server\Exception\ToolCallException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PurchaseCreditsMcpProviderTest extends TestCase
{
    // The tools named under the "credits" key, none of them writing
    public function testTools(): void
    {
        $tools = iterator_to_array($this->provider()->getMcpTools(), false);

        $this->assertSame('credits', $this->provider()->getMcpKey());
        $this->assertSame(['credits_packs', 'credits_transactions', 'credits_totals', 'credits_pack_save', 'credits_pack_delete', 'credits_balance', 'credits_adjust'], array_map(static fn ($tool): string => $tool->name, $tools));
        $this->assertSame([false, false, false, true, true, false, true], array_map(static fn ($tool): bool => $tool->writes, $tools));
        $this->assertSame(['credits_pack_delete'], array_values(array_map(static fn ($tool): string => $tool->name, array_filter($tools, static fn ($tool): bool => $tool->destroys))));
    }

    // An account not managing the credits is refused every tool, before it reads or writes anything
    public function testEveryToolRefusedWithoutTheRole(): void
    {
        foreach ($this->provider(granted: false)->getMcpTools() as $tool) {
            $arguments = [];
            foreach (new \ReflectionFunction($tool->handler)->getParameters() as $parameter) {
                if ($parameter->isOptional()) {
                    break;
                }
                $type = $parameter->getType();
                $arguments[] = match ($type instanceof \ReflectionNamedType ? $type->getName() : 'string') {
                    'int' => 1,
                    default => 'item-1',
                };
            }
            try {
                ($tool->handler)(...$arguments);
                $this->fail(sprintf('%s was not refused.', $tool->name));
            } catch (ToolCallException $exception) {
                $this->assertStringContainsString('may not', $exception->getMessage(), $tool->name);
            }
        }
    }

    // A ledger line written by hand for the account named without a reference, a line of zero refused, a pack born unoffered
    public function testAdminTools(): void
    {
        $account = $this->createStub(UserInterface::class);
        $repository = $this->createStub(EntityRepository::class);
        $repository->method('findOneBy')->willReturn($account);
        $persisted = [];
        $entityManager = $this->createStub(EntityManagerInterface::class);
        $entityManager->method('getRepository')->willReturn($repository);
        $entityManager->method('persist')->willReturnCallback(static function (object $entity) use (&$persisted): void {
            $persisted[] = $entity;
        });
        $credits = $this->createStub(CreditServiceInterface::class);
        $credits->method('getBalance')->willReturn(40);
        $tools = new PurchaseCreditsAdminTools($this->guard(), $credits, $entityManager);

        $this->assertSame(40, $tools->adjust('item-1@example.com', -10, 'reason-1')['balance']);
        $this->assertSame(-10, $persisted[0]->getAmount());
        $this->assertSame($account, $persisted[0]->getUser());
        $this->assertNull($persisted[0]->getReference());
        $this->assertFalse($tools->savePack(null, 100, 990)['published']);
        try {
            $tools->adjust('item-1@example.com', 0, 'reason-1');
            $this->fail('A line of zero was not refused.');
        } catch (ToolCallException $exception) {
            $this->assertStringContainsString('other than zero', $exception->getMessage());
        }
    }

    // A pack read with its credits, price in cents, the currency charged and whether it is on sale
    public function testPacks(): void
    {
        $packs = $this->createStub(CreditPackRepository::class);
        $packs->method('findBy')->willReturn([new CreditPack()->setCredits(10)->setPrice(500)->setPublished(false)]);

        $this->assertSame([['id' => null, 'credits' => 10, 'price' => 500, 'currency' => 'CHF', 'vat' => 20.0, 'published' => false]], $this->provider($packs)->packs());
    }

    // A ledger line read without its account, the limit kept within bounds
    public function testTransactions(): void
    {
        $line = new CreditTransaction()->setAmount(-3)->setDescription('item-1')->setReference('catalog');
        $limits = [];
        $transactions = $this->createStub(CreditTransactionRepository::class);
        $transactions->method('findLatest')->willReturnCallback(static function (int $limit) use (&$limits, $line): array {
            $limits[] = $limit;

            return [$line];
        });

        $read = $this->provider(transactions: $transactions)->transactions(500);
        $this->provider(transactions: $transactions)->transactions(0);
        $this->assertSame(['id', 'date', 'amount', 'kind', 'description', 'reference', 'testMode'], array_keys($read[0]));
        $this->assertSame([-3, 'debit', 'item-1', 'catalog'], [$read[0]['amount'], $read[0]['kind'], $read[0]['description'], $read[0]['reference']]);
        $this->assertSame([50, 1], $limits);
    }

    // The ledger totals passed through as the repository sums them
    public function testTotals(): void
    {
        $transactions = $this->createStub(CreditTransactionRepository::class);
        $transactions->method('totals')->willReturn(['granted' => 10, 'spent' => 3, 'balance' => 7, 'lines' => 2]);

        $this->assertSame(['granted' => 10, 'spent' => 3, 'balance' => 7, 'lines' => 2], $this->provider(transactions: $transactions)->totals());
    }

    // An account that does not manage the credits is refused every tool
    #[DataProvider('tools')]
    public function testRefusedWithoutTheRole(string $tool): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider(granted: false)->{$tool}();
    }

    // Every tool of the provider
    public static function tools(): iterable
    {
        yield ['packs'];
        yield ['transactions'];
        yield ['totals'];
    }

    // The provider for an account managing the credits or not
    private function provider(?CreditPackRepository $packs = null, ?CreditTransactionRepository $transactions = null, bool $granted = true): PurchaseCreditsMcpProvider
    {
        $config = $this->createStub(ConfigServiceInterface::class);
        $config->method('get')->willReturnMap([['site-role-admin', 'ROLE_ADMIN'], ['shop-currency', 'CHF']]);
        $security = $this->createStub(Security::class);
        $security->method('isGranted')->willReturn($granted);

        return new PurchaseCreditsMcpProvider($packs ?? $this->createStub(CreditPackRepository::class), $transactions ?? $this->createStub(CreditTransactionRepository::class), $config, $security, new PurchaseCreditsAdminTools($this->guard($granted), $this->createStub(CreditServiceInterface::class), $this->createStub(EntityManagerInterface::class)));
    }

    // The guard of an account managing the credits or not
    private function guard(bool $granted = true): McpGuard
    {
        $config = $this->createStub(ConfigServiceInterface::class);
        $config->method('get')->willReturn('ROLE_ADMIN');
        $security = $this->createStub(Security::class);
        $security->method('isGranted')->willReturn($granted);
        $validator = $this->createStub(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());

        return new McpGuard($security, $config, $validator);
    }
}
