<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\PurchaseCreditsBundle\Mcp;

use c975L\ConfigBundle\Contract\UserInterface;
use c975L\ConfigBundle\Mcp\McpGuard;
use c975L\ConfigBundle\Mcp\McpTool;
use c975L\PurchaseCreditsBundle\Entity\CreditPack;
use c975L\PurchaseCreditsBundle\Entity\CreditTransaction;
use c975L\PurchaseCreditsBundle\Service\CreditServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;

// The credits' screens, an administrator's like all of them: the packs sold priced and offered, an account's balance read and a line written by hand in its ledger, never an existing line changed
class PurchaseCreditsAdminTools
{
    public function __construct(
        private readonly McpGuard $guard,
        private readonly CreditServiceInterface $creditService,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /** @return iterable<McpTool> */
    public function getMcpTools(): iterable
    {
        yield new McpTool('credits_pack_save', 'Save a credit pack', 'Adds a credit pack, unoffered until said so, or changes only what is given of one: credits, price in cents, vat, position, published.', $this->savePack(...), true);
        yield new McpTool('credits_pack_delete', 'Delete a credit pack', 'Deletes a credit pack; the orders that bought it keep their frozen lines.', $this->deletePack(...), true, true);
        yield new McpTool('credits_balance', 'Account balance', 'The credits an account holds, found by its email address.', $this->balance(...));
        yield new McpTool('credits_adjust', 'Write a ledger line', 'Writes a line by hand in an account\'s ledger, found by its email address: credits granted when positive, taken when negative, with its reason; the lines already written never change.', $this->adjust(...), true);
    }

    // A pack added or the one named changed in what is given only
    /**
     * @param ?int   $pack      id of the pack changed, none to add one
     * @param ?int   $credits   the credits it gives
     * @param ?int   $price     its price in cents
     * @param ?float $vat       its tax rate in percent
     * @param ?int   $position  its rank among the packs
     * @param ?bool  $published whether it is on sale
     *
     * @return array{id: ?int, credits: ?int, price: ?int, published: bool}
     */
    public function savePack(?int $pack = null, ?int $credits = null, ?int $price = null, ?float $vat = null, ?int $position = null, ?bool $published = null): array
    {
        $this->admin();
        $row = null === $pack ? new CreditPack()->setPublished(false) : $this->pack($pack);
        $row->setCredits($credits ?? $row->getCredits())->setPrice($price ?? $row->getPrice());
        if (null !== $vat) {
            $row->setVat($vat);
        }
        if (null !== $position) {
            $row->setPosition($position);
        }
        if (null !== $published) {
            $row->setPublished($published);
        }
        $this->guard->valid($row);
        if (null === $row->getId()) {
            $this->entityManager->persist($row);
        }
        $this->entityManager->flush();

        return ['id' => $row->getId(), 'credits' => $row->getCredits(), 'price' => $row->getPrice(), 'published' => $row->isPublished()];
    }

    // A pack deleted
    /**
     * @param int $pack id of the pack
     *
     * @return array{id: int}
     */
    public function deletePack(int $pack): array
    {
        $this->admin();
        $this->entityManager->remove($this->pack($pack));
        $this->entityManager->flush();

        return ['id' => $pack];
    }

    // The credits an account holds
    /**
     * @param string $email the account's email address
     *
     * @return array{email: string, balance: int}
     */
    public function balance(string $email): array
    {
        $this->admin();

        return ['email' => trim($email), 'balance' => $this->creditService->getBalance($this->account($email))];
    }

    // A line written by hand in an account's ledger, as the screen's "add" does, without a reference: those answer to purchases, unique per account
    /**
     * @param string $email       the account's email address
     * @param int    $amount      credits granted when positive, taken when negative
     * @param string $description why, as the account reads it
     *
     * @return array{id: ?int, balance: int}
     */
    public function adjust(string $email, int $amount, string $description): array
    {
        $this->admin();
        if (0 === $amount || '' === trim($description)) {
            throw new ToolCallException('A ledger line takes an amount other than zero and its reason.');
        }
        $account = $this->account($email);
        $line = new CreditTransaction()->setUser($account)->setAmount($amount)->setDescription(trim($description));
        $this->guard->valid($line);
        $this->entityManager->persist($line);
        $this->entityManager->flush();

        return ['id' => $line->getId(), 'balance' => $this->creditService->getBalance($account)];
    }

    // The credits are the administrator's business, as on the back office
    private function admin(): void
    {
        $this->guard->role('site-role-admin', 'This account may not work on the credits.');
    }

    // A pack by its id
    private function pack(int $id): CreditPack
    {
        return $this->entityManager->find(CreditPack::class, $id) ?? throw new ToolCallException(sprintf('No credit pack %d.', $id));
    }

    // An account by its email address
    private function account(string $email): UserInterface
    {
        $account = $this->entityManager->getRepository(UserInterface::class)->findOneBy(['email' => trim($email)]);

        return $account instanceof UserInterface ? $account : throw new ToolCallException('No account holds this email address.');
    }
}
