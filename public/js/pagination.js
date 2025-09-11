document.addEventListener('DOMContentLoaded', function () {
    function handlePaginationClick(e) {
        const link = e.target.closest('a');
        if (!link || !link.href.includes('page=')) return;

        const container = document.querySelector('[data-pagination-container]');
        if (!container) return;

        e.preventDefault();

        fetch(link.href, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            const tempWrapper = document.createElement('div');
            tempWrapper.innerHTML = html;

            const newContainer = tempWrapper.querySelector('[data-pagination-container]');
            if (newContainer) {
                container.replaceWith(newContainer);
                window.history.pushState({}, '', link.href);
            }
        })
        .catch(err => console.error('Pagination load failed:', err));
    }

    document.addEventListener('click', handlePaginationClick);
});
