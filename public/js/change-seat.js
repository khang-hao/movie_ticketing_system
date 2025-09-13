document.addEventListener('DOMContentLoaded', function () {
    const changeSeatModal = document.getElementById('changeSeatModal');

    changeSeatModal.addEventListener('show.bs.modal', function (event) {
        let button = event.relatedTarget;
        let bookingId = button.getAttribute('data-booking-id');
        let userName = button.getAttribute('data-user-name');
        let currentSeats = button.getAttribute('data-current-seats');

        document.getElementById('change_booking_id').value = bookingId;
        document.getElementById('change_user_name').value = userName;
        document.getElementById('change_current_seats').value = currentSeats;
    });

    document.getElementById('change-seat-form').addEventListener('submit', function (e) {
        e.preventDefault();

        let bookingId = document.getElementById('change_booking_id').value;
        let seats = document.getElementById('change_new_seats').value.split(',').map(s => s.trim());

        fetch("{{ url('api/seats/change') }}", {
            method: 'POST',
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                booking_id: bookingId,
                seats: seats
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    alert("Error: " + data.error);
                } else {
                    alert("Seats updated successfully!");
                    location.reload();
                }
            })
            .catch(err => console.error(err));
    });
});