---
name: c975l-purchasecredits
description: "Use this skill when working with prepaid credits in a Symfony application built on the c975L ecosystem with c975l/purchasecredits-bundle. Covers the credit packs sold through PaymentBundle's basket, the per-user ledger, and the spending API a site's own services call. Triggers on: credits, prepaid credits, credit pack, buy credits, spend credits, balance, CreditPack, CreditTransaction, CreditServiceInterface, getBalance, grant, spend, takeBack, refund, onBasketRefunded, RefundableBasketItemProviderInterface, InsufficientCreditsException, CreditBasketItemProvider, AccountBasketItemProviderInterface, sign in at checkout, purchasecredits_packs, purchasecredits_balance, AccountSectionProvider, AccountDataProvider, data export, my account, block_page_url, packs_intro, pack_class, pack_top, pack_extra, featured pack, StylesheetProvider, sign-up bonus, ledger, purchasecredits-test-mode, test mode, PurchaseCreditsShortcutProvider, PurchaseCreditsDemoFixtureProvider, demo fixtures, c975l:purchasecredits:grant, GrantCreditsCommand, give credits from the console, terms of sales, CGV, legal credits section, MCP, McpToolProviderInterface, PurchaseCreditsMcpProvider, credits_packs, credits_transactions, credits_totals, findLatest, totals, AI agent, agent token, /api/mcp."
---

# c975L PurchaseCreditsBundle

> Prepaid credits on the c975L core — credit packs sold through the basket, a per-user ledger and a spending API the site's own services call. Checkout is delegated to `c975l/payment-bundle`.

**Package:** `c975l/purchasecredits-bundle` · **Namespace:** `c975L\PurchaseCreditsBundle\` · **Twig namespace:** `@c975LPurchaseCredits` · **Translation domain:** `purchasecredits`

**Key source paths** (relative to the package root):
`src/Entity/`, `src/Repository/`, `src/Service/`, `src/Exception/`, `src/Command/`, `src/Controller/Management/`, `src/Management/`, `src/Twig/Extension/`, `src/Form/Block/`, `src/Mcp/`, `templates/blocks/`, `templates/management/`, `templates/legal/`, `sass/`, `config/services.yaml`, `config/configs.json`

**Related documentation:** this package's `README.md` is the reference. The ecosystem's rules (configuration, blocks, management contributions) live in `c975l/core-bundle`, the basket in `c975l/payment-bundle`.

**Related skills:** `c975l-payment-items` and `c975l-payment-checkout` in `c975l/payment-bundle`; `c975l-blocks` and `c975l-management` in `c975l/core-bundle`.

## What the site does, what the bundle does

- The bundle sells `CreditPack` rows through the basket (`CreditBasketItemProvider`, kind `purchasecredits`) and credits the account once the basket is paid.
- The site decides what costs credits. Its own services call `CreditServiceInterface`:

```php
use c975L\PurchaseCreditsBundle\Exception\InsufficientCreditsException;
use c975L\PurchaseCreditsBundle\Service\CreditServiceInterface;

public function __construct(private readonly CreditServiceInterface $creditService) {}

$balance = $this->creditService->getBalance($user);

try {
    $this->creditService->spend($user, 5, 'Short link /abc', (string) $shortcut->getId());
} catch (InsufficientCreditsException $exception) {
    // $exception->balance, $exception->amount - nothing was written
}

