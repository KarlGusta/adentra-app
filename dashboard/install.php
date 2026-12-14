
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
    SELECT id, name, domain, tracking_key, status
    FROM tracking_sites
    WHERE workspace_id = ?
    ORDER BY id DESC
");

$stmt->execute([$workspaceId]);
$sites = $stmt->fetchAll();

$selectedSite = null;

$siteId = filter_input(INPUT_GET, 'site', FILTER_VALIDATE_INT);

if ($siteId) {
    foreach ($sites as $site) {
        if ((int) $site['id'] === $siteId) {
            $selectedSite = $site;
            break;
        }
    }
}

if (!$selectedSite && !empty($sites)) {
    $selectedSite = $sites[0];
}

$trackingCode = '';

if ($selectedSite) {
    $trackingCode = '<script
    src="https://YOUR-ADENTRA-DOMAIN.com/tracker.js"
    data-key="' . $selectedSite['tracking_key'] . '"
    async
></script>';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Install Tracking Script | Adentra</title>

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

    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">

        <div class="px-6 py-6 border-b border-gray-100">
            <a href="/adentra-app/dashboard/" class="text-2xl font-bold">
                adentra<span class="text-blue-600">.</span>
            </a>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <a href="/adentra-app/dashboard/"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Overview
            </a>

            <a href="/adentra-app/dashboard/sites.php"
               class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                Tracking Sites
            </a>

            <a href="/adentra-app/dashboard/install.php"
               class="block px-4 py-3 rounded-lg bg-blue-50 text-blue-700 font-semibold">
                Install Tracking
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

    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-gray-200 px-6 lg:px-10 py-5">

            <div class="max-w-6xl mx-auto flex justify-between items-center">

                <div>
                    <p class="text-sm text-gray-500">
                        <?= e($selectedSite['name'] ?? 'No website selected') ?>
                    </p>

                    <h1 class="text-xl font-bold">
                        Install Tracking
                    </h1>
                </div>

                <div class="text-sm font-medium text-gray-700">
                    <?= e($user['name']) ?>
                </div>

            </div>

        </header>

        <div class="max-w-5xl mx-auto px-6 lg:px-10 py-10">

            <div class="mb-8">
                <h2 class="text-2xl font-bold">
                    Connect your website
                </h2>

                <p class="text-gray-500 mt-2">
                    Install the Adentra tracking script to start collecting visitor and marketing attribution data.
                </p>
            </div>

            <?php if (empty($sites)): ?>

                <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">

                    <h3 class="text-lg font-semibold">
                        No tracking sites found
                    </h3>

                    <p class="text-gray-500 mt-2 mb-6">
                        Add a website before installing the tracking script.
                    </p>

                    <a href="/adentra-app/dashboard/sites.php"
                       class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold">
                        Add tracking site
                    </a>

                </div>

            <?php else: ?>

                <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

                    <label class="block text-sm font-semibold mb-3">
                        Select website
                    </label>

                    <select
                        onchange="window.location.href='?site='+this.value"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white"
                    >

                        <?php foreach ($sites as $site): ?>

                            <option
                                value="<?= (int) $site['id'] ?>"
                                <?= $selectedSite && (int) $selectedSite['id'] === (int) $site['id'] ? 'selected' : '' ?>
                            >
                                <?= e($site['name']) ?> (<?= e($site['domain']) ?>)
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

                    <h3 class="text-lg font-semibold mb-2">
                        Your tracking details
                    </h3>

                    <p class="text-sm text-gray-500 mb-5">
                        This website has a unique tracking key.
                    </p>

                    <div class="mb-5">

                        <label class="block text-sm font-medium mb-2">
                            Website
                        </label>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3">
                            <?= e($selectedSite['domain']) ?>
                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-medium mb-2">
                            Tracking key
                        </label>

                        <div class="flex gap-2">

                            <input
                                id="trackingKey"
                                type="text"
                                readonly
                                value="<?= e($selectedSite['tracking_key']) ?>"
                                class="flex-1 min-w-0 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm"
                            >

                            <button
                                type="button"
                                onclick="copyText('trackingKey', this)"
                                class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-3 rounded-lg text-sm font-semibold"
                            >
                                Copy
                            </button>

                        </div>

                    </div>

                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

                    <h3 class="text-lg font-semibold mb-2">
                        Installation code
                    </h3>

                    <p class="text-sm text-gray-500 mb-5">
                        Copy this code and place it inside the head section of your website.
                    </p>

                    <div class="relative">

                        <pre class="bg-gray-950 text-green-300 rounded-xl p-5 overflow-x-auto text-sm leading-7 whitespace-pre-wrap"><code id="trackingCode"><?= e($trackingCode) ?></code></pre>

                        <button
                            type="button"
                            onclick="copyCode(this)"
                            class="absolute top-3 right-3 bg-white text-gray-900 hover:bg-gray-100 px-3 py-2 rounded-lg text-xs font-semibold"
                        >
                            Copy code
                        </button>

                    </div>

                    <div class="mt-5 bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-800">
                        The tracking script URL is a placeholder. Adentra's live tracking endpoint must be implemented and deployed before this code can collect visitor data.
                    </div>

                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6">

                    <h3 class="text-lg font-semibold mb-5">
                        Installation instructions
                    </h3>

                    <div class="space-y-5">

                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center font-bold shrink-0">
                                1
                            </div>

                            <div>
                                <h4 class="font-semibold">
                                    Open your website files
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Open your website's HTML template or main layout file.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center font-bold shrink-0">
                                2
                            </div>

                            <div>
                                <h4 class="font-semibold">
                                    Find the head section
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Locate the closing head tag in your HTML document.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center font-bold shrink-0">
                                3
                            </div>

                            <div>
                                <h4 class="font-semibold">
                                    Paste the tracking code
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Insert the code before the closing head tag and save your changes.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            <?php endif; ?>

        </div>

        <footer class="px-6 lg:px-10 py-6 text-center text-sm text-gray-400">
            © <?= date('Y') ?> Adentra. All rights reserved.
        </footer>

    </main>

</div>

<script>
function copyText(inputId, button) {
    const input = document.getElementById(inputId);

    navigator.clipboard.writeText(input.value).then(() => {
        button.textContent = 'Copied';
        setTimeout(() => button.textContent = 'Copy', 2000);
    }).catch(() => {
        alert('Unable to copy. Please copy the tracking key manually.');
    });
}

function copyCode(button) {
    const code = document.getElementById('trackingCode').textContent;

    navigator.clipboard.writeText(code).then(() => {
        button.textContent = 'Copied';
        setTimeout(() => button.textContent = 'Copy code', 2000);
    }).catch(() => {
        alert('Unable to copy. Please copy the code manually.');
    });
}
</script>

</body>
</html>
