<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\Stock;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_is_updated_on_entry(): void
    {
        $fuel = Fuel::factory()->create();
        $stockService = new StockService();

        $stock = $stockService->updateStock($fuel, 100.0, 'entry');

        $this->assertEquals(100.0, $stock->current_quantity);
    }

    public function test_stock_is_updated_on_exit(): void
    {
        $fuel = Fuel::factory()->create();
        Stock::create([
            'fuel_id' => $fuel->id,
            'current_quantity' => 100.0,
            'minimum_level' => 10.0,
        ]);

        $stockService = new StockService();
        $stock = $stockService->updateStock($fuel, 50.0, 'exit');

        $this->assertEquals(50.0, $stock->current_quantity);
    }

    public function test_stock_cannot_go_below_zero(): void
    {
        $fuel = Fuel::factory()->create();
        Stock::create([
            'fuel_id' => $fuel->id,
            'current_quantity' => 10.0,
            'minimum_level' => 5.0,
        ]);

        $stockService = new StockService();

        $this->expectException(\Exception::class);
        $stockService->updateStock($fuel, 20.0, 'exit');
    }
}
