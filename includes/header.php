
<?php
$pageTitle = $pageTitle ?? 'Adentra | Precision Revenue Attribution';
$pageDescription = $pageDescription ?? 'Connect your advertising traffic to actual Stripe revenue with Adentra.';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>

    <meta name="description" content="<?= e($pageDescription) ?>">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        adentra: {
                            dark: '#101828',
                            primary: '#635BFF',
                            light: '#F8FAFC'
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-slate-900 antialiased">

<header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">

    <nav class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex h-20 items-center justify-between">

            <a href="/adentra-app/" class="flex items-center gap-2">

                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-adentra-primary text-lg font-bold text-white">
                    A
                </span>

                <span class="text-xl font-bold tracking-tight text-adentra-dark">
                    Adentra
                </span>

            </a>

            <div class="hidden md:flex items-center gap-8">

                <a href="/adentra-app/#resources" class="text-sm font-medium text-slate-600 hover:text-adentra-primary">
                    Resources
                </a>

                <a href="/adentra-app/blog/" class="text-sm font-medium text-slate-600 hover:text-adentra-primary">
                    Blog
                </a>

            </div>

            <div class="hidden md:flex items-center gap-5">

                <a href="/adentra-app/login.php" class="text-sm font-semibold text-slate-700 hover:text-adentra-primary">
                    Log in
                </a>

                <a href="/adentra-app/register.php" class="rounded-lg bg-adentra-primary px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                    Start tracking
                </a>

            </div>

            <button
                id="mobileMenuButton"
                class="md:hidden rounded-lg p-2 text-slate-700"
                aria-label="Toggle navigation"
                aria-expanded="false"
                aria-controls="mobileMenu"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

        </div>

        <div id="mobileMenu" class="hidden border-t border-slate-100 py-5 md:hidden">

            <div class="flex flex-col gap-5">

                <a href="/adentra-app/#resources" class="text-sm font-medium text-slate-600">Resources</a>

                <a href="/adentra-app/blog/" class="text-sm font-medium text-slate-600">Blog</a>

                <a href="/adentra-app/login.php" class="text-sm font-medium text-slate-600">Log in</a>

                <a href="/adentra-app/register.php" class="rounded-lg bg-adentra-primary px-5 py-3 text-center text-sm font-semibold text-white">
                    Start tracking
                </a>

            </div>

        </div>

    </nav>

</header>

<script>
document.getElementById('mobileMenuButton').addEventListener('click', function () {
    const menu = document.getElementById('mobileMenu');
    const expanded = this.getAttribute('aria-expanded') === 'true';

    menu.classList.toggle('hidden');
    this.setAttribute('aria-expanded', String(!expanded));
});
</script>
