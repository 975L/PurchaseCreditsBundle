# Changelog

## v5.11.0

Interface in twelve more languages

- Interface in Greek, Romanian, Czech, Slovak, Hungarian, Bulgarian, Croatian, Slovenian, Estonian, Latvian, Lithuanian and Icelandic, the spoken narrations staying in English, French and Spanish (01/01/2027)
- Credits section of the terms of sales: in the same languages (01/01/2027)
- Requires `c975l/payment-bundle` ^6.47.0 for its "added!" confirmation in the same languages (01/01/2027)

## v5.10.1

CI actions up to date

- CI actions bumped: setup-php 2.41.0, codeql-action v4.39.7 (01/01/2027)

## v5.10.0

Interface in Danish and Polish

- Interface in Danish and Polish, the spoken narrations staying in English, French and Spanish (31/12/2026)
- Credits section of the terms of sales: in the same languages (31/12/2026)
- Requires `c975l/payment-bundle` ^6.46.0 for its "added!" confirmation in the same languages (31/12/2026)

## v5.9.0

Interface in seven more languages

- Interface in Italian, German, Portuguese, Dutch, Swedish, Norwegian and Finnish, the spoken narrations staying in English, French and Spanish (31/12/2026)
- Credits section of the terms of sales: in the same languages (31/12/2026)
- Requires `c975l/payment-bundle` ^6.45.0 for its "added!" confirmation in the same languages (31/12/2026)

## v5.8.14

License headers and shorter comments

- License header on every source file (30/12/2026)
- Comments: shortened, one line each, in English (30/12/2026)

## v5.8.13

CI no longer failing on an outage of Codacy

- CI: upload of the coverage to Codacy no longer blocking (26/12/2026)

## v5.8.12

Contact address of the 975L Community

- Contact address of the 975L Community author given in `composer.json` (25/12/2026)

## v5.8.11

Pack prices without their zeros

- Prices of the packs and of a credit written without their decimals when they are zeros, "5 €" yet "22,50 €" (23/12/2026)
- Required `c975l/payment-bundle` ^6.39.5 (23/12/2026)

## v5.8.10

Under development warning and Composer stability settings removed

- Removed the README's "bundle under development" warning (21/12/2026)
- Removed `minimum-stability: dev` and `prefer-stable` from `composer.json`, every dependency resolving to a stable release (21/12/2026)

## v5.8.9

Guided projects and shared code moved onto CoreBundle's bases

- Moved the guided projects onto CoreBundle's `AbstractGuidedProjectProvider` (19/12/2026)
- Added a test on the narrations of the guided projects (19/12/2026)
- Moved the block form onto CoreBundle's `AbstractBlockType` (19/12/2026)
- Required `c975l/core-bundle` ^1.123 (19/12/2026)

## v5.8.8

Credit pack screen no longer failing on a lower-case currency

- Price field of the credit packs taking the site's currency in upper case (17/12/2026)

## v5.8.7

EasyAdmin 5.11 required

- `easycorp/easyadmin-bundle` ^5.11 required (12/12/2026)

## v5.8.6

Rector and PHPStan no longer pinned

- Rector and PHPStan no longer pinned, the CI installing Rector in its latest release again (05/12/2026)

## v5.8.5

Quality tools updated

- Quality tools updated to PHPStan 2.4.0 and Rector 2.9.3, Rector's new rules applied (04/12/2026)

## v5.8.4

Rector and PHPStan pinned

- Rector and PHPStan pinned in require-dev to the versions checked on every c975L bundle, Rector no longer installed by the CI (04/12/2026)

## v5.8.3

OpenSSF Scorecard

- OpenSSF Scorecard run weekly, its badge in the README (04/12/2026)

## v5.8.2

CI actions bumped, Dependabot grouped in one pull request

- CI actions bumped: checkout v7.0.1, setup-php 2.40.0, setup-python v7.1.0 (04/12/2026)
- Dependabot groups the action updates in one monthly pull request (04/12/2026)

## v5.8.1

Security policy, CI actions pinned by SHA

- Added `SECURITY.md`, vulnerabilities reported privately through GitHub (03/12/2026)
- CI actions pinned by SHA, kept up to date by Dependabot (03/12/2026)

## v5.8.0

MCP tools for the packs and hand-written ledger lines, for admins

