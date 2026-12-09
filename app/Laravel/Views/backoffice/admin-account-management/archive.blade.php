@extends('backoffice._layouts.main')

@section('content')
    @php
        $total_records = method_exists($records, 'total') ? $records->total() : $records->count();
    @endphp
    <div class="container-fluid py-4 py-md-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h3 class="mb-0 fw-bold text-dark">Admin Account Management</h3>
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                        {{ $total_records }} {{ Str::plural('Account', $total_records) }}
                    </span>
                </div>
                <p class="text-muted small mb-0 mt-1">Manage administrator credentials, access levels, and account details.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('backoffice.admin_account_management.index') }}"
                    class="btn btn-secondary d-inline-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-90deg-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M1.146 4.854a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H12.5A2.5 2.5 0 0 1 15 6.5v8a.5.5 0 0 1-1 0v-8A1.5 1.5 0 0 0 12.5 5H2.707l3.147 3.146a.5.5 0 1 1-.708.708z" />
                    </svg>
                    <span>Back</span>
                </a>
            </div>
        </div>

        <div class="my-3">@include('backoffice._components.notifications')</div>

        <div class="card border-0 shadow-sm mt-4">
            <div
                class="card-header bg-white py-3 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>
                    <h4 class="h5 mb-1 fw-bold text-dark">Deleted Administrator Accounts</h4>
                    <p class="text-muted small mb-0">Restore administrator accounts that were soft-deleted.</p>
                </div>
                <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">
                    {{ $records->total() }} {{ Str::plural('Account', $records->total()) }}
                </span>
            </div>

            <div class="card-body p-0 d-none d-xl-block">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th scope="col" class="ps-4" style="width: 60px;">#</th>
                                <th scope="col">Administrator</th>
                                <th scope="col">Email Address</th>
                                <th scope="col">Deleted At</th>
                                <th scope="col" class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $index => $record)
                                <tr>
                                    <td class="ps-4 text-muted small">
                                        {{ ($records->currentPage() - 1) * $records->perPage() + $index + 1 }}
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $record->name }}</td>
                                    <td class="text-secondary">{{ $record->email }}</td>
                                    <td class="text-secondary small">
                                        {{ $record->deleted_at ? $record->deleted_at->format('M d, Y h:i A') : 'N/A' }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="" method="POST" class="d-inline restore-form"
                                            data-name="{{ $record->name }}">
                                            @csrf

                                            <input type="hidden" name="id" value="{{ $record->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No deleted administrator accounts.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="list-group list-group-flush d-xl-none">
                @forelse ($records as $record)
                    <div class="list-group-item py-3">
                        <div class="fw-bold text-dark text-break">{{ $record->name }}</div>
                        <div class="text-muted small text-break">{{ $record->email }}</div>
                        <div class="text-secondary small mt-1">
                            Deleted {{ $record->deleted_at ? $record->deleted_at->format('M d, Y h:i A') : 'N/A' }}
                        </div>
                        <form action="" method="POST" class="restore-form mt-2" data-name="{{ $record->name }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="id" value="{{ $record->id }}">
                            <button type="submit" class="btn btn-sm btn-outline-success w-100">Restore Account</button>
                        </form>
                    </div>
                @empty
                    <div class="list-group-item text-center py-4 text-muted">
                        No deleted administrator accounts.
                    </div>
                @endforelse
            </div>

            @if ($records->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $records->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection

@section('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('adminTableSearch');
            const visibleCountEl = document.getElementById('adminVisibleCount');
            const desktopRows = document.querySelectorAll('.searchable-record');
            const mobileRows = document.querySelectorAll('.searchable-mobile-record');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.trim().toLowerCase();
                    let visible = 0;

                    desktopRows.forEach(row => {
                        const match = row.dataset.search.includes(query);
                        row.classList.toggle('d-none', !match);
                        if (match) visible++;
                    });

                    mobileRows.forEach(item => {
                        const match = item.dataset.search.includes(query);
                        item.classList.toggle('d-none', !match);
                    });

                    if (visibleCountEl) {
                        visibleCountEl.textContent = visible;
                    }
                });
            }

            document.querySelectorAll('.restore-form').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const accountName = this.dataset.name || 'this admin account';

                    Swal.fire({
                        title: 'Restore account?',
                        text: `Restore ${accountName}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, restore'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
