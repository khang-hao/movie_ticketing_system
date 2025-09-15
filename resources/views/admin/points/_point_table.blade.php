{{-- Author: Ng Khang Hao --}}
<div id="point-container" data-pagination-container>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Member</th>
                    <th>Email</th>
                    <x-sort-link field="points" label="Points Balance" route-name="admin.points"
                        alignment="center"/>

                    <x-sort-link field="updated_at" label="Last Active" route-name="admin.points"
                        alignment="center"/>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($points as $point)
                    <tr class="table-row-link"
                        data-href="{{ route('admin.points.transactions', ['point_id' => $point->id]) }}"
                        style="cursor:pointer;">
                        <td><span class="badge text-bg-secondary">{{ $point->user->id ?? '' }}</span></td>
                        <td>
                            <a href="{{ route('admin.points.transactions', ['point_id' => $point->id]) }}"
                                class="text-decoration-none fw-semibold">
                                {{ $point->user->name ?? '' }}
                            </a>
                        </td>
                        <td>{{ $point->user->email ?? '' }}</td>
                        <td class="text-center"><span class="badge text-bg-primary">{{ $point->points }}</span></td>
                        <td class="text-center"><small class="text-muted">{{ $point->updated_at->format('d M Y, H:i') }}</small></td>
                        <td class="text-end">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#adjustModal" data-user-id="{{ Auth::id() ?? '' }}"
                                    data-point-id="{{ $point->id ?? '' }}"
                                    data-user-name="{{ $point->user->name ?? '' }}"
                                    data-user-balance="{{ $point->points }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="{{ route('admin.points.transactions', ['point_id' => $point->id]) }}"
                                    class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-clock-history"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$points" />
</div>

