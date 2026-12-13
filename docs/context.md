# context.md – Anfrage-Assistent

Gedächtnis der Umsetzung: Wird nach jeder Phase fortgeschrieben, damit in einem neuen Chat, an einem anderen Tag oder mit einem anderen Werkzeug nahtlos weitergearbeitet werden kann.

## Ausgangslage

- Ziel und Phasen: `docs/plan.md` · Soll-Verhalten: `docs/testplan.md`
- Basis: Laravel 13 React Starter Kit (Commit „Laravel 13 React Starter Kit“), 42 Starter-Tests grün.

## Aktueller Stand

Phase 1 abgeschlossen. Nächste: Phase 2 (Brief mit Fake-Generator).

## Getroffene Entscheidungen

Siehe Plan, Abschnitt 0. Ergänzungen während der Umsetzung stehen im Verlauf.

## Verlauf

### 13.12.2026 – Phase 1: Anfragen erfassen und ansehen
- Entstanden: Enum `AnfrageStatus`, Migration/Model/Factory `Anfrage`, `AnfragePolicy`, `StoreAnfrageRequest`, `AnfrageController` (index/create/store/show), React-Seiten `anfragen/*`, `StatusBadge`, Navigation.
- Rot: alle 7 neuen Tests schlugen aus dem erwarteten Grund fehl (Route/Model fehlt).
- Grün: FT-1 – FT-6 + Show-Test grün; gesamte Suite 49/49; Pint, Larastan, `vp check`, `tsc` sauber.
- BT-1 im Browser bestanden (inkl. `<b>Test</b>` wird als Text angezeigt).
- Entscheidung: Der Starter-Test `DashboardTest` erwartete eine Dashboard-Seite; laut Plan (Aufgabe 6, FT-6) leitet das Dashboard jetzt auf die Anfragen um. Test entsprechend angepasst, die nicht mehr genutzte `dashboard.tsx` entfernt.

## Bekannte Stolperstellen

- Windows-Entwicklung: PHP 8.3 über Laravel Herd.
- Larastan braucht `--memory-limit=1G`.
- Starter Kit nutzt PHPUnit (nicht Pest) und Wayfinder: nach neuen Routen `php artisan wayfinder:generate --with-form`.
- Larastan erkennt den Enum-Cast nur mit `@property`-PHPDoc am Model.

## Was nach dem Plan kommt

Queue für die Analyse, Streaming der Antwort, Mandanten/Teams, E-Mail-Import.
