(function () {
    const domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'proton.me'];
    const commonTypos = {
        'gmal.com': 'gmail.com',
        'gmial.com': 'gmail.com',
        'gmai.com': 'gmail.com',
        'yaho.com': 'yahoo.com',
        'outlok.com': 'outlook.com',
        'hotnail.com': 'hotmail.com',
    };

    const renderSuggestions = (values) => {
        datalist.innerHTML = '';
        values.slice(0, 6).forEach((value) => {
            const option = document.createElement('option');
            option.value = value;
            datalist.appendChild(option);
        });
    };

    const buildSuggestions = (value) => {
        const text = (value || '').trim().toLowerCase();
        if (!text) {
            return [];
        }

        if (!text.includes('@')) {
            return domains.map((domain) => `${text}@${domain}`);
        }

        const [localPart, inputDomain] = text.split('@');
        if (!localPart) {
            return [];
        }

        const suggestions = domains
            .filter((domain) => domain.startsWith(inputDomain || ''))
            .map((domain) => `${localPart}@${domain}`);

        if (commonTypos[inputDomain]) {
            suggestions.unshift(`${localPart}@${commonTypos[inputDomain]}`);
        }

        return [...new Set(suggestions)];
    };

    document.querySelectorAll('[data-email-suggest="true"]').forEach((emailInput) => {
        const listId = emailInput.getAttribute('list');
        const datalist = listId ? document.getElementById(listId) : null;
        if (!datalist) {
            return;
        }

        emailInput.addEventListener('input', (event) => {
            renderSuggestions(buildSuggestions(event.target.value));
        });
    });
})();
