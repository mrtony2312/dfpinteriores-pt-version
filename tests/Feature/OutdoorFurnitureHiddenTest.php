<?php

namespace Tests\Feature;

use App\Domain\Merchant\GoogleProductMapper;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutdoorFurnitureHiddenTest extends TestCase
{
    use RefreshDatabase;

    public function test_outdoor_furniture_is_hidden_on_the_site_and_left_out_of_the_feed(): void
    {
        $outdoor = Category::query()->create([
            'id' => 900005,
            'name' => 'Ver tudo',
            'slug' => 'mobiliario-de-exterior',
            'parent_id' => null,
            'level' => 1,
        ]);
        $sets = Category::query()->create([
            'id' => 193,
            'name' => 'Conjuntos',
            'slug' => 'conjuntos',
            'parent_id' => $outdoor->id,
            'level' => 2,
        ]);
        $product = Product::factory()->create([
            'name' => 'OASIS Set de Jardim',
            'slug' => 'oasis-set-de-jardim-10431',
            'category_id' => $sets->id,
            'category_slug' => 'conjuntos',
            'category_name' => 'CONJUNTOS',
            'price' => 199,
        ]);

        $this->get('/mobiliario-de-exterior')->assertNotFound();
        $this->get('/conjuntos')->assertNotFound();
        $this->get('/oasis-set-de-jardim-10431')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('OASIS Set de Jardim');

        $reason = app(GoogleProductMapper::class)->exclusionReason($product->fresh());
        $this->assertStringContainsString('mobilier extérieur retiré', (string) $reason);
    }
}
