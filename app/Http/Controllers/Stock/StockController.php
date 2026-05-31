<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StockRequest;
use App\Models\Product;
use App\Models\Stock;
use App\Jobs\LowStockAlertJob;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {

    // mujhe aisi api banani hai jaise admin product list me stock manage kre to uska liye stock history show ho jisme product ka name, before stock, after stock, type, reason and date show ho

        $stocks = Stock::with('product')->get();

        return response()->json([
            'success' => true,
            'data' => $stocks
        ]);


    }


public function store(StockRequest $request, $product_id)
{
    // Product find
    $product = Product::find($product_id);

    if (!$product) {
        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }

    // Current stock
    $currentStock = $product->quantity;

    // Request data
    $quantity = $request->quantity;
    $type = $request->type;

    // Calculate new stock
    if ($type === 'increase') {

        $newStock = $currentStock + $quantity;

    } elseif ($type === 'decrease') {

        // Prevent negative stock
        if ($quantity > $currentStock) {

            return response()->json([
                'message' => 'Insufficient stock'
            ], 400);
        }

        $newStock = $currentStock - $quantity;

    } else {

        return response()->json([
            'message' => 'Invalid stock type'
        ], 400);
    }

    // Transaction start
    DB::beginTransaction();

    try {

        // Update product stock
        $product->update([
            'quantity' => $newStock
        ]);

        // Create stock history
        $stock = Stock::create([
            'product_id'   => $product->id,
            'before_stock' => $currentStock,
            'after_stock'  => $newStock,
            'quantity'     => $quantity,
            'type'         => $type,
        ]);

        // Low stock check
        if (
            $newStock <= $product->minimum_stock &&
            !$product->low_stock_alert_sent
        ) {
            dispatch(new LowStockAlertJob($product));
        }

        // reset alert if stock restored
        if ($newStock > $product->minimum_stock) {
            $product->update([
                'low_stock_alert_sent' => false
            ]);
        }

        DB::commit();

        return response()->json([
            'message' => 'Stock updated successfully',
            'stock'   => $stock
        ], 201);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'message' => 'Something went wrong',
            'error'   => $e->getMessage()
        ], 500);
    }
}






}
