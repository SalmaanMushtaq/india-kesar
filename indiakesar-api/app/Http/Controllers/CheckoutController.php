<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api as RazorpayApi;
use Exception;
use App\Models\Order;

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
    public function confirm(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'customerName' => 'required|string',
            'customerEmail' => 'required|email',
            'customerPhone' => 'nullable|string',
            'shippingAddress' => 'required|string',
            'cartSummary' => 'required|string',
            'amountPaid' => 'required|numeric',
        ]);

        $generated = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            config('services.razorpay.key_secret')
        );

        if (!hash_equals($generated, $request->razorpay_signature)) {
            return response()->json(['success' => false, 'message' => 'Invalid payment signature.'], 400);
        }

        if (Order::where('razorpay_order_id', $request->razorpay_order_id)->exists()) {
            return response()->json(['success' => true]);
        }

        Order::create([
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'customer_name' => $request->customerName,
            'customer_email' => $request->customerEmail,
            'customer_phone' => $request->customerPhone,
            'shipping_address' => $request->shippingAddress,
            'product_details' => $request->cartSummary,
            'amount_paid' => $request->amountPaid,
            'status' => 'paid',
        ]);

        return response()->json(['success' => true]);
    }
}
