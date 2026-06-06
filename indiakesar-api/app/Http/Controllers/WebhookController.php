<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderReceiptMail;
use App\Mail\AdminOrderNotificationMail;
use Exception;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $rawBody = $request->getContent();
        $signature = $request->header('x-razorpay-signature');
        $webhookSecret = config('services.razorpay.webhook_secret');

        if (empty($signature)) {
            return response()->json(['success' => false, 'message' => 'Missing signature'], 400);
        }

        // Verify HMAC-SHA256 signature
        $expectedSignature = hash_hmac('sha256', $rawBody, $webhookSecret);
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['success' => false, 'message' => 'Invalid signature'], 400);
        }

        $payload = json_decode($rawBody, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['success' => false, 'message' => 'Invalid JSON payload'], 400);
        }

        $event = $payload['event'] ?? '';

        // We handle payment.captured or order.paid
        if ($event === 'payment.captured' || $event === 'order.paid') {
            try {
                $paymentEntity = $payload['payload']['payment']['entity'] ?? null;
                if (!$paymentEntity) {
                    return response()->json(['success' => false, 'message' => 'Missing payment entity'], 400);
                }

                $razorpayOrderId = $paymentEntity['order_id'] ?? '';
                $razorpayPaymentId = $paymentEntity['id'] ?? '';
                $amountPaid = floatval($paymentEntity['amount'] ?? 0) / 100.0;
                $customerEmail = $paymentEntity['email'] ?? '';
                $customerPhone = $paymentEntity['contact'] ?? '';
                
                // Get customer details and address from notes
                $notes = $paymentEntity['notes'] ?? [];
                $customerName = $notes['customer_name'] ?? 'Valued Customer';
                $shippingAddress = $notes['shipping_address'] ?? 'No Address Provided';
                $productDetails = $notes['cart_summary'] ?? 'Saffron Purchase';

                // Check if order already recorded to avoid duplicate entry
                $existingOrder = Order::where('razorpay_order_id', $razorpayOrderId)->first();

                if (!$existingOrder) {
                    $order = Order::create([
                        'razorpay_order_id' => $razorpayOrderId,
                        'razorpay_payment_id' => $razorpayPaymentId,
                        'customer_name' => $customerName,
                        'customer_email' => $customerEmail,
                        'customer_phone' => $customerPhone,
                        'shipping_address' => $shippingAddress,
                        'product_details' => $productDetails,
                        'amount_paid' => $amountPaid,
                        'status' => 'paid'
                    ]);

                    // Send email to customer
                    try {
                        Mail::to($customerEmail)->send(new OrderReceiptMail($customerName, $razorpayOrderId, $amountPaid, $productDetails));
                    } catch (Exception $mailEx) {
                        Log::error("Failed to send customer order receipt email: " . $mailEx->getMessage());
                    }

                    // Send email to admin (info@indiakesar.com)
                    try {
                        Mail::to('info@indiakesar.com')->send(new AdminOrderNotificationMail(
                            $customerName,
                            $customerEmail,
                            $customerPhone,
                            $razorpayOrderId,
                            $amountPaid,
                            $shippingAddress,
                            $productDetails
                        ));
                    } catch (Exception $mailEx) {
                        Log::error("Failed to send admin order notification email: " . $mailEx->getMessage());
                    }
                } else {
                    // Update payment ID if it was missing
                    if (empty($existingOrder->razorpay_payment_id)) {
                        $existingOrder->update(['razorpay_payment_id' => $razorpayPaymentId]);
                    }
                }

                return response()->json(['success' => true]);

            } catch (Exception $e) {
                Log::error("Webhook error processing payment: " . $e->getMessage());
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
        }

        return response()->json(['success' => true, 'message' => 'Ignored event']);
    }
}
