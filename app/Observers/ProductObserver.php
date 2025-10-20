<?php

namespace App\Observers;

// app/Observers/ProductObserver.php
use App\Models\Product;
use Illuminate\Support\Str;

class ProductObserver
{
    public function creating(Product $product): void
    {
        if (empty($product->sku)) {
            $timestamp = now()->format('Ymd');
            $randomStr = Str::upper(Str::random(4));
            $product->sku = "PROD-{$timestamp}-{$randomStr}";
        }
    }
}
