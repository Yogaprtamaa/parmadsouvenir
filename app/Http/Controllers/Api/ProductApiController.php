<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class ProductApiController extends Controller
{
    /**
     * Menampilkan daftar produk, mendukung filter pencarian ?search=.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->when($request->filled('search'), function ($q) use ($request): void {
                $q->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->latest()
            ->get();

        return ProductResource::collection($products);
    }

    /**
     * Menambahkan produk baru ke database dan mengembalikan status 201.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category' => 'sometimes|nullable|string|max:100',
            'is_featured' => 'sometimes|boolean',
        ]);

        $data['category'] = $data['category'] ?? 'Aksesoris';
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_featured'] = $data['is_featured'] ?? false;

        $product = Product::create($data);

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu produk berdasarkan ID.
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product);
    }

    /**
     * Memperbarui sebagian atau seluruh data produk.
     */
    public function update(Request $request, Product $product): ProductResource
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|integer|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
            'category' => 'sometimes|required|string|max:100',
            'is_featured' => 'sometimes|boolean',
        ]);

        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $product->id);
        }

        $product->update($data);

        return new ProductResource($product);
    }

    /**
     * Menghapus produk dan mengembalikan status 204 No Content.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(null, 204);
    }

    /**
     * Membuat slug unik dari nama produk agar tidak melanggar constraint unique.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
