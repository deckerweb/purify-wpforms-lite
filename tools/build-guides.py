"""Maintain practical EN/DE guides and screenshot references from one source."""
from pathlib import Path
import json
r=Path(__file__).resolve().parents[1];c=json.loads((r/'resources/content.json').read_text());repo='https://github.com/deckerweb/purify-wpforms-lite'
sections={'en': [('Choose your installation',
         'Use the plugin ZIP for the integrated Library, GitHub updater, local changelog. Use a manager JSON for cleanup only. '
         'Both editions use the same cleanup rules. Keep one edition active; duplicate 1.2.0 copies share a single engine. '
         'Disable older snippets before switching.'),
        ('Check the quieter interface',
         'Open WPForms → All Forms and edit a test form. Free fields, templates, preview and Save remain available. Entries, '
         'Coupons, entry import/export/automation and cross-product promotional destinations are omitted where recognized. This '
         'does not unlock paid features.'),
        ('Payments and important notices',
         'Stripe, PayPal Commerce and Square controls remain where WPForms Lite provides them. Purify does not connect accounts '
         'or change provider configuration. Transaction-fee disclosures and connection/security errors stay visible; promotional '
         'upgrade clauses are removed selectively.'),
        ('Read local diagnostics',
         'Open Tools → Site Health → Info → Purify WPForms Lite, or use Diagnostics on the Plugins page. The section reports '
         'plugin/WPForms versions, cleanup availability and duplicate editions. It contains no forms, entries, credentials, paths '
         'or saved field values. It is not a log or proof that every possible promotion was removed.'),
        ('Install a manager import',
         'WPCode Lite/Pro: Tools → Import, select ddw-purify-wpforms-lite.wpcode-lite.json. Code Snippets: Import → select '
         'ddw-purify-wpforms-lite.code-snippets.json. FluentSnippets: Export/Import → Import → select '
         'ddw-purify-wpforms-lite.fluentsnippets.json. Review before activation. Run PHP everywhere/globally, without '
         'conditional rules, so REST installation protection is available. Imports start inactive/draft. WPCode Pro is not '
         'separately tested.'),
        ('Pause, update or remove',
         'The plugin remains activatable without WPForms Lite and explains the paused state on the Plugins page. WPForms Pro '
         'pauses cleanup. Unknown Lite versions no longer pause all rules: recognized elements are cleaned and unknown elements '
         'retained. Deactivation and removal preserve forms and settings. Shared Library settings follow its documented deletion '
         'choice; installed plugins and WPForms data are preserved.'),
        ('Troubleshooting',
         'If a control looks missing, temporarily deactivate Purify or disable its snippet and compare the same WPForms screen. '
         'Report the WPForms/Purify versions, affected screen and relevant local diagnostic values, without entries, credentials '
         'or form submissions. New upstream markup can require an updated rule. Do not leave duplicate older snippets active.')],
 'de': [('Installationsform wählen',
         'Das Plugin-ZIP enthält Library, GitHub-Updater, lokalen Änderungsverlauf. Die Manager-JSONs enthalten nur die '
         'Bereinigung. Beide Varianten verwenden dieselben Regeln. Eine Variante aktiv halten; doppelte 1.2.0-Kopien teilen '
         'einen Kern. Ältere Snippets vor dem Wechsel deaktivieren.'),
        ('Ruhigere Oberfläche prüfen',
         'WPForms → Alle Formulare öffnen und ein Testformular bearbeiten. Kostenlose Felder, Vorlagen, Vorschau und Speichern '
         'bleiben verfügbar. Einträge, Gutscheine, Eintragsimport/-export/-automatisierung und fremde Pluginwerbung werden bei '
         'Erkennung ausgeblendet. Kostenpflichtige Funktionen werden nicht freigeschaltet.'),
        ('Zahlungen und wichtige Hinweise',
         'Stripe-, PayPal-Commerce- und Square-Bedienung bleiben erhalten, soweit WPForms Lite sie anbietet. Purify verbindet '
         'keine Konten und verändert keine Anbieter-Konfiguration. Transaktionsgebühren sowie Verbindungs- und '
         'Sicherheitshinweise bleiben sichtbar; Upgrade-Werbung wird gezielt entfernt.'),
        ('Lokale Diagnose lesen',
         'Werkzeuge → Website-Zustand → Bericht → Purify WPForms Lite öffnen oder Diagnose in der Pluginliste verwenden. '
         'Angezeigt werden Plugin-/WPForms-Version, Verfügbarkeit der Bereinigung und doppelte Varianten. Keine Formulare, '
         'Einträge, Zugangsdaten, Pfade oder gespeicherten Feldwerte. Das ist kein Protokoll und kein Nachweis, dass jede '
         'mögliche Werbung entfernt wurde.'),
        ('Manager-Import installieren',
         'WPCode Lite/Pro: Werkzeuge → Import, ddw-purify-wpforms-lite.wpcode-lite.json wählen. Code Snippets: Import → '
         'ddw-purify-wpforms-lite.code-snippets.json wählen. FluentSnippets: Export/Import → Import → '
         'ddw-purify-wpforms-lite.fluentsnippets.json wählen. Vor Aktivierung prüfen. PHP überall/global ohne Bedingungen '
         'ausführen lassen, damit der REST-Installationsschutz verfügbar ist. Importe beginnen inaktiv/als Entwurf. WPCode Pro '
         'wird nicht separat getestet.'),
        ('Pausieren, aktualisieren oder entfernen',
         'Das Plugin bleibt ohne WPForms Lite aktivierbar und erklärt die Pause in der Pluginliste. Mit aktivem WPForms Pro '
         'pausiert die Bereinigung. Unbekannte Lite-Versionen stoppen nicht mehr alle Regeln: Bekanntes wird bereinigt, '
         'Unbekanntes bleibt erhalten. Deaktivierung und Entfernen erhalten Formulare, Einstellungen. Gemeinsame '
         'Library-Einstellungen folgen deren Löschoption; installierte Plugins und WPForms-Daten bleiben erhalten.'),
        ('Fehler eingrenzen',
         'Bei vermeintlich fehlender Bedienung Purify oder dessen Snippet vorübergehend deaktivieren und denselben '
         'WPForms-Bildschirm vergleichen. Purify-/WPForms-Version, betroffene Ansicht und relevante Diagnosewerte melden, ohne '
         'Einträge, Zugangsdaten oder Formularübermittlungen. Neues WPForms-Markup kann eine aktualisierte Regel erfordern. '
         'Ältere doppelte Snippets deaktiviert lassen.')]}
