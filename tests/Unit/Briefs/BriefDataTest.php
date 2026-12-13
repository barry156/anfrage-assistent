<?php

namespace Tests\Unit\Briefs;

use App\Briefs\BriefData;
use App\Briefs\InvalidBriefData;
use Tests\TestCase;

class BriefDataTest extends TestCase
{
    /** @return array<string, mixed> */
    public static function validBrief(): array
    {
        return [
            'summary' => 'Online-Terminbuchung für eine Physiotherapie-Praxis.',
            'goals' => ['Weniger Telefonate', 'Termine rund um die Uhr buchbar'],
            'features' => [
                ['title' => 'Online-Terminbuchung', 'priority' => 'must'],
                ['title' => 'SMS-Erinnerung', 'priority' => 'should'],
            ],
            'open_questions' => ['Welcher Kalender wird heute genutzt?'],
            'risks' => ['Datenschutz bei Gesundheitsdaten'],
            'effort_min_days' => 8,
            'effort_max_days' => 15,
        ];
    }

    /** UT-1 */
    public function test_valid_array_round_trips(): void
    {
        $brief = BriefData::fromArray(self::validBrief());

        $this->assertSame(self::validBrief(), $brief->toArray());
    }

    /** UT-1: unbekannte Schlüssel der KI werden verworfen */
    public function test_unknown_keys_are_dropped(): void
    {
        $brief = BriefData::fromArray([...self::validBrief(), 'injected' => '<script>']);

        $this->assertArrayNotHasKey('injected', $brief->toArray());
    }

    /** UT-2 */
    public function test_invalid_priority_is_rejected(): void
    {
        $data = self::validBrief();
        $data['features'][0]['priority'] = 'urgent';

        $this->expectException(InvalidBriefData::class);
        BriefData::fromArray($data);
    }

    /** UT-2 */
    public function test_empty_features_are_rejected(): void
    {
        $this->expectException(InvalidBriefData::class);
        BriefData::fromArray([...self::validBrief(), 'features' => []]);
    }

    /** UT-2 */
    public function test_missing_summary_is_rejected(): void
    {
        $data = self::validBrief();
        unset($data['summary']);

        $this->expectException(InvalidBriefData::class);
        BriefData::fromArray($data);
    }

    /** UT-3 */
    public function test_min_effort_greater_than_max_is_rejected(): void
    {
        $this->expectException(InvalidBriefData::class);
        BriefData::fromArray([...self::validBrief(), 'effort_min_days' => 20, 'effort_max_days' => 10]);
    }
}
