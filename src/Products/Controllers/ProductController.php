<?php

namespace Modules\Products\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Products\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}

    public function index(Request $request)
    {
        $data = $this->productService->getAllProducts($request->all());
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function myProducts(Request $request)
    {
        $data = $this->productService->getMyProducts($request->user()->id);
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function show($identifier)
    {
        $data = $this->productService->getProductDetails($identifier);
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'description' => 'nullable|string',
        ]);

        // User must be authenticated to add a product
        $product = $this->productService->createProduct($validated, $request->user()->id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Product created. QR Code is generating in the background.',
            'data'    => $product
        ], 201);
    }
}