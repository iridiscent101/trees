<?php

namespace Tests\Feature;

use App\Enums\TreeStatus;
use App\Models\Tree;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TreeStatusTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_status_is_available_for_trees_that_are_not_planted_yet(): void
    {
        $this->assertSame('new', TreeStatus::New->value);
        $this->assertContains(TreeStatus::New, TreeStatus::cases());
    }

    public function test_a_new_tree_is_not_published_to_the_public_site(): void
    {
        $newTree = Tree::factory()->verified()->create(['status' => TreeStatus::New]);
        $existingTree = Tree::factory()->verified()->create(['status' => TreeStatus::Existing]);

        $published = Tree::query()->published()->pluck('id');

        $this->assertTrue($published->contains($existingTree->id));
        $this->assertFalse($published->contains($newTree->id));
    }
}
