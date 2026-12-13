<?php

namespace Tests\Feature\Anfragen;

use App\Enums\AnfrageStatus;
use App\Models\Anfrage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AnfrageTest extends TestCase
{
    use RefreshDatabase;

    /** FT-1 */
    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('anfragen.index'))->assertRedirect(route('login'));
    }

    /** FT-2 */
    public function test_index_lists_only_own_anfragen_newest_first(): void
    {
        $user = User::factory()->create();
        $older = Anfrage::factory()->for($user)->create(['created_at' => now()->subDay()]);
        $newer = Anfrage::factory()->for($user)->create();
        Anfrage::factory()->create(); // fremde Anfrage

        $this->actingAs($user)
            ->get(route('anfragen.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('anfragen/index')
                ->has('anfragen', 2)
                ->where('anfragen.0.id', $newer->id)
                ->where('anfragen.1.id', $older->id)
            );
    }

    /** FT-3 */
    public function test_store_creates_anfrage_with_status_neu(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('anfragen.store'), [
            'customer_name' => 'Bäckerei Schmitt',
            'customer_email' => 'info@baeckerei-schmitt.de',
            'message' => 'Wir möchten, dass unsere Kunden Brötchen online vorbestellen können.',
        ]);

        $anfrage = Anfrage::sole();
        $response->assertRedirect(route('anfragen.show', $anfrage));
        $this->assertSame($user->id, $anfrage->user_id);
        $this->assertSame(AnfrageStatus::Neu, $anfrage->status);
    }

    /** FT-4 */
    public function test_store_validates_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('anfragen.store'), [
            'customer_name' => '',
            'customer_email' => 'keine-mail',
            'message' => 'zu kurz',
        ])->assertSessionHasErrors([
            'customer_name' => 'Kunde ist ein Pflichtfeld.',
            'customer_email',
            'message' => 'Anfrage muss mindestens 20 Zeichen lang sein.',
        ]);

        $this->actingAs($user)->post(route('anfragen.store'), [
            'customer_name' => 'Kunde',
            'message' => str_repeat('a', 10001),
        ])->assertSessionHasErrors(['message']);

        $this->assertSame(0, Anfrage::count());
    }

    /** FT-5 */
    public function test_foreign_anfrage_is_forbidden(): void
    {
        $anfrage = Anfrage::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('anfragen.show', $anfrage))
            ->assertForbidden();
    }

    public function test_show_renders_own_anfrage(): void
    {
        $anfrage = Anfrage::factory()->create();

        $this->actingAs($anfrage->user)
            ->get(route('anfragen.show', $anfrage))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('anfragen/show')
                ->where('anfrage.id', $anfrage->id)
                ->where('anfrage.status', 'neu')
            );
    }

    /** FT-6 */
    public function test_dashboard_redirects_to_anfragen(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertRedirect(route('anfragen.index'));
    }
}
