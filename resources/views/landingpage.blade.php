<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renew Your Subscription</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #006cb5 0%, #004a7c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 60px 40px;
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #06101a 0%, #138ff5 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .icon svg {
            width: 40px;
            height: 40px;
            stroke: white;
            fill: none;
            stroke-width: 2;
        }

        h1 {
            font-size: 32px;
            color: #1a202c;
            margin-bottom: 16px;
            font-weight: 700;
        }

        .subtitle {
            font-size: 18px;
            color: #718096;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .info-box {
            background: #f7fafc;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 32px;
            border-left: 4px solid #006cb5;
        }

        .info-box p {
            color: #4a5568;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .info-box p:last-child {
            margin-bottom: 0;
        }

        .info-box strong {
            color: #2d3748;
            font-weight: 600;
        }

        .benefits {
            text-align: left;
            margin-bottom: 40px;
        }

        .benefits h3 {
            font-size: 18px;
            color: #2d3748;
            margin-bottom: 16px;
            text-align: center;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            color: #4a5568;
        }

        .benefit-item svg {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            stroke: #006cb5;
            flex-shrink: 0;
        }

        .cta-button {
            background: linear-gradient(135deg, #006cb5 0%, #004a7c 100%);
            color: white;
            border: none;
            padding: 18px 48px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 108, 181, 0.4);
            margin-bottom: 20px;
            width: 100%;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 108, 181, 0.6);
        }

        .cta-button:active {
            transform: translateY(0);
        }

        .support-link {
            color: #718096;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .support-link:hover {
            color: #006cb5;
        }

        @media (max-width: 768px) {
            .container {
                padding: 40px 24px;
            }

            h1 {
                font-size: 26px;
            }

            .subtitle {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- <div class="icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                <path d="M2 17l10 5 10-5"/>
                <path d="M2 12l10 5 10-5"/>
            </svg>
        </div> --}}
        <a href="https://eits.ae/" class="logo d-flex align-items-center me-auto">
            <img src="https://eits.ae/images/EIS-LOGO.png" alt="" class="img-fluid" width="100px">
        </a>

        <h1>Your Subscription Has Expired</h1>
        <p class="subtitle">To continue accessing your software and all its premium features, please renew your subscription today.</p>

        <div class="info-box">
            <p><strong>Account Status:</strong> Inactive</p>
            <p>Your data and settings are safely stored and will be immediately available once you renew.</p>
        </div>

        <button class="cta-button" onclick="handleRenew()">Renew Subscription Now</button>

        <a href="#" class="support-link" onclick="handleSupport(event)">Need help? Contact Support</a>
    </div>

    <script>
        function handleRenew() {
            alert('Redirecting to payment portal...');
            // In a real application, this would redirect to your payment page
            // window.location.href = '/checkout';
        }

        function handleSupport(  e) {
            e.preventDefault();
            alert('Opening support chat...');
            // In a real application, this would open your support system
        }
    </script>
</body>
</html>