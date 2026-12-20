<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends BaseController
{
    private const RULES = [
        'name' => 'required|string|max:255',
        'detail' => 'required|string',
    ];

    public function index(): JsonResponse
    {
        return $this->sendResponse(ProductResource::collection(Product::all()), 'Products retrieved successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), self::RULES);

        if ($validator->fails()) {
            return $this->sendError('Validation error.', $validator->errors()->toArray(), 422);
        }

        $product = Product::create($validator->validated());

        return $this->sendResponse(new ProductResource($product), 'Product created successfully.', 201);
    }

    public function show(string $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return $this->sendError('Product not found.');
        }

        return $this->sendResponse(new ProductResource($product), 'Product retrieved successfully.');
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return $this->sendError('Product not found.');
        }

        $validator = Validator::make($request->all(), self::RULES);

        if ($validator->fails()) {
            return $this->sendError('Validation error.', $validator->errors()->toArray(), 422);
        }

        $product->update($validator->validated());

        return $this->sendResponse(new ProductResource($product), 'Product updated successfully.');
    }

    public function destroy(string $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return $this->sendError('Product not found.');
        }

        $product->delete();

        return $this->sendResponse([], 'Product deleted successfully.');
    }
}
