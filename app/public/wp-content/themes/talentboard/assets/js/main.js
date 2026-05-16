(function () {
    const forms = document.querySelectorAll('.tb-form');
    const searchForm = document.querySelector('[data-ajax-search]');
    const results = document.querySelector('[data-job-results]');
    const count = document.querySelector('[data-results-count]');

    forms.forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.dataset.originalText = button.textContent;
                button.textContent = 'Submitting...';
            }
        });
    });

    if (searchForm && results && window.TalentBoard) {
        const runSearch = () => {
            const formData = new FormData(searchForm);
            formData.append('action', 'talentboard_search_jobs');
            formData.append('nonce', window.TalentBoard.searchNonce);

            results.classList.add('is-loading');

            fetch(window.TalentBoard.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            })
                .then((response) => response.json())
                .then((payload) => {
                    if (! payload.success) {
                        return;
                    }

                    results.innerHTML = payload.data.html;

                    if (count) {
                        const label = payload.data.count === 1 ? 'open role' : 'open roles';
                        count.textContent = `${payload.data.count} ${label}`;
                    }
                })
                .finally(() => {
                    results.classList.remove('is-loading');
                });
        };

        searchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            runSearch();
        });

        searchForm.querySelectorAll('input, select').forEach((field) => {
            field.addEventListener(field.tagName === 'SELECT' ? 'change' : 'input', () => {
                window.clearTimeout(field.tbTimer);
                field.tbTimer = window.setTimeout(runSearch, 250);
            });
        });
    }

    document.addEventListener('click', (event) => {
        const button = event.target.closest('.tb-save-job');

        if (! button || ! window.TalentBoard) {
            return;
        }

        const formData = new FormData();
        formData.append('action', 'talentboard_toggle_favorite');
        formData.append('nonce', window.TalentBoard.favoriteNonce);
        formData.append('job_id', button.dataset.jobId);

        fetch(window.TalentBoard.ajaxUrl, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
        })
            .then((response) => response.json())
            .then((payload) => {
                if (! payload.success) {
                    window.location.href = window.TalentBoard.loginUrl;
                    return;
                }

                button.classList.toggle('is-saved', payload.data.active);
                button.textContent = payload.data.label;
            });
    });
})();
