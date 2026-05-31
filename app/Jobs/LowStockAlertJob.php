<?php

namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockMail;

class LowStockAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $product;

    public function __construct($product)
    {
        $this->product = $product;
    }

    public function handle()
    {
        $product = $this->product;

        // refresh DB data
        $product = \App\Models\Product::find($product->id);

        if (!$product) return;

        // already sent check
        if ($product->low_stock_alert_sent) return;

        Mail::to('rizvan3297@gmail.com')->send(
            new LowStockMail($product)
        );

        // mark as sent
        $product->update([
            'low_stock_alert_sent' => true
        ]);
    }
}
