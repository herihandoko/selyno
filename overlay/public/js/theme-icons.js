document.addEventListener('DOMContentLoaded', () => {

    const select = [...document.querySelectorAll('header select')]
        .find(element => {
            const values = [...element.options]
                .map(option => option.value);

            return ['light', 'dark', 'system']
                .every(value => values.includes(value));
        });

    if (!select || select.classList.contains('theme-select-enhanced')) {
        return;
    }

    const themes = [
        {
            value: 'light',
            label: 'Light / Terang',
            icon: `
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2m0 16v2M2 12h2m16 0h2
                         M4.93 4.93l1.42 1.42
                         m11.3 11.3 1.42 1.42
                         M4.93 19.07l1.42-1.42
                         m11.3-11.3 1.42-1.42"/>
            `
        },
        {
            value: 'dark',
            label: 'Dark / Gelap',
            icon: `
                <path d="M20.9 13.35A9 9 0 0 1
                         10.65 3.1 9 9 0 1 0
                         20.9 13.35Z"/>
            `
        },
        {
            value: 'system',
            label: 'System / Sistem',
            icon: `
                <rect x="2" y="3" width="20"
                      height="14" rx="2"/>
                <path d="M8 21h8M12 17v4"/>
            `
        }
    ];

    const wrapper = document.createElement('div');

    wrapper.className = 'theme-icon-switcher';
    wrapper.setAttribute('role', 'group');
    wrapper.setAttribute('aria-label', 'Color theme');

    themes.forEach(theme => {

        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'theme-icon-btn';
        button.dataset.value = theme.value;
        button.title = theme.label;

        button.setAttribute('aria-label', theme.label);

        button.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                ${theme.icon}
            </svg>
        `;

        button.addEventListener('click', () => {

            select.value = theme.value;

            select.dispatchEvent(
                new Event('change', { bubbles: true })
            );

            updateActiveTheme();
        });

        wrapper.appendChild(button);
    });

    function updateActiveTheme() {

        wrapper.querySelectorAll('button').forEach(button => {

            const active = button.dataset.value === select.value;

            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
        });
    }

    select.addEventListener('change', updateActiveTheme);

    select.insertAdjacentElement('afterend', wrapper);
    select.classList.add('theme-select-enhanced');

    updateActiveTheme();
});
