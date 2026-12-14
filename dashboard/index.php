
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$user = current_user();

if (!$user || $user['status'] !== 'active') {
    session_unset();
    session_destroy();
    redirect('/adentra-app/login.php');
}

$workspaceId = (int) ($_SESSION['workspace_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT *
    FROM workspaces
    WHERE id = ? AND owner_id = ?
    LIMIT 1
");

$stmt->execute([$workspaceId, $user['id']]);

$workspace = $stmt->fetch();

if (!$workspace) {
    redirect('/adentra-app/login.php');
}

function dashboard_count(PDO $pdo, string $table, int $workspaceId): int
{
    $allowedTables = [
        'visitors',
        'customers',
        'conversions',
        'marketing_campaigns'
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM {$table}
        WHERE workspace_id = ?
    ");

    $stmt->execute([$workspaceId]);

    return (int) $stmt->fetchColumn();
}

$visitors = dashboard_count($pdo, 'visitors', $workspaceId);
$customers = dashboard_count($pdo, 'customers', $workspaceId);
$conversions = dashboard_count($pdo, 'conversions', $workspaceId);
$campaigns = dashboard_count($pdo, 'marketing_campaigns', $workspaceId);

$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM revenue_transactions
    WHERE workspace_id = ?
    AND transaction_type = 'payment'
    AND status = 'completed'
");

$stmt->execute([$workspaceId]);

$totalRevenue = (float) $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Adentra</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">

<div class="min-h-screen flex">

    <aside class="w-64 bg-white border-r border-slate-200 hidden lg:flex flex-col">

        <div class="px-7 py-6 border-b border-slate-100">
            <a href="/adentra-app/dashboard/" class="text-2xl font-extrabold tracking-tight">
                adentra<span class="text-blue-600">.</span>
            </a>
        </div>

        <nav class="p-5 space-y-2 flex-1">

            <a href="/adentra-app/dashboard/" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-50 text-blue-700 font-semibold text-sm">
                Overview
            </a>

            <a href="/adentra-app/campaigns/" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 text-sm">
                Campaigns
            </a>

            <a href="/adentra-app/sources/" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 text-sm">
                Traffic Sources
            </a>

            <a href="/adentra-app/customers/" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 text-sm">
                Customers
            </a>

            <a href="/adentra-app/integrations/" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 text-sm">
                Integrations
            </a>

        </nav>

        <div class="p-5 border-t border-slate-100">
            <a href="/adentra-app/logout.php" class="text-sm text-red-600 font-medium hover:text-red-700">
                Log out
            </a>
        </div>

    </aside>

    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-slate-200 px-6 lg:px-10 py-5 flex justify-between items-center">

            <div>
                <h1 class="text-xl font-bold">Overview</h1>
                <p class="text-sm text-slate-500 mt-1">
                    <?= e($workspace['name']) ?>
                </p>
            </div>

            <div class="text-right">
                <p class="text-sm font-semibold">
                    <?= e($user['name']) ?>
                </p>
                <p class="text-xs text-slate-500">
                    <?= e($user['email']) ?>
                </p>
            </div>

        </header>

        <div class="p-6 lg:p-10 max-w-7xl mx-auto">

            <div class="mb-8">
                <h2 class="text-2xl font-bold">
                    Welcome, <?= e($user['name']) ?>
                </h2>

                <p class="text-slate-500 mt-2">
                    Here's what's happening with your marketing performance.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <p class="text-sm text-slate-500">Total Revenue</p>
                    <h3 class="text-2xl font-bold mt-3">
                        <?= e($workspace['currency']) ?>
                        <?= number_format($totalRevenue, 2) ?>
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <p class="text-sm text-slate-500">Website Visitors</p>
                    <h3 class="text-2xl font-bold mt-3">
                        <?= number_format($visitors) ?>
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <p class="text-sm text-slate-500">Customers</p>
                    <h3 class="text-2xl font-bold mt-3">
                        <?= number_format($customers) ?>
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <p class="text-sm text-slate-500">Conversions</p>
                    <h3 class="text-2xl font-bold mt-3">
                        <?= number_format($conversions) ?>
                    </h3>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">

                <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-7">

                    <h3 class="font-bold text-lg">Revenue attribution</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Understand which marketing activities generate actual revenue.
                    </p>

                    <div class="py-16 text-center">

                        <h4 class="font-semibold text-slate-800">
                            Your attribution data will appear here.
                        </h4>

                        <p class="text-sm text-slate-500 mt-2">
                            Connect your website and start collecting visitor data.
                        </p>

                    </div>

                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-7">

                    <h3 class="font-bold text-lg">Getting started</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Complete these steps to start tracking revenue.
                    </p>

                    <div class="mt-7 space-y-6">

                        <div>
                            <p class="text-sm font-semibold">1. Create a tracking site</p>
                            <p class="text-xs text-slate-500 mt-1">
                                Add your business website.
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-semibold">2. Install the tracking script</p>
                            <p class="text-xs text-slate-500 mt-1">
                                Start collecting visitor information.
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-semibold">3. Connect Stripe</p>
                            <p class="text-xs text-slate-500 mt-1">
                                Synchronize actual customer payments.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-7 mt-8">

                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-lg">Marketing campaigns</h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Your currently tracked campaigns.
                        </p>
                    </div>

                    <span class="text-sm font-semibold text-slate-700">
                        <?= number_format($campaigns) ?> campaigns
                    </span>
                </div>

                <div class="py-10 text-center text-sm text-slate-500">
                    No campaigns have been added yet.
                </div>

            </div>

            <p class="text-xs text-slate-400 mt-10 text-center">
                © <?= date('Y') ?> Adentra. All rights reserved.
            </p>

        </div>

    </main>

</div>

</body>
</html>
