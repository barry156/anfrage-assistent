<?php

namespace App\Http\Requests;

use App\Briefs\BriefData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBriefRequest extends FormRequest
{
    /** Zugriff vor der Validierung prüfen, damit Fremde keine Validierungsfehler sehen. */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('anfrage')) ?? false;
    }

    /** @return array<string, mixed> Dieselben Regeln wie für KI-Ausgaben: Mensch und Modell liefern dasselbe Format. */
    public function rules(): array
    {
        return BriefData::rules();
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'summary' => 'Zusammenfassung',
            'goals' => 'Ziele',
            'goals.*' => 'Ziel',
            'features' => 'Features',
            'features.*.title' => 'Feature',
            'features.*.priority' => 'Priorität',
            'open_questions' => 'Offene Fragen',
            'open_questions.*' => 'Frage',
            'risks' => 'Risiken',
            'risks.*' => 'Risiko',
            'effort_min_days' => 'Aufwand (min.)',
            'effort_max_days' => 'Aufwand (max.)',
        ];
    }

    /** Leere Listen kommen aus Formularen gar nicht erst an; für `present` normalisieren. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'open_questions' => $this->input('open_questions', []),
            'risks' => $this->input('risks', []),
        ]);
    }
}
