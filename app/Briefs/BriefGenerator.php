<?php

namespace App\Briefs;

interface BriefGenerator
{
    /**
     * Übersetzt eine Kundenanfrage in einen validierten Brief.
     * Ungültige Modellantworten werden intern in BriefGenerationFailed übersetzt.
     *
     * @throws BriefGenerationFailed
     */
    public function generate(string $message): BriefData;

    /** Kurzname für Anzeige und Nachvollziehbarkeit, z. B. "fake" oder das Modell. */
    public function name(): string;
}
