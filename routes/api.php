<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiTicketController;
use App\Http\Controllers\AiChatbotController;

Route::get('/user', function (Request $request) {
    return response()->json(['name' => 'Aplikasi Ticketing API']);
});

// ENDPOINT INTEGRASI CHATBOT / APPS LAYANAN
Route::post('/v1/tickets/external-create', [ApiTicketController::class, 'externalCreate']);

// ENDPOINT CHATBOT LIVE AI (GEMINI / OPENAI)
Route::post('/v1/chatbot/chat', [AiChatbotController::class, 'chat']);
