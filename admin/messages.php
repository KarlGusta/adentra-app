
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('/adentra-app/admin/login.php');
}

$errors = [];

$allowedStatuses = ['new', 'read', 'replied', 'closed'];

// Handle status updates and deletion.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $action = $_POST['action'] ?? '';
    $messageId = filter_var($_POST['message_id'] ?? null, FILTER_VALIDATE_INT);

    if (!$messageId || $messageId < 1) {
        $errors[] = 'Invalid enquiry selected.';
    } else {
        if ($action === 'update_status') {
            $status = $_POST['status'] ?? '';

            if (!in_array($status, $allowedStatuses, true)) {
                $errors[] = 'Invalid enquiry status.';
            } else {
                $stmt = $pdo->prepare("
                    UPDATE contact_messages
                    SET status = ?
                    WHERE id = ?
                ");

                $stmt->execute([$status, $messageId]);

                redirect('/adentra-app/admin/messages.php');
            }
        }

        if ($action === 'delete') {
            $stmt = $pdo->prepare("
                DELETE FROM contact_messages
                WHERE id = ?
            ");

            $stmt->execute([$messageId]);

            redirect('/adentra-app/admin/messages.php');
        }
    }
}

// Search and filter.
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';

if (!in_array($statusFilter, array_merge(['all'], $allowedStatuses), true)) {
    $statusFilter = 'all';
}

$sql = "SELECT * FROM contact_messages WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (
        name LIKE ?
        OR email LIKE ?
        OR subject LIKE ?
    )";

    $term = "%{$search}%";

    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if ($statusFilter !== 'all') {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$messages = $stmt->fetchAll();

// View a single enquiry.
$selectedMessage = null;

if (isset($_GET['view'])) {
    $viewId = filter_var($_GET['view'], FILTER_VALIDATE_INT);

    if ($viewId && $viewId > 0) {
        $stmt = $pdo->prepare("
            SELECT *
            FROM contact_messages
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$viewId]);
        $selectedMessage = $stmt->fetch() ?: null;
    }
}

$csrfToken = csrf_token();

$adminName = $_SESSION['admin_name'] ?? 'Administrator';

