
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('/adentra-app/dashboard/');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            SELECT id, name, email, password, status
            FROM app_users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Incorrect email or password.';
        } elseif ($user['status'] !== 'active') {
            $errors[] = 'Your account is currently unavailable.';
        } else {
            $stmt = $pdo->prepare("
                SELECT w.id
                FROM workspaces w
                INNER JOIN workspace_members wm
                    ON wm.workspace_id = w.id
                WHERE wm.user_id = ?
                ORDER BY
                    CASE WHEN wm.role = 'owner' THEN 0 ELSE 1 END,
                    w.id ASC
                LIMIT 1
            ");

            $stmt->execute([$user['id']]);

            $workspace = $stmt->fetch();

            if (!$workspace) {
                $errors[] = 'No workspace is associated with your account. Please contact support.';
            } else {
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['workspace_id'] = (int) $workspace['id'];

                redirect('/adentra-app/dashboard/');
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Log In | Adentra</title>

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
                Welcome back
            </h1>

            <p class="text-sm text-slate-500 mt-2 mb-7">
                Log in to your Adentra account.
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
                        autocomplete="current-password"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your password"
                    >

                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg py-3 transition"
                >
                    Log in
                </button>

            </form>

            <p class="text-sm text-center text-slate-500 mt-7">
                Don't have an account?

                <a href="/adentra-app/register.php" class="text-blue-600 font-semibold hover:underline">
                    Create an account
                </a>
            </p>

        </div>

        <p class="text-xs text-center text-slate-400 mt-6">
            © <?= date('Y') ?> Adentra. All rights reserved.
        </p>

    </div>

</body>
</html>
