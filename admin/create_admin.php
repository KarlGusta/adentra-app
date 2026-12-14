
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Create Administrator | Adentra';

$stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
$adminExists = (int) $stmt->fetchColumn() > 0;

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$adminExists) {

    verify_csrf_token();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }

    if (strlen($name) > 150) {
        $errors[] = 'Your name is too long.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($email) > 190) {
        $errors[] = 'Your email address is too long.';
    }

    if (strlen($password) < 12) {
        $errors[] = 'Your password must contain at least 12 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Your passwords do not match.';
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO admin_users (name, email, password)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            redirect('/adentra-app/admin/login.php');

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $errors[] = 'Unable to create the administrator account. Please check the details and try again.';

        }
    }
}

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

<body class="flex min-h-screen items-center justify-center bg-slate-950 px-5 py-12">

    <div class="w-full max-w-md">

        <div class="mb-8 text-center">

            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white">
                A
            </div>

            <h1 class="mt-5 text-3xl font-extrabold text-white">
                Adentra Admin
            </h1>

            <p class="mt-2 text-sm text-slate-400">
                Create your administrator account.
            </p>

        </div>


        <div class="rounded-2xl bg-white p-8 shadow-2xl">

            <?php if ($adminExists): ?>

                <h2 class="text-xl font-bold text-slate-900">
                    Registration disabled
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    An administrator account already exists. New administrator registration is disabled.
                </p>

                <a href="/adentra-app/admin/login.php"
                   class="mt-6 block rounded-xl bg-indigo-600 px-5 py-3 text-center text-sm font-bold text-white hover:bg-indigo-700">
                    Go to admin login
                </a>

            <?php else: ?>

                <h2 class="text-xl font-bold text-slate-900">
                    Create administrator
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Set up your first Adentra administrator account.
                </p>


                <?php if ($errors): ?>

                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                        <ul class="list-inside list-disc space-y-1">

                            <?php foreach ($errors as $error): ?>

                                <li><?= e($error) ?></li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>


                <form method="POST" class="mt-7 space-y-5">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <div>

                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Full name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?= e($name) ?>"
                            required
                            maxlength="150"
                            autocomplete="name"
                            placeholder="Your full name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>


                    <div>

                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($email) ?>"
                            required
                            maxlength="190"
                            autocomplete="email"
                            placeholder="admin@example.com"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>


                    <div>

                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="12"
                            autocomplete="new-password"
                            placeholder="At least 12 characters"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>


                    <div>

                        <label for="confirm_password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Confirm password
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            required
                            minlength="12"
                            autocomplete="new-password"
                            placeholder="Enter your password again"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>


                    <button
                        type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-5 py-4 text-sm font-bold text-white transition hover:bg-indigo-700"
                    >
                        Create administrator account
                    </button>

                </form>

            <?php endif; ?>

        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            Adentra Administration
        </p>

    </div>

</body>
</html>
