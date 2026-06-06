<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>NEW SAFFRON ORDER CAPTURED</title>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #d97706;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 20px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .content {
            padding: 30px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #4b5563;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 2px solid #f3f4f6;
            padding-bottom: 5px;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-grid td {
            padding: 8px 0;
            font-size: 14px;
        }
        .info-grid td.label {
            font-weight: bold;
            color: #6b7280;
            width: 150px;
        }
        .info-grid td.value {
            color: #1f2937;
        }
        .amount-highlight {
            font-size: 22px;
            font-weight: bold;
            color: #d97706;
        }
        .footer {
            background-color: #f9fafb;
            padding: 15px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Order Captured</h1>
        </div>
        
        <div class="content">
            <p>An order has been captured and paid successfully via Razorpay. Here are the details:</p>
            
            <div class="section-title">Order Overview</div>
            <table class="info-grid">
                <tr>
                    <td class="label">Razorpay Order ID:</td>
                    <td class="value" style="font-family: monospace; font-weight: bold; color: #5c2e91;">{{ $orderId }}</td>
                </tr>
                <tr>
                    <td class="label">Amount Paid:</td>
                    <td class="value"><span class="amount-highlight">₹{{ number_format($amountPaid, 2) }}</span></td>
                </tr>
                <tr>
                    <td class="label">Product Details:</td>
                    <td class="value" style="font-weight: bold;">{{ $productDetails }}</td>
                </tr>
            </table>

            <div class="section-title">Customer Details</div>
            <table class="info-grid">
                <tr>
                    <td class="label">Name:</td>
                    <td class="value">{{ $customerName }}</td>
                </tr>
                <tr>
                    <td class="label">Email:</td>
                    <td class="value"><a href="mailto:{{ $customerEmail }}">{{ $customerEmail }}</a></td>
                </tr>
                <tr>
                    <td class="label">Phone:</td>
                    <td class="value">{{ $customerPhone }}</td>
                </tr>
            </table>

            <div class="section-title">Shipping Address</div>
            <div style="background-color: #f9fafb; padding: 15px; border-radius: 6px; font-size: 14px; border: 1px solid #f3f4f6; color: #374151; white-space: pre-wrap;">{{ $shippingAddress }}</div>
        </div>
        
        <div class="footer">
            <p>This is an automated notification from the India Kesar API Platform.</p>
        </div>
    </div>
</body>
</html>
