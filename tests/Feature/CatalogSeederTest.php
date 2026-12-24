<?php

namespace Tests\Feature;

use App\Models\Dlc;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_is_seeded_with_complete_data(): void
    {
        $this->assertDatabaseCount('dlcs', 0);

        $this->seed(CatalogSeeder::class);

        $this->assertDatabaseCount('dlcs', 9);

        foreach (Dlc::all() as $dlc) {
            $this->assertNotEmpty($dlc->image);
            $this->assertNotEmpty($dlc->full_description);
        }

        $this->seed(CatalogSeeder::class);

        $this->assertDatabaseCount('dlcs', 9);
    }
}