<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Order;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::orderBy('created_at', 'desc')->get();

        return $this->success([
            'orders' => $orders,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'orderId' => 'required|integer',
            'status' => 'required|string|in:paid,shipped,delivered,refunded',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation error: ' . $validator->errors()->first(), 400);
        }

        $order = Order::find($request->input('orderId'));

        if (!$order) {
            return $this->error('Order not found.', 404);
        }

        $order->status = $request->input('status');
        $order->save();

        return $this->success([
            'order' => $order,
        ]);
    }
}
