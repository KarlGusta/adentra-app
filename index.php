
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Adentra | Stop Scaling Ads on Numbers You Cannot Trust';
$pageDescription = 'Connect your advertising traffic to actual Stripe revenue. See which campaigns create paying customers with first-party revenue attribution.';

require_once __DIR__ . '/includes/header.php';

?>

<main>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-white">

        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-40 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-100/60 blur-3xl"></div>
        </div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-16 px-6 py-24 lg:grid-cols-2 lg:px-8 lg:py-32">

            <div>

                <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 shadow-sm">

                    <span class="h-2 w-2 rounded-full bg-green-500"></span>

                    Stripe-connected revenue attribution

                </div>

                <h1 class="max-w-2xl text-5xl font-extrabold leading-tight tracking-tight text-slate-950 md:text-6xl">

                    Stop scaling ads on numbers you can't trust.

                </h1>

                <p class="mt-7 max-w-xl text-lg leading-8 text-slate-600">

                    Adentra connects your ad traffic to real Stripe revenue, so you can see which campaigns actually create paying customers, not just clicks, leads, or inflated platform totals.

                </p>

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">

                    <a href="/adentra-app/pricing.php"
                       class="rounded-lg bg-indigo-600 px-7 py-4 text-center text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">

                        See plans

                    </a>

                    <a href="/adentra-app/register.php"
                       class="rounded-lg border border-slate-200 px-7 py-4 text-center text-sm font-semibold text-slate-800 transition hover:bg-slate-50">

                        Start tracking

                    </a>

                </div>

                <p class="mt-8 text-sm text-slate-500">

                    Built for teams already spending real money on ads.

                </p>

            </div>

            <!-- REVENUE DASHBOARD PREVIEW -->
            <div class="relative">

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-200/70">

                    <div class="flex items-center justify-between border-b border-slate-100 pb-5">

                        <div>
                            <p class="text-sm font-semibold text-slate-900">Live revenue view</p>
                            <p class="mt-1 text-xs text-slate-500">Illustrative dashboard preview · Last 30 days</p>
                        </div>

                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                            Stripe connected
                        </span>

                    </div>

                    <div class="mt-6 space-y-5">

                        <!-- Google -->
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="text-sm font-semibold text-slate-800">google / paid</p>
                                <p class="mt-1 text-xs text-slate-500">Attributed source · 42 sales</p>
                            </div>

                            <p class="text-xl font-bold text-slate-950">$18,420</p>

                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-full rounded-full bg-indigo-600"></div>
                        </div>

                        <!-- Newsletter -->
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="text-sm font-semibold text-slate-800">newsletter</p>
                                <p class="mt-1 text-xs text-slate-500">Attributed source · 16 sales</p>
                            </div>

                            <p class="text-xl font-bold text-slate-950">$7,180</p>

                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[39%] rounded-full bg-sky-500"></div>
                        </div>

                        <!-- Meta -->
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="text-sm font-semibold text-slate-800">meta / retargeting</p>
                                <p class="mt-1 text-xs text-slate-500">Attributed source · 11 sales</p>
                            </div>

                            <p class="text-xl font-bold text-slate-950">$5,940</p>

                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[32%] rounded-full bg-purple-500"></div>
                        </div>

                    </div>

                    <div class="mt-7 grid grid-cols-2 gap-3 border-t border-slate-100 pt-6">

                        <div class="rounded-xl bg-slate-50 p-4">

                            <p class="text-xs text-slate-500">Payment status</p>

                            <p class="mt-2 text-sm font-semibold text-green-700">
                                Confirmed payments
                            </p>

                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">

                            <p class="text-xs text-slate-500">Tracking method</p>

                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                First-party data
                            </p>

                        </div>

                    </div>

                </div>

                <div class="absolute -bottom-6 -left-6 -z-10 h-40 w-40 rounded-full bg-indigo-100 blur-2xl"></div>

            </div>

        </div>

    </section>


    <!-- VALUE PROPOSITION -->
    <section class="border-y border-slate-100 bg-slate-50">

        <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">

            <div class="grid grid-cols-2 gap-8 text-center md:grid-cols-4">

                <div>
                    <p class="text-sm font-semibold text-slate-900">Full path</p>
                    <p class="mt-2 text-sm text-slate-500">Visit → payment</p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-900">Actual money</p>
                    <p class="mt-2 text-sm text-slate-500">No blended estimates</p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-900">First-party data</p>
                    <p class="mt-2 text-sm text-slate-500">UTMs + click IDs</p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-900">Revenue by campaign</p>
                    <p class="mt-2 text-sm text-slate-500">Scale what pays</p>
                </div>

            </div>

        </div>

    </section>


    <!-- AS SEEN ON -->
    <section class="py-16">

        <div class="mx-auto max-w-7xl px-6 text-center lg:px-8">

            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                As seen on
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-x-12 gap-y-6 text-lg font-bold text-slate-400">

                <span>Hacker News</span>
                <span>Product Hunt</span>
                <span>X</span>
                <span>Reddit</span>
                <span>Dev.to</span>
                <span>LinkedIn</span>
                <span>YouTube</span>

            </div>

        </div>

    </section>


    <!-- PROBLEM -->
    <section class="bg-slate-50 py-24">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="max-w-3xl">

                <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                    The problem
                </span>

                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950 md:text-4xl">

                    Pixel data is too incomplete for high-stakes budget decisions.

                </h2>

            </div>

            <div class="mt-14 grid gap-8 md:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-8">

                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.8L2.7 17a2 2 0 001.8 3h15a2 2 0 001.8-3L13.7 3.8a2 2 0 00-3.4 0z"/>
                        </svg>

                    </div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Misread winners
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Campaigns get scaled because the ad account claimed revenue it did not create.
                    </p>

                </div>


                <div class="rounded-2xl border border-slate-200 bg-white p-8">

                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>

                    </div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Hidden profit
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Strong ads get paused when platform tracking misses the checkout event.
                    </p>

                </div>


                <div class="rounded-2xl border border-slate-200 bg-white p-8">

                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>

                    </div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Expensive noise
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Small attribution gaps compound into large budget decisions.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- SOLUTION -->
    <section id="product" class="py-24">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="grid items-center gap-16 lg:grid-cols-2">

                <div>

                    <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                        Revenue-based attribution
                    </span>

                    <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-slate-950 md:text-4xl">

                        Start with the payment. Trace it back to the visit.

                    </h2>

                    <p class="mt-6 text-lg leading-8 text-slate-600">

                        Stop relying on estimated conversions. Connect confirmed Stripe payments with the traffic and campaigns that brought customers to your business.

                    </p>

                    <ul class="mt-8 space-y-4 text-sm font-medium text-slate-700">

                        <li class="flex items-center gap-3">
                            <span class="text-green-600">✓</span>
                            Revenue by source
                        </li>

                        <li class="flex items-center gap-3">
                            <span class="text-green-600">✓</span>
                            Revenue by campaign
                        </li>

                        <li class="flex items-center gap-3">
                            <span class="text-green-600">✓</span>
                            Revenue by customer
                        </li>

                        <li class="flex items-center gap-3">
                            <span class="text-green-600">✓</span>
                            Full attribution path
                        </li>

                    </ul>

                </div>


                <div class="rounded-2xl bg-slate-950 p-8 text-white shadow-2xl">

                    <div class="space-y-7">

                        <div class="border-b border-slate-800 pb-5">
                            <p class="text-sm text-slate-400">Attribution philosophy</p>
                            <p class="mt-2 text-2xl font-bold">Actual money. Actual traffic.</p>
                        </div>

                        <div class="flex items-center gap-4">

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/20 font-bold text-indigo-300">
                                01
                            </div>

                            <div>
                                <p class="font-semibold">Visitor arrives</p>
                                <p class="mt-1 text-sm text-slate-400">First-party session data captured</p>
                            </div>

                        </div>

                        <div class="ml-6 h-6 border-l border-dashed border-slate-600"></div>

                        <div class="flex items-center gap-4">

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/20 font-bold text-indigo-300">
                                02
                            </div>

                            <div>
                                <p class="font-semibold">Customer makes payment</p>
                                <p class="mt-1 text-sm text-slate-400">Stripe confirms the transaction</p>
                            </div>

                        </div>

                        <div class="ml-6 h-6 border-l border-dashed border-slate-600"></div>

                        <div class="flex items-center gap-4">

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-500/20 font-bold text-green-300">
                                03
                            </div>

                            <div>
                                <p class="font-semibold">Revenue gets attributed</p>
                                <p class="mt-1 text-sm text-slate-400">Payment matched to its traffic origin</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="mt-16 grid grid-cols-2 gap-6 text-center md:grid-cols-4">

                <div>
                    <p class="text-lg font-bold text-slate-950">No estimates.</p>
                    <p class="mt-2 text-sm text-slate-500">Verified transactions</p>
                </div>

                <div>
                    <p class="text-lg font-bold text-slate-950">No inflated numbers.</p>
                    <p class="mt-2 text-sm text-slate-500">Confirmed payments</p>
                </div>

                <div>
                    <p class="text-lg font-bold text-slate-950">No guesswork.</p>
                    <p class="mt-2 text-sm text-slate-500">First-party data</p>
                </div>

                <div>
                    <p class="text-lg font-bold text-slate-950">Full visibility.</p>
                    <p class="mt-2 text-sm text-slate-500">Revenue attribution</p>
                </div>

            </div>

        </div>

    </section>


    <!-- HOW IT WORKS -->
    <section id="tracking" class="bg-slate-50 py-24">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="mx-auto max-w-2xl text-center">

                <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                    How it works
                </span>

                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950 md:text-4xl">

                    Three steps from traffic to truth.

                </h2>

            </div>

            <div class="mt-16 grid gap-10 md:grid-cols-3">

                <div>

                    <span class="text-5xl font-extrabold text-indigo-100">01</span>

                    <h3 class="mt-6 text-xl font-bold text-slate-950">
                        Install the script
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Capture UTMs, click IDs, referrers, and session context as first-party visitor data.
                    </p>

                </div>

                <div>

                    <span class="text-5xl font-extrabold text-indigo-100">02</span>

                    <h3 class="mt-6 text-xl font-bold text-slate-950">
                        Connect Stripe
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Receive confirmed payments directly from Stripe and match each transaction to its origin.
                    </p>

                </div>

                <div>

                    <span class="text-5xl font-extrabold text-indigo-100">03</span>

                    <h3 class="mt-6 text-xl font-bold text-slate-950">
                        Act on revenue
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        See which campaigns produce actual money, then scale, cut, and report with cleaner numbers.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- TARGET AUDIENCE -->
    <section class="py-24">

        <div class="mx-auto max-w-5xl px-6 lg:px-8">

            <div class="rounded-3xl bg-slate-950 px-8 py-14 text-white md:px-16 md:py-16">

                <span class="text-sm font-bold uppercase tracking-widest text-indigo-300">
                    Fit
                </span>

                <h2 class="mt-5 text-3xl font-extrabold leading-tight md:text-4xl">

                    Built for teams where attribution errors already have a cost.

                </h2>

                <p class="mt-7 max-w-3xl text-lg leading-8 text-slate-300">

                    Coaches, course creators, consultants, and digital businesses spending $5,000+ per month on ads.

                </p>

                <div class="mt-10 grid gap-6 border-t border-slate-800 pt-8 md:grid-cols-2">

                    <div>
                        <p class="font-semibold text-white">
                            Not investing in traffic yet?
                        </p>

                        <p class="mt-2 text-sm leading-7 text-slate-400">
                            This can wait until advertising becomes a meaningful part of your business.
                        </p>
                    </div>

                    <div>
                        <p class="font-semibold text-white">
                            Investing heavily?
                        </p>

                        <p class="mt-2 text-sm leading-7 text-slate-400">
                            Inaccurate tracking can already be influencing your spending decisions.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- PRICING -->
    <section id="pricing" class="bg-slate-50 py-24">

        <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

            <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                Pricing
            </span>

            <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950 md:text-4xl">

                One clear plan. No feature maze.

            </h2>

            <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">

                You either want accurate revenue attribution, or you do not.

            </p>

            <p class="mt-4 text-sm text-slate-500">

                No free tier, no stripped-down plan, and no dashboard theater.

            </p>

            <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">

                <a href="/adentra-app/pricing.php"
                   class="rounded-lg bg-indigo-600 px-7 py-4 text-sm font-semibold text-white transition hover:bg-indigo-700">

                    View pricing

                </a>

                <a href="/adentra-app/register.php"
                   class="rounded-lg border border-slate-200 bg-white px-7 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-100">

                    Start tracking

                </a>

            </div>

        </div>

    </section>


    <!-- FAQ PREVIEW -->
    <section class="py-24">

        <div class="mx-auto max-w-3xl px-6 lg:px-8">

            <div class="text-center">

                <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                    FAQ
                </span>

                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950 md:text-4xl">
                    Common questions.
                </h2>

            </div>

            <div class="mt-12 divide-y divide-slate-200">

                <details class="group py-6">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                        Why no free plan?

                        <span class="text-xl text-slate-400 transition group-open:rotate-45">+</span>
                    </summary>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Adentra is designed for businesses already investing significantly in paid traffic and needing reliable revenue attribution.
                    </p>
                </details>

                <details class="group py-6">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                        How long does setup take?

                        <span class="text-xl text-slate-400 transition group-open:rotate-45">+</span>
                    </summary>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Setup involves installing the tracking script, connecting Stripe, and verifying that visitor and payment data are being matched correctly. Actual setup time will depend on your website and configuration.
                    </p>
                </details>

                <details class="group py-6">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                        Is my data secure?

                        <span class="text-xl text-slate-400 transition group-open:rotate-45">+</span>
                    </summary>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Data security is an essential part of Adentra's design. We will document the security measures implemented in the product and our privacy policy.
                    </p>
                </details>

            </div>

            <div class="mt-8 text-center">

                <a href="/adentra-app/faq.php" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                    View all FAQs →
                </a>

            </div>

        </div>

    </section>


    <!-- FINAL CTA -->
    <section class="bg-indigo-600 py-24">

        <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

            <h2 class="text-3xl font-extrabold leading-tight text-white md:text-5xl">

                Spend serious money on ads with serious data behind it.

            </h2>

            <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-indigo-100">

                Stop optimizing blind. Start scaling from confirmed revenue.

            </p>

            <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">

                <a href="/adentra-app/register.php"
                   class="rounded-lg bg-white px-8 py-4 text-sm font-bold text-indigo-700 transition hover:bg-indigo-50">

                    Get started

                </a>

                <a href="/adentra-app/pricing.php"
                   class="rounded-lg border border-indigo-300 px-8 py-4 text-sm font-semibold text-white transition hover:bg-indigo-700">

                    View pricing

                </a>

            </div>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
