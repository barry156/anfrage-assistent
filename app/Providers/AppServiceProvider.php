<?php

namespace App\Providers;

use Anthropic\Client;
use App\Briefs\BriefGenerator;
use App\Briefs\ClaudeBriefGenerator;
use App\Briefs\FakeBriefGenerator;
use Carbon\CarbonImmutable;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Mit API-Schlüssel analysiert Claude, ohne Schlüssel der deterministische Fake (Demo und Tests).
        $this->app->bind(BriefGenerator::class, function (): BriefGenerator {
            $key = config('services.anthropic.key');

            if (! is_string($key) || $key === '') {
                return new FakeBriefGenerator;
            }

            return new ClaudeBriefGenerator(
                new Client(apiKey: $key, requestOptions: [
                    'transporter' => new GuzzleClient(['timeout' => config('services.anthropic.timeout')]),
                    'maxRetries' => 2,
                ]),
                (string) config('services.anthropic.model'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
