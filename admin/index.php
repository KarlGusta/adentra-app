
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('/adentra-app/admin/login.php');
}

$adminName = $_SESSION['admin_name'] ?? 'Administrator';

// Get enquiry statistics.
$stmt = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'new') AS new_count,
        SUM(status = 'read') AS read_count,
        SUM(status = 'replied') AS replied_count,
        SUM(status = 'closed') AS closed_count
    FROM contact_messages
");

$stats = $stmt->fetch();

// Get recent enquiries.
$stmt = $pdo->query("
    SELECT
        id,
        name,
        email,
        subject,
        business_model,
        status,
        created_at
    FROM contact_messages
    ORDER BY created_at DESC
    LIMIT 8
");

$recentMessages = $stmt->fetchAll();

$pageTitle = 'Admin Dashboard | Adentra';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>

</head>

<body class="min-h-screen bg-slate-50">

<div class="min-h-screen lg:flex">

    <!-- SIDEBAR -->
    <aside class="w-full bg-slate-950 text-white lg:min-h-screen lg:w-64 lg:shrink-0">

        <div class="flex h-20 items-center gap-3 border-b border-slate-800 px-6">

            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold">
                A
            </div>

            <div>
                <p class="text-lg font-bold">Adentra</p>
                <p class="text-xs text-slate-400">Administration</p>
            </div>

        </div>


        <nav class="space-y-2 p-4">

            <a href="/adentra-app/admin/index.php"
               class="flex items-center gap-3 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white">

                Dashboard

            </a>


            <a href="/adentra-app/admin/messages.php"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">

                Enquiries

                <?php if ((int) $stats['new_count'] > 0): ?>

                    <span class="ml-auto rounded-full bg-red-500 px-2 py-1 text-xs font-bold text-white">
                        <?= (int) $stats['new_count'] ?>
                    </span>

                <?php endif; ?>

            </a>


            <a href="/adentra-app/admin/settings.php"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">

                Settings

            </a>


            <a href="/adentra-app/"
               target="_blank"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">

                View website

            </a>


            <a href="/adentra-app/admin/logout.php"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">

                Log out

            </a>

        </nav>

    </aside>


    <!-- MAIN CONTENT -->
    <div class="min-w-0 flex-1">

        <!-- TOP BAR -->
        <header class="flex min-h-20 items-center justify-between border-b border-slate-200 bg-white px-6 lg:px-10">

            <div>
                <h1 class="text-xl font-bold text-slate-950">
                    Dashboard
                </h1>

                <p class="mt-1 text-xs text-slate-500">
                    Manage your Adentra enquiries and activity.
                </p>
            </div>

            <div class="text-right">

                <p class="text-sm font-semibold text-slate-900">
                    <?= e($adminName) ?>
                </p>

                <p class="text-xs text-slate-500">
                    Administrator
                </p>

            </div>

        </header>


        <main class="p-6 lg:p-10">

            <!-- WELCOME -->
            <div class="mb-9">

                <h2 class="text-2xl font-extrabold text-slate-950">
                    Welcome back, <?= e($adminName) ?>.
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Here's what's happening with your customer enquiries.
                </p>

            </div>


            <!-- STATISTICS -->
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-5">

                <?php

                $cards = [
                    [
                        'label' => 'Total enquiries',
                        'value' => $stats['total'] ?? 0,
                        'description' => 'All messages'
                    ],
                    [
                        'label' => 'New enquiries',
                        'value' => $stats['new_count'] ?? 0,
                        'description' => 'Awaiting review'
                    ],
                    [
                        'label' => 'Read',
                        'value' => $stats['read_count'] ?? 0,
                        'description' => 'Reviewed messages'
                    ],
                    [
                        'label' => 'Replied',
                        'value' => $stats['replied_count'] ?? 0,
                        'description' => 'Responded to'
                    ],
                    [
                        'label' => 'Closed',
                        'value' => $stats['closed_count'] ?? 0,
                        'description' => 'Completed enquiries'
                    ]
                ];

                foreach ($cards as $card):
                ?>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-slate-500">
                            <?= e($card['label']) ?>
                        </p>

                        <p class="mt-4 text-3xl font-extrabold text-slate-950">
                            <?= (int) $card['value'] ?>
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            <?= e($card['description']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>


            <!-- RECENT ENQUIRIES -->
            <section class="mt-10 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 p-6">

                    <div>

                        <h3 class="text-lg font-bold text-slate-950">
                            Recent enquiries
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            The latest messages from your website visitors.
                        </p>

                    </div>

                    <a href="/adentra-app/admin/messages.php"
                       class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">

                        View all enquiries

                    </a>

                </div>


                <?php if (!$recentMessages): ?>

                    <div class="px-6 py-16 text-center">

                        <h4 class="font-bold text-slate-900">
                            No enquiries yet
                        </h4>

                        <p class="mt-2 text-sm text-slate-500">
                            Customer messages will appear here when submitted.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="overflow-x-auto">

                        <table class="w-full text-left text-sm">

                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">

                                <tr>

                                    <th class="px-6 py-4 font-semibold">Customer</th>

                                    <th class="px-6 py-4 font-semibold">Subject</th>

                                    <th class="px-6 py-4 font-semibold">Business model</th>

                                    <th class="px-6 py-4 font-semibold">Status</th>

                                    <th class="px-6 py-4 font-semibold">Date</th>

                                    <th class="px-6 py-4 font-semibold">Action</th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100">

                                <?php foreach ($recentMessages as $item): ?>

                                    <tr class="transition hover:bg-slate-50">

                                        <td class="px-6 py-5">

                                            <p class="font-semibold text-slate-900">
                                                <?= e($item['name']) ?>
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                <?= e($item['email']) ?>
                                            </p>

                                        </td>


                                        <td class="px-6 py-5 text-slate-700">

                                            <?= e($item['subject'] ?: 'No subject') ?>

                                        </td>


                                        <td class="px-6 py-5 text-slate-600">

                                            <?= e($item['business_model'] ?: 'General enquiry') ?>

                                        </td>


                                        <td class="px-6 py-5">

                                            <?php

                                            $statusColors = [
                                                'new' => 'bg-blue-50 text-blue-700',
                                                'read' => 'bg-amber-50 text-amber-700',
                                                'replied' => 'bg-green-50 text-green-700',
                                                'closed' => 'bg-slate-100 text-slate-600'
                                            ];

                                            $status = $item['status'];
                                            $statusClass = $statusColors[$status] ?? 'bg-slate-100 text-slate-600';

                                            ?>

                                            <span class="rounded-full px-3 py-1 text-xs font-semibold <?= e($statusClass) ?>">
                                                <?= e(ucfirst($status)) ?>
                                            </span>

                                        </td>


                                        <td class="whitespace-nowrap px-6 py-5 text-xs text-slate-500">

                                            <?= e(date('d M Y', strtotime($item['created_at']))) ?>

                                        </td>


                                        <td class="px-6 py-5">

                                            <a href="/adentra-app/admin/messages.php?view=<?= (int) $item['id'] ?>"
                                               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">

                                                View

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </section>


            <!-- QUICK LINKS -->
            <div class="mt-8 grid gap-5 md:grid-cols-3">

                <a href="/adentra-app/admin/messages.php"
                   class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">

                    <h3 class="font-bold text-slate-900">
                        Manage enquiries
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Review customer messages, update statuses and manage incoming requests.
                    </p>

                    <p class="mt-4 text-sm font-semibold text-indigo-600">
                        Open enquiries →
                    </p>

                </a>


                <a href="/adentra-app/admin/settings.php"
                   class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">

                    <h3 class="font-bold text-slate-900">
                        Account settings
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Update your administrator details and change your password.
                    </p>

                    <p class="mt-4 text-sm font-semibold text-indigo-600">
                        Manage settings →
                    </p>

                </a>


                <a href="/adentra-app/"
                   target="_blank"
                   class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">

                    <h3 class="font-bold text-slate-900">
                        Visit Adentra website
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        View your public website and test the customer experience.
                    </p>

                    <p class="mt-4 text-sm font-semibold text-indigo-600">
                        Visit website →
                    </p>

                </a>

            </div>

        </main>

    </div>

</div>

</body>
</html>
