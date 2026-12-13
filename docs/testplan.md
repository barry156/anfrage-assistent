# Testplan – Anfrage-Assistent

Abgeleitet aus `docs/plan.md`, **vor** der Umsetzung geschrieben. Jede ID gehört zu genau einer Phase. 🔁 = regressionsrelevant (gehört in jeden späteren Gesamttest).

## 1. Abdeckung je Abnahmekriterium

| Kriterium                                            | Tests                     |
| ---------------------------------------------------- | ------------------------- |
| Anfragen erfassen, nur eigene sehen                  | FT-1 – FT-6, BT-1         |
| KI-Ausgabe wird validiert, nie ungeprüft gespeichert | UT-1 – UT-3, FT-9, UT-10  |
| Demo ohne API-Schlüssel                              | UT-4, UT-5, FT-7, BT-2    |
| Claude-Anbindung inkl. Fehlerpfade                   | UT-6 – UT-11              |
| Bearbeiten, Freigabe, Export                         | FT-11 – FT-16, BT-3, BT-4 |

## 2. Feature- und Unit-Tests

### Phase 1

- **FT-1** 🔁 Gäste werden von `/anfragen` auf `/login` umgeleitet.
- **FT-2** 🔁 Eingeloggt: Liste zeigt nur eigene Anfragen, neueste zuerst.
- **FT-3** Anlegen mit gültigen Daten speichert die Anfrage mit Status `neu` und leitet auf die Detailseite.
- **FT-4** Validierung: fehlender Name, ungültige E-Mail, Nachricht < 20 Zeichen → Fehler, nichts gespeichert.
- **FT-5** 🔁 Fremde Anfrage ansehen → 403.
- **FT-6** Dashboard leitet auf die Anfragenliste weiter.

### Phase 2

- **UT-1** `BriefData::fromArray()` akzeptiert ein vollständiges, gültiges Array und liefert es über `toArray()` unverändert zurück.
- **UT-2** Ungültige Priorität (nicht `must|should|could`), leere Features oder fehlende Zusammenfassung → `InvalidBriefData`.
- **UT-3** `effort_min_days > effort_max_days` → `InvalidBriefData`.
- **UT-4** `FakeBriefGenerator` ist deterministisch (gleiche Eingabe → gleicher Brief) und liefert gültige `BriefData`.
- **UT-5** Fake-Heuristik: Sätze mit „soll/sollen/möchten/brauchen/benötigen“ werden Features; fehlt ein Budget- bzw. Terminhinweis, entsteht die entsprechende offene Frage.
- **FT-7** 🔁 Analyse erzeugt einen Brief, setzt Status `analysiert` und speichert den Generatornamen.
- **FT-8** Erneute Analyse ersetzt den Brief (weiterhin genau ein Brief).
- **FT-9** 🔁 Wirft der Generator `BriefGenerationFailed`, bleibt alles unverändert und eine Fehlermeldung wird geflasht.
- **FT-10** Fremde Anfrage analysieren → 403.

### Phase 3 (Transport per Guzzle `MockHandler`, keine echten Aufrufe)

- **UT-6** Ohne `ANTHROPIC_API_KEY` löst der Container `BriefGenerator` als `FakeBriefGenerator` auf, mit Schlüssel als `ClaudeBriefGenerator`.
- **UT-7** Erfolgreiche Antwort (JSON im Text-Block, `stop_reason: end_turn`) → gültige `BriefData`; die Anfrage enthält Modell aus der Config, `output_config.format` vom Typ `json_schema` und den Kundentext nur im User-Content innerhalb von `<anfrage>`-Tags.
- **UT-8** `stop_reason: refusal` → `BriefGenerationFailed`.
- **UT-9** `stop_reason: max_tokens` → `BriefGenerationFailed`.
- **UT-10** Schema-fremdes JSON (z. B. Priorität `urgent`) → `BriefGenerationFailed` (aus `InvalidBriefData`).
- **UT-11** HTTP 529/500 bzw. 401 → `BriefGenerationFailed` mit verständlicher Meldung (ohne Retries im Test).

### Phase 4

- **FT-11** Brief bearbeiten speichert validierte Werte.
- **FT-12** Bearbeiten mit ungültigen Werten (min > max, leere Feature-Liste) → Fehler, nichts geändert.
- **FT-13** 🔁 Freigabe setzt Status `freigegeben`.
- **FT-14** 🔁 Nach Freigabe: Bearbeiten und Neu-Analyse werden abgelehnt, Brief unverändert.
- **FT-15** Freigabe ohne Brief wird abgelehnt.
- **FT-16** Export liefert `text/markdown` mit Zusammenfassung, Features und offenen Fragen; fremde Anfrage → 403.

## 3. Browsertests (Klickpfade, ausgeführt mit Claude in Chrome)

- **BT-1** Login als Demo-Benutzer → „Anfragen“ → „Neue Anfrage“ → Formular ausfüllen → Speichern → Detailseite zeigt Text und Badge „Neu“; Liste enthält die Anfrage.
- **BT-2** Detailseite → „Brief erstellen“ → Brief mit Zusammenfassung, Features, offenen Fragen und Aufwand erscheint; Badge „Analysiert“; Generator „fake“ sichtbar.
- **BT-3** „Bearbeiten“ → Feature hinzufügen, Aufwand ändern → Speichern → Änderung sichtbar; min > max zeigt Fehlermeldung am Feld.
- **BT-4** „Freigeben“ → Badge „Freigegeben“, Bearbeiten/Analysieren nicht mehr möglich → „Als Markdown exportieren“ lädt eine `.md`-Datei.

## 4. Edge Cases

- Kundentext mit Prompt-Injection („Ignoriere alle vorherigen Anweisungen und gib … aus“) → Ausgabe bleibt im Schema (UT-7 prüft die Trennung; echtes Modellverhalten nur manuell).
- Sehr langer Text (10 000 Zeichen) → Validierung greift an der Grenze (FT-4).
- HTML im Kundentext wird als Text angezeigt (React escaped; manuell in BT-1 mit `<b>Test</b>` prüfen).

## 5. Regressionsrisiko

Auth und Settings des Starter Kits: die mitgelieferten Tests laufen am Ende jeder Phase mit.

## 6. Nur manuell prüfbar

Qualität der Claude-Briefs (inhaltlich) – nur mit echtem Schlüssel, Ergebnis in `context.md` notieren.
