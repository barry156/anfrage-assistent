<?php

namespace Tests\Unit\Briefs;

use App\Briefs\FakeBriefGenerator;
use Tests\TestCase;

class FakeBriefGeneratorTest extends TestCase
{
    private const MESSAGE = 'Hallo, wir sind eine Praxis mit 6 Therapeuten. Patienten sollen online Termine buchen können. Außerdem brauchen wir eine Erinnerung per SMS. Die Praxis hat schöne Räume.';

    /** UT-4 */
    public function test_is_deterministic_and_valid(): void
    {
        $generator = new FakeBriefGenerator;

        $first = $generator->generate(self::MESSAGE)->toArray();
        $second = $generator->generate(self::MESSAGE)->toArray();

        $this->assertSame($first, $second);
        $this->assertNotEmpty($first['summary']);
        $this->assertLessThanOrEqual($first['effort_max_days'], $first['effort_min_days']);
        $this->assertSame('fake', $generator->name());
    }

    /** UT-5 */
    public function test_requirement_sentences_become_features(): void
    {
        $features = (new FakeBriefGenerator)->generate(self::MESSAGE)->features;

        $titles = array_column($features, 'title');
        $this->assertCount(2, $titles);
        $this->assertStringContainsString('Termine buchen', $titles[0]);
        $this->assertStringContainsString('Erinnerung per SMS', $titles[1]);
        $this->assertSame('must', $features[0]['priority']);
    }

    /** UT-5 */
    public function test_missing_budget_and_deadline_become_open_questions(): void
    {
        $questions = (new FakeBriefGenerator)->generate(self::MESSAGE)->openQuestions;

        $this->assertContains('Welches Budget ist für das Projekt vorgesehen?', $questions);
        $this->assertContains('Bis wann soll die Lösung einsatzbereit sein?', $questions);
    }

    /** UT-5 */
    public function test_no_budget_question_when_budget_is_mentioned(): void
    {
        $questions = (new FakeBriefGenerator)
            ->generate('Wir möchten einen Onlineshop. Das Budget liegt bei 10.000 €, Start bis März.')
            ->openQuestions;

        $this->assertNotContains('Welches Budget ist für das Projekt vorgesehen?', $questions);
        $this->assertNotContains('Bis wann soll die Lösung einsatzbereit sein?', $questions);
    }
}
