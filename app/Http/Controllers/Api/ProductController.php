<?php

namespace App\Http\Controllers\Api;

use App\Actions\CreateProductAction;
use App\Actions\CreateStockMovementAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\StoreStockMovementRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(
        private readonly CreateStockMovementAction $action,
    ) {}

    public function index(IndexProductRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();

        $query = Product::query();

        $minPrice = $data['min_price'] ?? null;

        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        $maxPrice = $data['max_price'] ?? null;

         if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        $query->withSum('stockMovements as stock', 'quantity');

        $products = $query->get();

        return ProductResource::collection($products);
    }

    public function store(
        StoreProductRequest $request,
        CreateProductAction $action
    ): JsonResponse
    {
        $product = $action->execute($request->validated());

        return response()->json($product, 201);
    }

    public function show(Product $product): ProductResource
    {
        $product = $product->load('stockMovements');

        return new ProductResource($product);
    }

    public function stockSummary(Product $product): JsonResponse
    {
        $stock = $product->stockMovements()->sum('quantity');

        $data = [
            "product_id" => $product->id,
            "stock" => $stock
        ];

        return response()->json($data, 200);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return response()->json($product, 200);
    }

    public function storeStockMovement(StoreStockMovementRequest $request, Product $product)
    {
        $request = $request->validated();

        $stockMovememt = $this->action->execute($product, $request['quantity']);

        return response()->json($stockMovememt, 201);
    }
}
