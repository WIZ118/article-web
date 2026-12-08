@extends('backoffice._layouts.main')

@section('content')
    @php
        $total_records = method_exists($records, 'total') ? $records->total() : $records->count();
    @endphp
    <div class="container-fluid py-4 py-md-5">
        <div class="mb-4">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <h3 class="mb-0 fw-bold text-dark">Contact Messages</h3>
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                        {{ $total_records }} {{ Str::plural('Message', $total_records) }}
                    </span>
                </div>

                <a href="{{ route('backoffice.contact_messages.archive') }}"
                    class="btn btn-warning d-inline-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-archive" viewBox="0 0 16 16">
                        <path
                            d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                    </svg>
                    <span>Archive</span>
                </a>
            </div>
            <p class="text-muted small mb-0 mt-1">View inquiries submitted through the public Contact page.</p>
        </div>

        <div class="my-3">@include('backoffice._components.notifications')</div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0 d-none d-xl-block">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th scope="col" class="ps-4" style="width: 60px;">#</th>
                                <th scope="col">Sender</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Message</th>
                                <th scope="col">Submitted At</th>
                                <th scope="col" class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $index => $record)
                                <tr>
                                    <td class="ps-4 text-muted">
                                        {{ ($records->currentPage() - 1) * $records->perPage() + $index + 1 }}
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $record->name }}</div>
                                        <div class="text-muted small">{{ $record->email }}</div>
                                    </td>
                                    <td class="text-secondary">{{ $record->subject ?? '—' }}</td>
                                    <td class="text-secondary small" style="max-width: 360px;">
                                        {{ $record->content }}
                                    </td>
                                    <td class="text-secondary small">
                                        {{ $record->created_at ? $record->created_at->format('M d, Y h:i A') : 'N/A' }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="" method="POST" class="d-inline m-0 delete-form"
                                            data-name="{{ $record->name }}">
                                            @csrf
                                            @method('DELETE')

                                            <input type="hidden" name="id" value="{{ $record->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <div class="fw-semibold mb-1">No contact messages yet</div>
                                        <div class="small">Messages submitted from the public Contact page will appear
                                            here.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-xl-none p-3">
                @forelse ($records as $index => $record)
                    <article class="card border shadow-none mb-3">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="min-w-0">
                                    <h5 class="h6 fw-bold text-dark mb-1 text-break">{{ $record->name }}</h5>
                                    <a href="mailto:{{ $record->email }}"
                                        class="small text-break">{{ $record->email }}</a>
                                </div>
                                <span class="text-muted small flex-shrink-0">
                                    #{{ ($records->currentPage() - 1) * $records->perPage() + $index + 1 }}
                                </span>
                            </div>
                            <div class="mt-3">
                                <div class="text-muted text-uppercase small fw-semibold">Subject</div>
                                <div class="text-dark text-break">{{ $record->subject ?? '—' }}</div>
                            </div>
                            <div class="mt-3">
                                <div class="text-muted text-uppercase small fw-semibold">Message</div>
                                <div class="text-secondary small text-break" style="white-space: pre-wrap;">
                                    {{ $record->content }}
                                </div>
                            </div>
                            <div class="text-secondary small mt-3">
                                Submitted {{ $record->created_at ? $record->created_at->format('M d, Y h:i A') : 'N/A' }}
                            </div>
                            <form action="" method="POST" class="delete-form mt-3" data-name="{{ $record->name }}">
                                @csrf
                                @method('DELETE')

                                <input type="hidden" name="id" value="{{ $record->id }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete message</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="text-center py-4 text-muted">
                        <div class="fw-semibold mb-1">No contact messages yet</div>
                        <div class="small">Messages submitted from the public Contact page will appear here.</div>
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
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const senderName = this.dataset.name || 'this message';

                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to delete the message from ${senderName}?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete!'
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
