<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StoreOrderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_payload_creates_order_items_and_returns_201(): void
    {
        $payload = [
            'external_reference' => 'order-1001',
            'customer_email' => 'buyer@example.com',
            'currency' => 'USD',
            'items' => [
                ['sku' => 'ABC-123', 'quantity' => 2, 'unit_price' => 1250],
                ['sku' => 'XYZ-789', 'quantity' => 1, 'unit_price' => 500],
            ],
        ];

        $response = $this->postJson('/api/v1/orders', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.external_reference', 'order-1001')
            ->assertJsonPath('data.total_cents', 3000)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.items.0.sku', 'ABC-123')
            ->assertJsonPath('data.items.1.sku', 'XYZ-789');

        $this->assertDatabaseHas('orders', [
            'external_reference' => 'order-1001',
            'customer_email' => 'buyer@example.com',
            'currency' => 'USD',
            'total_cents' => 3000,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'sku' => 'ABC-123',
            'quantity' => 2,
            'unit_price' => 1250,
        ]);
        $this->assertDatabaseHas('order_items', [
            'sku' => 'XYZ-789',
            'quantity' => 1,
            'unit_price' => 500,
        ]);
    }

    public function test_empty_payload_returns_422_and_persists_nothing(): void
    {
        $response = $this->postJson('/api/v1/orders', []);

        $response->assertUnprocessable()
            ->assertInvalid([
                'external_reference' => 'The external reference field is required.',
                'customer_email' => 'The customer email field is required.',
                'currency' => 'The currency field is required.',
                'items' => 'The items field is required.',
            ]);

        $this->assertDatabaseEmpty('orders');
        $this->assertDatabaseEmpty('order_items');
    }
}
