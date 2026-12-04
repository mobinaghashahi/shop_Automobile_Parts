(() => {
    'use strict';

    document.querySelectorAll('[data-product-quantity]').forEach(picker => {
        const input = picker.querySelector('[data-product-count]');
        const minus = picker.querySelector('[data-product-step="-1"]');
        const plus = picker.querySelector('[data-product-step="1"]');
        const maximum = Number(picker.dataset.maxQuantity);

        const refresh = () => {
            const value = Number(input.value);
            minus.disabled = maximum < 1 || !Number.isFinite(value) || value <= 1;
            plus.disabled = maximum < 1 || !Number.isFinite(value) || value >= maximum;
            input.disabled = maximum < 1;
        };

        const normalize = () => {
            if (maximum < 1) return;
            const parsed = Number(input.value);
            const value = Number.isFinite(parsed) ? Math.trunc(parsed) : 1;
            input.value = String(Math.min(maximum, Math.max(1, value)));
            refresh();
        };

        picker.addEventListener('click', event => {
            const button = event.target.closest('[data-product-step]');
            if (!button || button.disabled || maximum < 1) return;
            normalize();
            input.value = String(Math.min(maximum, Math.max(1,
                Number(input.value) + Number(button.dataset.productStep))));
            refresh();
        });
        input.addEventListener('input', refresh);
        input.addEventListener('change', normalize);
        input.addEventListener('blur', normalize);
        normalize();
        refresh();
    });
})();
