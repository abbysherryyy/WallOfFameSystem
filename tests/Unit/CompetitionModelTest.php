<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Competition;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CompetitionModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_competition_can_be_created()
    {
        $competition = Competition::create([
            'title' => 'AI Innovation Challenge',
            'date' => now()->addDays(10)->toDateString(),
            'description' => 'A competition for AI-based projects.',
        ]);

        $this->assertDatabaseHas('competitions', [
            'title' => 'AI Innovation Challenge',
        ]);
    }

    /** @test */
    public function competition_requires_title_date_and_description()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        // This should fail because title, date, and description are missing
        Competition::create([]);
    }
}
