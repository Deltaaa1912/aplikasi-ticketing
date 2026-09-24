<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::first() ?? new User(['nama' => 'Test', 'role' => 'admin']);
auth()->login($user);

try {
    $view = view('tickets.index', [
        'errors' => new \Illuminate\Support\ViewErrorBag(),
        'tickets' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10),
        'apps' => collect([]),
        'categories' => collect([]),
        'features' => collect([]),
        'pics' => collect([]),
        'users' => collect([]),
        'userAssignedAppIds' => [],
        'resolvedCount' => 0,
        'broadcastTickets' => collect([]),
        'broadcastCount' => 0,
    ]);

    $view->render();
    echo "SUCCESS: Blade view 'tickets.index' compiled and rendered successfully without syntax errors!\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\nLine: " . $e->getLine() . "\n";
}
