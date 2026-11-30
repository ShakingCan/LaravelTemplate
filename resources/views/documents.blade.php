@extends('layouts.org')
@section('title', 'Documents')

@section('content')
    <div class="page-header">
        <div>
            <span class="term-pill">FILE REPOSITORY</span>
            <h1 class="page-title">Documents</h1>
            <p class="page-subtitle">Minutes, resolutions, forms and other organization files.</p>
        </div>
    </div>

    @include('partials.stats')

    @can('manage-org')
        <details class="panel">
            <summary class="btn btn-primary">+ Upload Document</summary>
            <form class="form-box" action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('partials.document-fields', ['document' => null])
                <label class="field">File (max 10 MB)
                    <input type="file" name="file" required>
                </label>
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>
        </details>
    @endcan

    <section class="filter-card">
        <form class="filter-row" action="{{ route('documents.index') }}" method="GET">
            <input type="text" name="search" class="filter-search" placeholder="Search title, description or file name..." value="{{ $filters['search'] ?? '' }}">
            <select name="category" class="filter-select" aria-label="Category">
                <option value="">Category: All</option>
                @foreach (\App\Models\Document::CATEGORIES as $c)
                    <option value="{{ $c }}" @selected(($filters['category'] ?? '') === $c)>{{ $c }}</option>
                @endforeach
            </select>
            <select name="sort" class="filter-select" aria-label="Sort">
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'title' => 'Title A–Z'] as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['sort'] ?? 'newest') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Search</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead><tr><th>Document</th><th>Category</th><th>Visibility</th><th>Uploaded</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($documents as $document)
                    <tr>
                        <td><strong>{{ $document->title }}</strong><div class="muted">{{ $document->original_name }} · {{ number_format($document->file_size / 1024) }} KB</div></td>
                        <td>{{ $document->category }}</td>
                        <td>{{ ucfirst($document->visibility) }}</td>
                        <td>{{ $document->created_at->format('M d, Y') }}<div class="muted">{{ $document->uploader->name ?? 'Unknown' }}</div></td>
                        <td>
                            <div class="actions">
                                <a class="btn" href="{{ route('documents.download', $document) }}">Download</a>
                                @can('manage-org')
                                    <details>
                                        <summary class="btn">Edit</summary>
                                        <form class="form-box" action="{{ route('documents.update', $document) }}" method="POST">
                                            @csrf @method('PUT')
                                            @include('partials.document-fields')
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </form>
                                    </details>
                                    <form action="{{ route('documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Delete this document?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">No documents found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $documents])
    </section>
@endsection
