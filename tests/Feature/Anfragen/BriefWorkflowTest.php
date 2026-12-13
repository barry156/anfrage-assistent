<?php

namespace Tests\Feature\Anfragen;

use App\Actions\AnalyseAnfrage;
use App\Enums\AnfrageStatus;
use App\Models\Anfrage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Unit\Briefs\BriefDataTest;

class BriefWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function analysierteAnfrage(): Anfrage
    {
        $anfrage = Anfrage::factory()->create();
        app(AnalyseAnfrage::class)->handle($anfrage);

        return $anfrage->fresh();
    }

    /** FT-11 */
    public function test_brief_can_be_edited(): void
    {
        $anfrage = $this->analysierteAnfrage();

        $this->actingAs($anfrage->user)
            ->put(route('anfragen.brief.update', $anfrage), BriefDataTest::validBrief())
            ->assertRedirect(route('anfragen.show', $anfrage));

        $brief = $anfrage->fresh()->brief;
        $this->assertSame('Online-Terminbuchung für eine Physiotherapie-Praxis.', $brief->summary);
        $this->assertSame(15, $brief->effort_max_days);
        $this->assertSame('SMS-Erinnerung', $brief->features[1]['title']);
    }

    /** FT-12 */
    public function test_invalid_edit_is_rejected(): void
    {
        $anfrage = $this->analysierteAnfrage();
        $before = $anfrage->brief->toArray();

        $this->actingAs($anfrage->user)
            ->put(route('anfragen.brief.update', $anfrage), [
                ...BriefDataTest::validBrief(),
                'features' => [],
                'effort_min_days' => 30,
                'effort_max_days' => 5,
            ])
            ->assertSessionHasErrors(['features', 'effort_max_days']);

        $this->assertSame($before, $anfrage->fresh()->brief->toArray());
    }

    /** FT-13 */
    public function test_brief_can_be_approved(): void
    {
        $anfrage = $this->analysierteAnfrage();

        $this->actingAs($anfrage->user)
            ->post(route('anfragen.freigabe', $anfrage))
            ->assertRedirect(route('anfragen.show', $anfrage));

        $this->assertSame(AnfrageStatus::Freigegeben, $anfrage->fresh()->status);
    }

    /** FT-14 */
    public function test_approved_brief_is_locked(): void
    {
        $anfrage = $this->analysierteAnfrage();
        $this->actingAs($anfrage->user)->post(route('anfragen.freigabe', $anfrage));
        $before = $anfrage->fresh()->brief->toArray();

        $this->put(route('anfragen.brief.update', $anfrage), BriefDataTest::validBrief())
            ->assertStatus(409);
        $this->post(route('anfragen.analyse', $anfrage))
            ->assertStatus(409);

        $this->assertSame($before, $anfrage->fresh()->brief->toArray());
        $this->assertSame(AnfrageStatus::Freigegeben, $anfrage->fresh()->status);
    }

    /** FT-15 */
    public function test_approval_without_brief_is_rejected(): void
    {
        $anfrage = Anfrage::factory()->create();

        $this->actingAs($anfrage->user)
            ->post(route('anfragen.freigabe', $anfrage))
            ->assertStatus(409);

        $this->assertSame(AnfrageStatus::Neu, $anfrage->fresh()->status);
    }

    /** FT-16 */
    public function test_brief_exports_as_markdown(): void
    {
        $anfrage = $this->analysierteAnfrage();
        $this->actingAs($anfrage->user)->put(route('anfragen.brief.update', $anfrage), BriefDataTest::validBrief());

        $response = $this->get(route('anfragen.brief.export', $anfrage));

        $response->assertOk();
        $this->assertStringStartsWith('text/markdown', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', (string) $response->headers->get('Content-Disposition'));
        $markdown = $response->streamedContent();
        $this->assertStringContainsString('# Brief: '.$anfrage->customer_name, $markdown);
        $this->assertStringContainsString('Online-Terminbuchung für eine Physiotherapie-Praxis.', $markdown);
        $this->assertStringContainsString('- [Muss] Online-Terminbuchung', $markdown);
        $this->assertStringContainsString('- Welcher Kalender wird heute genutzt?', $markdown);
        $this->assertStringContainsString('8–15 Personentage', $markdown);

        $this->actingAs(User::factory()->create())
            ->get(route('anfragen.brief.export', $anfrage))
            ->assertForbidden();
    }

    /** FT-11 (Sicherheit): Fremde erhalten 403, bevor validiert wird */
    public function test_foreign_user_cannot_edit_brief(): void
    {
        $anfrage = $this->analysierteAnfrage();

        $this->actingAs(User::factory()->create())
            ->put(route('anfragen.brief.update', $anfrage), ['summary' => ''])
            ->assertForbidden();
    }
}
