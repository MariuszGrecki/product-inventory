<?php

namespace App\Actions;

use App\Models\Product;

class CreateProductAction
{
    public function execute(array $data): Product
    {
        $data['sku'] = strtoupper($data['sku']);

        $product = Product::create($data);

        return $product;
    }
}
