<div id="movies-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Poster</th>
                      <x-sort-link field="title" label="Title" route-name="admin.movies" alignment="left"/>
                    <th>Genre</th>
                    <th>Rating</th>
                    <th>Duration</th>
                    <th>Language</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movies as $movie)
                    <tr>
                        <td>{{ $movie->id }}</td>
                        <td><img src="{{ asset('images/posters/' . $movie->poster_url) }}" alt="Poster" width="50"
                                class="rounded"></td>
                        <td>{{ $movie->title }}</td>
                        <td>{{ $movie->genre }}</td>
                        <td>{{ $movie->rating }}</td>
                        <td>{{ $movie->duration }} min</td>
                        <td>{{ $movie->language }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.movies.detail', $movie->id) }}"
                                class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.movies.edit', $movie->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-muted text-center">No movies found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$movies" />
</div>
