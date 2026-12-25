# Purify WPForms Lite

![Purify WPForms Lite](assets/github-banner-de.png)

## Kurzvorstellung

Entfernt bekannte Werbeelemente aus WPForms Lite und erhält nützliche Funktionen der kostenlosen Version.

Version **1.2.0** · WordPress **6.7+** · PHP **8.1+** · GPL v2 or later

[English](README.md) · [Website](https://deckerwebplugins.com/de/plugins/purify-wpforms-lite/) · [FAQ](docs/FAQ.de.md)

## Inhaltsverzeichnis

[Auf einen Blick](#auf-einen-blick) · [Installation](#installation) · [Gezielte Bereinigung](#gezielte-bereinigung) · [Voraussetzungen und Grenzen](#voraussetzungen-und-grenzen) · [Anleitung und Ansichten](#anleitung-und-ansichten) · [Häufige Fragen](#häufige-fragen) · [Änderungsverlauf](#änderungsverlauf) · [Autor und Projekt](#autor-und-projekt) · [Meldungen und Unterstützung](#meldungen-und-unterstützung)

## Auf einen Blick

- Erkennt bekannte Werbeelemente ohne WPForms-Versions-Whitelist.
- Erhält kostenlose Felder, Vorlagen, Formularimport/-export, Sicherungen und verfügbare Stripe-, PayPal-Commerce- und Square-Bedienung.
- Entfernt Eintrags-/Gutschein-Upsells, Checklisten-Navigation und fremde Pluginwerbung.
- Optionale lokale Diagnose und ausdrücklich freizugebender, rein lesender Statuszugriff für Assistenten.
- Plugin und Manager-Importe verwenden denselben Bereinigungskern mit Schutz vor doppelter Aktivierung.

## Installation

1. Installiere das ZIP unter Plugins → Installieren → Plugin hochladen.
2. Aktiviere WPForms Lite und Purify. Prüfe den Status in der Pluginliste.
3. Frühere doppelte Snippets nicht gleichzeitig mit dem Plugin aktivieren.

## Gezielte Bereinigung

Entfernt bekannte Werbemenüs, den Upgrade-Link in der Toolbar, Pro-Vorlagen und benannte Premium-Werbebereiche. Formulare, kostenlose Felder, Zahlungen, Sicherungen, Einstellungen und notwendige Hinweise bleiben erhalten. Eintrags- und Gutschein-Upsells, Checkliste, fremde Pluginwerbung und unnötige Dashboardkarten werden gezielt entfernt. Die Bereinigung verändert keine gespeicherten WPForms-Daten.

## Voraussetzungen und Grenzen

PHP 8.1 bleibt erforderlich. WordPress 6.7 bleibt die Mindestversion. Eingebettet: Library 1.3.0 und Updater 2.4.0. Bekannte Lite-Elemente werden ohne Versions-Whitelist erkannt; unbekannte Elemente bleiben erhalten. Abilities 0.1.0 lädt nur ab WP 6.9/PHP 8.2. ClassicPress-Kompatibilität ist nicht bestätigt. Banner und Icons verwenden eine eigenständige Formulargrafik.

## Anleitung und Ansichten

[Schrittweise Anleitung mit Diagnose, Assistentenzugriff und Manager-Importen](docs/USER-GUIDE.de.md)

![Bereinigte Formularübersicht](docs/screenshots/forms-de.png)

## Häufige Fragen

### Schaltet Purify Pro-Funktionen frei?

Nein. Premium-Funktionen bleiben nicht verfügbar. Purify entfernt nur bekannte Werbeelemente.

### Welche Versionen werden unterstützt?

WordPress 6.7 und PHP 8.1 bleiben die Mindestversionen. Die Bereinigung erkennt bekannte Lite-Elemente ohne Versions-Whitelist; unbekannte Elemente bleiben erhalten. Ohne WPForms Lite oder bei aktivem WPForms Pro pausiert die Bereinigung. Das verspricht keine vollständige Bereinigung jeder künftigen Version.

### Wo sind die Einstellungen?

Die Bereinigung erfolgt automatisch. Purify fügt keine eigene Einstellungsseite hinzu. WPForms-Einstellungen und Lite-Connect-Sicherungen bleiben erreichbar. Der Fortschritt der Checkliste bleibt erhalten; ihr Menüpunkt und automatische Einrichtungsweiterleitungen werden ausgeblendet. Eintrags-Import/-Export, Eintrags-Automatisierung und die KI/MCP-Werbeansichten entfallen; vorhandene Einstellungen bleiben unverändert.

### Ändert Purify Formulare oder Hinweise?

Formulardaten und WPForms-Einstellungen werden nicht verändert. Benachrichtigungen, Fehler-/Sicherheitshinweise und tatsächliche Zahlungsgebühren bleiben sichtbar. WPConsent-Installationen über WPForms werden blockiert; die native manuelle Installation bleibt möglich. Purify entfernt keine installierten Plugins und aktiviert oder deaktiviert weder Lite Connect noch vorhandene KI-Zugriffseinstellungen.

### Kann ich ein Snippet verwenden?

Ja. Die passende JSON-Datei in WPCode Lite/Pro, Code Snippets oder FluentSnippets importieren, prüfen und global/überall ausführen lassen. Das Snippet enthält Bereinigung und Installationsschutz, aber keine Library, keinen Updater und keine Abilities. Eine Variante verwenden; doppelte 1.2.0-Kopien teilen einen Kern. WPCode Pro wird nicht separat getestet.

### Funktioniert Multisite und was passiert bei der Deinstallation?

Die Bereinigung gilt für die aktuelle Website. Netzwerkaktivierung wird unterstützt. Purify speichert keine Formulardaten oder Bereinigungseinstellungen. Deaktivierung erhält Daten; die Deinstallation bereinigt temporäre Library-Daten erst nach Entfernung ihres letzten Hosts. Gemeinsame Einstellungen bleiben erhalten, sofern die separate Library-Löschoption nicht aktiviert wurde. WPForms-Daten werden niemals gelöscht. Die optionale Assistenten-Lesefreigabe wird je Benutzer und Website gespeichert und bei Deaktivierung/Deinstallation erhalten. Sie kann vor dem Entfernen im Profil widerrufen werden. Diagnoseausgaben werden nicht protokolliert.

### Welche externen Verbindungen gibt es?

Der Plugin-Updater prüft GitHub über WordPress-Updateabfragen. Der optionale Onlineabruf der Library ist zunächst ausgeschaltet und kontaktiert erst nach Aktivierung den freigegebenen GitHub-Katalog. Manuell angestoßene Kataloginstallationen laden freigegebene Pakete. Purify ergänzt keine Telemetrie. Snippets ergänzen keine externen Abrufe.

[Vollständige Fragen nach Themen](docs/FAQ.de.md)

## Änderungsverlauf

### 1.2.0 · 2026-12-25

- **Neu:** Rein lesende Status-Ability mit ausdrücklicher Freigabe je Benutzer und Website sowie lokaler Diagnose im Website-Zustand.
- **Verbessert:** Erkennt bekannte Lite-Werbung unabhängig von der installierten WPForms-Version und erhält kostenlose Funktionen.
- **Verbessert:** Gemeinsamer Bereinigungskern und Schutz vor doppelter Aktivierung für Plugin, WPCode, Code Snippets und FluentSnippets.
- **Verbessert:** Erweiterte zweisprachige Anleitungen, Screenshots sowie Details- und Newsletterlinks.
- **Sonstiges:** WordPress 6.7 und PHP 8.1 bleiben Mindestversionen; Abilities lädt erst ab WordPress 6.9 und PHP 8.2.

### 1.1.2 · 2026-11-09

- **Behoben:** deckerweb Library auf 1.3.0 und Updater auf 2.4.0 aktualisiert: normale Updates unabhängig vom Katalog, begrenzte Downloads und strengere Paketprüfung.
- **Behoben:** Temporäre Komponentendaten werden auch bei gemeinsamer Deinstallation mehrerer Plugins zuverlässig bereinigt; Formulardaten bleiben unverändert.

### 1.1.1 · 2026-10-22

- **Verbessert:** Gemeinsamen Katalog und GitHub-Updater aktualisiert; Dokumentation übersichtlicher verlinkt.
- **Behoben:** Der Änderungsverlauf hat einen Dokumentations-Fallback und lässt sich auch bei überschriebenen Dialogmethoden schließen.
- **Sonstiges:** PHP 8.1 oder neuer ist erforderlich; WordPress 6.7 bleibt unterstützt.

### 1.1.0 · 2026-10-10

- **Neu:** Gemeinsamer Katalog, GitHub-Updater und zugänglicher lokaler Änderungsverlauf.
- **Verbessert:** Gründlichere Bereinigung entfernt Premium-Eintragswerkzeuge, Gutschein-Upsells, Einrichtungs-Checkliste, WPVibe-/WPCode-Werbung und Werbe-Widgets; nutzbare Lite-Bedienelemente bleiben erhalten.
- **Verbessert:** Eigenständige lokalisierte Banner und Icons verwenden eine klare Formulargrafik.
- **Behoben:** Unbekannte Zielversionen pausieren sicher; mitgelieferte deutsche Übersetzungen werden geladen.
- **Sonstiges:** PHP 8.0 ist jetzt erforderlich. Newsletterlinks enthalten keine persönlichen Kontodaten. Snippet-Importe bleiben verfügbar.

### 1.0.0 · 2025-04-05

- **Neu:** Erste öffentliche Veröffentlichung.

## Autor und Projekt

David Decker – DECKERWEB. Purify konzentriert sich auf die kostenlose WPForms-Oberfläche. Vertrieb über GitHub; keine WordPress.org-Veröffentlichung.

## Meldungen und Unterstützung

[Issues](https://github.com/deckerweb/purify-wpforms-lite/issues) · [Security](SECURITY.md)

[Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb) · [Newsletter](https://deckerwebplugins.com/newsletter/?source=purify-wpforms-lite&platform=github&lang=de)

Copyright © 2022–2026 David Decker – DECKERWEB. Plugin: GPL-2.0-or-later. [Third-party origins](THIRD-PARTY.md).