- Added `credits_pack_save`, `credits_pack_delete`, `credits_balance` and `credits_adjust` (`Mcp\PurchaseCreditsAdminTools`) (30/11/2026)
- Requires `c975l/core-bundle` ^1.107 for `McpGuard` (30/11/2026)

## v5.7.3

Markdown lint allows the centred README banner

- `.markdownlint.json` allows only the `p` and `img` elements the centred banner uses (23/11/2026)

## v5.7.2

README banner centred, showcase film shown

- The contents of the README shown as a plain list again under its reference (23/11/2026)
- README banner centred, the showcase film's poster under the links, opening its YouTube video (23/11/2026)
- README support tip under its "Why" section (23/11/2026)

## v5.7.1

README opened on a short overview for humans

- README opened on a short overview for humans, the reference folded below it (23/11/2026)

## v5.7.0

Ledger reference unique per account

- [BC-Break] Unique index on `credit_transaction (user_id, reference)`, so a purchase cannot be credited twice (21/11/2026) **Needs db update** see [UPGRADE.md](UPGRADE.md)

## v5.6.1

php-http/discovery plugin allowed

- `php-http/discovery` plugin allowed in `allow-plugins`, so `composer qa` no longer stops on its prompt (21/11/2026)

## v5.6.0

Credits read on the site's MCP endpoint

- `PurchaseCreditsMcpProvider`: an agent reads the credit packs, the latest ledger lines and the totals, with the rights of its token's account, nothing written (21/11/2026)
- Requires `c975l/core-bundle` ^1.96 (21/11/2026)

## v5.5.1

CI replay runs the other PHP versions in parallel

- `bin/ci.sh`: tests on the other PHP versions run in parallel with `composer qa`, each in its own copy, its log shown only on failure (12/11/2026)
- `bin/ci.sh`: identical in every bundle, the versions printed are those of the binaries `composer qa` runs (12/11/2026)

## v5.5.0

[BC-Break] Refunds take credits back, test baskets write rehearsal lines

- [BC-Break] `CreditServiceInterface::takeBack()` and `grant()`'s `$testMode` argument (12/11/2026)
- A full refund or lost dispute takes the credits back, even below zero (12/11/2026)
- A basket paid in test mode writes rehearsal lines, counted only in test mode (12/11/2026)
- `spend()` reads the balance by a locking read (12/11/2026)
- A pack's price must be above zero, a free pack saved before is neither listed nor sold (12/11/2026)
- A placed order whose account is gone is refused at the checkout (12/11/2026)
- The ledger's user field is searched by autocomplete (12/11/2026)
- `CodeRulesTest` replays the audit's rules (12/11/2026)
- Requires `c975l/core-bundle` ^1.90 and `c975l/payment-bundle` ^6.26 (12/11/2026)

## v5.4.7

Composer states why a PHP version failed to resolve

- `bin/ci.sh`: Composer states why a PHP version failed to resolve (03/11/2026)

## v5.4.6

CI tests PHP 8.5 and 8.6, bin/ci.sh replays them locally

- CI runs the tests on PHP 8.5 and 8.6 besides the quality job on 8.4 (03/11/2026)
- `bin/ci.sh` runs the tests on each other PHP version installed locally (03/11/2026)

## v5.4.5

Lizard unpinned in ci.sh, stale CI comments corrected

- `bin/ci.sh` installs the latest `lizard`, as the CI does (02/11/2026)
- `bin/ci.sh` comment and message: the local vendor stays at its `composer.lock`, no symlinks (02/11/2026)
- CI workflow comment: `lizard` is no longer pinned (02/11/2026)

## v5.4.4

Security audit: the packs block sanitizes what the editor wrote

- `blocks/Packs`: `|raw` replaced with `|sanitize_html('c975l.rich')` (01/11/2026)
- Skill: an override of the block keeps the sanitizer (01/11/2026)
- Requires `c975l/core-bundle` ^1.85.0 (01/11/2026)

## v5.4.3

Lizard unpinned in the CI

- CI installs the latest `lizard` instead of pinning 1.17.31 (25/10/2026)

## v5.4.2

Icon-only row actions in the back office

- Packs and transactions indexes show their row actions icon-only, titled on hover (21/10/2026)
- Requires `c975l/core-bundle` ^1.72.2 (21/10/2026)

