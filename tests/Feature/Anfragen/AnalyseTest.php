<?php

namespace Tests\Feature\Anfragen;

use App\Briefs\BriefData;
use App\Briefs\BriefGenerationFailed;
use App\Briefs\BriefGenerator;
use App\Enums\AnfrageStatus;
use App\Models\Anfrage;
use App\Models\Brief;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyseTest extends TestCase
{
    use RefreshDatabase;

    /** FT-7 */
    public function test_analyse_creates_brief_and_sets_status(): void
    {
        $anfrage = Anfrage::factory()->create();

        $this->actingAs($anfrage->user)
            ->post(route('anfragen.analyse', $anfrage))
            ->assertRedirect(route('anfragen.show', $anfrage));

        $anfrage->refresh();
        $this->assertSame(AnfrageStatus::Analysiert, $anfrage->status);
        $this->assertNotNull($anfrage->brief);
        $this->assertSame('fake', $anfrage->brief->generator);
        $this->assertNotEmpty($anfrage->brief->features);
    }

    /** FT-8 */
    public function test_reanalyse_replaces_brief(): void
    {
        $anfrage = Anfrage::factory()->create();
        $this->actingAs($anfrage->user);

        $this->post(route('anfragen.analyse', $anfrage));
        $anfrage->update(['message' => 'Wir brauchen eine App für die Zeiterfassung unserer Mitarbeiter.']);
        $this->post(route('anfragen.analyse', $anfrage));

        $this->assertSame(1, Brief::count());
        $this->assertStringContainsString('Zeiterfassung', $anfrage->fresh()->brief->summary);
    }

    /** FT-9 */
    public function test_failed_generation_changes_nothing(): void
    {
        $this->app->instance(BriefGenerator::class, new class implements BriefGenerator
        {
            public function generate(string $message): BriefData
            {
                throw new BriefGenerationFailed('Der KI-Dienst ist gerade nicht erreichbar.');
            }

            public function name(): string
            {
                return 'kaputt';
            }
        });
        $anfrage = Anfrage::factory()->create();

        $this->actingAs($anfrage->user)
            ->post(route('anfragen.analyse', $anfrage))
            ->assertRedirect(route('anfragen.show', $anfrage))
            ->assertInertiaFlash('toast.type', 'error');

        $this->assertSame(AnfrageStatus::Neu, $anfrage->fresh()->status);
        $this->assertSame(0, Brief::count());
    }

    /** FT-10 */
    public function test_foreign_anfrage_cannot_be_analysed(): void
    {
        $anfrage = Anfrage::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('anfragen.analyse', $anfrage))
            ->assertForbidden();

        $this->assertSame(0, Brief::count());
    }
}
