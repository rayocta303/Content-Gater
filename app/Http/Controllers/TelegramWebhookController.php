<?php

namespace App\Http\Controllers;

use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->all();
        
        Log::info('Telegram webhook received', $data);

        $telegram = new TelegramService();
        $telegram->handleWebhook($data);

        return response()->json(['status' => 'ok']);
    }
}
