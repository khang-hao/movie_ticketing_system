<div id="halls-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Rows</th>
                    <th>Seats Per Row</th>
                    <th>Total Seats</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($halls as $hall)
                    <tr @if ($hall->trashed()) class="table-danger" @endif>
                        <td>{{ $hall->id }}</td>
                        <td>{{ $hall->rows_count }}</td>
                        <td>{{ $hall->seats_per_row }}</td>
                        <td>{{ $hall->total_seats }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.halls.detail', $hall->id) }}" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <a href="{{ route('admin.halls.edit', $hall->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Seat
                            </a>
                            <form action="{{ route('admin.halls.destroy', $hall->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                @if ($hall->trashed())
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Disable
                                    </button>
                                @endif
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted text-center">No halls found.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <x-pagination :paginator="$halls" />
</div>
