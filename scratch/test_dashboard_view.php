<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::first();
if ($user) {
    auth()->login($user);
}
view()->share('errors', new \Illuminate\Support\ViewErrorBag());

try {
    $view = app('view')->make('dashboard', [
        'totalActive' => 0,
        'totalOpen' => 0,
        'slaBreached' => 0,
        'avgCompletionHours' => 0,
        'slaBreakdown' => [],
        'recentTickets' => collect(),
        'categories' => collect(),
        'maxCategoryCount' => 1,
        'picWorkload' => collect(),
        'activeOfficers' => collect(),
        'picAssignedCount' => 0,
        'picHandlingCount' => 0,
        'picNearSlaCount' => 0,
        'picCompletedTodayCount' => 0,
        'picTickets' => collect(),
        'broadcastTickets' => collect(),
        'broadcastCount' => 0
    ])->render();
    echo "SUCCESS: Dashboard view compiled and rendered successfully!\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n";
}