## v5.4.1

EasyAdmin 5.7

- Requires `easycorp/easyadmin-bundle` ^5.7 (14/10/2026)

## v5.4.0

Credits granted from the console, and their terms of sales section

- New `c975l:purchasecredits:grant <email> <credits> [--description=...]` command writing a ledger line (28/09/2026)
- New `templates/legal/terms-of-sales.{fr,en,es}.html.twig`: the credits section of UiBundle's terms of sales (28/09/2026)

## v5.3.0

The credits on the member's own page

- New `AccountSectionProvider`: the balance on ConfigBundle's `/account` (26/09/2026)
- The account section shows the balance with a button to the page selling the packs, found through `block_page_url()`, and the latest movements (27/09/2026)
- New `/account/credits` page (`purchasecredits_account_credits`): the whole ledger, 20 lines a page (27/09/2026)
- New `Management\AccountDataProvider`: the balance and ledger in ConfigBundle's data export (27/09/2026)
- Requires `c975l/core-bundle` ^1.45 (27/09/2026)

## v5.2.0

Packs drawn as UiBundle's pricing card

- Packs block price uses PaymentBundle's `price price--standalone` classes (26/09/2026)
- Removes the `purchasecredits-pack__price` class (26/09/2026)
- Each pack is UiBundle's pricing card (`card--pricing`) (26/09/2026)
- The packs' introduction is UiBundle's `text-hook`, flush left like a page's lead-in, its own centered rule removed (26/09/2026)
- **Breaking**: `purchasecredits-pack--featured` and `purchasecredits-pack__ribbon` removed, UiBundle's `card--featured` and `card-ribbon` taking their place (26/09/2026)
- Requires `c975l/payment-bundle` ^6.11 and `c975l/core-bundle` ^1.42.1 (26/09/2026)
- Adds the `purchasecredits-block` guided project placing the packs block on a page, offered when SiteBundle is registered (26/09/2026)

## v5.1.6

The packs block gets its own stylesheet and override hooks

- Adds `StylesheetProvider` and `sass/styles.scss` for the packs block (26/09/2026)
- Packs block shows the price per credit (26/09/2026)
- Packs block adds `packs_intro`, `pack_class`, `pack_top` and `pack_extra` Twig blocks (26/09/2026)
- Adds `purchasecredits-pack--featured` and `purchasecredits-pack__ribbon` classes (26/09/2026)
- Packs block aligns its "Buy" buttons in `.card-data` (26/09/2026)
- Packs block discount badge uses `badge-primary` (26/09/2026)
- Adds the `label.unit_price` translation (26/09/2026)

## v5.1.5

A visitor fills the basket and signs in at the checkout

- `CreditBasketItemProvider` implements PaymentBundle's `AccountBasketItemProviderInterface` (26/09/2026)
- A visitor may add a pack to the basket, the sign-in being asked at the checkout (26/09/2026)
- The packs block shows the "Buy" button to a visitor too (26/09/2026)
- Removes the `label.sign_in_to_buy` translation (26/09/2026)
- Requires `c975l/payment-bundle` ^6.10.1 (26/09/2026)

## v5.1.4

The README links the tutorials, block kinds and demo

- The README opens on its bundle page, tutorials, block kinds and live demo with its back-office (25/09/2026)
- Rector: `withAttributesSets()` replaces the Doctrine-only annotations set (25/09/2026)

## v5.1.3

Credit movements no longer count as an unused feature when empty

- Marks the `purchasecredits_transaction` menu entry as not `creatable` (25/09/2026)

## v5.1.2

Bump actions/setup-python to v6 in the CI

- CI: `actions/setup-python` v5 → v6 (25/09/2026)

## v5.1.1

Name the transaction's user by its identifier in the back office

- Credit movements screen shows and filters the user by `userIdentifier`, no `__toString()` required (25/09/2026)

## v5.1.0

A test mode, and packs for a demo site

- **`purchasecredits-test-mode`**, a dashboard toggle showing a test banner above the packs (24/09/2026) [Needs `c975l:config:load-all`]
- `PurchaseCreditsDemoFixtureProvider`: three packs on sale for a demo site (24/09/2026)
- The packs block and the basket fall back on euros while `shop-currency` is not set (24/09/2026)

## v5.0.0

