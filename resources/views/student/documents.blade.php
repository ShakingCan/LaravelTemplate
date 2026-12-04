@extends('layouts.student')
@section('title', 'Documents')

@section('content')
    @php
        $indexRoute = \Illuminate\Support\Facades\Route::has('student.documents.index')
            ? 'student.documents.index'
            : 'student.documents';

        $downloadRoute = \Illuminate\Support\Facades\Route::has('student.documents.download')
            ? 'student.documents.download'
            : 'documents.download';
    @endphp

    <div class="page-header" style="display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div>
            <span class="term-pill">STUDENT REPOSITORY</span>
            <h1 class="page-title">Documents</h1>
            <p class="page-subtitle">Browse and download official minutes, resolutions, forms, and organization files.</p>
        </div>
    </div>

    @if (!empty($stats))
        @include('partials.stats')
    @endif

    <section class="filter-card">
        <form class="filter-row" action="{{ route($indexRoute) }}" method="GET">
            <input
                type="text"
                name="search"
                class="filter-search"
                placeholder="Search title, description or file name..."
                value="{{ $filters['search'] ?? request('search', '') }}"
            >
            <select name="category" class="filter-select" aria-label="Category">
                <option value="">Category: All</option>
                @foreach (\App\Models\Document::CATEGORIES as $c)
                    <option value="{{ $c }}" @selected(($filters['category'] ?? request('category')) === $c)>{{ $c }}</option>
                @endforeach
            </select>
            <select name="sort" class="filter-select" aria-label="Sort">
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'title' => 'Title A–Z'] as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['sort'] ?? request('sort', 'newest')) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Document</th>
                    <th>Category</th>
                    <th>Visibility</th>
                    <th>Uploaded</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $document)
                    <tr>
                        <td>
                            <strong>{{ $document->title }}</strong>
                            <div class="muted">
                                {{ $document->original_name }} &middot; {{ number_format(($document->file_size ?? 0) / 1024) }} KB
                            </div>
                        </td>
                        <td>{{ $document->category }}</td>
                        <td>{{ ucfirst($document->visibility ?? 'Members') }}</td>
                        <td>
                            {{ optional($document->created_at)->format('M d, Y') ?? '—' }}
                            <div class="muted">{{ $document->uploader->name ?? 'Unknown' }}</div>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-primary" href="{{ route($downloadRoute, $document) }}">Download</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">No documents found matching your current filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($documents instanceof \Illuminate\Pagination\AbstractPaginator && $documents->hasPages())
            @include('partials.pagination', ['items' => $documents])
        @endif
    </section>
@endsection