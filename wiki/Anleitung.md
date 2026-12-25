# Anleitung

[English](User-guide)

## Installationsform wählen

Das Plugin-ZIP enthält Library, GitHub-Updater, lokalen Änderungsverlauf und optionale Abilities. Die Manager-JSONs enthalten nur die Bereinigung. Beide Varianten verwenden dieselben Regeln. Eine Variante aktiv halten; doppelte 1.2.0-Kopien teilen einen Kern. Ältere Snippets vor dem Wechsel deaktivieren.

## Ruhigere Oberfläche prüfen

WPForms → Alle Formulare öffnen und ein Testformular bearbeiten. Kostenlose Felder, Vorlagen, Vorschau und Speichern bleiben verfügbar. Einträge, Gutscheine, Eintragsimport/-export/-automatisierung und fremde Pluginwerbung werden bei Erkennung ausgeblendet. Kostenpflichtige Funktionen werden nicht freigeschaltet.

## Zahlungen und wichtige Hinweise

Stripe-, PayPal-Commerce- und Square-Bedienung bleiben erhalten, soweit WPForms Lite sie anbietet. Purify verbindet keine Konten und verändert keine Anbieter-Konfiguration. Transaktionsgebühren sowie Verbindungs- und Sicherheitshinweise bleiben sichtbar; Upgrade-Werbung wird gezielt entfernt.

## Lokale Diagnose lesen

Werkzeuge → Website-Zustand → Bericht → Purify WPForms Lite öffnen oder Diagnose in der Pluginliste verwenden. Angezeigt werden Plugin-/WPForms-Version, Verfügbarkeit der Bereinigung, doppelte Varianten, Abilities-Verfügbarkeit und die eigene Lesefreigabe. Keine Formulare, Einträge, Zugangsdaten, Pfade oder gespeicherten Feldwerte. Das ist kein Protokoll und kein Nachweis, dass jede mögliche Werbung entfernt wurde.

## Optionaler Assistentenzugriff

Ab WordPress 6.9/PHP 8.2 unter Benutzer → Profil → Purify WPForms Lite den Lesezugriff für den eigenen Benutzer auf dieser Website ausdrücklich erlauben und das Profil speichern. Standardmäßig aus. Die native Ability purify-wpforms-lite/read-status liefert denselben begrenzten technischen Status. Unbekannte Eingabefelder, anonyme Benutzer und fremde Website-Ziele werden abgewiesen. Ein Widerruf wirkt bei folgenden Anfragen. Es gibt keine Schreib-Abilities und keine automatische externe Verbindung. Externe REST-/MCP-Clients benötigen weiterhin Authentifizierung und einen passend eingerichteten Transport; externe MCP-/Anbietersitzungen sind nicht zertifiziert.

## Manager-Import installieren

WPCode Lite/Pro: Werkzeuge → Import, ddw-purify-wpforms-lite.wpcode-lite.json wählen. Code Snippets: Import → ddw-purify-wpforms-lite.code-snippets.json wählen. FluentSnippets: Export/Import → Import → ddw-purify-wpforms-lite.fluentsnippets.json wählen. Vor Aktivierung prüfen. PHP überall/global ohne Bedingungen ausführen lassen, damit der REST-Installationsschutz verfügbar ist. Importe beginnen inaktiv/als Entwurf. WPCode Pro wird nicht separat getestet.

## Pausieren, aktualisieren oder entfernen

Das Plugin bleibt ohne WPForms Lite aktivierbar und erklärt die Pause in der Pluginliste. Mit aktivem WPForms Pro pausiert die Bereinigung. Unbekannte Lite-Versionen stoppen nicht mehr alle Regeln: Bekanntes wird bereinigt, Unbekanntes bleibt erhalten. Deaktivierung und Entfernen erhalten Formulare, Einstellungen und die Lesefreigabe je Benutzer/Website. Diese bei Bedarf vorher im Profil widerrufen. Gemeinsame Library-Einstellungen folgen deren Löschoption; installierte Plugins und WPForms-Daten bleiben erhalten.

## Fehler eingrenzen

Bei vermeintlich fehlender Bedienung Purify oder dessen Snippet vorübergehend deaktivieren und denselben WPForms-Bildschirm vergleichen. Purify-/WPForms-Version, betroffene Ansicht und relevante Diagnosewerte melden, ohne Einträge, Zugangsdaten oder Formularübermittlungen. Neues WPForms-Markup kann eine aktualisierte Regel erfordern. Ältere doppelte Snippets deaktiviert lassen.

## Ansichten aus der Testinstallation

Neutrale interne Testinstallation mit WordPress 7.2, WPForms Lite 2.0.6 und Purify 1.2.0. Keine Kundenwebsite; angezeigte Formulare sind Testdaten. Die Übersicht zeigt das Demo-Kontaktformular mit sichtbarem Suchfilter. Ansichten können bei anderen WPForms-Versionen abweichen.

### Alle Formulare

![Alle Formulare](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/forms-de.png)

### Kostenlose Formularfelder

![Kostenlose Formularfelder](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/builder-de.png)

### Zahlungsbedienung

![Zahlungsbedienung](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/payments-de.png)

### Formularimport

![Formularimport](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/tools-de.png)

### Lokale Diagnose

![Lokale Diagnose](https://github.com/deckerweb/purify-wpforms-lite/raw/main/docs/screenshots/diagnostics-de.png)