Rewrite the bundle on the c975L core

- Rewrote the bundle on the c975L core (Symfony 8, `c975l/core-bundle`, `c975l/payment-bundle` v6): credit packs sold through the basket, a per-user ledger and `CreditServiceInterface` (24/09/2026)
- Added the `purchasecredits_packs` block and the `purchasecredits_packs()` / `purchasecredits_balance()` Twig functions (24/09/2026)
- Added the back-office screens for packs and credit movements (24/09/2026)
- Added the menu descriptions at the top of both back-office listings (24/09/2026)
- Added the guided projects for putting a pack on sale and giving credits by hand (24/09/2026)
- Added the anchor and background labels UiBundle's traits bring to the block's form (24/09/2026)
- Added the tests of the menu, the guided projects, the block form, the Twig functions, the entities, the repositories' bindings and the translation domain (24/09/2026)
- Added the bundle's logo and README banner (24/09/2026)
- Renamed the default branch `master` to `main`: `dev-master` becomes `dev-main` (24/09/2026)
- v4 is kept on the `4.x` branch

Upgrading from v4.x? **Check UPGRADE.md**

## v4.0

- Changed `localizeddate` to `format_datetime` (11/10/2021)

Upgrading from v3.x? **Check UPGRADE.md**

## v3.6

- Changed `Symfony\Component\Translation\TranslatorInterface` to `Symfony\Contracts\Translation\TranslatorInterface` (03/09/2021)

## v3.5

- Removed versions constraints in composer (03/09/2021)

## v3.4.1

- Cosmetic changes due to Codacy review (04/03/2020)

## v3.4

- Removed use of symplify/easy-coding-standard as abandonned (19/02/2020)

## v3.3

- Changed doctrine-bundle version (19/01/2020)

## v3.2

- Changed the behaviour of TransactionService->add() to allow adding a transaction by providing credits and description (11/08/2019)

## v3.1.1

- Changed forgotten transchoice (05/08/2019)

## v3.1

- Suppressed use of transchoice (05/08/2019)
- Made use of apply spaceless (05/08/2019)

## v3.0.1

- Updated `PurchaseCreditsEmail` to use `getPdfFilePath()` that returns the url instead of the content (15/07/2019)
- Added `c975LPayment.live` to add information about test (15/07/2019)

## v3.0

- Made use of c975LEmailBundle v3 which use Symfony/Mailer (15/07/2019)
- Made use of c975LPaymentBundle v3 (15/07/2019)
- Made use of KnpPagnigatorBundle v4 (15/07/2019)
- Drop support of Symfony 3.x (15/07/2019)

Upgrading from v1.x? **Check UPGRADE.md**

## v2.x

## v2.1.2.1

- Removed Bundle from AppBundle (14/07/2019)

## v2.1.2

- Modified tools to include a button to UserBundle dashboard if installed (14/07/2019)
- Modified creditsInformation template to use buttons instead of texts (14/07/2019)

## v2.1.1.1

- Changed Github's author reference url (08/04/2019)

## v2.1.1

- Made use of Twig namespace (11/03/2019)
- Added declaration of formFactory (11/03/2019)
- Renamed declaration of servicePdf (11/03/2019)
- Removed declaration of container as not used (11/03/2019)

## v2.1

- Modified Entity to specify lengths for strings (15/02/2019)
- Modified Entity to use typehint (15/02/2019)
- Documented the possibility to use `php bin/console make:migration` (15/02/2019)

## v2.0.4

- Removed deprecations for @Method (13/02/2019)
- Implemented AstractController instead of Controller (13/02/2019)
- Modified Dependencyinjection rootNode to be not empty (13/02/2019)

## v2.0.3

- Modified required versions in `composer.json` (25/12/2018)

## v2.0.2

- Added missing use (25/12/2018)

## v2.0.1

- Corrected `UPGRADE.md` for `php bin/console config:create` (03/12/2018)
- Added rector to composer dev part (23/12/2018)
- Modified required versions in composer (23/12/2018)

## v2.0

- Created branch 1.x (31/08/2018)
- Updated composer.json (01/09/2018)
- Updated `README.md` (01/09/2018)
- Added `bundle.yaml` (01/09/2018)
- Added `UPGRADE.md` (01/09/2018)
- Removed declaration of parameters in Configuration class as they are end-user parameters and defined in c975L/ConfigBundle (01/09/2018)
- Added Route `purchasecredits_config` (01/09/2018)
- Removed calls of `$container->getParameter()` (01/09/2018)