images=[('forms','All Forms / Alle Formulare'),('builder','Free form fields / Kostenlose Formularfelder'),('payments','Payment controls / Zahlungsbedienung'),('tools','Form import / Formularimport'),('diagnostics','Local diagnostics / Lokale Diagnose')]
for lang in ['en','de']:
 de=lang=='de';title='Anleitung' if de else 'User guide';other='USER-GUIDE.en.md' if de else 'USER-GUIDE.de.md'
 text='# '+title+'\n\n'+('[English]' if de else '[Deutsch]')+'('+other+')\n\n'+'\n\n'.join('## '+h+'\n\n'+p for h,p in sections[lang])
 text+='\n\n## '+('Ansichten aus der Testinstallation' if de else 'Views from the test installation')+'\n\n'+('Neutrale interne Testinstallation mit WordPress 7.2, WPForms Lite 2.0.6 und Purify 1.2.0. Keine Kundenwebsite; angezeigte Formulare sind Testdaten. Die Übersicht zeigt das Demo-Kontaktformular mit sichtbarem Suchfilter. Ansichten können bei anderen WPForms-Versionen abweichen.' if de else 'Neutral internal test installation with WordPress 7.2, WPForms Lite 2.0.6 and Purify 1.2.0. No customer site; forms shown contain test data. The overview shows the demo contact form with a visible search filter. Other WPForms versions may differ.')+'\n\n'
 text+='\n\n'.join('### '+label.split(' / ')[1 if de else 0]+'\n\n!['+label.split(' / ')[1 if de else 0]+'](screenshots/'+slug+'-'+lang+'.png)' for slug,label in images)+'\n'
 (r/'docs'/('USER-GUIDE.'+lang+'.md')).write_text(text)
 wiki=text.replace('(USER-GUIDE.en.md)','(User-guide)').replace('(USER-GUIDE.de.md)','(Anleitung)').replace('(screenshots/','('+repo+'/raw/main/docs/screenshots/')
 (r/'wiki'/('Anleitung.md' if de else 'User-guide.md')).write_text(wiki)
 p=r/('README.de.md' if de else 'README.md');s=p.read_text();needle='## '+('Häufige Fragen' if de else 'Frequently asked questions')
 more='## '+('Anleitung und Ansichten' if de else 'Guide and screenshots')+'\n\n['+('Schrittweise Anleitung mit Diagnose und Manager-Importen' if de else 'Step-by-step guide with diagnostics and manager imports')+'](docs/USER-GUIDE.'+lang+'.md)\n\n!['+('Bereinigte Formularübersicht' if de else 'Cleaned form overview')+'](docs/screenshots/forms-'+lang+'.png)\n\n'
 s=s.replace(needle,more+needle,1)
 old='[Häufige Fragen](#häufige-fragen)' if de else '[Frequently asked questions](#frequently-asked-questions)'
 s=s.replace(old,('[Anleitung und Ansichten](#anleitung-und-ansichten) · ' if de else '[Guide and screenshots](#guide-and-screenshots) · ')+old,1)
 s=s.replace(' · [FAQ]', ' · [Website](https://deckerwebplugins.com/'+lang+'/plugins/purify-wpforms-lite/) · [FAQ]',1)
 p.write_text(s)
f=r/'wiki/_Footer.md';f.write_text(f.read_text().replace('© 2022–2026', '[Website EN](https://deckerwebplugins.com/en/plugins/purify-wpforms-lite/) · [Website DE](https://deckerwebplugins.com/de/plugins/purify-wpforms-lite/)\n\n[Newsletter (English)](https://deckerwebplugins.com/newsletter/?source=purify-wpforms-lite&platform=github&lang=en) · [Newsletter (Deutsch)](https://deckerwebplugins.com/newsletter/?source=purify-wpforms-lite&platform=github&lang=de)\n\n© 2022–2026',1))
print('Expanded bilingual guides and five screenshot references per language.')
