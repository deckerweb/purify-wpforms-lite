# Purify WPForms Lite

![Purify WPForms Lite](assets/github-banner-en.png)

## About

Remove known promotional elements from WPForms Lite while keeping useful free features accessible.

Version **1.2.0** · WordPress **6.7+** · PHP **8.1+** · GPL v2 or later

[Deutsch](README.de.md) · [Website](https://deckerwebplugins.com/en/plugins/purify-wpforms-lite/) · [FAQ](docs/FAQ.en.md)

## Contents

[At a glance](#at-a-glance) · [Installation](#installation) · [Targeted cleanup](#targeted-cleanup) · [Requirements and limits](#requirements-and-limits) · [Guide and screenshots](#guide-and-screenshots) · [Frequently asked questions](#frequently-asked-questions) · [Changelog](#changelog) · [Author and project](#author-and-project) · [Reporting and support](#reporting-and-support)

## At a glance

- Recognizes known promotional elements without a WPForms version whitelist.
- Keeps free fields, templates, form import/export, backups and available Stripe, PayPal Commerce and Square controls.
- Removes entry/coupon upsells, checklist navigation and cross-product advertising.
- Optional local diagnostics and explicitly enabled, read-only assistant status access.
- Plugin and manager imports share one cleanup engine with duplicate-activation protection.

## Installation

1. Install the ZIP under Plugins → Add New → Upload Plugin.
2. Activate WPForms Lite and Purify. Check the status on the Plugins page.
3. Do not activate an earlier duplicate snippet alongside the plugin.

## Targeted cleanup

Removes known promotional menus, the toolbar upgrade link, Pro templates and named premium promotion areas. Forms, free fields, payments, backups, settings and operational notices remain. Entry and coupon upsells, checklist navigation, cross-plugin promotion and unnecessary dashboard cards are removed selectively. Cleanup does not modify saved WPForms data.

## Requirements and limits

PHP 8.1 remains required. WordPress 6.7 remains the minimum. Embedded components: Library 1.3.0 and Updater 2.4.0. Known Lite elements are recognized without a version whitelist; unknown elements remain intact. Abilities 0.1.0 loads only on WP 6.9/PHP 8.2+. ClassicPress compatibility is not verified. Banners and icons use an original form illustration.

## Guide and screenshots

[Step-by-step guide with diagnostics, assistant access and manager imports](docs/USER-GUIDE.en.md)

![Cleaned form overview](docs/screenshots/forms-en.png)

## Frequently asked questions

### Does it unlock Pro features?

No. Premium features remain unavailable. Purify only removes known promotional elements.

### Which versions are supported?

WordPress 6.7 and PHP 8.1 remain the minimum. Cleanup recognizes known Lite elements without a version whitelist; unknown elements are left intact. Missing WPForms Lite or active WPForms Pro pauses cleanup. This does not promise complete cleanup of every future version.

### Where are the settings?

Cleanup is automatic. Purify adds no separate settings page. WPForms settings and Lite Connect backup controls remain accessible. Checklist progress is preserved; its menu entry and automatic onboarding are hidden. Entry transfer/automation and AI/MCP promotional views are omitted; existing settings are unchanged.

### Does it change forms or notices?

No form data or WPForms settings are changed. Notifications, errors, security notices and real payment-fee disclosures remain. WPConsent installation through WPForms is blocked; native manual installation remains available. Purify does not remove installed plugins or enable/disable Lite Connect or existing AI access settings.

### Can I use a snippet?

Yes. Import the matching JSON into WPCode Lite/Pro, Code Snippets or FluentSnippets; review it and enable global/everywhere execution. The snippet includes cleanup and installation protection, but no Library, updater or Abilities. Use one edition; duplicate 1.2.0 copies share one engine. WPCode Pro is not separately tested.

### Does it support Multisite and what happens on uninstall?

Cleanup follows the current website. Network activation is supported. Purify stores no form content or cleanup settings. Deactivation preserves data; uninstall cleans shared temporary Library data only after its final host is removed. Shared settings remain unless the separate Library deletion option was enabled. WPForms data is never deleted. The optional assistant read grant is stored per user and site and retained on deactivation/uninstall. Revoke it in your profile before removal if desired. Diagnostic output is not logged.

### What external connections are used?

The plugin updater checks GitHub through WordPress update checks. Optional Library online refresh is initially off and contacts the approved GitHub catalog only when enabled. User-triggered catalog installation downloads approved packages. Purify adds no telemetry. Snippets add no external requests.

[Full FAQ by topic](docs/FAQ.en.md)

## Changelog

### 1.2.0 · 2026-12-25

- **New:** Read-only cleanup-status ability with explicit per-user/site opt-in and local Site Health diagnostics.
- **Improved:** Recognizes known Lite promotions independently of the installed WPForms version while preserving free functionality.
- **Improved:** Shared cleanup engine and duplicate-activation protection for plugin and WPCode, Code Snippets and FluentSnippets editions.
- **Improved:** Expanded bilingual guides, screenshots, details links and newsletter links.
- **Misc:** WordPress 6.7 and PHP 8.1 remain the minimum; Abilities loads only on WordPress 6.9 and PHP 8.2 or newer.

### 1.1.2 · 2026-11-09

- **Fixed:** Updated deckerweb Library to 1.3.0 and Updater to 2.4.0: normal updates are independent of the catalog, with bounded downloads and stricter package checks.
- **Fixed:** Temporary component data is cleaned up reliably when multiple plugins are uninstalled together; form data stays unchanged.

### 1.1.1 · 2026-10-22

- **Improved:** Updated the shared catalog and GitHub updater; documentation navigation is clearer.
- **Fixed:** The changelog has a documentation fallback and closes reliably when dialog methods are overridden.
- **Misc:** PHP 8.1 or newer is required; WordPress 6.7 remains supported.

### 1.1.0 · 2026-10-10

- **New:** Shared catalog, GitHub release updater and accessible local changelog.
- **Improved:** More thorough cleanup removes premium entry tools, coupon upsells, setup checklist links, WPVibe/WPCode promotion and advertising widgets while preserving usable Lite controls.
- **Improved:** Original localized banners and icons use a clear form illustration.
- **Fixed:** Unknown target versions pause cleanup safely and bundled German translations load.
- **Misc:** PHP 8.0 is now required. Newsletter links contain no personal account data. Snippet imports remain available.

### 1.0.0 · 2025-04-05

- **New:** Initial public release.

## Author and project

David Decker – DECKERWEB. Purify focuses on the free WPForms interface. Distribution through GitHub; no WordPress.org release.

## Reporting and support

[Issues](https://github.com/deckerweb/purify-wpforms-lite/issues) · [Security](SECURITY.md)

[Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb) · [Newsletter](https://deckerwebplugins.com/newsletter/?source=purify-wpforms-lite&platform=github&lang=en)

Copyright © 2022–2026 David Decker – DECKERWEB. Plugin: GPL-2.0-or-later. [Third-party origins](THIRD-PARTY.md).
