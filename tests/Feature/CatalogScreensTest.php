<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogScreensTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_screens_load_for_authenticated_users_and_use_the_product_apis(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('/api/products')
            ->assertSee('Product Catalog');

        $this->get('/catalog/7')
            ->assertOk()
            ->assertSee('/api/products/7');
    }

    public function test_catalog_screens_require_authentication(): void
    {
        $this->get('/catalog')->assertRedirect('/login');
        $this->get('/catalog/7')->assertRedirect('/login');
    }
}
