<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $orders = Order::with('items')->latest()->paginate(15);

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $totalCents = collect($validated['items'])->sum(
            fn (array $item): int => $item['quantity'] * $item['unit_price']
        );

        $order = DB::transaction(function () use ($validated, $totalCents): Order {
            $order = Order::create([
                'external_reference' => $validated['external_reference'],
                'customer_email'     => $validated['customer_email'],
                'currency'           => $validated['currency'],
                'total_cents'        => $totalCents,
                'status'             => 'pending',
            ]);

            $order->items()->createMany($validated['items']);

            return $order->load('items');
        });

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load('items'));
    }
}