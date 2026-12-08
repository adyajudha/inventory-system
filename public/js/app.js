document.addEventListener('click', (event) => {
    const addButton = event.target.closest('[data-add-line]');

    if (addButton) {
        const container = document.querySelector(addButton.dataset.addLine);
        const template = document.querySelector(`${addButton.dataset.addLine}-template`);
        const clone = template.content.cloneNode(true);
        clone.querySelectorAll('[data-line-index]').forEach((el) => {
            el.name = el.name.replace('__INDEX__', Date.now());
        });
        container.appendChild(clone);
    }

    const removeButton = event.target.closest('[data-remove-line]');

    if (removeButton) {
        const rows = document.querySelectorAll('[data-request-line]');
        if (rows.length > 1) {
            removeButton.closest('[data-request-line]').remove();
        }
    }
});

/**
 * Item request form: warn when the requested quantity is more than the stock on hand.
 * The request can still be submitted; approval checks stock again on the server.
 */
function updateStockWarning(line) {
    const option = line.querySelector('[data-line-item]')?.selectedOptions[0];
    const quantity = Number(line.querySelector('[data-line-quantity]')?.value || 0);
    const warning = line.querySelector('[data-stock-warning]');

    if (! warning) {
        return;
    }

    const stock = option?.dataset.stock === undefined ? null : Number(option.dataset.stock);

    if (stock === null || quantity <= stock) {
        warning.classList.add('d-none');
        warning.textContent = '';

        return;
    }

    warning.textContent = stock === 0
        ? 'This item is out of stock. The request may be rejected.'
        : `Only ${stock} ${option.dataset.unit} in stock. The request may be rejected.`;
    warning.classList.remove('d-none');
}

['input', 'change'].forEach((eventName) => {
    document.addEventListener(eventName, (event) => {
        const line = event.target.closest('[data-request-line]');

        if (line && event.target.matches('[data-line-item], [data-line-quantity]')) {
            updateStockWarning(line);
        }
    });
});
