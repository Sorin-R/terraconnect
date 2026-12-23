<?php
declare(strict_types=1);

// These are editable examples for estimating capacity and scope, never a quote.
function tc_planner(string $kind): void
{
    $models = [
        'automation' => [
            'AI automation ROI calculator',
            'Compare the time a workflow could release with the cost of running it. Include human checks and rework when estimating minutes saved.',
            'ai-integration',
            [
                'volume' => ['Tasks per month', 600],
                'minutes' => ['Minutes saved per task', 5, 1440],
                'rate' => ['Staff cost per hour (£)', 24],
                'setup' => ['Setup cost (£)', 3000],
                'monthly' => ['Monthly running cost (£)', 150],
            ],
            'Multiply monthly tasks by minutes saved and divide by 60. Multiply those hours by staff cost. First-year ROI is the annual value of that time less first-year costs, divided by those costs. Time released only becomes a cash saving if spending falls.',
        ],
        'chatbot' => [
            'Chatbot cost and savings calculator',
            'Count only conversations the assistant can resolve without a person. Include monitoring and support in fixed costs. Variable charges apply to every chat, including handovers.',
            'ai-chatbots',
            [
                'volume' => ['Chats per month', 1000],
                'share' => ['Resolved without an agent (%)', 40, 100],
                'minutes' => ['Agent minutes per resolved chat', 6, 1440],
                'rate' => ['Agent cost per hour (£)', 25],
                'setup' => ['Setup cost (£)', 2000],
                'monthly' => ['Fixed cost per month (£)', 120],
                'unit' => ['Average charge per chat (£)', 0.08],
            ],
            'Multiply chat volume by the resolution rate and handling time to estimate hours released. Deduct setup, fixed fees and per-chat charges from the first year of staff time value. A handover counts towards cost but releases no time here.',
        ],
        'app' => [
            'UK app development cost calculator',
            'Enter total team days across your platforms. Include testing on real devices, accessibility checks and store submission. Use your own supplier rate.',
            'app-development',
            [
                'design' => ['Discovery and prototype days', 4],
                'build' => ['Mobile development days', 18],
                'integration' => ['API and admin days', 6],
                'qa' => ['Testing and release days', 4],
                'rate' => ['Average day rate (£)', 500],
                'extras' => ['Other one-off costs (£)', 150],
                'monthly' => ['Hosting and upkeep per month (£)', 100],
            ],
            'Multiply the sum of team days by the blended day rate, then add one-off costs. The first-year budget adds twelve months of running costs. Include store fees and third-party licences once, either up front or in your recurring costs.',
        ],
        'website' => [
            'Website development cost calculator',
            'Estimate reusable layouts separately from the pages that use them. A site with 30 pages might only need three layouts. Count content migration and redirects in the launch work.',
            'web-development',
            [
                'layouts' => ['Distinct page layouts', 3],
                'perLayout' => ['Design and build days per layout', 2],
                'integration' => ['Forms and integration days', 2],
                'qa' => ['Migration, testing and launch days', 2],
                'rate' => ['Average day rate (£)', 450],
                'extras' => ['Other one-off costs (£)', 200],
                'monthly' => ['Hosting and upkeep per month (£)', 50],
            ],
            'Multiply layouts by days per layout. Add integration and launch days, multiply by the day rate and add one-off costs. The first year includes twelve months of hosting and upkeep. Add copywriting or photography to one-off costs if needed.',
        ],
    ];
    [$title, $intro, $service, $fields, $method] = $models[$kind];
    $id = $kind . '-calculator';
?>
<section class="content-section" id="<?= $id ?>" aria-labelledby="<?= $id ?>-heading">
    <h2 class="section-title" id="<?= $id ?>-heading"><?= $title ?></h2>
    <p class="section-content"><?= $intro ?></p>
    <div class="tc-plan" data-plan="<?= $kind ?>" hidden>
        <p class="tc-plan-intro">Illustrative figures in GBP, excluding VAT. Change any value to recalculate. Your inputs stay in this browser.</p>
        <div class="tc-plan-fields">
        <?php foreach ($fields as $key => $field): ?>
            <label><?= $field[0] ?><input type="number" data-field="<?= $key ?>" min="0" max="<?= $field[2] ?? 1000000 ?>" step="<?= in_array($key, ['volume', 'layouts', 'design', 'build', 'integration', 'qa', 'perLayout'], true) ? '1' : '0.01' ?>" value="<?= $field[1] ?>" required /></label>
        <?php endforeach; ?>
        </div>
        <output aria-live="polite" aria-atomic="true"></output>
        <button type="button">Reset</button>
    </div>
    <noscript><p>Use the formula below or enable JavaScript for an interactive estimate.</p></noscript>
    <details class="tc-plan-method"><summary>How to calculate the estimate</summary>
        <p><?= $method ?></p>
    </details>
    <p class="section-content">For a written quote, <a href="/get-a-quote/#quote-<?= $service ?>">send us your project scope</a>.</p>
</section>
<?php
}
