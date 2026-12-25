# Fragen nach Themen

[English](FAQ-by-topic)

## Einstieg und Alltag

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

## Technische Fragen

### Funktioniert Multisite und was passiert bei der Deinstallation?

Die Bereinigung gilt für die aktuelle Website. Netzwerkaktivierung wird unterstützt. Purify speichert keine Formulardaten oder Bereinigungseinstellungen. Deaktivierung erhält Daten; die Deinstallation bereinigt temporäre Library-Daten erst nach Entfernung ihres letzten Hosts. Gemeinsame Einstellungen bleiben erhalten, sofern die separate Library-Löschoption nicht aktiviert wurde. WPForms-Daten werden niemals gelöscht. Die optionale Assistenten-Lesefreigabe wird je Benutzer und Website gespeichert und bei Deaktivierung/Deinstallation erhalten. Sie kann vor dem Entfernen im Profil widerrufen werden. Diagnoseausgaben werden nicht protokolliert.

### Welche externen Verbindungen gibt es?

Der Plugin-Updater prüft GitHub über WordPress-Updateabfragen. Der optionale Onlineabruf der Library ist zunächst ausgeschaltet und kontaktiert erst nach Aktivierung den freigegebenen GitHub-Katalog. Manuell angestoßene Kataloginstallationen laden freigegebene Pakete. Purify ergänzt keine Telemetrie. Snippets ergänzen keine externen Abrufe.
