<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Order_items;
use App\Models\Product;
use App\Models\Stock;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(array $data, int $userId)
    {
        return DB::transaction(function () use ($data, $userId) {

            $totalAmount = 0;

            $items = [];

            foreach ($data['products'] as $productData) {

                $product = Product::lockForUpdate()
                    ->findOrFail($productData['product_id']);

                if ($product->quantity < $productData['quantity']) {

                    throw new Exception(
                        "Insufficient stock for {$product->name}"
                    );
                }

                $subtotal =
                    $product->price * $productData['quantity'];

                $totalAmount += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $productData['quantity'],
                    'price' => $product->price,
                    'sub_total' => $subtotal
                ];
            }

            $order = Order::create([
                'user_id' => $userId,
                'order_number' => $this->generateOrderNumber(),
                'total_amount' => $totalAmount,
                'discount_amount' => 0,
                'final_amount' => $totalAmount,
                'status' => 'pending'
            ]);

            foreach ($items as $item) {

                $this->createOrderItem($order, $item);

                $this->updateStock($item);
            }

            return $order->load('items');
        });
    }


    private function createOrderItem(
        Order $order,
        array $item
    ): void {

        Order_items::create([
            'order_id' => $order->id,
            'product_id' => $item['product']->id,
             'user_id' => 1,
            'quantity' => $item['quantity'],
            'price' => $item['price'],
            'sub_total' => $item['sub_total']
        ]);
    }

    private function updateStock(array $item): void
    {
        $product = $item['product'];

        $beforeStock = $product->quantity;

        $afterStock =
            $beforeStock - $item['quantity'];

        $product->update([
            'quantity' => $afterStock
        ]);

        Stock::create([
            'product_id' => $product->id,
            'before_stock' => $beforeStock,
            'after_stock' => $afterStock,
            'quantity' => $item['quantity'],
            'type' => 'decrease'
        ]);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('YmdHis');
    }



}
