
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Adentra | Get in Touch';
$pageDescription = 'Contact Adentra about revenue attribution, tracking and custom pricing.';

$businessModel = trim($_GET['business_model'] ?? '');
$monthlyRevenue = trim($_GET['monthly_revenue'] ?? '');
$adSpend = trim($_GET['ad_spend'] ?? '');

$name = '';
$email = '';
$subject = '';
$message = '';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf_token();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $businessModel = trim($_POST['business_model'] ?? '');
    $monthlyRevenue = trim($_POST['monthly_revenue'] ?? '');
    $adSpend = trim($_POST['ad_spend'] ?? '');

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($subject === '') {
        $errors[] = 'Please enter a subject.';
    }

    if ($message === '') {
        $errors[] = 'Please enter your message.';
    }

    if (strlen($name) > 150) {
        $errors[] = 'Your name is too long.';
    }

    if (strlen($email) > 190) {
        $errors[] = 'Your email address is too long.';
    }

    if (strlen($subject) > 255) {
        $errors[] = 'Your subject is too long.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (
                name,
                email,
                subject,
                message,
                business_model,
                monthly_revenue,
                ad_spend
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $name,
            $email,
            $subject,
            $message,
            $businessModel ?: null,
            $monthlyRevenue ?: null,
            $adSpend ?: null
        ]);

        $success = true;

        $name = '';
        $email = '';
        $subject = '';
        $message = '';

        $businessModel = '';
        $monthlyRevenue = '';
        $adSpend = '';

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<main>

    <!-- HERO -->
    <section class="bg-slate-950 py-20 text-white">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <span class="text-sm font-semibold uppercase tracking-widest text-indigo-400">
                Contact Adentra
            </span>

            <h1 class="mt-5 text-4xl font-extrabold md:text-5xl">
                Let's talk about your revenue.
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                Have questions about tracking, attribution or pricing? Tell us what you need and we'll get back to you.
            </p>

        </div>

    </section>


    <!-- CONTACT FORM -->
    <section class="py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid gap-12 lg:grid-cols-5">

                <!-- CONTACT INFORMATION -->
                <div class="lg:col-span-2">

                    <h2 class="text-3xl font-bold text-slate-950">
                        Get in touch.
                    </h2>

                    <p class="mt-5 leading-8 text-slate-600">
                        Whether you're evaluating Adentra or need help understanding revenue attribution, we're ready to hear from you.
                    </p>

                    <div class="mt-10 space-y-7">

                        <div class="flex gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900">Email enquiries</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Send us your questions using the contact form.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900">Response time</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    We'll review your enquiry and respond as soon as possible.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900">What we help with</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Revenue attribution, tracking setup and pricing enquiries.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- FORM -->
                <div class="lg:col-span-3">

                    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm md:p-10">

                        <h2 class="text-2xl font-bold text-slate-950">
                            Send us a message
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Complete the form below and we'll be in touch.
                        </p>


                        <?php if ($success): ?>

                            <div class="mt-8 rounded-xl border border-green-200 bg-green-50 p-5 text-sm text-green-800">
                                Your message has been submitted successfully. Thank you for contacting Adentra.
                            </div>

                        <?php endif; ?>


                        <?php if ($errors): ?>

                            <div class="mt-8 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">

                                <ul class="list-inside list-disc space-y-1">

                                    <?php foreach ($errors as $error): ?>

                                        <li><?= e($error) ?></li>

                                    <?php endforeach; ?>

                                </ul>

                            </div>

                        <?php endif; ?>


                        <form method="POST" action="contact.php" class="mt-8 space-y-6">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e(csrf_token()) ?>"
                            >

                            <input type="hidden" name="business_model" value="<?= e($businessModel) ?>">
                            <input type="hidden" name="monthly_revenue" value="<?= e($monthlyRevenue) ?>">
                            <input type="hidden" name="ad_spend" value="<?= e($adSpend) ?>">


                            <div class="grid gap-6 md:grid-cols-2">

                                <div>

                                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Your name
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="<?= e($name) ?>"
                                        required
                                        maxlength="150"
                                        placeholder="John Smith"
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
                                        placeholder="john@example.com"
                                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    >

                                </div>

                            </div>


                            <div>

                                <label for="subject" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    id="subject"
                                    name="subject"
                                    value="<?= e($subject ?: ($businessModel ? 'Custom pricing enquiry' : '')) ?>"
                                    required
                                    maxlength="255"
                                    placeholder="How can we help?"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                >

                            </div>


                            <?php if ($businessModel || $monthlyRevenue || $adSpend): ?>

                                <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-5">

                                    <h3 class="font-bold text-slate-900">
                                        Your pricing selections
                                    </h3>

                                    <div class="mt-4 grid gap-4 sm:grid-cols-3">

                                        <div>
                                            <p class="text-xs text-slate-500">Business model</p>
                                            <p class="mt-1 text-sm font-semibold text-slate-900">
                                                <?= e($businessModel ?: 'Not selected') ?>
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500">Monthly revenue</p>
                                            <p class="mt-1 text-sm font-semibold text-slate-900">
                                                <?= e($monthlyRevenue ?: 'Not selected') ?>
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500">Monthly ad spend</p>
                                            <p class="mt-1 text-sm font-semibold text-slate-900">
                                                <?= e($adSpend ?: 'Not selected') ?>
                                            </p>
                                        </div>

                                    </div>

                                </div>

                            <?php endif; ?>


                            <div>

                                <label for="message" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Your message
                                </label>

                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    required
                                    placeholder="Tell us more about your business and what you would like to achieve with Adentra..."
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                ><?= e($message) ?></textarea>

                            </div>


                            <button
                                type="submit"
                                class="w-full rounded-xl bg-indigo-600 px-7 py-4 text-sm font-bold text-white transition hover:bg-indigo-700"
                            >
                                Send message
                            </button>

                            <p class="text-center text-xs text-slate-400">
                                Your information will only be used to respond to your enquiry.
                            </p>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
