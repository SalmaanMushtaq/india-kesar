<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api as RazorpayApi;
use Exception;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate request
        $validator = Validator::make($request->all(), [
            'cartItems' => 'required|array|min:1',
            'cartItems.*.slug' => 'required|string',
            'cartItems.*.quantity' => 'required|integer|min:1',
            'customerName' => 'required|string|max:255',
            'customerEmail' => 'required|email|max:255',
            'customerPhone' => 'nullable|string|max:50',
            'shippingAddress' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $cartItems = $request->input('cartItems');
        $customerName = $request->input('customerName');
        $customerEmail = $request->input('customerEmail');
        $customerPhone = $request->input('customerPhone');
        $shippingAddress = $request->input('shippingAddress');

        // 2. Fetch products from DB and calculate total server-side
        $totalAmount = 0.0;
        $cartSummaryItems = [];

        foreach ($cartItems as $item) {
            $product = Product::where('slug', $item['slug'])->first();
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => "Product not found: " . $item['slug']
                ], 400);
            }

            $quantity = intval($item['quantity']);
            $totalAmount += floatval($product->price) * $quantity;
            $cartSummaryItems[] = $product->name . " (x" . $quantity . ")";
        }

        if ($totalAmount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid order amount'
            ], 400);
        }

        $cartSummary = implode(", ", $cartSummaryItems);
        $totalAmountPaise = intval(round($totalAmount * 100));

        // 3. Create Razorpay Order
        try {
            $keyId = config('services.razorpay.key_id');
            $keySecret = config('services.razorpay.key_secret');

            if (empty($keyId) || empty($keySecret)) {
                throw new Exception('Razorpay credentials are not configured.');
            }

            $api = new RazorpayApi($keyId, $keySecret);
            $razorpayOrder = $api->order->create([
                'receipt' => 'receipt_rc_' . time() . '_' . rand(100, 999),
                'amount' => $totalAmountPaise,
                'currency' => 'INR',
                'notes' => [
                    'cart_summary' => substr($cartSummary, 0, 250), // Razorpay limit on notes values
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'customer_phone' => $customerPhone ?? 'N/A',
                    'shipping_address' => substr($shippingAddress, 0, 250)
                ]
            ]);

            return response()->json([
                'success' => true,
                'orderId' => $razorpayOrder['id'],
                'amount' => $totalAmountPaise,
                'currency' => 'INR'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay order creation failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
