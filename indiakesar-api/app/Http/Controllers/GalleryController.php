<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GalleryItem;
use Illuminate\Support\Facades\Validator;
use Exception;

class GalleryController extends Controller
{
    /**
     * Display a listing of the gallery items.
     */
    public function index()
    {
        try {
            $items = GalleryItem::all();
            return response()->json([
                'success' => true,
                'gallery' => $items
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve gallery items: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created gallery item in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100', // e.g. Fields, Harvesting, Processing
            'image' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $item = GalleryItem::create($request->only([
                'title', 'category', 'image', 'description'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Gallery item created successfully',
                'gallery_item' => $item
            ], 210); // 201 Created
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create gallery item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified gallery item in storage.
     */
    public function update(Request $request, $id)
    {
        $item = GalleryItem::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Gallery item not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:100',
            'image' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $item->update($request->only([
                'title', 'category', 'image', 'description'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Gallery item updated successfully',
                'gallery_item' => $item
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update gallery item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified gallery item from storage.
     */
    public function destroy($id)
    {
        $item = GalleryItem::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Gallery item not found'
            ], 404);
        }

        try {
            $item->delete();
            return response()->json([
                'success' => true,
                'message' => 'Gallery item deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete gallery item: ' . $e->getMessage()
            ], 500);
        }
    }
}
