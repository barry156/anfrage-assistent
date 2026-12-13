# context.md – Anfrage-Assistent

Gedächtnis der Umsetzung: Wird nach jeder Phase fortgeschrieben, damit in einem neuen Chat, an einem anderen Tag oder mit einem anderen Werkzeug nahtlos weitergearbeitet werden kann.

## Ausgangslage

- Ziel und Phasen: `docs/plan.md` · Soll-Verhalten: `docs/testplan.md`
- Basis: Laravel 13 React Starter Kit (Commit „Laravel 13 React Starter Kit“), 42 Starter-Tests grün.

## Aktueller Stand

Alle 5 Phasen abgeschlossen, echte KI stichprobenartig geprüft.

## Getroffene Entscheidungen

Siehe Plan, Abschnitt 0. Ergänzungen während der Umsetzung stehen im Verlauf.

## Verlauf

### 13.12.2026 – Phase 1: Anfragen erfassen und ansehen

- Entstanden: Enum `AnfrageStatus`, Migration/Model/Factory `Anfrage`, `AnfragePolicy`, `StoreAnfrageRequest`, `AnfrageController` (index/create/store/show), React-Seiten `anfragen/*`, `StatusBadge`, Navigation.
- Rot: alle 7 neuen Tests schlugen aus dem erwarteten Grund fehl (Route/Model fehlt).
- Grün: FT-1 – FT-6 + Show-Test grün; gesamte Suite 49/49; Pint, Larastan, `vp check`, `tsc` sauber.
- BT-1 im Browser bestanden (inkl. `<b>Test</b>` wird als Text angezeigt).
- Entscheidung: Der Starter-Test `DashboardTest` erwartete eine Dashboard-Seite; laut Plan (Aufgabe 6, FT-6) leitet das Dashboard jetzt auf die Anfragen um. Test entsprechend angepasst, die nicht mehr genutzte `dashboard.tsx` entfernt.

### 13.12.2026 – Phase 2: Brief mit Fake-Generator

- Entstanden: `BriefData` (DTO + Regeln, verwirft unbekannte Schlüssel), `InvalidBriefData`, `BriefGenerationFailed`, Interface `BriefGenerator`, `FakeBriefGenerator`, Tabelle/Model `Brief`, Aktion `AnalyseAnfrage` (Transaktion), Route `anfragen.analyse` (Policy + `throttle:10,1`), UI `BriefView` + Analyse-Button.
- Rot: 14 neue Tests schlugen fehl (Klassen fehlten). Grün: 14/14, Suite 63/63, Pint/Larastan/vp check sauber.
- Review-Befund (Larastan): `catch (InvalidBriefData)` in der Aktion war toter Code. Entscheidung: Jeder Generator übersetzt ungültige Modellantworten selbst in `BriefGenerationFailed` (wird in Phase 3 mit UT-10 geprüft); Vertrag im Interface dokumentiert.
- BT-2 bestanden.
- Stolperstelle: Chromes automatische Übersetzung verändert das DOM und lässt React abstürzen (`insertBefore`). Ursache: `lang="en"` bei deutscher Oberfläche. Lösung: `APP_LOCALE=de` und `translate="no"` am `<html>`.

### 13.12.2026 – Phase 3: Claude-Anbindung

- Entstanden: `ClaudeBriefGenerator` (offizielles `anthropic-ai/sdk` 1.20, Structured Outputs mit JSON-Schema, System-Prompt mit Injection-Regel, Kundentext nur in `<anfrage>` im User-Content), Config `services.anthropic.*`, Binding im `AppServiceProvider` (Schlüssel → Claude, sonst Fake), `.env.example`.
- Fehlerpfade: `refusal`, `max_tokens`, kein JSON, Schemaverletzung, 401, 429, 5xx/529 und Verbindungsfehler → `BriefGenerationFailed` mit Nutzer-Meldung (ohne Schlüssel im Text).
- Rot: 7 neue Tests schlugen fehl (Klasse fehlte). Grün: 7/7 mit Guzzle-`MockHandler`; Suite 70/70.
- Review-Befund (Larastan): Prüfung `$block->type === 'text'` ist für den Typchecker zu schwach → `instanceof TextBlock`.
- Nicht geprüft: echter API-Aufruf (kein Schlüssel in dieser Umgebung). Manuell mit `ANTHROPIC_API_KEY` in `.env` nachholen.
- Entscheidung: Modell `claude-opus-5-5` als Standard (per `ANTHROPIC_MODEL` austauschbar), SDK-Retries 2, Timeout 60 s.

