<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductImage;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Repositories\Contracts\ProductRepositoryInterface;
use App\Enums\ProductStatus;
use App\Services\ActivityLoggerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function getFeaturedProducts(int $limit = 8): Collection
    {
        return $this->products->findFeatured($limit);
    }

    public function getPaginatedProducts(array $filters = []): LengthAwarePaginator
    {
        $perPage = config('werush.shop.products_per_page', 12);

        return $this->products->paginate($perPage, $filters);
    }

    public function getAdminPaginatedProducts(array $filters = []): LengthAwarePaginator
    {
        return $this->products->getAdminPaginatedList($filters, 20);
    }

    public function getProductBySlug(string $slug): ?Product
    {
        return $this->products->findBySlug($slug);
    }

    public function getProductById(int $id): ?Product
    {
        return $this->products->findById($id);
    }

    public function getDashboardStats(): array
    {
        return [
            'total'     => $this->products->countAll(),
            'active'    => $this->products->countActive(),
            'low_stock' => $this->products->countLowStock(),
        ];
    }

    /**
     * Create a new product with variants and uploaded images.
     */
    public function createProduct(array $data, array $images = []): Product
    {
        return DB::transaction(function () use ($data, $images) {
            $slug = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);

            // Ensure unique slug
            $originalSlug = $slug;
            $count = 1;
            while (Product::withTrashed()->where('slug', $slug)->exists()) {
                $slug = "{$originalSlug}-{$count}";
                $count++;
            }

            $product = Product::create([
                'category_id'       => $data['category_id'],
                'brand_id'          => $data['brand_id'],
                'name'              => $data['name'],
                'slug'              => $slug,
                'sku'               => $data['sku'],
                'short_description' => $data['short_description'] ?? null,
                'description'       => $data['description'] ?? null,
                'base_price'        => $data['base_price'],
                'sale_price'        => $data['sale_price'] ?? null,
                'stock'             => $data['stock'],
                'tax_rate'          => $data['tax_rate'] ?? 18.00,
                'status'            => $data['status'] ?? ProductStatus::Active->value,
                'gender'            => $data['gender'] ?? 'unisex',
                'fragrance_family'  => $data['fragrance_family'] ?? null,
                'concentration'     => $data['concentration'] ?? null,
                'longevity'         => $data['longevity'] ?? null,
                'projection'        => $data['projection'] ?? null,
                'occasion'          => $data['occasion'] ?? null,
                'season'            => $data['season'] ?? null,
                'country_of_origin' => $data['country_of_origin'] ?? null,
                'fragrance_notes'   => $data['fragrance_notes'] ?? null,
                'top_notes'         => $data['top_notes'] ?? null,
                'heart_notes'       => $data['heart_notes'] ?? null,
                'base_notes'        => $data['base_notes'] ?? null,
                'ingredients'       => $data['ingredients'] ?? null,
                'how_to_use'        => $data['how_to_use'] ?? null,
                'is_featured'       => (bool) ($data['is_featured'] ?? false),
                'is_new_arrival'    => (bool) ($data['is_new_arrival'] ?? false),
                'is_best_seller'    => (bool) ($data['is_best_seller'] ?? false),
                'is_active'         => ($data['status'] ?? '') === ProductStatus::Active->value,
                'meta_title'        => $data['meta_title'] ?? null,
                'meta_description'  => $data['meta_description'] ?? null,
                'og_image'          => $data['og_image'] ?? null,
                'canonical_url'     => $data['canonical_url'] ?? null,
            ]);

            // Create Variants if provided
            if (! empty($data['variants'])) {
                foreach ($data['variants'] as $var) {
                    ProductVariant::create([
                        'product_id'     => $product->id,
                        'name'           => $var['name'],
                        'sku'            => $var['sku'],
                        'price'          => $var['price'],
                        'stock'          => $var['stock'],
                        'stock_quantity' => $var['stock'],
                        'is_active'      => true,
                    ]);

                    ActivityLoggerService::log('variant_created', auth()->id(), "Created variant '{$var['name']}' for Product #{$product->id}.");
                }
            } else {
                // Create default variant matching main product
                ProductVariant::create([
                    'product_id'     => $product->id,
                    'name'           => 'Standard 100ml',
                    'sku'            => $product->sku . '-STD',
                    'price'          => $product->base_price,
                    'stock'          => $product->stock,
                    'stock_quantity' => $product->stock,
                    'is_active'      => true,
                ]);
            }

            // Process image uploads
            if (! empty($images)) {
                $this->uploadProductImages($product, $images);
            }

            ActivityLoggerService::log('product_created', auth()->id(), "Created product '{$product->name}' (SKU: {$product->sku}).");

            $this->clearHomepageCache();

            return $product->fresh(['category', 'brand', 'variants', 'images']);
        });
    }

    /**
     * Update an existing product and its variants.
     */
    public function updateProduct(Product $product, array $data, array $newImages = []): Product
    {
        return DB::transaction(function () use ($product, $data, $newImages) {
            $slug = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);

            // Ensure unique slug if modified
            if ($slug !== $product->slug) {
                $originalSlug = $slug;
                $count = 1;
                while (Product::withTrashed()->where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                    $slug = "{$originalSlug}-{$count}";
                    $count++;
                }
            }

            $oldStatus = $product->status->value ?? $product->status;

            $product->update([
                'category_id'       => $data['category_id'],
                'brand_id'          => $data['brand_id'],
                'name'              => $data['name'],
                'slug'              => $slug,
                'sku'               => $data['sku'],
                'short_description' => $data['short_description'] ?? null,
                'description'       => $data['description'] ?? null,
                'base_price'        => $data['base_price'],
                'sale_price'        => $data['sale_price'] ?? null,
                'stock'             => $data['stock'],
                'tax_rate'          => $data['tax_rate'] ?? 18.00,
                'status'            => $data['status'] ?? ProductStatus::Active->value,
                'gender'            => $data['gender'] ?? 'unisex',
                'fragrance_family'  => $data['fragrance_family'] ?? null,
                'concentration'     => $data['concentration'] ?? null,
                'longevity'         => $data['longevity'] ?? null,
                'projection'        => $data['projection'] ?? null,
                'occasion'          => $data['occasion'] ?? null,
                'season'            => $data['season'] ?? null,
                'country_of_origin' => $data['country_of_origin'] ?? null,
                'fragrance_notes'   => $data['fragrance_notes'] ?? null,
                'top_notes'         => $data['top_notes'] ?? null,
                'heart_notes'       => $data['heart_notes'] ?? null,
                'base_notes'        => $data['base_notes'] ?? null,
                'ingredients'       => $data['ingredients'] ?? null,
                'how_to_use'        => $data['how_to_use'] ?? null,
                'is_featured'       => (bool) ($data['is_featured'] ?? false),
                'is_new_arrival'    => (bool) ($data['is_new_arrival'] ?? false),
                'is_best_seller'    => (bool) ($data['is_best_seller'] ?? false),
                'is_active'         => ($data['status'] ?? '') === ProductStatus::Active->value,
                'meta_title'        => $data['meta_title'] ?? null,
                'meta_description'  => $data['meta_description'] ?? null,
                'og_image'          => $data['og_image'] ?? null,
                'canonical_url'     => $data['canonical_url'] ?? null,
            ]);

            // Sync variants if provided
            if (isset($data['variants']) && is_array($data['variants'])) {
                $keptVariantIds = [];
                foreach ($data['variants'] as $varData) {
                    if (! empty($varData['id'])) {
                        $variant = ProductVariant::where('product_id', $product->id)->find($varData['id']);
                        if ($variant) {
                            $variant->update([
                                'name'           => $varData['name'],
                                'sku'            => $varData['sku'],
                                'price'          => $varData['price'],
                                'stock'          => $varData['stock'],
                                'stock_quantity' => $varData['stock'],
                            ]);
                            $keptVariantIds[] = $variant->id;
                            ActivityLoggerService::log('variant_updated', auth()->id(), "Updated variant '{$variant->name}' (#{$variant->id}).");
                        }
                    } else {
                        $newVariant = ProductVariant::create([
                            'product_id'     => $product->id,
                            'name'           => $varData['name'],
                            'sku'            => $varData['sku'],
                            'price'          => $varData['price'],
                            'stock'          => $varData['stock'],
                            'stock_quantity' => $varData['stock'],
                            'is_active'      => true,
                        ]);
                        $keptVariantIds[] = $newVariant->id;
                        ActivityLoggerService::log('variant_created', auth()->id(), "Created variant '{$newVariant->name}' (#{$newVariant->id}).");
                    }
                }

                // Remove deleted variants
                $deletedVariants = ProductVariant::where('product_id', $product->id)
                    ->whereNotIn('id', $keptVariantIds)
                    ->get();
                foreach ($deletedVariants as $dv) {
                    ActivityLoggerService::log('variant_deleted', auth()->id(), "Deleted variant '{$dv->name}' (#{$dv->id}).");
                    $dv->delete();
                }
            }

            // Upload new images
            if (! empty($newImages)) {
                $this->uploadProductImages($product, $newImages);
            }

            if (($data['status'] ?? '') !== $oldStatus) {
                ActivityLoggerService::log('product_status_changed', auth()->id(), "Changed status of product #{$product->id} from {$oldStatus} to {$data['status']}.");
            }

            ActivityLoggerService::log('product_updated', auth()->id(), "Updated product '{$product->name}' (#{$product->id}).");

            $this->clearHomepageCache();

            return $product->fresh(['category', 'brand', 'variants', 'images']);
        });
    }

    /**
     * Soft delete product.
     */
    public function deleteProduct(Product $product): bool
    {
        $id = $product->id;
        $name = $product->name;
        $res = (bool) $product->delete();

        ActivityLoggerService::log('product_deleted', auth()->id(), "Soft deleted product '{$name}' (#{$id}).");

        $this->clearHomepageCache();

        return $res;
    }

    /**
     * Restore soft-deleted product.
     */
    public function restoreProduct(Product $product): bool
    {
        $res = (bool) $product->restore();

        ActivityLoggerService::log('product_restored', auth()->id(), "Restored product '{$product->name}' (#{$product->id}).");

        $this->clearHomepageCache();

        return $res;
    }

    /**
     * Permanently delete product and its physical files.
     */
    public function forceDeleteProduct(Product $product): bool
    {
        return DB::transaction(function () use ($product) {
            $id = $product->id;
            $name = $product->name;

            // Delete all associated physical images
            foreach ($product->images as $img) {
                $this->deleteProductImage($img);
            }

            $res = (bool) $product->forceDelete();

            ActivityLoggerService::log('product_permanently_deleted', auth()->id(), "Permanently deleted product '{$name}' (#{$id}).");

            $this->clearHomepageCache();

            return $res;
        });
    }

    /**
     * Upload and generate optimized image sizes (Original, Large, Medium, Thumbnail).
     */
    public function uploadProductImages(Product $product, array $images): void
    {
        $currentCount = $product->images()->count();
        $allowedNew = 10 - $currentCount;

        if ($allowedNew <= 0) {
            return;
        }

        foreach (array_slice($images, 0, $allowedNew) as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $uuid = Str::uuid()->toString();
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = "{$uuid}.{$ext}";
            $filenameWebp = "{$uuid}.webp";

            $pathOriginal = "products/{$filename}";
            $pathThumb    = "products/thumbs/{$filenameWebp}";
            $pathMedium   = "products/medium/{$filenameWebp}";
            $pathLarge    = "products/large/{$filenameWebp}";

            // Store original file
            $file->storeAs('products', $filename, 'public');

            // Generate thumbnails & sizes using GD fallback
            $this->resizeAndSaveImage($file->getRealPath(), $pathThumb, 150, 150, $ext);
            $this->resizeAndSaveImage($file->getRealPath(), $pathMedium, 600, 600, $ext);
            $this->resizeAndSaveImage($file->getRealPath(), $pathLarge, 1200, 1200, $ext);

            $isFirst = $product->images()->count() === 0;

            $imgRecord = ProductImage::create([
                'product_id' => $product->id,
                'path'       => $pathOriginal,
                'alt_text'   => $product->name,
                'is_primary' => $isFirst,
                'sort_order' => $product->images()->count() + 1,
            ]);

            ActivityLoggerService::log('product_image_uploaded', auth()->id(), "Uploaded image #{$imgRecord->id} for Product #{$product->id}.");
        }
    }

    /**
     * Set primary image for a product.
     */
    public function setPrimaryImage(Product $product, ProductImage $image): void
    {
        DB::transaction(function () use ($product, $image) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);

            ActivityLoggerService::log('primary_image_changed', auth()->id(), "Set image #{$image->id} as primary for Product #{$product->id}.");
        });
    }

    /**
     * Reorder product images by sort_order map.
     */
    public function reorderImages(Product $product, array $orders): void
    {
        DB::transaction(function () use ($product, $orders) {
            foreach ($orders as $imageId => $sortOrder) {
                ProductImage::where('product_id', $product->id)
                    ->where('id', $imageId)
                    ->update(['sort_order' => (int) $sortOrder]);
            }

            ActivityLoggerService::log('product_image_reordered', auth()->id(), "Reordered gallery images for Product #{$product->id}.");
        });
    }

    /**
     * Delete physical image files and database record.
     */
    public function deleteProductImage(ProductImage $image): bool
    {
        $productId = $image->product_id;
        $filename = basename($image->path);
        $filenameWebp = pathinfo($filename, PATHINFO_FILENAME) . '.webp';

        Storage::disk('public')->delete("products/{$filename}");
        Storage::disk('public')->delete("products/thumbs/{$filename}");
        Storage::disk('public')->delete("products/thumbs/{$filenameWebp}");
        Storage::disk('public')->delete("products/medium/{$filename}");
        Storage::disk('public')->delete("products/medium/{$filenameWebp}");
        Storage::disk('public')->delete("products/large/{$filename}");
        Storage::disk('public')->delete("products/large/{$filenameWebp}");

        $res = (bool) $image->delete();

        // If deleted image was primary, make first remaining image primary
        $remaining = ProductImage::where('product_id', $productId)->orderBy('sort_order')->first();
        if ($remaining && ! ProductImage::where('product_id', $productId)->where('is_primary', true)->exists()) {
            $remaining->update(['is_primary' => true]);
        }

        ActivityLoggerService::log('product_image_deleted', auth()->id(), "Deleted image #{$image->id} from Product #{$productId}.");

        return $res;
    }

    /**
     * Execute bulk administrative actions.
     */
    public function bulkAction(array $ids, string $action, ?string $status = null): int
    {
        return DB::transaction(function () use ($ids, $action, $status) {
            $count = 0;

            match ($action) {
                'status'  => $count = $this->products->bulkUpdateStatus($ids, $status ?? ProductStatus::Active->value),
                'delete'  => $count = $this->products->bulkDelete($ids),
                'restore' => $count = $this->products->bulkRestore($ids),
            };

            ActivityLoggerService::log('bulk_product_action', auth()->id(), "Executed bulk {$action} on " . count($ids) . " product(s).");

            $this->clearHomepageCache();

            return $count;
        });
    }

    /**
     * Resize image helper using PHP GD extension.
     */
    private function resizeAndSaveImage(string $sourcePath, string $targetRelativePath, int $maxWidth, int $maxHeight, string $ext): void
    {
        if (! extension_loaded('gd') || ! file_exists($sourcePath)) {
            // Fallback: copy file directly
            Storage::disk('public')->put($targetRelativePath, file_get_contents($sourcePath));
            return;
        }

        try {
            $imageInfo = @getimagesize($sourcePath);
            if (! $imageInfo) {
                Storage::disk('public')->put($targetRelativePath, file_get_contents($sourcePath));
                return;
            }

            $width = $imageInfo[0];
            $height = $imageInfo[1];
            $type = $imageInfo[2];

            $srcImage = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG  => @imagecreatefrompng($sourcePath),
                IMAGETYPE_WEBP => @imagecreatefromwebp($sourcePath),
                default        => null,
            };

            if (! $srcImage) {
                Storage::disk('public')->put($targetRelativePath, file_get_contents($sourcePath));
                return;
            }

            // Calculate scaling ratios
            $ratio = min($maxWidth / $width, $maxHeight / $height);
            $newWidth = (int) ($width * $ratio);
            $newHeight = (int) ($height * $ratio);

            $dstImage = imagecreatetruecolor($newWidth, $newHeight);
            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP || str_ends_with(strtolower($targetRelativePath), '.webp')) {
                imagealphablending($dstImage, false);
                imagesavealpha($dstImage, true);
            }

            imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            ob_start();
            if (str_ends_with(strtolower($targetRelativePath), '.webp')) {
                imagewebp($dstImage, null, 80);
            } else {
                match ($type) {
                    IMAGETYPE_PNG  => imagepng($dstImage, null, 8),
                    IMAGETYPE_WEBP => imagewebp($dstImage, null, 80),
                    default        => imagejpeg($dstImage, null, 85),
                };
            }
            $content = ob_get_clean();

            imagedestroy($srcImage);
            imagedestroy($dstImage);

            if ($content) {
                Storage::disk('public')->put($targetRelativePath, $content);
            } else {
                Storage::disk('public')->put($targetRelativePath, file_get_contents($sourcePath));
            }
        } catch (\Throwable $e) {
            logger()->warning('Image resize fallback triggered: ' . $e->getMessage());
            Storage::disk('public')->put($targetRelativePath, file_get_contents($sourcePath));
        }
    }

    public function getRelatedProducts(Product $product, int $limit = 4): Collection
    {
        return Product::active()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('brand_id', $product->brand_id)
                  ->orWhere('category_id', $product->category_id)
                  ->orWhere('fragrance_family', $product->fragrance_family)
                  ->orWhere('gender', $product->gender)
                  ->orWhereBetween('base_price', [$product->base_price * 0.7, $product->base_price * 1.3]);
            })
            ->with(['brand', 'category', 'images'])
            ->limit($limit)
            ->get();
    }

    public function clearHomepageCache(): void
    {
        \Illuminate\Support\Facades\Cache::forget('homepage_featured_products');
        \Illuminate\Support\Facades\Cache::forget('homepage_new_arrivals');
        \Illuminate\Support\Facades\Cache::forget('homepage_best_sellers');
        \Illuminate\Support\Facades\Cache::forget('homepage_trending_products');
        \Illuminate\Support\Facades\Cache::forget('navigation_categories');
        \Illuminate\Support\Facades\Cache::forget('active_brands');
    }
}
