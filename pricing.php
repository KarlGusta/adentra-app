
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Custom Pricing | Adentra';
$pageDescription = 'Get Adentra pricing tailored to your business model, revenue and tracking requirements.';

require_once __DIR__ . '/includes/header.php';

?>

<main>

    <!-- HERO -->
    <section class="bg-slate-950 text-white py-24">

        <div class="max-w-5xl mx-auto px-6 text-center">

            <span class="inline-flex rounded-full border border-indigo-400/30 bg-indigo-500/10 px-4 py-2 text-sm font-medium text-indigo-300">
                Adentra custom pricing
            </span>

            <h1 class="mt-8 text-4xl font-extrabold leading-tight tracking-tight md:text-6xl">
                Pricing customized <span class="text-indigo-400">to your business.</span>
            </h1>

            <p class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-slate-300">
                Every business has different tracking needs. Tell us about yours and we'll help you find the right Adentra plan.
            </p>

        </div>

    </section>


    <!-- PRICING BUILDER -->
    <section class="py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid gap-12 lg:grid-cols-5">

                <!-- FORM -->
                <div class="lg:col-span-3">

                    <div class="mb-10">

                        <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                            Build your plan
                        </span>

                        <h2 class="mt-3 text-3xl font-bold text-slate-950">
                            Tell us about your business.
                        </h2>

                        <p class="mt-3 text-slate-500">
                            Select your business model and monthly revenue to help us understand your requirements.
                        </p>

                    </div>


                    <form action="/adentra-app/contact.php" method="GET" id="pricingForm">

                        <!-- BUSINESS MODEL -->
                        <div class="mb-10">

                            <label class="mb-4 block text-lg font-bold text-slate-900">
                                01. What's your business model?
                            </label>

                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">

                                <?php

                                $businessModels = [
                                    'Ecommerce',
                                    'Info Products',
                                    'Coaching',
                                    'SaaS',
                                    'Agency',
                                    'Consulting'
                                ];

                                foreach ($businessModels as $model):
                                ?>

                                    <label class="cursor-pointer">

                                        <input
                                            type="radio"
                                            name="business_model"
                                            value="<?= e($model) ?>"
                                            required
                                            class="peer sr-only"
                                        >

                                        <span class="flex min-h-14 items-center justify-center rounded-xl border border-slate-200 px-3 py-4 text-center text-sm font-semibold text-slate-700 transition hover:border-indigo-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-700">

                                            <?= e($model) ?>

                                        </span>

                                    </label>

                                <?php endforeach; ?>

                            </div>

                        </div>


                        <!-- REVENUE -->
                        <div class="mb-10">

                            <label for="monthly_revenue" class="mb-4 block text-lg font-bold text-slate-900">
                                02. What's your average monthly revenue?
                            </label>

                            <select
                                name="monthly_revenue"
                                id="monthly_revenue"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-5 py-4 text-sm text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                                <option value="">Select monthly revenue</option>
                                <option value="Under $5,000">Under $5,000</option>
                                <option value="$5,000 - $20,000">$5,000 - $20,000</option>
                                <option value="$20,000 - $50,000">$20,000 - $50,000</option>
                                <option value="$50,000 - $100,000">$50,000 - $100,000</option>
                                <option value="$100,000 - $250,000">$100,000 - $250,000</option>
                                <option value="$250,000 - $500,000">$250,000 - $500,000</option>
                                <option value="$500,000+">$500,000+</option>

                            </select>

                        </div>


                        <!-- AD SPEND -->
                        <div class="mb-10">

                            <label for="ad_spend" class="mb-4 block text-lg font-bold text-slate-900">
                                03. How much do you spend on advertising monthly?
                            </label>

                            <select
                                name="ad_spend"
                                id="ad_spend"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-5 py-4 text-sm text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                                <option value="">Select monthly ad spend</option>
                                <option value="Under $1,000">Under $1,000</option>
                                <option value="$1,000 - $5,000">$1,000 - $5,000</option>
                                <option value="$5,000 - $10,000">$5,000 - $10,000</option>
                                <option value="$10,000 - $25,000">$10,000 - $25,000</option>
                                <option value="$25,000 - $50,000">$25,000 - $50,000</option>
                                <option value="$50,000+">$50,000+</option>

                            </select>

                        </div>


                        <button
                            type="submit"
                            class="w-full rounded-xl bg-indigo-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
                        >
                            Get my custom pricing →
                        </button>

                        <p class="mt-4 text-center text-xs text-slate-400">
                            No payment required. Submit your details to discuss a suitable plan.
                        </p>

                    </form>

                </div>


                <!-- PLAN DETAILS -->
                <div class="lg:col-span-2">

                    <div class="sticky top-28 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">

                        <div class="bg-slate-950 p-8 text-white">

                            <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">
                                Your Adentra plan
                            </span>

                            <h2 class="mt-4 text-3xl font-bold">
                                Built around your business.
                            </h2>

                            <p class="mt-4 text-sm leading-7 text-slate-300">
                                Get the tracking capabilities and revenue insights you need to make better advertising decisions.
                            </p>

                            <div class="mt-8 border-t border-slate-800 pt-6">

                                <p class="text-sm text-slate-400">
                                    Your monthly investment
                                </p>

                                <p class="mt-2 text-4xl font-extrabold">
                                    Custom
                                </p>

                                <p class="mt-2 text-xs text-slate-400">
                                    Pricing determined after reviewing your requirements.
                                </p>

                            </div>

                        </div>


                        <div class="p-8">

                            <h3 class="font-bold text-slate-950">
                                Everything you need
                            </h3>

                            <div class="mt-7 space-y-5">

                                <?php

                                $features = [
                                    'First-party visitor tracking',
                                    'UTM and click ID capture',
                                    'Stripe payment integration',
                                    'Confirmed revenue attribution',
                                    'Campaign performance reporting',
                                    'Traffic source analytics',
                                    'Customer attribution',
                                    'Revenue reporting dashboard',
                                    'Setup guidance'
                                ];

                                foreach ($features as $feature):
                                ?>

                                    <div class="flex items-start gap-3">

                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-50 text-xs font-bold text-green-600">
                                            ✓
                                        </span>

                                        <span class="text-sm text-slate-600">
                                            <?= e($feature) ?>
                                        </span>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div class="mt-8 rounded-xl bg-slate-50 p-5">

                                <p class="text-sm font-semibold text-slate-900">
                                    Your business deserves accurate numbers.
                                </p>

                                <p class="mt-2 text-xs leading-6 text-slate-500">
                                    Stop making advertising decisions based on incomplete platform reports.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- GUARANTEE / POSITIONING -->
    <section class="bg-slate-50 py-20">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <h2 class="text-3xl font-extrabold text-slate-950">
                Your advertising decisions deserve better data.
            </h2>

            <p class="mt-5 text-lg leading-8 text-slate-600">
                Connect your advertising activity to confirmed Stripe payments and understand where your revenue actually comes from.
            </p>

            <a href="/adentra-app/contact.php"
               class="mt-9 inline-flex rounded-xl bg-indigo-600 px-8 py-4 text-sm font-bold text-white transition hover:bg-indigo-700">
                Talk to Adentra
            </a>

        </div>

    </section>


    <!-- FAQ -->
    <section id="faq" class="py-24">

        <div class="max-w-3xl mx-auto px-6">

            <div class="text-center">

                <span class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                    FAQ
                </span>

                <h2 class="mt-4 text-3xl font-extrabold text-slate-950">
                    Questions, answered.
                </h2>

                <p class="mt-4 text-slate-500">
                    Straight answers about pricing, setup and how Adentra works.
                </p>

            </div>


            <div class="mt-12 divide-y divide-slate-200">

                <?php

                $faqs = [
                    [
                        'How much does Adentra cost?',
                        'Adentra pricing is customized to your business requirements, revenue and advertising activity. Contact us for a tailored quote.'
                    ],
                    [
                        'Why is pricing customized?',
                        'Different businesses have different tracking requirements, transaction volumes and advertising needs. We want to recommend an appropriate plan.'
                    ],
                    [
                        'What is included in my plan?',
                        'Adentra is designed to provide first-party visitor tracking, Stripe payment attribution, campaign reporting and revenue analytics.'
                    ],
                    [
                        'How long does setup take?',
                        'Setup depends on your website, Stripe configuration and tracking requirements. We will guide you through the process.'
                    ],
                    [
                        'Does Adentra integrate with Stripe?',
                        'Yes. Adentra is designed to connect with Stripe and use confirmed payment events for revenue attribution.'
                    ],
                    [
                        'Do I need to change my advertising campaigns?',
                        'No. The goal is to improve your measurement of existing advertising activity, not require you to rebuild your campaigns.'
                    ],
                    [
                        'Can I use Adentra with an existing analytics tool?',
                        'Yes. Adentra is intended to complement existing analytics by adding payment-based revenue attribution.'
                    ],
                    [
                        'Is my business data secure?',
                        'Data security is a core product requirement. Contact us for details about implemented security controls and data handling.'
                    ]
                ];

                foreach ($faqs as $faq):
                ?>

                    <details class="group py-6">

                        <summary class="flex cursor-pointer list-none items-center justify-between gap-5 font-semibold text-slate-900">

                            <?= e($faq[0]) ?>

                            <span class="text-xl text-slate-400 transition group-open:rotate-45">
                                +
                            </span>

                        </summary>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            <?= e($faq[1]) ?>
                        </p>

                    </details>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- FINAL CTA -->
    <section class="bg-indigo-600 py-20">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <h2 class="text-3xl font-extrabold text-white md:text-4xl">
                Know which campaigns actually make you money.
            </h2>

            <p class="mt-5 text-indigo-100">
                Get a pricing recommendation built around your business.
            </p>

            <a href="/adentra-app/contact.php"
               class="mt-9 inline-flex rounded-xl bg-white px-8 py-4 text-sm font-bold text-indigo-700 hover:bg-indigo-50">
                Get started →
            </a>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
