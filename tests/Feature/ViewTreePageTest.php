<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\Resources\Trees\Pages\EditTree;
use App\Filament\Resources\Trees\Pages\ViewTree;
use App\Models\Tree;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ViewTreePageTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_view_page_offers_edit_and_delete_for_an_active_tree(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole(RoleName::Administrator->value);
        $this->actingAs($administrator);

        $tree = Tree::factory()->verified()->create();

        Livewire::test(ViewTree::class, ['record' => $tree->getKey()])
            ->assertOk()
            ->assertActionVisible('edit')
            ->assertActionVisible('delete')
            ->assertActionHidden('restore')
            ->assertActionHidden('forceDelete');
    }

    public function test_view_page_offers_restore_for_an_archived_tree(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole(RoleName::Administrator->value);
        $this->actingAs($administrator);

        $tree = Tree::factory()->verified()->create();
        $tree->delete();

        Livewire::test(ViewTree::class, ['record' => $tree->getKey()])
            ->assertOk()
            ->assertActionVisible('restore')
            ->assertActionVisible('forceDelete')
            ->assertActionHidden('delete');
    }

    public function test_edit_page_does_not_duplicate_the_record_state_actions(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole(RoleName::Administrator->value);
        $this->actingAs($administrator);

        $tree = Tree::factory()->verified()->create();

        Livewire::test(EditTree::class, ['record' => $tree->getKey()])
            ->assertOk()
            ->assertActionVisible('view')
            ->assertActionDoesNotExist('delete')
            ->assertActionDoesNotExist('forceDelete')
            ->assertActionDoesNotExist('restore');
    }

    public function test_delete_action_archives_the_tree(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole(RoleName::Administrator->value);
        $this->actingAs($administrator);

        $tree = Tree::factory()->verified()->create();

        Livewire::test(ViewTree::class, ['record' => $tree->getKey()])
            ->callAction('delete');

        $this->assertSoftDeleted($tree);
    }
}
