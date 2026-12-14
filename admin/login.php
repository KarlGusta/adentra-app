
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['admin_id'])) {
    redirect('/adentra-app/admin/index.php');
}

$pageTitle = 'Admin Login | Adentra';

$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf_token();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {

        $error = 'Please enter a valid email address and password.';

    } else {

        $stmt = $pdo->prepare("
            SELECT id, name, email, password
            FROM admin_users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            redirect('/adentra-app/admin/index.php');

        } else {

            $error = 'Incorrect email address or password.';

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
                Sign in to manage your platform.
            </p>

        </div>


        <div class="rounded-2xl bg-white p-8 shadow-2xl">

            <h2 class="text-xl font-bold text-slate-900">
                Administrator login
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Enter your administrator credentials.
            </p>


            <?php if ($error): ?>

                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>


            <form method="POST" class="mt-7 space-y-5">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrf_token()) ?>"
                >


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
                        autocomplete="username"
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
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >

                </div>


                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-5 py-4 text-sm font-bold text-white transition hover:bg-indigo-700"
                >
                    Sign in
                </button>

            </form>

        </div>


        <p class="mt-6 text-center text-xs text-slate-500">
            Adentra Administration
        </p>

    </div>

</body>
</html>
