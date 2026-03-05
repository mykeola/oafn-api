<?php

namespace Modules\Products\Services;

use Modules\Products\Models\Product;
use Modules\Products\Events\ProductCreated;

class ProductService
{
    public function getAllProducts(array $filters)
    {
        return Product::with('directoryProfile')
            ->when(isset($filters['search']), function ($query) use ($filters) {
                $query->where('name', 'like', '%' . $filters['search'] . '%');
            })
            ->when(isset($filters['category']), function ($query) use ($filters) {
                $query->where('category', $filters['category']);
            })
            ->paginate(12);
    }

    public function getMyProducts(int $userId)
    {
        $profile = \Modules\Directory\Models\DirectoryProfile::where('user_id', $userId)->first();
        if (!$profile) {
            return collect([]);
        }

        return Product::where('directory_profile_id', $profile->id)->orderBy('created_at', 'desc')->get();
    }

    public function getProductDetails(string|int $identifier): Product
    {
        return Product::with('directoryProfile')
            ->where(function ($query) use ($identifier) {
                if (is_numeric($identifier)) {
                    $query->where('id', $identifier);
                } else {
                    $query->where('slug', $identifier);
                }
            })->firstOrFail();
    }

    public function createProduct(array $data, int $userId): Product
    {
        // Find the user's directory profile ID to link the product
        $profile = \Modules\Directory\Models\DirectoryProfile::where('user_id', $userId)->firstOrFail();

        $product = Product::create([
            'directory_profile_id' => $profile->id,
            'name'                 => $data['name'],
            'category'             => $data['category'],
            'description'          => $data['description'] ?? null,
        ]);

        // Trigger EDA flow to generate the QR Code
        event(new ProductCreated($product));

        return $product;
    }
}