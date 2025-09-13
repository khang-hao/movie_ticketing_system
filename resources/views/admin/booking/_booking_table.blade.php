<div id="booking-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Movie</th>
                    <th>Show Time</th>
                    <x-sort-link field="total_price" label="Total Price" route-name="admin.bookings" alignment="center" />
                    <x-sort-link field="status" label="Status" route-name="admin.bookings" alignment="center" />
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr class="table-row-link" data-href="{{ route('admin.bookings.detail', $booking->id) }}"
                        style="cursor:pointer;">
                        <td><span class="badge text-bg-secondary">{{ $booking->id }}</span></td>
                        <td>
                            <a href="{{ route('admin.bookings.detail', $booking->id) }}"
                                class="text-decoration-none fw-semibold">
                                {{ $booking->user->name ?? 'N/A' }}
                            </a>
                        </td>
                        <td>{{ $booking->user->email ?? 'N/A' }}</td>
                        <td>{{ $booking->show->movie->title ?? 'N/A' }}</td>
                        <td>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($booking->show->show_time)->format('d M Y, H:i') }}
                            </small>
                        </td>
                        <td class="text-center">
                            <span class="badge text-bg-primary">RM {{ number_format($booking->total_price, 2) }}</span>
                        </td>
                        <td class="text-center">
                            <span
                                class="badge {{ $booking->status === 'confirmed' ? 'text-bg-success' : 'text-bg-warning' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#changeSeatModal" data-booking-id="{{ $booking->id }}"
                                    data-user-name="{{ $booking->user->name ?? 'N/A' }}"
                                    data-current-seats="{{ $booking->bookingDetails->map(fn($d) => $d->seat->seat_row . str_pad($d->seat->seat_number, 2, '0', STR_PAD_LEFT))->join(', ') }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="{{ route('admin.bookings.detail', $booking->id) }}"
                                    class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$bookings" />
</div>
