<?php

namespace App\Actions;

use App\Briefs\BriefGenerationFailed;
use App\Briefs\BriefGenerator;
use App\Enums\AnfrageStatus;
use App\Models\Anfrage;
use App\Models\Brief;
use Illuminate\Support\Facades\DB;

class AnalyseAnfrage
{
    public function __construct(private BriefGenerator $generator) {}

    /** @throws BriefGenerationFailed */
    public function handle(Anfrage $anfrage): Brief
    {
        $data = $this->generator->generate($anfrage->message);

        return DB::transaction(function () use ($anfrage, $data) {
            $brief = $anfrage->brief()->updateOrCreate([], [
                ...$data->toArray(),
                'generator' => $this->generator->name(),
            ]);

            $anfrage->update(['status' => AnfrageStatus::Analysiert]);

            return $brief;
        });
    }
}
