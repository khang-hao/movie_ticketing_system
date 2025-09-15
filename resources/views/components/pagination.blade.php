{{-- Author: Ng Khang Hao --}}
<div class="card-footer bg-white d-flex justify-content-between align-items-center">
    <div>
        <span class="small text-muted">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </span>
    </div>

    <div class="btn-group">
        <a href="{{ $paginator->url(1) }}"
           class="btn btn-sm btn-outline-secondary {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
           <i class="bi bi-chevron-double-left"></i> First
        </a>
        <a href="{{ $paginator->previousPageUrl() }}"
           class="btn btn-sm btn-outline-secondary {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
           <i class="bi bi-chevron-left"></i> Previous
        </a>
        <a href="{{ $paginator->nextPageUrl() }}"
           class="btn btn-sm btn-outline-secondary {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
           Next <i class="bi bi-chevron-right"></i>
        </a>
        <a href="{{ $paginator->url($paginator->lastPage()) }}"
           class="btn btn-sm btn-outline-secondary {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
           Last <i class="bi bi-chevron-double-right"></i>
        </a>
    </div>
</div>