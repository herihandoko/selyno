(() => {
    const STORAGE_KEY = 'selyno-theme';
    const validModes = ['light', 'dark', 'system'];
    const media = matchMedia('(prefers-color-scheme: dark)');

    let mode = 'dark';

    try {
        const saved = localStorage.getItem(STORAGE_KEY);

        if (validModes.includes(saved)) {
            mode = saved;
        }
    } catch {}

    function apply() {
        const resolvedTheme = mode === 'system'
            ? (media.matches ? 'dark' : 'light')
            : mode;

        document.documentElement.dataset.theme = resolvedTheme;
        document.documentElement.style.colorScheme = resolvedTheme;

        updateActiveTheme();
    }

    function setTheme(value) {
        if (!validModes.includes(value)) return;

        mode = value;

        try {
            localStorage.setItem(STORAGE_KEY, mode);
        } catch {}

        apply();
    }

    function updateActiveTheme() {
        document.querySelectorAll('.theme-icon-btn')
            .forEach(button => {
                const active = button.dataset.value === mode;

                button.classList.toggle('is-active', active);

                button.setAttribute(
                    'aria-pressed',
                    String(active)
                );
            });
    }

    const themes = [
        {
            value: 'light',
            label: 'Light / Terang',
            icon: `
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2m0 16v2
                         M2 12h2m16 0h2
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

    function renderSwitcher() {
        if (document.querySelector('.theme-icon-switcher')) {
            return;
        }

        const container =
            document.querySelector('.app18 main .top') ||
            document.querySelector('.site-header') ||
            document.body;

        const wrapper = document.createElement('div');

        wrapper.className = 'theme-icon-switcher';
        wrapper.id = 'theme-selector';

        wrapper.setAttribute('role', 'group');
        wrapper.setAttribute('aria-label', 'Theme / Tema');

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
                setTheme(theme.value);
            });

            wrapper.appendChild(button);
        });

        container.appendChild(wrapper);

        updateActiveTheme();
    }

    // Apply saved theme immediately
    apply();

    // Follow operating system theme
    media.addEventListener('change', () => {
        if (mode === 'system') {
            apply();
        }
    });

    // Synchronize theme across browser tabs
    window.addEventListener('storage', event => {
        if (event.key === STORAGE_KEY) {
            mode = validModes.includes(event.newValue)
                ? event.newValue
                : 'dark';

            apply();
        }
    });

    // Initialize theme switcher
    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            renderSwitcher
        );
    } else {
        renderSwitcher();
    }
})();
