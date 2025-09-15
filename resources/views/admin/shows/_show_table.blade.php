<div id="point-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Movie</th>
                    <th>Hall</th>
                    <th>Date</th>
                    <th>Start–End</th>
                    <th>Language</th>
                    <th>Price</th>
                    <th>Seats (sold/total)</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($shows as $show)
                    <tr @if ($show->hall->trashed()) class="table-danger" @endif>
                        <td>{{ $show->id }}</td>
                        <td><a class="text-decoration-none" href="#">{{ $show->movie->title }}</a></td>
                        <td>Hall {{ $show->hall_id }}</td>
                        <td>{{ $show->show_time->format('d M Y') }}</td>
                        <td>{{ $show->show_time->format('H:i') }}
                            {{-- –{{ $show->show_end->format('H:i') }} --}}
                        </td>
                        <td>{{ $show->movie->language }}</td>
                        <td>RM {{ $show->price }}</td>
                        <td> {{ $show->booked_seats_count }} / {{ $show->hall->total_seats }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.shows.edit', $show->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form id="delete-form-{{ $show->id }}"
                                action="{{ route('admin.shows.destroy', $show->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal" data-id="{{ $show->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-muted text-center">No shows found.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>
    <x-pagination :paginator="$shows" />
</div>
