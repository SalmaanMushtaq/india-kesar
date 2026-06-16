<?php

/**
 * India Kesar
 *
 * Built by Eonyx Infotech LLP
 * @link https://eonyx.io
 */

namespace App\Http\Controllers;

use App\Http\Resources\GalleryItemResource;
use App\Models\GalleryItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @group Gallery
 */
class GalleryController extends Controller
{
    // ─── Public ───────────────────────────────────────────────────────────────

    /**
     * List all gallery items
     *
     * @unauthenticated
     */
    public function index(): JsonResponse
    {
        $items = GalleryItem::orderBy('sort_order')->orderBy('created_at')->get();

        return $this->success([
            'gallery' => GalleryItemResource::collection($items),
        ]);
    }

    /**
     * Get a single gallery item
     *
     * @unauthenticated
     */
    public function show(GalleryItem $galleryItem): JsonResponse
    {
        return $this->success([
            'gallery_item' => new GalleryItemResource($galleryItem),
        ]);
    }

    // ─── Admin ────────────────────────────────────────────────────────────────

    /**
     * Create a gallery item
     */

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        $item = GalleryItem::create([
            'title' => $request->title,
            'category' => $request->category,
            'image' => url('storage/' . $path),
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return $this->success(['gallery_item' => new GalleryItemResource($item)], 201);
    }
    /**
     * Update a gallery item
     */
    public function update(Request $request, GalleryItem $galleryItem): JsonResponse
    {
        $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['sometimes', 'required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $data = $request->only(['title', 'category', 'description', 'sort_order']);

        if ($request->hasFile('image')) {
            $oldPath = str_replace(url('storage') . '/', '', $galleryItem->image);
            Storage::disk('public')->delete($oldPath);

            $path = $request->file('image')->store('gallery', 'public');
            $data['image'] = url('storage/' . $path);
        }

        $galleryItem->update($data);

        return $this->success(['gallery_item' => new GalleryItemResource($galleryItem)]);
    }

    /**
     * Delete a gallery item
     */
    public function destroy(GalleryItem $galleryItem): JsonResponse
    {
        $oldPath = str_replace(url('storage') . '/', '', $galleryItem->image);
        Storage::disk('public')->delete($oldPath);

        $galleryItem->delete();

        return $this->success();
    }
}
