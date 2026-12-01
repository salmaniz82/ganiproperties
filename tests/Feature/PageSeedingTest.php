<?php

namespace Tests\Feature;

use Database\Seeders\PolicyPagesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSeedingTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_do_not_recreate_removed_pages(): void
    {
        $this->seed();
        $this->seed(PolicyPagesSeeder::class);

        foreach (['services', 'events', 'refund-policy'] as $slug) {
            $this->assertDatabaseMissing('pages', ['slug' => $slug]);
        }
        foreach (['home', 'about', 'landlords'] as $slug) {
            $this->assertDatabaseHas('pages', ['slug' => $slug]);
        }
    }
}
