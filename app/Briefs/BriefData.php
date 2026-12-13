<?php

namespace App\Briefs;

use Illuminate\Support\Facades\Validator;

/**
 * Validierter Projekt-Brief. Einziger Weg, auf dem KI-Ausgaben ins System gelangen.
 *
 * @phpstan-type Feature array{title: string, priority: 'must'|'should'|'could'}
 */
final readonly class BriefData
{
    public const PRIORITIES = ['must', 'should', 'could'];

    /**
     * @param  list<string>  $goals
     * @param  list<Feature>  $features
     * @param  list<string>  $openQuestions
     * @param  list<string>  $risks
     */
    public function __construct(
        public string $summary,
        public array $goals,
        public array $features,
        public array $openQuestions,
        public array $risks,
        public int $effortMinDays,
        public int $effortMaxDays,
    ) {}

    /** @return array<string, mixed> Validierungsregeln, auch für das Bearbeiten-Formular */
    public static function rules(): array
    {
        return [
            'summary' => ['required', 'string', 'max:2000'],
            'goals' => ['required', 'array', 'min:1', 'max:10'],
            'goals.*' => ['required', 'string', 'max:300'],
            'features' => ['required', 'array', 'min:1', 'max:20'],
            'features.*.title' => ['required', 'string', 'max:200'],
            'features.*.priority' => ['required', 'string', 'in:'.implode(',', self::PRIORITIES)],
            'open_questions' => ['present', 'array', 'max:15'],
            'open_questions.*' => ['required', 'string', 'max:300'],
            'risks' => ['present', 'array', 'max:10'],
            'risks.*' => ['required', 'string', 'max:300'],
            'effort_min_days' => ['required', 'integer', 'min:1', 'max:500'],
            'effort_max_days' => ['required', 'integer', 'max:500', 'gte:effort_min_days'],
        ];
    }

    /**
     * @param  array<mixed>  $data
     *
     * @throws InvalidBriefData
     */
    public static function fromArray(array $data): self
    {
        $validator = Validator::make($data, self::rules());

        if ($validator->fails()) {
            /** @var array<string, list<string>> $errors */
            $errors = $validator->errors()->toArray();

            throw new InvalidBriefData($errors);
        }

        $valid = $validator->validated();

        return new self(
            summary: trim($valid['summary']),
            goals: array_values(array_map(trim(...), $valid['goals'])),
            features: array_values(array_map(
                fn (array $feature) => ['title' => trim($feature['title']), 'priority' => $feature['priority']],
                $valid['features'],
            )),
            openQuestions: array_values(array_map(trim(...), $valid['open_questions'])),
            risks: array_values(array_map(trim(...), $valid['risks'])),
            effortMinDays: (int) $valid['effort_min_days'],
            effortMaxDays: (int) $valid['effort_max_days'],
        );
    }

    /** @return array{summary: string, goals: list<string>, features: list<Feature>, open_questions: list<string>, risks: list<string>, effort_min_days: int, effort_max_days: int} */
    public function toArray(): array
    {
        return [
            'summary' => $this->summary,
            'goals' => $this->goals,
            'features' => $this->features,
            'open_questions' => $this->openQuestions,
            'risks' => $this->risks,
            'effort_min_days' => $this->effortMinDays,
            'effort_max_days' => $this->effortMaxDays,
        ];
    }
}
