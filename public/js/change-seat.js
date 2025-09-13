document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('change-seat-btn');
    const modalBody = document.querySelector('#changeSeatModal .modal-body');

    btn.addEventListener('click', async () => {
        const showId = document.getElementById('show_id').value;

        modalBody.innerHTML = '<div class="text-center">Loading seat map...</div>';

        try {
            const response = await fetch(`/booking/seat?show_id=${showId}`);
            const html = await response.text();
            modalBody.innerHTML = html;

            // ✅ re-init seat click logic after injecting HTML
            initSeatSelection();
        } catch (e) {
            modalBody.innerHTML = '<div class="text-danger">Failed to load seat map.</div>';
        }
    });
});
