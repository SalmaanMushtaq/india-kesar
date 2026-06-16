<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::active()->orderBy('created_at')->get();
        return $this->success(['products' => ProductResource::collection($products)]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::active()->where('slug', $slug)->first();
        if (!$product)
            return $this->error('Product not found.', 404);
        return $this->success(['product' => new ProductResource($product)]);
    }

    public function adminIndex(): JsonResponse
    {
        $products = Product::orderBy('created_at')->get();
        return $this->success(['products' => ProductResource::collection($products)]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'string', 'max:100'],
            'original_price' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'benefits' => ['required', 'string'],
            'images' => ['required', 'array', 'min:1'],  // ADD THIS
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $slug = Str::slug($request->name);
        $original = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }

        $imageUrls = [];
        foreach ($request->file('images') as $file) {
            $path = $file->store('products', 'public');
            $imageUrls[] = url('storage/' . $path);
        }

        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'weight' => $request->weight,
            'original_price' => $request->original_price,
            'price' => $request->price,
            'benefits' => array_filter(array_map('trim', explode("\n", $request->benefits))),
            'images' => $imageUrls,
            'is_active' => $request->is_active ?? true,
        ]);

        return $this->success(['product' => new ProductResource($product)], 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'weight' => ['sometimes', 'required', 'string', 'max:100'],
            'original_price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'benefits' => ['sometimes', 'required', 'string'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data = [];

        if ($request->has('name')) {
            $data['name'] = $request->name;
            // update slug too if name changed
            $slug = Str::slug($request->name);
            $original = $slug;
            $i = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        if ($request->has('weight'))
            $data['weight'] = $request->weight;
        if ($request->has('original_price'))
            $data['original_price'] = $request->original_price;
        if ($request->has('price'))
            $data['price'] = $request->price;
        if ($request->has('benefits'))
            $data['benefits'] = array_filter(array_map('trim', explode("\n", $request->benefits)));
        if ($request->has('is_active'))
            $data['is_active'] = $request->is_active;

        // if new images uploaded, delete old ones and store new
        if ($request->hasFile('images')) {
            foreach ($product->images as $oldUrl) {
                $oldPath = str_replace(url('storage') . '/', '', $oldUrl);
                Storage::disk('public')->delete($oldPath);
            }
            $imageUrls = [];
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $imageUrls[] = url('storage/' . $path);
            }
            $data['images'] = $imageUrls;
        }

        $product->update($data);

        return $this->success(['product' => new ProductResource($product)]);
    }

    public function destroy(Product $product): JsonResponse
    {
        // delete images from storage
        foreach ($product->images as $oldUrl) {
            $oldPath = str_replace(url('storage') . '/', '', $oldUrl);
            Storage::disk('public')->delete($oldPath);
        }
        $product->delete();
        return $this->success();
    }
}
