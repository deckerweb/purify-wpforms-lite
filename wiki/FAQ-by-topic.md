# FAQ by topic

[Deutsch](Fragen-nach-Themen)

## Getting started and daily use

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

## Technical questions

### Does it support Multisite and what happens on uninstall?

Cleanup follows the current website. Network activation is supported. Purify stores no form content or cleanup settings. Deactivation preserves data; uninstall cleans shared temporary Library data only after its final host is removed. Shared settings remain unless the separate Library deletion option was enabled. WPForms data is never deleted. The optional assistant read grant is stored per user and site and retained on deactivation/uninstall. Revoke it in your profile before removal if desired. Diagnostic output is not logged.

### What external connections are used?

The plugin updater checks GitHub through WordPress update checks. Optional Library online refresh is initially off and contacts the approved GitHub catalog only when enabled. User-triggered catalog installation downloads approved packages. Purify adds no telemetry. Snippets add no external requests.
