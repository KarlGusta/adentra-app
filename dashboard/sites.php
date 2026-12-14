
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
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$workspaceId]);
$workspace = $stmt->fetch();

if (!$workspace) {
    redirect('/adentra-app/login.php');
}

$errors = [];
$success = '';

$name = '';
$domain = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $name = trim($_POST['name'] ?? '');
    $domain = trim($_POST['domain'] ?? '');

    if ($name === '') {
        $errors[] = 'Please enter a website name.';
    }

    if ($domain === '') {
        $errors[] = 'Please enter your website domain.';
    } else {
        $url = preg_match('/^https?:\/\//i', $domain)
            ? $domain
            : 'https://' . $domain;

        $host = parse_url($url, PHP_URL_HOST);

        if (!$host || !filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            $errors[] = 'Please enter a valid website domain.';
        } else {
            $domain = strtolower($host);
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            SELECT id
            FROM tracking_sites
            WHERE workspace_id = ? AND domain = ?
            LIMIT 1
        ");

        $stmt->execute([$workspaceId, $domain]);

        if ($stmt->fetch()) {
            $errors[] = 'This website has already been added.';
        }
    }

    if (empty($errors)) {
        $trackingKey = bin2hex(random_bytes(24));

        $stmt = $pdo->prepare("
            INSERT INTO tracking_sites (
                workspace_id,
                name,
                domain,
                tracking_key,
                status
            ) VALUES (?, ?, ?, ?, 'active')
        ");

        $stmt->execute([
            $workspaceId,
            $name,
            $domain,
            $trackingKey
        ]);

        $success = 'Your tracking site has been added successfully.';

        $name = '';
        $domain = '';
    }
}

$stmt = $pdo->prepare("
    SELECT *
    FROM tracking_sites
    WHERE workspace_id = ?
    ORDER BY id DESC
");

$stmt->execute([$workspaceId]);
$sites = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tracking Sites | Adentra</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">

        <div class="px-6 py-6 border-b border-gray-100">
            <a href="/adentra-app/dashboard/" class="text-2xl font-bold tracking-tight">
                adentra<span class="text-blue-600">.</span>
            </a>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <a href="/adentra-app/dashboard/"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Overview
            </a>

            <a href="/adentra-app/dashboard/sites.php"
               class="block px-4 py-3 rounded-lg bg-blue-50 text-blue-700 font-semibold">
                Tracking Sites
            </a>

            <a href="/adentra-app/campaigns/"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Campaigns
            </a>

            <a href="/adentra-app/sources/"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Traffic Sources
            </a>

            <a href="/adentra-app/customers/"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Customers
            </a>

            <a href="/adentra-app/integrations/"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Integrations
            </a>

        </nav>

        <div class="p-4 border-t border-gray-100">
            <a href="/adentra-app/logout.php"
               class="block px-4 py-3 text-gray-600 hover:text-red-600 rounded-lg">
                Log out
            </a>
        </div>

    </aside>

    <!-- Main content -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-gray-200 px-6 lg:px-10 py-5">

            <div class="max-w-6xl mx-auto flex justify-between items-center">

                <div>
                    <p class="text-sm text-gray-500">
                        <?= e($workspace['name']) ?>
                    </p>

                    <h1 class="text-xl font-bold">
                        Tracking Sites
                    </h1>
                </div>

                <div class="text-sm font-medium text-gray-700">
                    <?= e($user['name']) ?>
                </div>

            </div>

        </header>

        <div class="max-w-6xl mx-auto px-6 lg:px-10 py-10">

            <div class="mb-8">
                <h2 class="text-2xl font-bold">
                    Manage your websites
                </h2>

                <p class="text-gray-500 mt-2">
                    Add the websites where you want Adentra to track visitors and attribute revenue.
                </p>
            </div>

            <?php if ($success): ?>
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Add website -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 mb-8">

                <h3 class="text-lg font-semibold mb-2">
                    Add a tracking site
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Enter your website details to generate a unique tracking key.
                </p>

                <form method="POST" class="space-y-5">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Website name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="<?= e($name) ?>"
                            placeholder="My Business Website"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Website domain
                        </label>

                        <input
                            type="text"
                            name="domain"
                            value="<?= e($domain) ?>"
                            placeholder="example.com"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                        <p class="text-xs text-gray-500 mt-2">
                            Enter your domain without a page path, for example example.com.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                    >
                        Add website
                    </button>

                </form>

            </div>

            <!-- Existing websites -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="font-semibold">
                        Your tracking sites
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        <?= count($sites) ?> website(s) registered
                    </p>
                </div>

                <?php if (empty($sites)): ?>

                    <div class="p-12 text-center">

                        <h4 class="font-semibold text-gray-800">
                            No tracking sites yet
                        </h4>

                        <p class="text-sm text-gray-500 mt-2">
                            Add your first website to get started with tracking.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="divide-y divide-gray-100">

                        <?php foreach ($sites as $site): ?>

                            <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                <div>
                                    <h4 class="font-semibold">
                                        <?= e($site['name']) ?>
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-1">
                                        <?= e($site['domain']) ?>
                                    </p>
                                </div>

                                <div class="flex items-center gap-4">

                                    <span class="text-xs font-medium px-3 py-1 rounded-full <?= $site['status'] === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' ?>">
                                        <?= e(ucfirst($site['status'])) ?>
                                    </span>

                                    <span class="text-xs text-gray-400">
                                        Added <?= date('d M Y', strtotime($site['created_at'])) ?>
                                    </span>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

        <footer class="px-6 lg:px-10 py-6 text-center text-sm text-gray-400">
            © <?= date('Y') ?> Adentra. All rights reserved.
        </footer>

    </main>

</div>

</body>
</html>
