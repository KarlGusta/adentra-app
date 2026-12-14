
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('/adentra-app/dashboard/');
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Please enter your full name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Your password must contain at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Your passwords do not match.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            SELECT id
            FROM app_users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO app_users (name, email, password)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([$name, $email, $hashedPassword]);

            $userId = (int) $pdo->lastInsertId();

            $workspaceName = $name . "'s Workspace";
            $workspaceSlug = 'workspace-' . bin2hex(random_bytes(8));

            $stmt = $pdo->prepare("
                INSERT INTO workspaces (name, slug, owner_id)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([
                $workspaceName,
                $workspaceSlug,
                $userId
            ]);

            $workspaceId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare("
                INSERT INTO workspace_members
                (workspace_id, user_id, role)
                VALUES (?, ?, 'owner')
            ");

            $stmt->execute([$workspaceId, $userId]);

            $pdo->commit();

            session_regenerate_id(true);

            $_SESSION['user_id'] = $userId;
            $_SESSION['workspace_id'] = $workspaceId;

            redirect('/adentra-app/dashboard/');

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Adentra</title>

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

<body class="bg-slate-50 min-h-screen flex items-center justify-center px-5 py-12">

    <div class="w-full max-w-md">

        <a href="/adentra-app/" class="text-3xl font-extrabold tracking-tight text-slate-900">
            adentra<span class="text-blue-600">.</span>
        </a>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8 mt-8">

            <h1 class="text-2xl font-bold text-slate-900">
                Create your account
            </h1>

            <p class="text-sm text-slate-500 mt-2 mb-7">
                Start understanding which marketing drives your revenue.
            </p>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6 text-sm">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrf_token()) ?>"
                >

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Full name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="<?= e($name) ?>"
                        required
                        autocomplete="name"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Your full name"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Email address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?= e($email) ?>"
                        required
                        autocomplete="email"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="you@company.com"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="At least 8 characters"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Confirm password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Repeat your password"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg py-3 transition"
                >
                    Create account
                </button>

            </form>

            <p class="text-sm text-center text-slate-500 mt-7">
                Already have an account?

                <a href="/adentra-app/login.php" class="text-blue-600 font-semibold hover:underline">
                    Log in
                </a>
            </p>

        </div>

        <p class="text-xs text-center text-slate-400 mt-6">
            © <?= date('Y') ?> Adentra. All rights reserved.
        </p>

    </div>

</body>
</html>
