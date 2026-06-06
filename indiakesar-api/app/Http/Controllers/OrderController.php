<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // 1. Fetch all orders ordered by created_at DESC
        $orders = Order::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    public function update(Request $request)
    {
        // 2. Validate request
        $validator = Validator::make($request->all(), [
            'id' => 'required_without:orderId|integer',
            'orderId' => 'required_without:id|integer',
            'status' => 'required|string|in:paid,shipped,delivered,refunded',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $orderId = $request->input('orderId') ?? $request->input('id');
        $status = $request->input('status');

        // 3. Find and update order
        $order = Order::find($orderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        $order->status = $status;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully',
            'order' => $order
        ]);
    }
}
