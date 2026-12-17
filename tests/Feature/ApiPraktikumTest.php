<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ApiPraktikumTest extends TestCase
{
    use RefreshDatabase;

    public function test_pesan_page_displays_provinces_from_third_party_api(): void
    {
        Http::fake([
            'emsifa.github.io/api-wilayah-indonesia/api/provinces.json' => Http::response([
                ['id' => '11', 'name' => 'ACEH'],
                ['id' => '31', 'name' => 'DKI JAKARTA'],
            ], 200),
        ]);

        $this->get('/pesan')
            ->assertOk()
            ->assertSee('Form Pesanan Souvenir')
            ->assertSee('ACEH')
            ->assertSee('DKI JAKARTA');
    }

    public function test_pesan_page_handles_offline_api_gracefully(): void
    {
        Http::fake([
            'emsifa.github.io/*' => fn () => throw new ConnectionException('Network unreachable'),
        ]);

        $this->get('/pesan')
            ->assertOk()
            ->assertSee('Form Pesanan Souvenir')
            ->assertSee('tidak dapat dimuat');
    }

    public function test_pesan_kota_endpoint_returns_regencies_json(): void
    {
        Http::fake([
            'emsifa.github.io/api-wilayah-indonesia/api/regencies/31.json' => Http::response([
                ['id' => '3171', 'province_id' => '31', 'name' => 'KOTA JAKARTA SELATAN'],
                ['id' => '3172', 'province_id' => '31', 'name' => 'KOTA JAKARTA TIMUR'],
            ], 200),
        ]);

        $this->getJson('/pesan/kota/31')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'KOTA JAKARTA SELATAN']);
    }

    public function test_pesan_kota_returns_empty_array_when_api_fails(): void
    {
        Http::fake([
            'emsifa.github.io/*' => fn () => throw new ConnectionException('Offline'),
        ]);

        $this->getJson('/pesan/kota/31')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_landing_page_displays_weather_banner_from_open_meteo(): void
    {
        $this->seed(DatabaseSeeder::class);

        Http::fake([
            'api.open-meteo.com/v1/forecast*' => Http::response([
                'current' => [
                    'temperature_2m' => 30.5,
                    'wind_speed_10m' => 8.4,
                ],
            ], 200),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cuaca Jakarta saat ini:')
            ->assertSee('30.5 °C');
    }

    public function test_landing_page_works_when_weather_api_fails(): void
    {
        $this->seed(DatabaseSeeder::class);

        Http::fake([
            'api.open-meteo.com/*' => fn () => throw new ConnectionException('Offline'),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Merch Kampus')
            ->assertDontSee('Cuaca Jakarta saat ini:');
    }

    public function test_api_index_returns_product_collection(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(12, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'slug', 'category', 'price', 'stock', 'description'],
                ],
            ]);
    }

    public function test_api_show_returns_single_product_and_404_when_missing(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::firstOrFail();

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.name', $product->name);

        $this->getJson('/api/products/9999')
            ->assertNotFound();
    }

    public function test_api_store_creates_product_and_validates_input(): void
    {
        $bodyA = [
            'name' => 'Tumbler Paramadina',
            'price' => 95000,
            'stock' => 25,
            'description' => 'Tumbler 500 ml',
        ];

        $this->postJson('/api/products', $bodyA)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Tumbler Paramadina')
            ->assertJsonPath('data.price', 95000)
            ->assertJsonPath('data.stock', 25);

        $this->assertDatabaseHas('products', [
            'name' => 'Tumbler Paramadina',
            'slug' => 'tumbler-paramadina',
            'price' => 95000,
            'stock' => 25,
        ]);

        $bodyB = [
            'name' => '',
            'price' => 'abc',
        ];

        $this->postJson('/api/products', $bodyB)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price', 'stock']);
    }

    public function test_api_update_and_destroy_work_with_expected_status_codes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::firstOrFail();

        $this->putJson("/api/products/{$product->id}", ['price' => 90000])
            ->assertOk()
            ->assertJsonPath('data.price', 90000);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 90000,
        ]);

        $this->deleteJson("/api/products/{$product->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_api_index_supports_search_query_parameter(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/products?search=kaos')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Kaos Kampus Navy');

        $this->getJson('/api/products?search=tidakadaprodukini')
            ->assertOk()
            ->assertExactJson(['data' => []]);
    }
}
