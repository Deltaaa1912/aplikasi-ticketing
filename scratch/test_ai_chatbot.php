<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\AiChatbotController;

$controller = new AiChatbotController();
$req = Request::create('/api/v1/chatbot/chat', 'POST', [
    'message' => 'Halo bot, saya ada kendala pada aplikasi payroll',
    'history' => []
]);

$res = $controller->chat($req);
echo "Status Code: " . $res->getStatusCode() . "\n";
echo "Response JSON:\n" . json_encode($res->getData(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
