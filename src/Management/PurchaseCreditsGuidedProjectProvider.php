<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\PurchaseCreditsBundle\Management;

use c975L\ConfigBundle\Management\AbstractGuidedProjectProvider;
use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\PurchaseCreditsBundle\Controller\Management\CreditPackCrudController;
use c975L\PurchaseCreditsBundle\Controller\Management\CreditTransactionCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

// This bundle's guided projects, running the 10000 block GuidedProjectProviderInterface reserves them. Only the opening step of each carries an url: from there the parcours walks the screen the user has been sent to, highlighting the button or the field they are meant to use next
class PurchaseCreditsGuidedProjectProvider extends AbstractGuidedProjectProvider
{
    protected const string TRANSLATION_DOMAIN = 'purchasecredits';

    // SiteBundle's pages screen, named as a string: this bundle does not require SiteBundle, the one holding the pages a block is placed on
    private const string SITE_BUNDLE = 'c975LSiteBundle';
    private const string PAGE_CRUD_CONTROLLER = 'c975L\SiteBundle\Controller\Management\PageCrudController';

    /** @param array<string, class-string> $bundles */
    public function __construct(
        private readonly AdminUrlGeneratorInterface $adminUrlGenerator,
        private readonly ConfigServiceInterface $configService,
        #[Autowire(param: 'kernel.bundles')]
        private readonly array $bundles = [],
    ) {
    }

    public function getGuidedProjects(): array
    {
        $projects = [
            $this->packProject(),
            $this->giftProject(),
        ];

        // Read on the registered bundles rather than with class_exists(): what matters is what the app booted, not what happens to sit in vendor/
        if (array_key_exists(self::SITE_BUNDLE, $this->bundles)) {
            $projects[] = $this->blockProject();
        }

        return $projects;
    }

    // Putting a pack on sale, the one thing to do before a visitor can buy any credit
    private function packProject(): array
    {
        return self::project('purchasecredits_pack', 10010, $this->roleNeeded(), [
            ['key' => 'open', 'url' => $this->indexUrl(CreditPackCrudController::class)],
            ['key' => 'new', 'highlight' => '.action-new'],
            ['key' => 'credits', 'highlight' => '#CreditPack_credits'],
            ['key' => 'price', 'highlight' => '#CreditPack_price'],
            ['key' => 'published', 'highlight' => '#CreditPack_published'],
            ['key' => 'done'],
        ]);
    }

    // Giving or taking credits by hand, a line of the ledger that is never edited afterwards - a mistake is corrected by the line reversing it
    private function giftProject(): array
    {
        return self::project('purchasecredits_gift', 10020, $this->roleNeeded(), [
            ['key' => 'open', 'url' => $this->indexUrl(CreditTransactionCrudController::class)],
            ['key' => 'new', 'highlight' => '.action-new'],
            ['key' => 'user', 'highlight' => '#CreditTransaction_user'],
            ['key' => 'amount', 'highlight' => '#CreditTransaction_amount'],
            ['key' => 'description', 'highlight' => '#CreditTransaction_description'],
            ['key' => 'done'],
        ]);
    }

    // Placing the packs block on a page, the step that shows the packs to visitors. The mechanics of a block are SiteBundle's own "site-block" parcours, this one only names the kind to pick
    private function blockProject(): array
    {
        return self::project('purchasecredits_block', 10030, $this->configService->get('site-role-editor'), [
            ['key' => 'open', 'url' => $this->indexUrl(self::PAGE_CRUD_CONTROLLER)],
            ['key' => 'edit', 'highlight' => '.action-edit'],
            // The add button of UiBundle's block collection, the same selector SiteBundle's own parcours points at
            ['key' => 'add', 'highlight' => '[data-ui-sort-group="block"]:not([data-ui-move-target])'],
            // The row marker UiBundle's BlockType puts on the kind picker
            ['key' => 'kind', 'highlight' => '[data-kind-row]'],
            ['key' => 'save', 'highlight' => '.action-saveAndReturn'],
        ]);
    }

    // The listing a parcours opens on
    private function indexUrl(string $controller): string
    {
        return $this->adminUrlGenerator
            ->unsetAll()
            ->setController($controller)
            ->setAction(Action::INDEX)
            ->generateUrl()
        ;
    }

    // The role both CRUD controllers sit behind - a parcours walking screens the user can't open reads as a broken one
    private function roleNeeded(): string
    {
        return (string) $this->configService->get('site-role-admin');
    }
}
