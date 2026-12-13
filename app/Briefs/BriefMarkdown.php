<?php

namespace App\Briefs;

use App\Models\Anfrage;

class BriefMarkdown
{
    private const PRIORITY_LABELS = ['must' => 'Muss', 'should' => 'Soll', 'could' => 'Kann'];

    public function render(Anfrage $anfrage, BriefData $brief): string
    {
        $lines = [
            '# Brief: '.$anfrage->customer_name,
            '',
            '_Status: '.$anfrage->status->label().' · Stand: '.now()->format('d.m.Y').'_',
            '',
            '## Zusammenfassung',
            '',
            $brief->summary,
            '',
            '## Ziele',
            '',
            ...$this->bullets($brief->goals),
            '',
            '## Features',
            '',
            ...array_map(
                fn (array $feature) => '- ['.self::PRIORITY_LABELS[$feature['priority']].'] '.$feature['title'],
                $brief->features,
            ),
            '',
            '## Offene Fragen an den Kunden',
            '',
            ...$this->bullets($brief->openQuestions),
            '',
            '## Risiken',
            '',
            ...$this->bullets($brief->risks),
            '',
            '## Aufwand',
            '',
            "{$brief->effortMinDays}–{$brief->effortMaxDays} Personentage (erstes Release, Schätzung)",
            '',
        ];

        return implode("\n", $lines);
    }

    /**
     * @param  list<string>  $items
     * @return list<string>
     */
    private function bullets(array $items): array
    {
        return $items === [] ? ['- –'] : array_map(fn (string $item) => '- '.$item, $items);
    }
}
