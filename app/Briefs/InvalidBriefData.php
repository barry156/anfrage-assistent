<?php

namespace App\Briefs;

use RuntimeException;

/** Ein Brief (meist eine KI-Antwort) verletzt das erwartete Schema. */
class InvalidBriefData extends RuntimeException
{
    /** @param  array<string, list<string>>  $errors */
    public function __construct(public readonly array $errors)
    {
        parent::__construct('Ungültiger Brief: '.implode(' ', array_merge(...array_values($errors))));
    }
}
