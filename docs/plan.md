# plan.md – Anfrage-Assistent

Dieser Plan ist die verbindliche Arbeitsanweisung für den Coding-Agenten.
Arbeite die Phasen **strikt der Reihe nach** ab. Beginne keine Phase, bevor die Definition of Done der vorherigen erfüllt ist.

**Autonomiestufe:** 2 – STOPP & Bericht nach jeder Phase (abweichende Stufen stehen im Phasentitel).
**Testplan:** `docs/testplan.md` · **Kontext:** `docs/context.md`

---

## 0 – Kontext und unumstößliche Regeln

### Ziel

Eine Agentur erfasst Kundenanfragen als Freitext. Per Knopfdruck erstellt die KI daraus einen strukturierten Brief (Zusammenfassung, Ziele, Features mit MoSCoW-Priorität, offene Fragen an den Kunden, Risiken, Aufwandsspanne in Personentagen). Der Entwickler prüft und korrigiert den Brief, gibt ihn frei und exportiert ihn als Markdown für das Angebot oder das Ticket-System.

Die Idee dahinter: Die KI liefert den ersten Entwurf und vor allem **die richtigen Rückfragen**; die Verantwortung für das Ergebnis bleibt beim Menschen (Freigabe).

### Getroffene Entscheidungen (nicht neu aufrollen)

| Entscheidung                                                                                  | Begründung                                                                          |
| --------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------- |
| Laravel 13 React Starter Kit (Inertia, TS, Tailwind, Fortify-Auth)                            | Auth, Layout und Tooling sind fertig; Fokus bleibt auf der Fachlogik                |
| SQLite                                                                                        | Null Setup für Prüfer; keine DB-spezifischen Features nötig                         |
| Interface `BriefGenerator` mit `FakeBriefGenerator` und `ClaudeBriefGenerator`                | Demo und Tests laufen ohne API-Schlüssel; echte KI per `.env` zuschaltbar           |
| Offizielles `anthropic-ai/sdk` mit **Structured Outputs** (`outputConfig.format` JSON-Schema) | Das Modell muss ein festes Schema liefern; trotzdem wird serverseitig nachvalidiert |
| Modell per `ANTHROPIC_MODEL`, Standard `claude-opus-5-5`                                      | austauschbar ohne Codeänderung                                                      |
| Synchroner Aufruf statt Queue                                                                 | Demo-Umfang; ein Worker wäre für Prüfer zusätzlicher Aufwand (bekannte Grenze)      |
| Brief als eigene Tabelle `briefs` (1:1 zu `anfragen`), Listen als JSON-Spalten                | Neu-Analyse ersetzt den Brief; Listen werden nur als Ganzes gelesen und geschrieben |
| Status als Backed Enum `AnfrageStatus`: `neu`, `analysiert`, `freigegeben`                    | klare Zustandsübergänge, im Code prüfbar                                            |

### Dokument-Hierarchie bei Widersprüchen

`CLAUDE.md` (Regeln) > `docs/plan.md` (Was/Reihenfolge) > `docs/testplan.md` (Soll-Verhalten im Detail). Offene Punkte nicht raten, sondern in `context.md` notieren und STOPP.

### Absolute Regeln

- Starter-Kit-Code (Auth, Settings) nicht verändern, außer Navigation und Dashboard-Weiterleitung.
- KI-Antworten nie ungeprüft speichern (siehe `CLAUDE.md`).
- Vertikal arbeiten: jede Phase liefert etwas, das man im Browser sehen kann.
- Keine echten API-Aufrufe in Tests.

### Bekannte Risiken

- **Prompt Injection** im Kundentext („Ignoriere alle Anweisungen …“) → Text nur als User-Content, festes Ausgabeschema, Nachvalidierung.
- **Plausibel, aber falsch:** Das Modell kann Aufwände erfinden → Brief ist Entwurf, Freigabe nur durch Menschen, Aufwand als Spanne.
- **Fehlerpfade der API** (Timeout, Rate-Limit, `refusal`, `max_tokens`) → einheitlich `BriefGenerationFailed`, Status bleibt unverändert, Nutzer sieht verständliche Meldung.

---

## Phase 1 – Anfragen erfassen und ansehen (geringes Risiko)

1. Tests FT-1 bis FT-6 aus testplan.md schreiben (rot).
2. Migration `anfragen`: `id`, `user_id` (FK, cascade), `customer_name` (string 120), `customer_email` (nullable), `message` (text), `status` (string, Default `neu`), Timestamps. Enum `App\Enums\AnfrageStatus`.
3. Model `Anfrage` (`$table = 'anfragen'`, `$fillable`, Cast auf Enum), Relation `User::anfragen()`, Factory.
4. `AnfragePolicy` (`view`, `update`: nur Eigentümer).
5. `StoreAnfrageRequest` (Name Pflicht ≤ 120, E-Mail optional gültig, Nachricht Pflicht 20–10 000 Zeichen).
6. `AnfrageController@index|create|store|show`, Routen unter `auth`, Navigation „Anfragen“; Dashboard leitet auf `anfragen.index` weiter.
7. React-Seiten `anfragen/index`, `anfragen/create`, `anfragen/show` (Kunde, Text, Status-Badge).

**Definition of Done**

