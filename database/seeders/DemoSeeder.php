<?php

namespace Database\Seeders;

use App\Actions\AnalyseAnfrage;
use App\Briefs\FakeBriefGenerator;
use App\Enums\AnfrageStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Demo-Daten: ein Benutzer und drei Anfragen in allen drei Zuständen. */
class DemoSeeder extends Seeder
{
    public const EMAIL = 'demo@example.com';

    /** Nur für die lokale Demo – entspricht dem Factory-Standardpasswort. */
    public const PASSWORD = 'password';

    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo Agentur',
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        $analyse = new AnalyseAnfrage(new FakeBriefGenerator);

        $user->anfragen()->create([
            'customer_name' => 'Weingut Bernhard',
            'customer_email' => 'info@weingut-bernhard.example',
            'message' => "Guten Tag,\n\nwir verkaufen unsere Weine bisher nur ab Hof und per Telefon. Wir möchten einen kleinen Onlineshop, in dem Kunden Weine bestellen und bezahlen können. Die Bestellungen sollen in unsere bestehende Warenwirtschaft (Excel) übernommen werden. Außerdem wünschen wir uns einen Newsletter für neue Jahrgänge.\n\nViele Grüße\nAnna Bernhard",
        ]);

        $physio = $user->anfragen()->create([
            'customer_name' => 'Physiotherapie Lehmann',
            'customer_email' => 'praxis@lehmann.example',
            'message' => 'Hallo, wir sind eine Praxis mit 6 Therapeuten. Patienten sollen online Termine buchen können, passend zu den freien Zeiten im Praxiskalender. Außerdem brauchen wir eine Erinnerung per SMS am Vortag. Start wäre idealerweise bis April.',
        ]);
        $analyse->handle($physio);

        $hausverwaltung = $user->anfragen()->create([
            'customer_name' => 'Hausverwaltung Kaiser',
            'message' => 'Unsere Mieter melden Schäden heute per Telefon und E-Mail, das geht oft unter. Mieter sollen Schäden mit Foto online melden können. Die Hausmeister brauchen eine Übersicht der offenen Meldungen auf dem Handy. Budget ca. 15.000 €.',
        ]);
        $analyse->handle($hausverwaltung);
        $hausverwaltung->update(['status' => AnfrageStatus::Freigegeben]);
    }
}
