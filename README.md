# PurchaseCreditsBundle

[![GitHub](https://img.shields.io/github/license/975L/PurchaseCreditsBundle)](https://github.com/975L/PurchaseCreditsBundle/blob/main/LICENSE)
[![Packagist Version](https://img.shields.io/packagist/v/c975l/purchasecredits-bundle)](https://packagist.org/packages/c975l/purchasecredits-bundle)
[![PHP Version](https://img.shields.io/packagist/php-v/c975l/purchasecredits-bundle)](https://packagist.org/packages/c975l/purchasecredits-bundle)
[![Codacy Grade](https://app.codacy.com/project/badge/Grade/566b313db5fe4cedbf11368f298f320a)](https://app.codacy.com/gh/975L/PurchaseCreditsBundle/dashboard)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/975L/PurchaseCreditsBundle/badge)](https://scorecard.dev/viewer/?uri=github.com/975L/PurchaseCreditsBundle)

<p align="center"><img src=".github/images/PurchaseCreditsBundle.svg" alt="PurchaseCreditsBundle"></p>

**Credit packs your visitors buy, and a balance your site spends from.**

**[Bundle page](https://bundles.975l.com/en/pages/purchasecredits-bundle) · [Tutorials](https://bundles.975l.com/en/tutoriels/purchasecredits-bundle) · [Block kinds](https://bundles.975l.com/en/pages/blocks/PurchaseCredits) · [Live demo](https://bundles.975l.com/demo/) · [Demo back-office](https://bundles.975l.com/demo/login)**

[![Watch the PurchaseCreditsBundle film](.github/images/showcase.jpg)](https://youtu.be/Yn3xPfxzH94)

▶ [Watch the film](https://youtu.be/Yn3xPfxzH94) · [PurchaseCreditsBundle's page](https://bundles.975l.com/en/pages/purchasecredits-bundle)

> **TL;DR** — PurchaseCreditsBundle sells packs of prepaid credits through PaymentBundle's basket and keeps each member's balance as a ledger of movements. What a credit buys is up to your site. It rests on CoreBundle and PaymentBundle: install it with Composer and run the migrations.

## What you get

- Credit packs priced and managed in the back office, sold through the basket
- A ledger per member: every purchase, gift or spending is a line, the balance is their sum
- Spending that cannot pass twice on the same credits
- A payment delivered twice credited only once
- A block showing the packs and the reader's balance, placed on any page
- The balance and its latest movements on the member's account page, with the whole history
- A test mode switched from the dashboard, and guided projects for the back office

## Quick start

```bash
composer require c975l/purchasecredits-bundle
```

Then follow the full [installation](#installation) section below.

## For AI agents

- Skills, read straight from `vendor/c975l/purchasecredits-bundle/skills/` by a coding agent:
  - [`c975l-purchasecredits`](skills/c975l-purchasecredits/SKILL.md) — selling packs, spending credits and reading the ledger
- MCP: an AI agent reads the packs, the ledger and the totals through the site's MCP endpoint (CoreBundle's `/api/mcp`), with the rights of its token's account, nothing written: `credits_packs`, `credits_transactions`, `credits_totals` (see [MCP tools](#mcp-tools)).

## Reference

> **For developers** — Credit packs sold through PaymentBundle's basket, a ledger per user whose sum is the balance, and `CreditServiceInterface::spend()` for the site's services. One route (the member's credit history), one config key (its test mode), no email of its own; the balance, with a link to the packs, also shows on the member's account page.

### Contents

- **Setup** — [requirements](#requirements) · [installation](#installation)
- **Using it** — [selling credits](#selling-credits) · [spending credits](#spending-credits) · [twig](#twig) · [translations](#translations) · [what it does not contribute](#what-this-bundle-deliberately-does-not-contribute) · [MCP tools](#mcp-tools) · [AI agent skills](#ai-agent-skills) · [upgrading from v4](#upgrading-from-v4)

---

## Why PurchaseCreditsBundle

Add PurchaseCreditsBundle on top of the shared [CoreBundle](https://github.com/975L/CoreBundle) foundation to sell credits and let the site spend them. The purchase flows through [PaymentBundle](https://github.com/975L/PaymentBundle)'s Basket/checkout engine (`BasketItemProviderInterface`) instead of duplicating one; what a credit buys is the site's own business, decided by its own services.

> [!TIP]
> If this project **helps you save development time**:
>
> - [**star** it on GitHub](https://github.com/975L/PurchaseCreditsBundle) — helps others find it
> - [**open an issue**](https://github.com/975L/PurchaseCreditsBundle/issues/new) to share how you use it — genuinely useful feedback
>
> And if you'd like to support the work directly, the **Sponsor** button at the top of the GitHub page is there for that.

---

## Features

- Credit packs — a number of credits at a price and a VAT rate — managed in the back office and sold through PaymentBundle's basket
- A ledger per user: every movement (purchase, gift, spending) is a line, and the balance is their sum — never a counter stored beside them
- A spending API, `CreditServiceInterface`, that locks the account while it reads the balance and writes, so two spendings at once cannot both pass on the same credits
- A payment delivered twice credited once: a purchase line answers to the basket number and the pack, a reference being unique per account in the database itself
- The `purchasecredits_packs` block, placed on any composed page, with the reader's balance, each pack's price per credit and a "Buy" button per pack
- The balance and the whole ledger in the member's data export (ConfigBundle's `/account/export`, through `AccountDataProviderInterface`)
- The member's balance on their account page (ConfigBundle's `/account`, through `AccountSectionProviderInterface`), with its latest movements, the whole ledger at `/account/credits` a page at a time, and a button to the page where the site shows the packs (UiBundle's `block_page_url()`, SiteBundle finding the page carrying the `purchasecredits_packs` block)
- Two back-office screens contributed to the EasyAdmin dashboard (`MenuProviderInterface`): the packs, and the ledger, which only ever adds lines
- Guided projects (`GuidedProjectProviderInterface`): putting a pack on sale, giving or taking credits by hand, and — when SiteBundle is registered — placing the packs block on a page
- Its own `purchasecredits` translation catalogue, in English, French, Spanish, Italian, German, Portuguese, Dutch, Swedish, Norwegian, Finnish, Danish, Polish, Greek, Romanian, Czech, Slovak, Hungarian, Bulgarian, Croatian, Slovenian, Estonian, Latvian, Lithuanian and Icelandic
- A test mode, `purchasecredits-test-mode`, switched from a dashboard tile (`ShortcutProviderInterface`): a banner above the packs says nothing is really sold
- A demo dataset (UiBundle's `DemoFixtureProviderInterface`): three packs on sale, and no ledger — its lines name accounts, which are the site's own
- Read-only tools for AI agents on the site's MCP endpoint — see [MCP tools](#mcp-tools)
- **A skill for coding agents**, shipped in the package and read straight from `vendor/` — see [AI agent skills](#ai-agent-skills)

---

## Requirements

- PHP >= 8.4, Symfony 8
- [c975L/CoreBundle](https://github.com/975L/CoreBundle) ^1.123 — ConfigBundle and UiBundle in one package: user accounts, the dashboard, the blocks
- [c975L/PaymentBundle](https://github.com/975L/PaymentBundle) — owns the Basket/checkout engine, installed and configured (payment provider keys, `shop-currency`)

---

## Installation

### Download

```bash
composer require c975l/purchasecredits-bundle
```

### Run migrations

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

Two tables: `credit_pack` and `credit_transaction`, whose lines go with the account they belong to (`ON DELETE CASCADE`). A `reference` is unique per account (`uniq_credit_transaction_user_reference`), lines without one being free of it. **Needs db update** from v5.6: see [UPGRADE.md](UPGRADE.md).

### Nothing to register by hand

No route to import, the stylesheet published by `php bin/console assets:install` - and one config key, loaded with the others by `php bin/console c975l:config:load-all`: the menu entries, the block kind, the basket provider, the stylesheet and the Twig functions are picked up by autoconfiguration. The block's "Buy" button is PaymentBundle's own `basket` Stimulus controller, registered by that bundle.

---

## Selling credits

1. In the back office, **Credits > Credit packs**: create the packs (credits, price in the shop's currency, VAT). A price is above zero: credits offered go through the ledger, never through a free pack.
2. Place the **Credit packs** block on a page. Every visitor sees a "Buy" button per pack, a signed-in one their balance too; credits landing on an account, a visitor is asked to sign in at the checkout.
3. Once the basket is paid, `CreditBasketItemProvider::onBasketPaid()` writes one ledger line per pack, with the number of credits frozen in the basket when it was filled — what the customer agreed to is what is credited, whatever the pack becomes before the payment.

A pack withdrawn from sale is refused at the checkout too, a basket living several days in the session. A basket filled before signing in is bound to the account signed in at the checkout; an order already placed whose account was deleted (a shared order paid by someone else) is refused, never handed to whoever pays it.

A full refund or a lost dispute takes the credits back (`RefundableBasketItemProviderInterface::onBasketRefunded()`): one reversing line per pack, referenced `<number>-<id>-refund`, written whatever the balance — the credits spent since stay owed, the balance going below zero.

A basket paid in PaymentBundle's test mode (`payment-test-mode`) writes rehearsal lines (`CreditTransaction::isTestMode()`), and so does `spend()` while that mode is on: the balance, the history and the data export count them only while the payments run in test mode, so credits bought with a test card are never spent once the site sells for real.

---

## Spending credits

```php
use c975L\PurchaseCreditsBundle\Exception\InsufficientCreditsException;
use c975L\PurchaseCreditsBundle\Service\CreditServiceInterface;

public function __construct(private readonly CreditServiceInterface $creditService) {}

// What is left
$balance = $this->creditService->getBalance($user);

// Takes credits, or writes nothing at all
try {
    $this->creditService->spend($user, 5, 'Short link /abc', (string) $shortcut->getId());
} catch (InsufficientCreditsException $exception) {
    // $exception->balance, $exception->amount
}

// Gives credits: a sign-up bonus from the site's own registration code, a gift
$this->creditService->grant($user, 3, 'Welcome credits', 'signup');
```

From the console, `php bin/console c975l:purchasecredits:grant <email> <credits> --description="Goodwill gesture"` writes the same line.

`spend()` locks the user's row and reads the balance by a locking read (`sumForUserLocked()`, `SELECT ... FOR UPDATE`) while it writes the line, so two spendings at once cannot both pass on the same credits, even inside a transaction the caller opened earlier. `takeBack()` writes a reversing line whatever the balance, for something since undone. Never read `getBalance()` and then write a line yourself. A `reference` is unique per account: a second `grant()`, `spend()` or `takeBack()` under one the account already has throws Doctrine's `UniqueConstraintViolationException`, so a service the site sells more than once to the same account gives each sale a reference of its own, or none. `InsufficientCreditsException` is thrown once the transaction is over, so the EntityManager stays open and the caller carries on.

The ledger is the only truth: never store a balance beside it. A line is never edited nor deleted — **Credits > Credit movements** only adds lines, a mistake being corrected by the reversing line.

---

## Twig

| Function | Returns |
| --- | --- |
| `purchasecredits_packs()` | the published packs, in the back office order |
| `purchasecredits_balance()` | the signed-in user's balance, `null` for a visitor |

Prices go through PaymentBundle's `payment_short_price` filter, which leaves out decimals that are zeros ("5 €", yet "22,50 €").

The block is never cached: the balance shown next to the packs belongs to whoever reads the page. Override `templates/bundles/c975LPurchaseCreditsBundle/blocks/Packs.html.twig` in the app to change its markup — or extend it and fill its empty `packs_intro`, `pack_class`, `pack_top` and `pack_extra` blocks to say what a pack buys on the site (each pack is UiBundle's pricing card: ` card--featured` in `pack_class` and a `card-ribbon` badge in `pack_top` put a pack forward).

---

## Translations

The bundle ships `translations/purchasecredits.<locale>.xlf` and resolves every label in its own **`purchasecredits`** domain — the spoken narrations of its guided projects in **`purchasecredits_narration`**, in English, French and Spanish — including the anchor and background fields UiBundle's traits add to the block's form. The one word it borrows — the "added!" confirmation of the basket — is PaymentBundle's.

A pack carries no free text to translate: its title, "%count% credits", comes from the catalogue, in the reader's language. A ledger line's description is written in the language of the basket it answers to.

---

## What this bundle deliberately does not contribute

ConfigBundle and UiBundle expose a long list of contribution points, and not branching one is a valid answer — it is only worth writing down:

| Point | Why not |
| --- | --- |
| Emails | the purchase is confirmed by PaymentBundle's own order email, like any basket |
| Sign-up bonus | registration is the application's own code (scaffolded), which calls `grant()` |
| Content translation | a pack has no free text: its title is "%count% credits", from the translation catalogue |
| "What's new", procedures | to be written once the bundle runs on a site |
| Scripts | the block's button is PaymentBundle's `basket` controller |
| Sitemap, linkable routes | no public page of its own: the packs are a block placed on the site's pages |
| Health check, status `extra` | nothing here calls for an action a maintainer takes |
| Import / export | a ledger is not a catalogue |

---

## MCP tools

The credits bring their tools to the site's MCP endpoint, `/api/mcp`, which c975l/core-bundle serves and opens (see its README, "Opening the site to AI agents"): `Mcp\PurchaseCreditsMcpProvider`, under the `credits` key of the agent tokens, for an account holding `site-role-admin` as on the back office. The packs are priced and offered, an account's balance read by its email address, and a line written by hand in its ledger as the screen's "add" does (`Mcp\PurchaseCreditsAdminTools`, checked with `McpGuard`); the lines already written never change.

| Tool | Does |
| --- | --- |
| `credits_packs` | Every pack, on sale or not, in the back office's order: credits, price in cents with `shop-currency`, VAT rate, whether it is on sale |
| `credits_transactions` | The latest ledger lines of every account, `limit` of them (50 at most), the latest first: date, signed amount, `credit` or `debit`, description, reference; the account is not named |
| `credits_totals` | The credits granted, spent and still held over every account, with the number of ledger lines |
| `credits_pack_save` | A pack added, unoffered until said so, or only the `credits`, `price` in cents, `vat`, `position` or `published` given of one changed |
| `credits_pack_delete` | A pack deleted, the orders that bought it keeping their frozen lines |
| `credits_balance` | The credits an account holds, found by its `email` |
| `credits_adjust` | A line written by hand in an account's ledger (`email`, signed `amount`, `description`), credits granted when positive and taken when negative; no `reference`, kept for the purchases |

The ledger lines and totals filter the rehearsal lines as the balance does: counted only while the payments run in test mode.

---

## AI agent skills

The package ships a skill of its own, `skills/c975l-purchasecredits/SKILL.md`, written for the coding agent of the site installing this bundle rather than for someone modifying it. Point your agent at it:

```text
vendor/c975l/purchasecredits-bundle/skills/
```

It holds what an agent gets wrong when left to its own habits — a `credits` column added on the user, a balance read and then written in two steps, a ledger line edited — alongside the services, entities and Twig functions, each named as it actually is in the sources.

Nothing is installed, nothing is copied into your project: the file sits in `vendor/` like any other part of the package and follows it at each `composer update`. A user of Claude Code wanting it to load by itself symlinks it into their own skills directory:

```bash
ln -s ../../vendor/c975l/purchasecredits-bundle/skills/c975l-purchasecredits .claude/skills/c975l-purchasecredits
```

`Tests\SkillsTest` keeps the file honest: every path, class member, Twig function and block kind it quotes is checked against the sources, so renaming any of them fails the build rather than leaving an agent confidently wrong.

---

## Upgrading from v4

v5 is a rewrite on the c975L core; nothing of v4's API survives. v4 (Symfony 4, legacy architecture) lives on the [`4.x`](https://github.com/975L/PurchaseCreditsBundle/tree/4.x) branch, and [UPGRADE.md](UPGRADE.md) gives the mapping and the SQL that takes over a v4 ledger.

---

## License

MIT — see [LICENSE](LICENSE).
