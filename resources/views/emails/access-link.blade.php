<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background-color: #ffffff; border-radius: 10px; padding: 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="color: #4f46e5; margin: 0;">{{ $siteName }}</h1>
            </div>

            <div style="text-align: center; margin-bottom: 30px;">
                <div style="width: 60px; height: 60px; background-color: #10b981; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                    <span style="color: white; font-size: 30px;">✓</span>
                </div>
                <h2 style="color: #1f2937; margin: 0;">
                    {{ $locale === 'id' ? 'Pembayaran Berhasil!' : 'Payment Successful!' }}
                </h2>
            </div>

            <p style="color: #4b5563; margin-bottom: 20px;">
                {{ $locale === 'id' ? 'Terima kasih atas donasi Anda. Berikut adalah detail pesanan Anda:' : 'Thank you for your donation. Here are your order details:' }}
            </p>

            <div style="background-color: #f9fafb; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <p style="margin: 0 0 10px; color: #6b7280;">
                    <strong>{{ $locale === 'id' ? 'Konten:' : 'Content:' }}</strong> {{ $content->title }}
                </p>
                <p style="margin: 0 0 10px; color: #6b7280;">
                    <strong>{{ $locale === 'id' ? 'Jumlah:' : 'Amount:' }}</strong> {{ $order->formatted_amount }}
                </p>
                <p style="margin: 0; color: #6b7280;">
                    {{ $expiryText }}
                </p>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $accessUrl }}" style="display: inline-block; background-color: #4f46e5; color: #ffffff; padding: 15px 40px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px;">
                    {{ $locale === 'id' ? 'Akses Konten Anda' : 'Access Your Content' }}
                </a>
            </div>

            <p style="color: #9ca3af; font-size: 14px; text-align: center;">
                {{ $locale === 'id' ? 'Jika tombol tidak berfungsi, salin dan tempel link berikut ke browser Anda:' : 'If the button does not work, copy and paste this link into your browser:' }}
            </p>
            <p style="color: #4f46e5; font-size: 12px; text-align: center; word-break: break-all;">
                {{ $accessUrl }}
            </p>
        </div>

        <p style="color: #9ca3af; font-size: 12px; text-align: center; margin-top: 20px;">
            &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
        </p>
    </div>
</body>
</html>
