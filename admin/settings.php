
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('/adentra-app/admin/login.php');
}

$adminId = (int) $_SESSION['admin_id'];

$stmt = $pdo->prepare("
    SELECT id, name, email, password
    FROM admin_users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$adminId]);
$admin = $stmt->fetch();

if (!$admin) {
    unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_email']);
    redirect('/adentra-app/admin/login.php');
}

$errors = [];
$success = '';

$name = $admin['name'];
$email = $admin['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '') {
            $errors[] = 'Please enter your name.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                SELECT id
                FROM admin_users
                WHERE email = ? AND id != ?
                LIMIT 1
            ");

            $stmt->execute([$email, $adminId]);

            if ($stmt->fetch()) {
                $errors[] = 'This email address is already in use.';
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                UPDATE admin_users
                SET name = ?, email = ?
                WHERE id = ?
            ");

            $stmt->execute([$name, $email, $adminId]);

            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_email'] = $email;

            $success = 'Your profile has been updated successfully.';

            $stmt = $pdo->prepare("
                SELECT id, name, email, password
                FROM admin_users
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$adminId]);
            $admin = $stmt->fetch();
        }
    }

    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '') {
            $errors[] = 'Please enter your current password.';
        } elseif (!password_verify($currentPassword, $admin['password'])) {
            $errors[] = 'Your current password is incorrect.';
        }

        if (strlen($newPassword) < 12) {
            $errors[] = 'Your new password must contain at least 12 characters.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'The new passwords do not match.';
        }

        if (empty($errors)) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                UPDATE admin_users
                SET password = ?
                WHERE id = ?
            ");

            $stmt->execute([$hashedPassword, $adminId]);

            $success = 'Your password has been changed successfully.';
        }
    }
}

$csrfToken = csrf_token();
$adminName = $_SESSION['admin_name'] ?? 'Administrator';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Settings | Adentra Admin</title>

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
               class="block px-4 py-3 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white">
                Enquiries
            </a>

            <a href="/adentra-app/admin/settings.php"
               class="block px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold">
                Settings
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

            <div class="max-w-5xl mx-auto">

                <h1 class="text-xl font-bold">
                    Settings
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Manage your administrator account.
                </p>

            </div>

        </header>


        <div class="max-w-5xl mx-auto px-6 lg:px-10 py-10">

            <?php if (!empty($errors)): ?>

                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">

                    <?php foreach ($errors as $error): ?>
                        <p class="text-sm"><?= e($error) ?></p>
                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <?php if ($success): ?>

                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4">
                    <?= e($success) ?>
                </div>

            <?php endif; ?>


            <!-- Profile Settings -->
            <section class="bg-white border border-gray-200 rounded-2xl p-6 lg:p-8 mb-8">

                <div class="mb-6">

                    <h2 class="text-lg font-bold">
                        Profile information
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Update your administrator name and email address.
                    </p>

                </div>


                <form method="POST" class="space-y-5">

                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="action" value="update_profile">


                    <div>

                        <label for="name" class="block text-sm font-semibold mb-2">
                            Full name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?= e($name) ?>"
                            required
                            maxlength="150"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                    </div>


                    <div>

                        <label for="email" class="block text-sm font-semibold mb-2">
                            Email address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($email) ?>"
                            required
                            maxlength="190"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                    </div>


                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-blue-700"
                    >
                        Save changes
                    </button>

                </form>

            </section>


            <!-- Password Settings -->
            <section class="bg-white border border-gray-200 rounded-2xl p-6 lg:p-8">

                <div class="mb-6">

                    <h2 class="text-lg font-bold">
                        Change password
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Choose a strong password with at least 12 characters.
                    </p>

                </div>


                <form method="POST" class="space-y-5">

                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="action" value="change_password">


                    <div>

                        <label for="current_password" class="block text-sm font-semibold mb-2">
                            Current password
                        </label>

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            required
                            autocomplete="current-password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                    </div>


                    <div>

                        <label for="new_password" class="block text-sm font-semibold mb-2">
                            New password
                        </label>

                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            required
                            minlength="12"
                            autocomplete="new-password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                    </div>


                    <div>

                        <label for="confirm_password" class="block text-sm font-semibold mb-2">
                            Confirm new password
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            required
                            minlength="12"
                            autocomplete="new-password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                    </div>


                    <button
                        type="submit"
                        class="bg-gray-950 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-gray-800"
                    >
                        Update password
                    </button>

                </form>

            </section>

        </div>

    </main>

</div>

</body>
</html>