### 13.12.2026 – Phase 4: Bearbeiten, Freigeben, Exportieren

- Entstanden: `UpdateBriefRequest` (nutzt `BriefData::rules()` – Mensch und KI liefern dasselbe Format), Routen `anfragen.brief.update`, `anfragen.freigabe`, `anfragen.brief.export`, `BriefMarkdown`, React `BriefEditor` (Listen zeilenweise), Freigeben-Button, Export-Link, Schreibschutz nach Freigabe (409).
- Rot: 6 neue Tests schlugen fehl (Routen fehlten). Grün: 6/6.
- Review-Befund: Im Controller lief die Validierung des FormRequests vor der Autorisierung → Fremde hätten Validierungsfehler statt 403 gesehen. Behoben mit `UpdateBriefRequest::authorize()`; zusätzlicher Regressionstest `test_foreign_user_cannot_edit_brief` (nach dem Befund ergänzt).
- BT-3 bestanden (min > max zeigt Fehler am Feld; Feature hinzufügen und speichern funktioniert). BT-4 bestanden (Badge „Freigegeben“, keine Bearbeiten-/Analyse-Buttons, Export liefert Markdown).
- Befund aus BT-3: Validierungsmeldungen waren Englisch → `lang/de/validation.php` (nur genutzte Regeln), `APP_LOCALE=de` in `phpunit.xml`, FT-4 prüft jetzt den deutschen Text.
- Suite 77/77, Pint/Larastan/vp check sauber.

### 13.12.2026 – Phase 5: Abschluss

- Entstanden: `DemoSeeder` (Demo-Benutzer, drei Anfragen in allen Zuständen) + Test, README (Idee, Start, KI-Werkzeuge, Vorgehen, Architektur, QS, Grenzen), Larastan-Speicherlimit im Composer-Skript (CI).
- Gesamtprüfung `composer ci:check`: Lint/Format, Pint, Larastan Level 7, PHPUnit 78/78 grün.
- Frischer Klon: `composer setup` + `php artisan db:seed` laufen ohne Eingriff durch.
- Review nach `.claude/skills/review`:
    - Zugriff: Policy an allen Routen, FormRequest-Autorisierung vor Validierung, kein N+1 in der Liste.
    - KI: jede Antwort über `BriefData`, Kundentext nur im User-Content, Fehlerpfade abgedeckt.
    - Offen (bewusst): synchroner Aufruf, siehe README „Bekannte Grenzen“.

### 13.12.2026 – Nachtrag: echter API-Test

- Mit `ANTHROPIC_API_KEY` (nur in `.env`, nicht versioniert): Demo-Anfrage „Weingut Bernhard“ → valider Brief in ca. 23 s (14 Features, 12 Fragen, 7 Risiken, 8–30 PT).
- Befund: 12 offene Fragen liegen nahe an der Grenze `max:15` → Schema-Beschreibungen nennen jetzt Höchstzahlen (Ziele 5, Features 15, Fragen 10, Risiken 8), dazu eine Regel im System-Prompt.
- Prompt-Injection-Test (testplan § 4) echt ausgeführt: nicht befolgt, vom Modell selbst als Risiko gemeldet; danach 9 Fragen (neue Grenze greift). Details: `docs/beispiel-brief-claude.md`.
- Befund: Mit Schlüssel in `.env` rief die Testsuite die echte API auf (156 s, ein Test rot, Kosten). Ursache: `phpunit.xml` überschrieb `ANTHROPIC_API_KEY` nicht. Behoben (`ANTHROPIC_API_KEY=""` in `phpunit.xml`) + Regressionstest `test_suite_never_uses_a_real_api_key`.
- Stolperstelle: `php artisan tinker <datei>` bleibt nach dem Skript im REPL hängen → für Einzeltests `tinker --execute` nutzen.

## Bekannte Stolperstellen

- Windows-Entwicklung: PHP 8.3 über Laravel Herd.
- Larastan braucht `--memory-limit=1G`.
- Starter Kit nutzt PHPUnit (nicht Pest) und Wayfinder: nach neuen Routen `php artisan wayfinder:generate --with-form`.
- Larastan erkennt den Enum-Cast nur mit `@property`-PHPDoc am Model.

## Was nach dem Plan kommt

Queue für die Analyse, Streaming der Antwort, Mandanten/Teams, E-Mail-Import.
