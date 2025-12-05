<div class="flex gap-2">
    <a href="/dashboard/orders/{{ $order->id }}" class="text-indigo-600 hover:text-indigo-800" title="View">
        <i class="fas fa-eye"></i>
    </a>
    @if($order->status === 'paid')
        <form action="/dashboard/orders/{{ $order->id }}/resend" method="POST" class="inline">
            @csrf
            <button type="submit" class="text-green-600 hover:text-green-800" title="Resend Access Link">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    @endif
</div>
