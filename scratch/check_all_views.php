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

$viewsToTest = [
    'dashboard',
    'tickets.index',
    'knowledge.index',
    'knowledge.review',
    'master-data.index',
    'public.ticket-create',
    'auth.login',
    'profile.index',
];

$results = [];
foreach ($viewsToTest as $v) {
    try {
        if ($v === 'dashboard') {
            $view = app('view')->make($v, [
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
        } elseif ($v === 'tickets.index') {
            $view = app('view')->make($v, [
                'tickets' => new \Illuminate\Pagination\LengthAwarePaginator(collect(), 0, 10),
                'apps' => collect(),
                'categories' => collect(),
                'features' => collect(),
                'pics' => collect(),
                'users' => collect(),
                'userAssignedAppIds' => [],
                'resolvedCount' => 0,
                'broadcastTickets' => collect(),
                'broadcastCount' => 0
            ])->render();
        } elseif ($v === 'knowledge.index') {
            $view = app('view')->make($v, [
                'articles' => new \Illuminate\Pagination\LengthAwarePaginator(collect(), 0, 10),
                'apps' => collect(),
                'categories' => collect(),
                'pendingCount' => 0,
                'approvedCount' => 0,
                'rejectedCount' => 0,
                'totalPublished' => 0,
                'pendingReviewCount' => 0,
                'infrastructureTypes' => [],
                'popularArticles' => collect(),
            ])->render();
        } elseif ($v === 'knowledge.review') {
            $view = app('view')->make($v, [
                'pendingArticles' => new \Illuminate\Pagination\LengthAwarePaginator(collect(), 0, 10),
            ])->render();
        } elseif ($v === 'master-data.index') {
            $view = app('view')->make($v, [
                'activeTab' => 'departments',
                'departments' => collect(),
                'users' => collect(),
                'apps' => collect(),
                'features' => collect(),
                'categories' => collect(),
                'slas' => collect(),
                'slaPolicies' => collect(),
                'pics' => collect(),
            ])->render();
        } elseif ($v === 'public.ticket-create') {
            $view = app('view')->make($v, [
                'apps' => collect(),
                'categories' => collect(),
                'features' => collect(),
                'users' => collect(),
            ])->render();
        } elseif ($v === 'profile.index') {
            $view = app('view')->make($v, [
                'user' => $user,
                'stats' => ['total' => 0, 'assigned' => 0, 'handling' => 0, 'completed' => 0, 'resolved' => 0, 'pending' => 0, 'open' => 0, 'escalated' => 0, 'closed' => 0],
            ])->render();
        } else {
            $view = app('view')->make($v)->render();
        }
        $results[$v] = "OK (No Errors)";
    } catch (\Throwable $e) {
        $results[$v] = "ERROR: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
    }
}

echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
