<?php

namespace App\Http\Controllers;

use App\Actions\AnalyseAnfrage;
use App\Briefs\BriefGenerationFailed;
use App\Briefs\BriefMarkdown;
use App\Enums\AnfrageStatus;
use App\Http\Requests\StoreAnfrageRequest;
use App\Http\Requests\UpdateBriefRequest;
use App\Models\Anfrage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnfrageController extends Controller
{
    public function index(Request $request): Response
    {
        $anfragen = $request->user()->anfragen()
            ->latest()
            ->latest('id')
            ->get(['id', 'customer_name', 'status', 'created_at']);

        return Inertia::render('anfragen/index', [
            'anfragen' => $anfragen->map(fn (Anfrage $anfrage) => [
                'id' => $anfrage->id,
                'customer_name' => $anfrage->customer_name,
                'status' => $anfrage->status->value,
                'created_at' => $anfrage->created_at?->toIso8601String(),
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('anfragen/create');
    }

    public function store(StoreAnfrageRequest $request): RedirectResponse
    {
        $anfrage = $request->user()->anfragen()->create($request->validated());

        return to_route('anfragen.show', $anfrage);
    }

    public function show(Anfrage $anfrage): Response
    {
        Gate::authorize('view', $anfrage);

        return Inertia::render('anfragen/show', [
            'anfrage' => [
                'id' => $anfrage->id,
                'customer_name' => $anfrage->customer_name,
                'customer_email' => $anfrage->customer_email,
                'message' => $anfrage->message,
                'status' => $anfrage->status->value,
                'created_at' => $anfrage->created_at?->toIso8601String(),
            ],
            'brief' => $anfrage->brief ? [
                ...$anfrage->brief->toData()->toArray(),
                'generator' => $anfrage->brief->generator,
                'updated_at' => $anfrage->brief->updated_at?->toIso8601String(),
            ] : null,
        ]);
    }

    public function analyse(Anfrage $anfrage, AnalyseAnfrage $analyse): RedirectResponse
    {
        Gate::authorize('update', $anfrage);
        $this->ensureNotApproved($anfrage);

        try {
            $analyse->handle($anfrage);
            Inertia::flash('toast', ['type' => 'success', 'message' => 'Brief erstellt.']);
        } catch (BriefGenerationFailed $e) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }

        return to_route('anfragen.show', $anfrage);
    }

    public function updateBrief(UpdateBriefRequest $request, Anfrage $anfrage): RedirectResponse
    {
        $this->ensureNotApproved($anfrage);
        abort_if($anfrage->brief === null, 409, 'Es gibt noch keinen Brief zum Bearbeiten.');

        $anfrage->brief->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Brief gespeichert.']);

        return to_route('anfragen.show', $anfrage);
    }

    public function approve(Anfrage $anfrage): RedirectResponse
    {
        Gate::authorize('update', $anfrage);
        abort_unless(
            $anfrage->status === AnfrageStatus::Analysiert && $anfrage->brief !== null,
            409,
            'Nur ein analysierter Brief kann freigegeben werden.',
        );

        $anfrage->update(['status' => AnfrageStatus::Freigegeben]);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Brief freigegeben.']);

        return to_route('anfragen.show', $anfrage);
    }

    public function export(Anfrage $anfrage, BriefMarkdown $markdown): StreamedResponse
    {
        Gate::authorize('view', $anfrage);
        abort_if($anfrage->brief === null, 404);

        $content = $markdown->render($anfrage, $anfrage->brief->toData());
        $filename = 'brief-'.str($anfrage->customer_name)->slug().'.md';

        return response()->streamDownload(
            fn () => print ($content),
            $filename,
            ['Content-Type' => 'text/markdown; charset=UTF-8'],
        );
    }

    private function ensureNotApproved(Anfrage $anfrage): void
    {
        abort_if(
            $anfrage->status === AnfrageStatus::Freigegeben,
            409,
            'Der Brief ist freigegeben und kann nicht mehr geändert werden.',
        );
    }
}