// A sign-up bonus, from the site's own registration code
$this->creditService->grant($user, 3, 'Welcome credits', 'signup');
```

From the console, `php bin/console c975l:purchasecredits:grant <email> <credits> --description="Goodwill gesture"` (`GrantCreditsCommand`) writes the same `grant()` line - a whole number above zero, the account found by email.

## Rules an agent must keep

- The ledger is the only truth: a balance is the sum of `CreditTransaction` lines. Never add a `credits` column on the user.
- A line is never edited nor deleted; a mistake is corrected by the reversing line (the back office only offers "new").
- A `reference` is unique per account (`uniq_credit_transaction_user_reference`): never reuse one for a second line of the same account - a service sold twice to one account takes a reference per sale, or none (NULLs never collide).
- `spend()` locks the user's row and reads the balance by a locking read (`sumForUserLocked()`) while it writes: never read `getBalance()` then write a line yourself.
- A refund takes the credits back (`CreditBasketItemProvider::onBasketRefunded()` calls `takeBack()`), even below zero: the credits spent since stay owed.
- A basket paid in PaymentBundle's test mode writes rehearsal lines (`grant()`'s `$testMode`, `CreditTransaction::isTestMode()`), counted by `CreditTransactionRepository` only while the payments run in test mode.
- A pack's price is above zero (`Assert\Positive`): credits offered go through `grant()`, never a free pack.
- `InsufficientCreditsException` leaves the EntityManager open: catch it and carry on, no reset needed.
- Credits land on an account: a visitor may fill the basket, PaymentBundle asks them to sign in at the checkout (`CreditBasketItemProvider` implements `AccountBasketItemProviderInterface`). Never hide the "Buy" button from a visitor.
- The price currency is PaymentBundle's `shop-currency`, falling back on `EUR` while it is not set; the block writes the prices through PaymentBundle's `payment_short_price` filter (cents in, "5 €" yet "22,50 €" out), never `format_currency` on a divided price.
- The block's `content` is what an editor wrote: a template overriding `blocks/Packs.html.twig` or filling `packs_intro` prints it through `|sanitize_html('c975l.rich')`, never `|raw`.
- The demo dataset (`PurchaseCreditsDemoFixtureProvider`) seeds three published packs and no ledger line: a site wanting a ledger to show writes it for the accounts it seeds itself.

## Test mode

`purchasecredits-test-mode` (bool, loaded by `c975l:config:load-all`) shows a warning banner above the packs: nothing is really sold. Admins flip it from a dashboard toggle tile (`PurchaseCreditsShortcutProvider`, route `management_purchasecredits_test_mode_toggle`). It is independent of PaymentBundle's own test mode, which is what actually keeps the charge fake and flags the ledger lines as rehearsals.

## Terms of sales

`templates/legal/terms-of-sales.{fr,en,es}.html.twig` hold the credits section (`data-legal-id="credits"`) that UiBundle's `france/terms-of-sales` model includes after "payment" when this bundle is installed. The include is `ignore missing`: keep the file names exact, a renamed file silently drops the section.

## Front

Place the `purchasecredits_packs` block on any page from the back office. Templates may also call `purchasecredits_packs()` and `purchasecredits_balance()` (null for a visitor).

The member's own page (ConfigBundle's `/account`) shows the balance through `Management\AccountSectionProvider` (position 20): `account/_section.html.twig` says the balance and links to the page selling the packs through UiBundle's `block_page_url('purchasecredits_packs')` (SiteBundle answering with the page carrying the block, `#<anchor>-<id>` when it has an anchor) — no link when no page shows them — then the latest `AccountSectionProvider::LATEST` movements (`account/_transactions.html.twig`) and, past them, a link to `/account/credits` (`purchasecredits_account_credits`, `AccountCreditsController`, `PER_PAGE` lines a page, `currentPage`/`pageCount` since SiteBundle's layout reads `page` as its Page). The packs themselves are not repeated there.

The block's styles ship in `sass/styles.scss`, added to every page by `StylesheetProvider`. A site extends `@c975LPurchaseCredits/blocks/Packs.html.twig` and fills its empty `packs_intro`, `pack_class`, `pack_top` and `pack_extra` blocks to say what a pack buys; each pack is UiBundle's pricing card (`card--pricing`), and `card--featured` (in `pack_class`) and a `card-ribbon` badge (in `pack_top`) put a pack forward. The pack's price takes PaymentBundle's `price price--standalone` classes, grown inside the pricing card by its `--price-size` token, so it is restyled there, not here.

## An agent reading the credits

`PurchaseCreditsMcpProvider` (key `credits`, `McpToolProviderInterface` of c975l/core-bundle) gives the site's `/api/mcp` its tools behind `site-role-admin`, three reading: `credits_packs` lists every pack with its credits, price in cents of `shop-currency` and VAT rate; `credits_transactions` the latest ledger lines of every account (`CreditTransactionRepository::findLatest()`), without naming the account; `credits_totals` the credits granted, spent and still held (`CreditTransactionRepository::totals()`). Both reads share the ledger's test-mode filter. `PurchaseCreditsAdminTools`, behind the same role, prices and offers the packs, reads an account's balance by its email and writes a line by hand in its ledger as the screen's "add" does; a written line never changes, the balance staying the sum of the ledger.
