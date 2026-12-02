<?php

namespace Tests\Feature;

use App\Models\Species;
use App\Models\Tree;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SpeciesTriviaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_profile_shows_species_trivia_when_it_is_recorded(): void
    {
        $species = Species::factory()->create([
            'traditional_name' => 'Daldalita',
            'wildlife_supported' => 'Kingfishers nest in the canopy and fruit bats feed on it.',
            'environmental_benefits' => 'Shades the walkway and holds the slope together.',
        ]);
        $tree = Tree::factory()->verified()->create([
            'species_id' => $species->getKey(),
            'tree_code' => 'T-9001',
        ]);

        $this->get(route('trees.show', $tree->tree_code))
            ->assertOk()
            ->assertSee('Tree trivia')
            ->assertSee('Known to elders as')
            ->assertSee('Daldalita')
            ->assertSee('Kingfishers nest in the canopy and fruit bats feed on it.')
            ->assertSee('Shades the walkway and holds the slope together.');
    }

    public function test_public_profile_omits_the_trivia_panel_when_nothing_is_recorded(): void
    {
        $species = Species::factory()->create([
            'traditional_name' => null,
            'wildlife_supported' => null,
            'environmental_benefits' => null,
        ]);
        $tree = Tree::factory()->verified()->create([
            'species_id' => $species->getKey(),
            'tree_code' => 'T-9002',
        ]);

        $this->get(route('trees.show', $tree->tree_code))
            ->assertOk()
            ->assertDontSee('Tree trivia');
    }
}
