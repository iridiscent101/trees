<?php

namespace Tests\Feature;

use App\Models\TreeQrCode;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TreeDemoSeeder;
use Database\Seeders\TreeReferenceSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TreeDemoSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeded_qr_codes_use_the_configured_public_site_url(): void
    {
        config()->set('app.url', 'http://192.168.100.2:8000');
        config()->set('app.public_url', 'https://trees.example.test/');

        $this->seed([RolePermissionSeeder::class, UserSeeder::class, TreeReferenceSeeder::class, TreeDemoSeeder::class]);

        $publicUrls = TreeQrCode::query()->orderBy('tree_id')->pluck('public_url');

        $this->assertCount(8, $publicUrls);
        $this->assertSame('https://trees.example.test/trees/T-0001', $publicUrls->first());

        foreach ($publicUrls as $publicUrl) {
            $this->assertStringStartsWith('https://trees.example.test/trees/T-', $publicUrl);
        }
    }

    public function test_seeded_qr_codes_fall_back_to_the_application_url(): void
    {
        config()->set('app.url', 'https://fallback.example.test');
        config()->set('app.public_url', null);

        $this->seed([RolePermissionSeeder::class, UserSeeder::class, TreeReferenceSeeder::class, TreeDemoSeeder::class]);

        $this->assertSame(
            'https://fallback.example.test/trees/T-0001',
            TreeQrCode::query()->orderBy('tree_id')->value('public_url'),
        );
    }
}
