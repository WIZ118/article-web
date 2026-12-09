@extends('portal._layouts.main')

@section('content')
    @php
        $create_limits = \App\Laravel\Requests\Portal\ArticleStoreRequest::textLimits();
        $update_limits = \App\Laravel\Requests\Portal\ArticleUpdateRequest::textLimits();
    @endphp

    <div class="container-fluid py-4 py-md-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                    Content Management
                </p>
                <h1 class="h3 fw-bold text-dark mb-1">Manage Your Articles</h1>
                <p class="text-secondary mb-0">Your published articles are visible on the public website.</p>
            </div>
            <a href="{{ route('portal.articles.deleted') }}" class="btn btn-warning d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                </svg>
                <span>Archive</span>
            </a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Create Article</h2>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="new-name" class="form-label fw-semibold">Title</label>
                        <input id="new-name" name="name" value="{{ $errors->createArticle->any() ? old('name') : '' }}" maxlength="{{ $create_limits['name'] }}"
                            class="form-control @error('name', 'createArticle') is-invalid @enderror">
                        @error('name', 'createArticle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-description" class="form-label fw-semibold">Article content</label>
                        <textarea id="new-description" name="description" maxlength="{{ $create_limits['description'] }}" rows="5"
                            class="form-control article-editor @error('description', 'createArticle') is-invalid @enderror">{{ $errors->createArticle->any() ? old('description') : '' }}</textarea>
                        @error('description', 'createArticle')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="new-description-error" class="small text-danger mt-1 d-none">Article content is required.</div>
                    </div>
                    <div class="mb-3">
                        <label for="new-image" class="form-label fw-semibold">Image</label>
                        <input id="new-image" type="file" name="image" accept=".jpg,.jpeg,.png"
                            class="form-control @error('image', 'createArticle') is-invalid @enderror">
                        @error('image', 'createArticle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Create Article</button>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Your Articles</h2>
            <span class="text-secondary small">{{ $articles->total() }} total</span>
        </div>

        @forelse ($articles as $article)
            @php
                $failedUpdate = $errors->updateArticle->any()
                    && filter_var(old('id'), FILTER_VALIDATE_INT) === (int) $article->id;
                $edit_errors = $failedUpdate ? $errors->updateArticle : new \Illuminate\Support\MessageBag;
            @endphp
            <div class="card shadow-sm border-0 mb-3">
                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="id" value="{{ $article->id }}">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-md-row gap-4">
                            @if ($article->filename && $article->directory)
                                <img src="{{ asset(rtrim($article->directory, '/') . '/thumbnails/' . $article->filename) }}"
                                    alt="{{ $article->name }}" class="rounded object-fit-cover" width="160"
                                    height="120">
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span
                                        class="badge {{ ($article->status ?? 'active') === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                        {{ ucfirst($article->status ?? 'active') }}
                                    </span>
                                    @if ($article->is_featured)
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            Featured
                                        </span>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="name-{{ $article->id }}" class="form-label fw-semibold">Title</label>
                                    <input id="name-{{ $article->id }}" name="name"
                                        value="{{ $failedUpdate ? old('name') : $article->name }}" maxlength="{{ $update_limits['name'] }}"
                                        class="form-control @if ($edit_errors->has('name')) is-invalid @endif">
                                    @if ($edit_errors->has('name'))
                                        <div class="invalid-feedback">{{ $edit_errors->first('name') }}</div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="description-{{ $article->id }}" class="form-label fw-semibold">Article
                                        content</label>
                                    <textarea id="description-{{ $article->id }}" name="description" maxlength="{{ $update_limits['description'] }}" rows="5"
                                        class="form-control article-editor @if ($edit_errors->has('description')) is-invalid @endif">{{ $failedUpdate ? old('description') : $article->description }}</textarea>
                                    @if ($edit_errors->has('description'))
                                        <div class="invalid-feedback d-block">{{ $edit_errors->first('description') }}</div>
                                    @endif
                                    <div id="description-{{ $article->id }}-error" class="small text-danger mt-1 d-none">Article content is required.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="image-{{ $article->id }}" class="form-label fw-semibold">Replace image
                                        (optional)
                                    </label>
                                    <input id="image-{{ $article->id }}" type="file" name="image"
                                        accept=".jpg,.jpeg,.png" class="form-control @if ($edit_errors->has('image')) is-invalid @endif">
                                    @if ($edit_errors->has('image'))
                                        <div class="invalid-feedback">{{ $edit_errors->first('image') }}</div>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="card-footer bg-white text-end">
                    <form action="" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $article->id }}">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete Article</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <p class="text-secondary mb-0">You have not created any articles yet.</p>
                </div>
            </div>
        @endforelse

        @if ($articles->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/js/rich-text-limit.js') }}"></script>
    <script>
        const articleEditorToolbar = [
            'heading', '|',
            'bold', 'italic', 'underline', '|',
            'bulletedList', 'numberedList', 'link', '|',
            'fontColor', 'fontBackgroundColor', '|',
            'undo', 'redo'
        ];

        const articleEditorHeading = {
            options: [{
                    model: 'paragraph',
                    title: 'Paragraph',
                    class: 'ck-heading_paragraph'
                },
                {
                    model: 'heading1',
                    view: 'h1',
                    title: 'Heading 1',
                    class: 'ck-heading_heading1'
                },
                {
                    model: 'heading2',
                    view: 'h2',
                    title: 'Heading 2',
                    class: 'ck-heading_heading2'
                },
                {
                    model: 'heading3',
                    view: 'h3',
                    title: 'Heading 3',
                    class: 'ck-heading_heading3'
                }
            ]
        };

        function hasArticleContent(data) {
            return data
                .replace(/<[^>]*>/g, '')
                .replace(/&nbsp;|&#160;/gi, ' ')
                .trim().length > 0;
        }

        document.querySelectorAll('.article-editor').forEach(textarea => {
            const form = textarea.closest('form');
            const feedback = document.getElementById(`${textarea.id}-error`);
            let submitAttempted = false;

            ClassicEditor.create(textarea, {
                toolbar: articleEditorToolbar,
                heading: articleEditorHeading
            }).then(editor => {
                const syncLength = bindRichTextLimit(editor, textarea);
                const syncArticleContent = () => {
                    textarea.value = editor.getData();

                    if (submitAttempted) {
                        const hasContent = hasArticleContent(textarea.value);
                        feedback.classList.toggle('d-none', hasContent);
                    }
                };

                editor.model.document.on('change:data', syncArticleContent);
                form.addEventListener('submit', event => {
                    if (!syncLength()) {
                        event.preventDefault();
                        return;
                    }

                    syncArticleContent();
                    submitAttempted = true;

                    if (!hasArticleContent(textarea.value)) {
                        event.preventDefault();
                        feedback.classList.remove('d-none');
                        editor.editing.view.focus();
                    }
                });
            }).catch(error => console.error(error));
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(event) {

                event.preventDefault();

                const articleName = this.dataset.name || 'this article';

                Swal.fire({
                    title: 'Delete article?',
                    text: `Do you want to delete "${articleName}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#dc3545',
                    confirmButtonText: 'Yes, delete'
                }).then((result) => {

                    if (result.isConfirmed) {
                        this.submit();
                    }

                });
            });
        });
    </script>
@endsection
