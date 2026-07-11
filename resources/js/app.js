document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-dropdown-toggle]');

    document.querySelectorAll('[data-dropdown-panel]').forEach((panel) => {
        const wrapper = panel.closest('[data-dropdown]');
        const isToggleForThisPanel = toggle && wrapper && wrapper.contains(toggle);

        if (isToggleForThisPanel) {
            panel.classList.toggle('hidden');
        } else {
            panel.classList.add('hidden');
        }
    });
});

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
