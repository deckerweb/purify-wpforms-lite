# User guide

[Deutsch](Anleitung)

## Choose your installation

Use the plugin ZIP for the integrated Library, GitHub updater, local changelog and optional Abilities. Use a manager JSON for cleanup only. Both editions use the same cleanup rules. Keep one edition active; duplicate 1.2.0 copies share a single engine. Disable older snippets before switching.

## Check the quieter interface

Open WPForms → All Forms and edit a test form. Free fields, templates, preview and Save remain available. Entries, Coupons, entry import/export/automation and cross-product promotional destinations are omitted where recognized. This does not unlock paid features.

## Payments and important notices

Stripe, PayPal Commerce and Square controls remain where WPForms Lite provides them. Purify does not connect accounts or change provider configuration. Transaction-fee disclosures and connection/security errors stay visible; promotional upgrade clauses are removed selectively.

## Read local diagnostics

Open Tools → Site Health → Info → Purify WPForms Lite, or use Diagnostics on the Plugins page. The section reports plugin/WPForms versions, cleanup availability, duplicate editions, Abilities availability and your read grant. It contains no forms, entries, credentials, paths or saved field values. It is not a log or proof that every possible promotion was removed.

## Optional assistant access

On WordPress 6.9+/PHP 8.2+, open Users → Profile → Purify WPForms Lite and explicitly enable read access for your own user on this site, then save the profile. It is off by default. The native ability purify-wpforms-lite/read-status returns the same bounded technical status. Unknown input fields, anonymous users and foreign site targets are rejected. Revoking the checkbox takes effect on subsequent requests. No write abilities or automatic external connections are provided. External REST/MCP clients still require authentication and a compatible configured transport; remote MCP/provider sessions are not certified.

## Install a manager import

WPCode Lite/Pro: Tools → Import, select ddw-purify-wpforms-lite.wpcode-lite.json. Code Snippets: Import → select ddw-purify-wpforms-lite.code-snippets.json. FluentSnippets: Export/Import → Import → select ddw-purify-wpforms-lite.fluentsnippets.json. Review before activation. Run PHP everywhere/globally, without conditional rules, so REST installation protection is available. Imports start inactive/draft. WPCode Pro is not separately tested.

## Pause, update or remove

The plugin remains activatable without WPForms Lite and explains the paused state on the Plugins page. WPForms Pro pauses cleanup. Unknown Lite versions no longer pause all rules: recognized elements are cleaned and unknown elements retained. Deactivation and removal preserve forms, settings and the per-user/site read grant. Revoke the grant in your profile first if desired. Shared Library settings follow its documented deletion choice; installed plugins and WPForms data are preserved.

## Troubleshooting

If a control looks missing, temporarily deactivate Purify or disable its snippet and compare the same WPForms screen. Report the WPForms/Purify versions, affected screen and relevant local diagnostic values, without entries, credentials or form submissions. New upstream markup can require an updated rule. Do not leave duplicate older snippets active.

## Views from the test installation

Neutral internal test installation with WordPress 7.2, WPForms Lite 2.0.6 and Purify 1.2.0. No customer site; forms shown contain test data. The overview shows the demo contact form with a visible search filter. Other WPForms versions may differ.

### All Forms

![All Forms](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/forms-en.png)

### Free form fields

![Free form fields](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/builder-en.png)

### Payment controls

![Payment controls](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/payments-en.png)

### Form import

![Form import](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/tools-en.png)

### Local diagnostics

![Local diagnostics](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/diagnostics-en.png)
