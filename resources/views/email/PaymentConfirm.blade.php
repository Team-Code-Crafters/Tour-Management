<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            width: 100%;
            background-color: #ffffff;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #4CAF50;
            color: #ffffff;
            padding: 10px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .body {
            padding: 20px;
        }
        .body p {
            margin: 10px 0;
            line-height: 1.6;
        }
        .payment-details {
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .payment-details p {
            margin: 5px 0;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        .footer a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="email-container">
        <div class="header">
            <h2>Payment Confirmation</h2>
        </div>

        <div class="body">
            @if ($payment->booking && $payment->booking->customer)
                <p>Dear {{$payment->booking->customer->customername}},</p>
            @else
                <p>Dear Customer,</p>
            @endif
            
            <p>We are pleased to inform you that we have successfully received your payment of <strong>${{ number_format($payment->totalamount, 2) }}</strong> for your recent purchase.</p>
            <p>Your payment was processed on <strong>{{ \Carbon\Carbon::parse($payment->paymentdate)->format('F j, Y') }}</strong>, and your transaction has been successfully completed.</p>
        </div>

        <div class="footer">
            <p>Thank you for your payment!</p>
        </div>
    </div>

</body>
</html>
