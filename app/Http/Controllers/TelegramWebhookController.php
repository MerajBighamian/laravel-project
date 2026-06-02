<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    private $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    public function handle(Request $request)
    {
        $update = $request->all();
        
        Log::info('Telegram webhook received', $update);

        // Handle callback queries (inline keyboard buttons)
        if (isset($update['callback_query'])) {
            $callbackData = $update['callback_query']['data'];
            
            // Extract payment ID from callback data
            if (preg_match('/^(approve|reject)_payment_(\d+)$/', $callbackData, $matches)) {
                $action = $matches[1];
                $paymentId = $matches[2];
                
                $this->telegramService->handleCallback($callbackData, $paymentId);
            }
        }

        return response()->json(['ok' => true]);
    }
}