<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Saffron Order Receipt</title>
    <style>
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            line-height: 1.6;
            color: #333333;
            background-color: #fcfbf9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border: 1px solid #e5e5e0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
        .header {
            background-color: #5c2e91;
            padding: 30px;
            text-align: center;
            border-bottom: 3px solid #d97706;
        }
        .header h1 {
            color: #ffffff;
            font-size: 24px;
            margin: 0;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
        .header p {
            color: #fef3c7;
            font-size: 11px;
            margin: 5px 0 0 0;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            font-weight: bold;
        }
        .content {
            padding: 40px;
        }
        .greeting {
            font-size: 18px;
            font-weight: bold;
            color: #5c2e91;
            margin-bottom: 20px;
        }
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        .receipt-table th {
            text-align: left;
            padding: 10px;
            background-color: #f8f6f0;
            border-bottom: 2px solid #e5e5e0;
            font-family: sans-serif;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #666;
        }
        .receipt-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #f0efe9;
            font-size: 14px;
        }
        .receipt-table td.amount {
            font-weight: bold;
            color: #b45309;
        }
        .footer {
            background-color: #f8f6f0;
            padding: 25px;
            text-align: center;
            font-size: 12px;
            color: #888888;
            border-top: 1px solid #e5e5e0;
            font-family: sans-serif;
        }
        .footer p {
            margin: 5px 0;
        }
        .highlight {
            color: #d97706;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>India Kesar Company</h1>
            <p>Premium Authentic Pampore Saffron</p>
        </div>
        
        <div class="content">
            <div class="greeting">Dear {{ $customerName }},</div>
            <p>Thank you for choosing India Kesar. We are delighted to confirm that we have successfully received your payment and captured your order. Your premium Kashmiri saffron is being prepared for shipment.</p>
            
            <p>Our handpicked saffron represents four generations of dedication to delivering Grade-I certified purity directly from the limestone plateaus of Pampore, Jammu & Kashmir.</p>
            
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th>Order Detail</th>
                        <th>Information</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Order Reference ID</td>
                        <td><span class="highlight">{{ $orderId }}</span></td>
                    </tr>
                    <tr>
                        <td>Saffron Products</td>
                        <td>{{ $productDetails }}</td>
                    </tr>
                    <tr>
                        <td>Total Amount Paid</td>
                        <td class="amount">₹{{ number_format($amountPaid, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Payment Status</td>
                        <td><span style="color: #15803d; font-weight: bold; text-transform: uppercase; font-size: 12px;">Successful</span></td>
                    </tr>
                </tbody>
            </table>
            
            <p>Once your order has been dispatched, we will send you a tracking number so you can monitor its journey to your doorstep.</p>
            
            <p style="margin-top: 30px;">Warm regards,<br><strong>The India Kesar Family</strong></p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} India Kesar Company. All Rights Reserved.</p>
            <p>Pampore, Jammu & Kashmir, India</p>
            <p>Support Email: info@indiakesar.com</p>
        </div>
    </div>
</body>
</html>