function status_class(string $status): string
{
    return match ($status) {
        'new' => 'bg-blue-100 text-blue-700',
        'read' => 'bg-yellow-100 text-yellow-700',
        'replied' => 'bg-green-100 text-green-700',
        'closed' => 'bg-gray-100 text-gray-700',
        default => 'bg-gray-100 text-gray-700'
    };
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Enquiries | Adentra Admin</title>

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

<body class="bg-gray-50 text-gray-900">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="hidden md:flex w-64 bg-gray-950 text-white flex-col">

        <div class="px-7 py-7 border-b border-gray-800">
            <a href="/adentra-app/admin/index.php"
               class="text-2xl font-extrabold tracking-tight">
                adentra<span class="text-blue-500">.</span>
            </a>

            <p class="text-xs text-gray-500 mt-1">
                Administration
            </p>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <a href="/adentra-app/admin/index.php"
               class="block px-4 py-3 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white">
                Dashboard
            </a>

            <a href="/adentra-app/admin/messages.php"
               class="block px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold">
                Enquiries
            </a>

            <a href="/adentra-app/"
               class="block px-4 py-3 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white">
                View website
            </a>

        </nav>

        <div class="border-t border-gray-800 p-5">

            <p class="text-sm font-semibold">
                <?= e($adminName) ?>
            </p>

            <a href="/adentra-app/admin/logout.php"
               class="text-sm text-gray-400 hover:text-white mt-2 inline-block">
                Log out
            </a>

        </div>

    </aside>


    <!-- Main Content -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-gray-200 px-6 lg:px-10 py-5">

            <div class="max-w-7xl mx-auto flex justify-between items-center">

                <div>
                    <h1 class="text-xl font-bold">
                        Enquiries
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage customer enquiries and messages.
                    </p>
                </div>

                <a href="/adentra-app/admin/index.php"
                   class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Dashboard
                </a>

            </div>

        </header>


        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-10">

            <?php if (!empty($errors)): ?>

                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">

                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <?php if ($selectedMessage): ?>

                <!-- Single Enquiry Details -->

                <div class="mb-6">

                    <a href="/adentra-app/admin/messages.php"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        &larr; Back to enquiries
                    </a>

                </div>


                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

                    <div class="p-6 lg:p-8 border-b border-gray-200 flex flex-col md:flex-row md:justify-between md:items-start gap-4">

                        <div>

                            <p class="text-sm text-gray-500 mb-2">
                                Enquiry #<?= e($selectedMessage['id']) ?>
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?= e($selectedMessage['subject'] ?: 'General enquiry') ?>
                            </h2>

                            <p class="text-sm text-gray-500 mt-2">
                                Received <?= e(date('d M Y, H:i', strtotime($selectedMessage['created_at']))) ?>
                            </p>

                        </div>

                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?= status_class($selectedMessage['status']) ?>">
                            <?= e(ucfirst($selectedMessage['status'])) ?>
                        </span>

                    </div>


                    <div class="p-6 lg:p-8 grid md:grid-cols-2 gap-8">

                        <div>

                            <h3 class="font-bold mb-4">
                                Customer details
                            </h3>

                            <div class="space-y-3 text-sm">

                                <div>
                                    <p class="text-gray-500">Name</p>
                                    <p class="font-semibold"><?= e($selectedMessage['name']) ?></p>
                                </div>

                                <div>
                                    <p class="text-gray-500">Email</p>
                                    <a href="mailto:<?= e($selectedMessage['email']) ?>"
                                       class="font-semibold text-blue-600 hover:underline">
                                        <?= e($selectedMessage['email']) ?>
                                    </a>
                                </div>

                            </div>

                        </div>


                        <div>

                            <h3 class="font-bold mb-4">
                                Business information
                            </h3>

                            <div class="space-y-3 text-sm">

                                <div>
                                    <p class="text-gray-500">Business model</p>
                                    <p class="font-semibold">
                                        <?= e($selectedMessage['business_model'] ?: 'Not provided') ?>
                                    </p>
                                </div>

                                <div>
                                    <p class="text-gray-500">Monthly revenue</p>
                                    <p class="font-semibold">
                                        <?= e($selectedMessage['monthly_revenue'] ?: 'Not provided') ?>
                                    </p>
                                </div>

                                <div>
                                    <p class="text-gray-500">Monthly ad spend</p>
                                    <p class="font-semibold">
                                        <?= e($selectedMessage['ad_spend'] ?: 'Not provided') ?>
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="px-6 lg:px-8 pb-8">

                        <h3 class="font-bold mb-4">
                            Message
                        </h3>

                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 text-sm leading-7 whitespace-pre-line">
                            <?= e($selectedMessage['message']) ?>
                        </div>

                    </div>


                    <div class="px-6 lg:px-8 py-6 border-t border-gray-200 flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

                        <form method="POST" class="flex flex-col sm:flex-row gap-3">

                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="message_id" value="<?= e($selectedMessage['id']) ?>">

                            <select name="status"
                                    class="border border-gray-300 rounded-lg px-4 py-3 text-sm"
                                    required>

                                <?php foreach ($allowedStatuses as $status): ?>

                                    <option value="<?= e($status) ?>"
                                        <?= $selectedMessage['status'] === $status ? 'selected' : '' ?>>
                                        <?= e(ucfirst($status)) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <button type="submit"
                                    class="bg-blue-600 text-white px-5 py-3 rounded-lg text-sm font-semibold hover:bg-blue-700">
                                Update status
                            </button>

                        </form>


                        <form method="POST"
                              onsubmit="return confirm('Are you sure you want to permanently delete this enquiry?');">

                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="message_id" value="<?= e($selectedMessage['id']) ?>">

                            <button type="submit"
                                    class="border border-red-200 text-red-600 px-5 py-3 rounded-lg text-sm font-semibold hover:bg-red-50">
                                Delete enquiry
                            </button>

                        </form>

                    </div>

                </div>


            <?php else: ?>


                <!-- Search and Filter -->

                <div class="bg-white border border-gray-200 rounded-2xl p-5 mb-6">

                    <form method="GET" class="grid md:grid-cols-3 gap-4">

                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold mb-2">
                                Search enquiries
                            </label>

                            <input type="text"
                                   name="search"
                                   value="<?= e($search) ?>"
                                   placeholder="Search by name, email or subject..."
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                        </div>


                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Filter by status
                            </label>

                            <select name="status"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">

                                <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>
                                    All enquiries
                                </option>

                                <?php foreach ($allowedStatuses as $status): ?>

                                    <option value="<?= e($status) ?>"
                                        <?= $statusFilter === $status ? 'selected' : '' ?>>
                                        <?= e(ucfirst($status)) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="md:col-span-3 flex gap-3">

                            <button type="submit"
                                    class="bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-blue-700">
                                Apply filters
                            </button>

                            <a href="/adentra-app/admin/messages.php"
                               class="border border-gray-300 px-6 py-3 rounded-lg text-sm font-semibold hover:bg-gray-50">
                                Reset
                            </a>

                        </div>

                    </form>

                </div>


                <!-- Enquiries Table -->

                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">

                        <div>
                            <h2 class="font-bold text-lg">
                                All enquiries
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                <?= count($messages) ?> enquiries found
                            </p>
                        </div>

                    </div>


                    <?php if (empty($messages)): ?>

                        <div class="py-16 px-6 text-center">

                            <h3 class="font-bold text-lg">
                                No enquiries found
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                Try changing your search or filter.
                            </p>

                        </div>

                    <?php else: ?>

                        <div class="overflow-x-auto">

                            <table class="w-full text-left">

                                <thead class="bg-gray-50 text-xs uppercase text-gray-500">

                                    <tr>
                                        <th class="px-6 py-4 font-semibold">Customer</th>
                                        <th class="px-6 py-4 font-semibold">Subject</th>
                                        <th class="px-6 py-4 font-semibold">Business model</th>
                                        <th class="px-6 py-4 font-semibold">Status</th>
                                        <th class="px-6 py-4 font-semibold">Date</th>
                                        <th class="px-6 py-4 font-semibold">Action</th>
                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-gray-100">

                                    <?php foreach ($messages as $message): ?>

                                        <tr class="hover:bg-gray-50">

                                            <td class="px-6 py-5">

                                                <p class="font-semibold text-sm">
                                                    <?= e($message['name']) ?>
                                                </p>

                                                <p class="text-xs text-gray-500 mt-1">
                                                    <?= e($message['email']) ?>
                                                </p>

                                            </td>


                                            <td class="px-6 py-5 text-sm">
                                                <?= e($message['subject'] ?: 'General enquiry') ?>
                                            </td>


                                            <td class="px-6 py-5 text-sm">
                                                <?= e($message['business_model'] ?: 'Not provided') ?>
                                            </td>


                                            <td class="px-6 py-5">

                                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= status_class($message['status']) ?>">
                                                    <?= e(ucfirst($message['status'])) ?>
                                                </span>

                                            </td>


                                            <td class="px-6 py-5 text-sm text-gray-500 whitespace-nowrap">
                                                <?= e(date('d M Y', strtotime($message['created_at']))) ?>
                                            </td>


                                            <td class="px-6 py-5">

                                                <a href="/adentra-app/admin/messages.php?view=<?= e($message['id']) ?>"
                                                   class="text-blue-600 font-semibold text-sm hover:text-blue-800">
                                                    View
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>