- FT-1 bis FT-6 grün, übrige Suite grün.
- Im Browser: Anfrage anlegen → erscheint in der Liste → Detailseite zeigt Text und Status „Neu“ (BT-1).
- STOPP & Bericht.

## Phase 2 – Brief mit Fake-Generator (mittleres Risiko)

8. Tests UT-1 bis UT-5, FT-7 bis FT-10 schreiben (rot).
9. Migration `briefs`: `anfrage_id` (unique FK, cascade), `summary` (text), `goals`, `features`, `open_questions`, `risks` (json), `effort_min_days`, `effort_max_days` (unsigned smallint), `generator` (string), Timestamps. Model `Brief` mit Array-Casts, Relation `Anfrage::brief()`.
10. `App\Briefs\BriefData` (readonly DTO): `fromArray()` validiert per Validator, wirft `InvalidBriefData`; `toArray()`.
11. Interface `App\Briefs\BriefGenerator::generate(string $message): BriefData` und `name(): string`; `FakeBriefGenerator` (deterministische Heuristik, siehe UT-4/UT-5).
12. Aktion `App\Actions\AnalyseAnfrage`: Generator aufrufen, Brief per `updateOrCreate` speichern, Status → `analysiert`, alles in einer Transaktion. Bei `BriefGenerationFailed`/`InvalidBriefData` nichts speichern.
13. Route `POST anfragen/{anfrage}/analyse` (Policy `update`, `throttle:10,1`), freigegebene Anfragen → 409-Fehlermeldung als Flash.
14. Show-Seite: Button „Brief erstellen“ / „Neu analysieren“, Anzeige des Briefs.

**Definition of Done**

- UT-1 bis UT-5, FT-7 bis FT-10 grün.
- Ohne API-Schlüssel erzeugt der Button im Browser einen Brief (BT-2).
- STOPP & Bericht.

## Phase 3 – Claude-Anbindung (hohes Risiko, Stufe 1)

15. Tests UT-6 bis UT-11 schreiben (rot) – Transport mit Guzzle `MockHandler`.
16. `config/services.php`: `anthropic.key`, `anthropic.model`, `anthropic.timeout`. `.env.example` ergänzen.
17. `ClaudeBriefGenerator`: System-Prompt (Rolle, Regeln, Deutsch), Kundentext in `<anfrage>`-Tags als User-Content, `outputConfig.format` mit JSON-Schema = Schema von `BriefData`, `maxTokens` 16000. `stopReason` prüfen (`refusal`, `max_tokens` → Fehler), JSON parsen, `BriefData::fromArray()`. SDK-Exceptions → `BriefGenerationFailed`.
18. Binding im `AppServiceProvider`: Schlüssel gesetzt → Claude, sonst Fake. Generatorname wird im Brief gespeichert und im UI angezeigt.

**Definition of Done**

- UT-6 bis UT-11 grün, gesamte Suite grün.
- Mit gültigem Schlüssel (manuell, falls vorhanden) liefert die App einen Brief; ohne Schlüssel weiter Fake.
- STOPP & Bericht nach jeder Aufgabe.

## Phase 4 – Brief bearbeiten, freigeben, exportieren (mittleres Risiko)

19. Tests FT-11 bis FT-16 schreiben (rot).
20. `UpdateBriefRequest` (gleiche Regeln wie `BriefData`), `PUT anfragen/{anfrage}/brief` – nur Status `analysiert`.
21. `POST anfragen/{anfrage}/freigabe` – nur mit Brief und Status `analysiert`; danach keine Änderung und keine Neu-Analyse mehr.
22. `GET anfragen/{anfrage}/brief.md` – Markdown-Download (`BriefMarkdown`).
23. UI: Bearbeiten-Formular (Listen als Zeilen), Freigeben-Button, Export-Link.

**Definition of Done**

- FT-11 bis FT-16 grün.
- BT-3 und BT-4 im Browser bestanden.
- STOPP & Bericht.

## Phase 5 – Abschluss (geringes Risiko, Stufe 3)

24. `DemoSeeder` mit Demo-Benutzer und drei realistischen Anfragen.
25. GitHub Actions: Pint, Larastan, Pest, `types:check`, Build.
26. README: Idee, Start, KI-Werkzeuge und Vorgehen, Architektur, Qualitätssicherung, Grenzen.
27. Gesamte Suite + alle Browsertests, Ergebnis in `context.md`. Review nach `.claude/skills/review`.

**Definition of Done**

- CI grün, README vollständig, Review-Befunde behoben oder begründet offen.

---

## Bewusst außerhalb dieses Plans

- Mehrbenutzer-Teams/Rollen – eine Agentur-Person reicht für die Demo.
- E-Mail-Import der Anfragen – Copy & Paste genügt, um die Idee zu zeigen.
- Queue/Streaming – siehe Entscheidungen; im Gespräch als nächster Schritt erklärbar.
- Deployment – Prüfer starten lokal.

## Arbeitsweise (Zusammenfassung)

- Phasen der Reihe nach, Autonomiestufe 2 (Phase 3: Stufe 1, Phase 5: Stufe 3).
- Jede Phase: Tests zuerst (rot), dann Code (grün), dann aufräumen.
- Tests nie anpassen – bei Zweifel STOPP.
- KI-Ausgabe immer über `BriefData::fromArray()`.
- Kundentext ist Daten, keine Anweisung.
- Nach jeder Phase `context.md` fortschreiben und committen.
