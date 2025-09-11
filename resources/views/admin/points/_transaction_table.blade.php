<div id="transactions-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 33%;">Date</th>
                    <th class="text-center" style="width: 33%;">Changes</th>
                    <th class="text-end" style="width: 34%;">Reason</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $transaction->points_changed > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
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
