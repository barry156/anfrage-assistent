<?php

namespace App\Briefs;

use Illuminate\Support\Str;

/**
 * Deterministischer Generator ohne KI: macht Demo und Tests unabhängig von einem API-Schlüssel.
 * Die Heuristik ist bewusst einfach – sie zeigt den Ablauf, nicht die Qualität eines Modells.
 */
class FakeBriefGenerator implements BriefGenerator
{
    private const REQUIREMENT = '/\b(soll|sollen|sollte|möchten|möchte|brauchen|braucht|benötigen|benötigt|wünschen|wollen)\b/iu';

    private const BUDGET = '/(budget|€|euro|kosten|preis)/iu';

    private const DEADLINE = '/(\bbis\b|deadline|termin zum|start|januar|februar|märz|april|mai|juni|juli|august|september|oktober|november|dezember|quartal|\bkw\b|wochen|monat)/iu';

    private const INTEGRATION = '/(schnittstelle|api|import|export|anbindung|integration|sap|datev|kalender)/iu';

    public function generate(string $message): BriefData
    {
        $sentences = $this->sentences($message);
        $requirements = array_values(array_filter(
            $sentences,
            fn (string $sentence) => preg_match(self::REQUIREMENT, $sentence) === 1,
        ));

        $features = [];
        foreach (array_slice($requirements, 0, 8) as $index => $sentence) {
            $features[] = [
                'title' => Str::limit($sentence, 120),
                'priority' => $index < 2 ? 'must' : 'should',
            ];
        }
        if ($features === []) {
            $features[] = ['title' => 'Anforderungen im Gespräch konkretisieren', 'priority' => 'must'];
        }

        $questions = ['Wer nutzt die Anwendung und wie viele Nutzer sind es?'];
        if (preg_match(self::BUDGET, $message) !== 1) {
            $questions[] = 'Welches Budget ist für das Projekt vorgesehen?';
        }
        if (preg_match(self::DEADLINE, $message) !== 1) {
            $questions[] = 'Bis wann soll die Lösung einsatzbereit sein?';
        }

        $risks = [];
        if (preg_match(self::INTEGRATION, $message) === 1) {
            $risks[] = 'Externe Systeme: Zugang und Dokumentation der Schnittstellen früh klären.';
        }
        $risks[] = 'Anforderungen sind aus Freitext abgeleitet und vor dem Angebot zu bestätigen.';

        $min = max(3, count($features) * 3);

        return BriefData::fromArray([
            'summary' => Str::limit($sentences[0] ?? $message, 300),
            'goals' => [Str::limit($requirements[0] ?? $sentences[0] ?? $message, 200)],
            'features' => $features,
            'open_questions' => $questions,
            'risks' => $risks,
            'effort_min_days' => $min,
            'effort_max_days' => $min * 2,
        ]);
    }

    public function name(): string
    {
        return 'fake';
    }

    /** @return list<string> */
    private function sentences(string $text): array
    {
        $parts = preg_split('/(?<=[.!?])\s+|\R+/u', trim($text)) ?: [];

        return array_values(array_filter(
            array_map(fn (string $part) => trim($part), $parts),
            fn (string $part) => mb_strlen($part) > 3 && ! preg_match('/^(hallo|guten tag|liebe|sehr geehrte)\b[^.!?]*,?$/iu', $part),
        ));
    }
}
