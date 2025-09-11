document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.table-row-link').forEach(row => {
        row.addEventListener('click', e => {
            if (e.target.closest('.btn, .btn *, a , a *')) return;
            const href = row.getAttribute('data-href');
            if (href) window.location.href = href;
        });
    });

    const modal = document.getElementById('adjustModal');
    const nf = new Intl.NumberFormat();

    const pointIdInput = document.getElementById('point_id');
    const idInput = document.getElementById('adjust_user_id');
    const nameInput = document.getElementById('adjust_user_name');
    const balDisplay = document.getElementById('adjust_user_balance');
    const balRawInput = document.getElementById('adjust_user_balance_raw');
    const adjustmentInput = document.getElementById('adjust_adjustment');
    const resultInput = document.getElementById('adjust_result');
    const clearBtn = document.getElementById('adjust_clear_btn');

    function computeResult() {
        const current = Number(balRawInput.value || 0);
        const adjustTemp = parseInt(adjustmentInput.value, 10);
        const adjust = isNaN(adjustTemp) ? 0 : adjustTemp;
        let total = current + adjust;
        if (total < 0) total = 0;
        resultInput.value = nf.format(total);
    }

    modal.addEventListener('show.bs.modal', function(event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        const id = trigger.getAttribute('data-user-id');
        const name = trigger.getAttribute('data-user-name') || '';
        const bal = Number(trigger.getAttribute('data-user-balance') || 0);
        const pointId = trigger.getAttribute('data-point-id');

        pointIdInput.value = pointId;
        idInput.value = id;
        nameInput.value = name;
        balRawInput.value = bal;
        balDisplay.value = nf.format(bal);

        adjustmentInput.value = '';
        computeResult();
    });

    adjustmentInput.addEventListener('input', function() {
        const val = this.value;
        if (val !== '' && !isNaN(val)) {
            const current = Number(balRawInput.value || 0);
            if (Number(val) < -current) {
                this.value = -current;
            }
        }
        computeResult();
    });

    clearBtn.addEventListener('click', function() {
        const current = Number(balRawInput.value || 0);
        adjustmentInput.value = current ? (0 - current) : 0;
        computeResult();
    });
});