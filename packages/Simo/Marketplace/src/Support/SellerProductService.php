<?php

namespace Simo\Marketplace\Support;

use Simo\Marketplace\Models\Seller;
use Webkul\Product\Models\Product;
use Webkul\Product\Repositories\ProductRepository;

class SellerProductService
{
    /**
     * Create a seller product from prepared field values, with optional images.
     *
     * Fields: sku, name, price, status, short_description, description,
     * weight, categories (array of ids), quantity, url_key, special_price,
     * special_price_from, special_price_to.
     */
    public static function createProduct(Seller $seller, array $fields, array $uploadedFiles = []): Product
    {
        $productRepository = app(ProductRepository::class);

        $product = $productRepository->create([
            'type' => 'simple',
            'attribute_family_id' => 1,
            'sku' => $fields['sku'],
        ]);

        $data = [
            'sku' => $fields['sku'],
            'name' => $fields['name'],
            'url_key' => $fields['url_key'] ?? $fields['sku'],
            'price' => $fields['price'],
            'special_price' => $fields['special_price'] ?? null,
            'special_price_from' => $fields['special_price_from'] ?? null,
            'special_price_to' => $fields['special_price_to'] ?? null,
            'status' => $fields['status'],
            'visible_individually' => 1,
            'guest_checkout' => 1,
            'short_description' => $fields['short_description'] ?? null,
            'description' => $fields['description'] ?? null,
            'meta_title' => $fields['name'],
            'meta_description' => $fields['short_description'] ?? null,
            'weight' => $fields['weight'] ?? 1,
            'categories' => $fields['categories'] ?? [],
            'channels' => [core()->getDefaultChannel()->id],
            'inventories' => [1 => (int) ($fields['quantity'] ?? 10)],
        ];

        if ($uploadedFiles) {
            $data['images'] = ['files' => $uploadedFiles];
        }

        $productRepository->update($data, $product->id);

        $product->forceFill(['seller_id' => $seller->id])->save();

        Marketplace::reindexFlat();

        return $productRepository->find($product->id);
    }
}
