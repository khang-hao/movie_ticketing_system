<div id="transactions-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light align-middle">
                <tr>
                    {{-- Date --}}
                    <x-sort-link field="created_at" label="Date" route-name="admin.points.transactions"
                        alignment="start" />

                    <x-sort-link field="points_changed" label="Changes" route-name="admin.points.transactions"
                        alignment="center" />

                    {{-- Source --}}
                    <th class="text-center" style="width: 20%;">
                        <span class="fw-semibold">Source</span>
                    </th>

                    {{-- Reason --}}
                    <th style="width: 34%;" class="text-end">
                        <span class="fw-semibold">Reason</span>
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        {{-- Date --}}
                        <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>

                        {{-- Points --}}
                        <td class="text-center">
                            <span
                                class="badge {{ $transaction->points_changed > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $transaction->points_changed > 0 ? '+' : '' }}{{ $transaction->points_changed }}
                            </span>
                        </td>

                        {{-- Source (Booking / Discount / Manual) --}}
                        <td class="text-center">
                            @if($transaction->from_type && $transaction->from_id)
                                <a href="javascript:void(0)" 
                                   class="badge bg-info text-decoration-none"
                                   onclick="openSourceModal('{{ $transaction->from_type }}', '{{ $transaction->from_id }}')">
                                   {{ ucfirst($transaction->from_type) }} #{{ $transaction->from_id }}
                                </a>
                            @else
                                <span class="text-muted">Manual</span>
                            @endif
                        </td>

                        {{-- Reason --}}
                        <td class="text-end">{{ $transaction->reason ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted text-center">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$transactions" />
</div>

{{-- 🔹 Modal --}}
<div class="modal fade" id="sourceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Source</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="sourceDetails" class="text-center text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openSourceModal(type, id) {
    const modal = new bootstrap.Modal(document.getElementById("sourceModal"));
    const details = document.getElementById("sourceDetails");

    details.innerHTML = "Loading...";

    let url = "";
    if (type.toLowerCase() === "booking") {
        url = `/api/bookings/${id}`;
    } else if (type.toLowerCase() === "discount") {
        url = `/api/discounts/${id}`;
    }

    fetch(url, { headers: { "Accept": "application/json" } })
    .then(res => res.json())
    .then(data => {
        data = data.data;
        if (type.toLowerCase() === "booking") {
            details.innerHTML = `
                <h6>Booking #${data?.booking?.id}</h6>
                <p><strong>Movie:</strong> ${data.show.movie_title}</p>
                <p><strong>Hall:</strong> ${data.show.hall}</p>
                <p><strong>Show Time:</strong> ${data.show.show_time}</p>
                <p><strong>Status:</strong> <span class="badge text-bg-${data.booking?.status === 'confirmed' ? 'success' : 'secondary'}">${data.booking?.status}</span></p>
                <p><strong>Total:</strong> RM ${data?.booking?.total_price}</p>
                <h6>Seats:</h6>
                ${data.seats && data.seats.length > 0 
                ? `<ul class="list-unstyled mb-0"> 
                        ${data.seats.map(s => `<li>${s.seat_label} - RM ${Number(s.price).toFixed(2)}</li>`).join('')} 
                    </ul>` 
                : `<p class="text-muted">No seats found</p>`
                }
            `;
        } else if (type.toLowerCase() === "discount") {
            details.innerHTML = `
                <h6>Discount #${data.id} - ${data.code}</h6>
                <p><strong>Description:</strong> ${data.description}</p>
                <p><strong>Type:</strong> ${data.type}</p>
                <p><strong>Value:</strong> ${data.value}${data.type === 'percentage' ? '%' : ' RM'}</p>
                <p><strong>Valid:</strong> ${data.valid_from} → ${data.valid_till}</p>
                <p><strong>Minimum Purchase:</strong> RM ${data.minimum_purchase}</p>
                <p><strong>Usage:</strong> ${data.used_count}/${data.usage_limit}</p>
                <p><strong>Redeem Cost:</strong> ${data.redeem_cost} points</p>
            `;
        } else {
            details.innerHTML = "<p class='text-danger'>Unknown source</p>";
        }
    })
    .catch(err => {
        console.error(err);
        details.innerHTML = "<p class='text-danger'>Failed to load details.</p>";
    });

    modal.show();
}
</script>
@endpush
