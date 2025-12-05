<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment...</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-indigo-600 mx-auto mb-4"></div>
        <p class="text-gray-600">Redirecting to payment...</p>
    </div>

    <script>
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = '/payment/success/{{ $order->id }}';
            },
            onPending: function(result) {
                window.location.href = '/payment/success/{{ $order->id }}';
            },
            onError: function(result) {
                alert('Payment failed. Please try again.');
                window.location.href = '/donate/{{ $order->content_id }}';
            },
            onClose: function() {
                window.location.href = '/donate/{{ $order->content_id }}?cancelled=1';
            }
        });
    </script>
</body>
</html>