Upgrading from v1.x? **Check UPGRADE.md**

## v1.x

## v1.6.2

- Fixed Voter constants (31/08/2018)

## v1.6.1

- Used a `switch()` for the FormFactory more readable (27/08/2018)
- Renamed "purchaseCreditsConfig" to "config" in `PurchaseCreditsType` (27/08/2018)
- Changed the FormFactory to the right version and made use of it (27/08/2018)

## v1.6

- Replaced links in dashboard (transactions) by buttons (25/08/2018)
- Removed left 'Action' in Controllers method (25/08/2018)
- Made controller skinny (25/08/2018)
- Added documentation (25/08/2018)
- Added link to BuyMeCoffee (25/08/2018)
- Added link to apidoc (25/08/2018)
- Removed FQCN (25/08/2018)
- Split service in multiples files + Interface (25/08/2018)
- Updated `README.md` (25/08/2018)
- Made use of @ParamConverter for Payment (25/08/2018)
- Added IP Address to purchase form to be GDPR compliant
- Added GDPR checkbox to purchase form (25/08/2018)
- Added `PaymentController` (25/08/2018)
- Removed 'true ===' as not needed (25/08/2018)
- Added dependency on "c975l/config-bundle" and "c975l/services-bundle" (26/08/2018)
- Deleted un-needed translations (26/08/2018)

## v1.5.1

- Added missing breaks (03/08/2018)

## v1.5

- Made use of Voters for access rights (01/08/2018)

## v1.4.5.1

- Corrected `TransactionService` (30/07/2018)

## v1.4.5

- Injected `AuthorizationCheckerInterface` in Controllers to avoid use of `$this->get()` (30/07/2018)
- Made use of ParamConverter (30/07/2018)
- Moved `PurchaseCreditsService` > `addTransaction()` to `TransactionService` > `add()` (30/07/2018)
- Corrected `README.md` (30/07/2018)
- Added test to check if `addCredits()` method exists in User Class (30/07/2018)

## v1.4.4

- Removed required in composer.json (22/05/2018)
- Removed 'Action' in Controllers method as not requested anymore (29/07/2018)
- Use of Yoda-style (29/07/2018)
- Split of Controller files (29/07/2018)
- Created a Twig extension to display credits in place of doing so in Twig templates (29/07/2018)
- Added sentence about choosing number of credits on the purchase form (29/07/2018)
- Made Controller more SOLID compliant (29/07/2018)
- Added `_locale` variable in sendMail (29/07/2018)

## v1.4.3

- Corrected missing `$transaction` return when created (17/05/2018)

## v1.4.2

- Modified toolbars calls due to modification of c975LToolbarBundle (13/05/2018)
- Modified display for credit amount in transactions (13/05/2018)

## v1.4.1

- Added missing `createAccessDeniedException()` for transactions view (14/04/2018)

## v1.4

- Added TransactionService to simplify creation of Transaction [BC-Break] (04/04/2018)

## v1.3.3

- Changed "you" to 'I' in translations (01/04/2018)

## v1.3.2

- Added color display for remaining credits (27/03/2018)
- Added info about Twig access in `README.md` (28/03/2018)

## v1.3.1.2

- Corrected credits type in sql file (26/03/2018)
- Corrected french translation (26/03/2018)

## v1.3.1.1

- Corrected `README.md` (26/03/2018)

## v1.3.1

- Added `Resources/views/fragments/divData.html.twig` to display user's credits to be use by javascript (26/03/2018)

## v1.3

- Added Route to display transaction + example in `README.md` (26/03/2018)
- Added field payment order in transactions list (26/03/2018)

## v1.2

- Added send email when purchasing credits (21/03/2018)
- Added VAT config value (21/03/2018)
- Replaced text `not_enough_credits` by `no_credits` because having 0 credits may be enough on websites to have free services (26/03/2018)

## v1.1.1

- Modified label for Terms of Sales acceptance (21/03/2018)
- Added mandatory field (21/03/2018)

## v1.1

- Added core system files (21/03/2018)

## v1.0

- Creation of bundle (16/03/2018)
