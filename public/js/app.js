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

/**
 * Item request form: hide "Remove" while only one line is left (F-14).
 */
function syncRemoveButtons() {
    const lines = document.querySelectorAll('[data-request-line]');

    lines.forEach((line) => {
        const button = line.querySelector('[data-remove-line]');

        if (button) {
            button.hidden = lines.length === 1;
        }
    });
}

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-add-line], [data-remove-line]')) {
        syncRemoveButtons();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    syncRemoveButtons();
    // Lines restored after a validation error get their stock warning back.
    document.querySelectorAll('[data-request-line]').forEach(updateStockWarning);
});

/**
 * Confirmation dialog for forms with data-confirm (F-08). Uses the shared #confirm-modal
 * instead of the browser's confirm(); without JavaScript the form submits directly.
 */
let pendingConfirmation = null;

function askForConfirmation(form, submitter) {
    const modalElement = document.getElementById('confirm-modal');

    if (! modalElement || ! window.bootstrap) {
        return false;
    }

    modalElement.querySelector('[data-confirm-title]').textContent = form.dataset.confirmTitle || 'Are you sure?';
    modalElement.querySelector('[data-confirm-body]').textContent = form.dataset.confirm;

    const acceptButton = modalElement.querySelector('[data-confirm-accept]');
    acceptButton.textContent = form.dataset.confirmButton || 'Confirm';
    acceptButton.className = `btn ${form.dataset.confirmVariant === 'danger' ? 'btn-danger' : 'btn-primary'}`;

    pendingConfirmation = { form, submitter };
    window.bootstrap.Modal.getOrCreateInstance(modalElement).show();

    return true;
}

document.addEventListener('click', (event) => {
    if (! event.target.closest('[data-confirm-accept]') || ! pendingConfirmation) {
        return;
    }

    const { form, submitter } = pendingConfirmation;
    pendingConfirmation = null;
    form.dataset.confirmed = 'true';
    window.bootstrap.Modal.getInstance(document.getElementById('confirm-modal'))?.hide();
    form.requestSubmit(submitter || undefined);
});

/**
 * Disable the submit button while a form is being sent, so it cannot be sent twice (F-16).
 */
function markSubmitting(form, submitter) {
    const button = submitter || form.querySelector('button[type="submit"]');

    if (! button || ! button.matches('.btn:not(.btn-link)')) {
        return;
    }

    // Wait a tick: a disabled submitter is left out of the submitted data.
    setTimeout(() => {
        button.dataset.originalText = button.textContent;
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.textContent = button.dataset.loadingText || 'Saving…';
    }, 0);
}

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form.method.toLowerCase() !== 'post') {
        return;
    }

    if (form.dataset.confirm && form.dataset.confirmed !== 'true' && askForConfirmation(form, event.submitter)) {
        event.preventDefault();

        return;
    }

    delete form.dataset.confirmed;
    markSubmitting(form, event.submitter);
});

// Pages restored from the back/forward cache must not keep a disabled button.
window.addEventListener('pageshow', (event) => {
    if (! event.persisted) {
        return;
    }

    document.querySelectorAll('button[aria-busy="true"]').forEach((button) => {
        button.disabled = false;
        button.removeAttribute('aria-busy');
        button.textContent = button.dataset.originalText;
    });
});
