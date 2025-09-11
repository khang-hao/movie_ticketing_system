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

                    {{-- Reason --}}
                    <th style="width: 34%;" class="text-end">
                        <span class="fw-semibold">Reason</span>
                    </th>
                </tr>
            </thead>


            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-center">
                            <span
                                class="badge {{ $transaction->points_changed > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $transaction->points_changed > 0 ? '+' : '' }}{{ $transaction->points_changed }}
                            </span>
                        </td>
                        <td class="text-end">{{ $transaction->reason }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-muted text-center">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$transactions" />
</div>
