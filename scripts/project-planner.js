(() => {
    'use strict';
    function estimate(kind, v) {
        if (kind === 'website' || kind === 'app') {
            const days = (kind === 'website' ? v.layouts * v.perLayout : v.design + v.build) + v.integration + v.qa;
            const build = days * v.rate + v.extras;
            const annual = v.monthly * 12;
            return {days, build, annual, year: build + annual};
        }
        const chat = kind === 'chatbot';
        const hours = v.volume * (chat ? v.share / 100 : 1) * v.minutes / 60;
        const monthlyCost = v.monthly + (chat ? v.volume * v.unit : 0);
        const month = hours * v.rate - monthlyCost;
        const cost = v.setup + 12 * monthlyCost;
        const net = 12 * month - v.setup;
        return {hours, cost, net, roi: cost ? 100 * net / cost : null,
            payback: month > 0 ? v.setup / month : null};
    }

    if (typeof module !== 'undefined' && module.exports && typeof document === 'undefined') {
        module.exports = estimate;
        return;
    }

    const money = new Intl.NumberFormat('en-GB', {style: 'currency', currency: 'GBP'});
    const fmt = new Intl.NumberFormat('en-GB', {maximumFractionDigits: 2});
    for (const block of document.querySelectorAll('[data-plan]')) {
        const fields = Array.from(block.querySelectorAll('[data-field]'));
        const output = block.querySelector('output');
        function render() {
            const values = {};
            let problem = '';
            let incomplete = false;
            for (const input of fields) {
                if (input.value === '' && !input.validity.badInput) {
                    input.removeAttribute('aria-invalid');
                    incomplete = true;
                    continue;
                }
                const valid = input.validity.valid && Number.isFinite(input.valueAsNumber);
                input.setAttribute('aria-invalid', String(!valid));
                if (!valid && !problem) {
                    problem = input.parentElement.textContent.trim() + ' — enter ' +
                        (input.step === '1' ? 'a whole number' : 'a number with up to two decimal places') +
                        ' from 0 to ' + fmt.format(Number(input.max)) + '.';
                }
                values[input.dataset.field] = input.valueAsNumber;
            }
            if (problem || incomplete) {
                output.textContent = problem;
                return;
            }
            const r = estimate(block.dataset.plan, values);
            const rows = 'days' in r ? [
                ['Team days', fmt.format(r.days)],
                ['One-off budget', money.format(r.build)],
                ['Annual upkeep', money.format(r.annual)],
                ['First-year budget', money.format(r.year)]
            ] : [
                ['Hours released per month', fmt.format(r.hours)],
                ['First-year cost', money.format(r.cost)],
                ['Year one net time value', money.format(r.net)],
                ['First-year ROI', r.roi === null ? 'No cost to compare' : fmt.format(r.roi) + '%'],
                ['Estimated payback', r.payback === null ? 'No monthly surplus' :
                    r.payback === 0 ? 'Immediate' : r.payback < 1 ? 'Under 1 month' :
                    fmt.format(r.payback) + (r.payback === 1 ? ' month' : ' months')]
            ];
            output.replaceChildren(...rows.map(([label, value]) => {
                const item = document.createElement('span');
                const amount = document.createElement('strong');
                amount.textContent = value;
                item.append(label + ' ', amount);
                return item;
            }));
        }
        block.addEventListener('input', render);
        block.querySelector('button').addEventListener('click', () => {
            fields.forEach(input => { input.value = ''; });
            render();
            fields[0].focus({preventScroll: true});
        });
        render();
        block.hidden = false;
    }
})();
