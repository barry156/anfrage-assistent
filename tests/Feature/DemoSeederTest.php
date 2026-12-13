<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_covers_all_states(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'demo@example.com')->sole();
        $this->assertEqualsCanonicalizing(
            ['neu', 'analysiert', 'freigegeben'],
            $user->anfragen->map(fn ($anfrage) => $anfrage->status->value)->all(),
        );
    }
}
