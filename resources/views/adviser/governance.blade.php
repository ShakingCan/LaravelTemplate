@extends('layouts.org')
@section('title', 'Constitution & Bylaws')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">GOVERNANCE</span>
            <h1 class="page-title">Constitution &amp; Bylaws</h1>
            <p class="page-subtitle">The organization's governing documents. Every update is kept as a new version.</p>
        </div>
    </div>

    @include('partials.stats')

    @if ($isAdviser)
        <details class="panel">
            <summary class="btn btn-primary">+ Upload Governance Document</summary>
            <form class="form-box" action="{{ route('adviser.governance.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="field">Title <input type="text" name="title" maxlength="255" required></label>
                <label class="field">Type
                    <select name="type">
                        @foreach (\App\Models\GovernanceDocument::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Description <textarea name="description" rows="2"></textarea></label>
                <label class="field">Effective on (optional) <input type="date" name="effective_on"></label>
                <label class="field">File (PDF, DOC, DOCX — max 10 MB) <input type="file" name="file" accept=".pdf,.doc,.docx" required></label>
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>
        </details>
    @endif

    <section class="table-card">
        <table>
            <thead><tr><th>Document</th><th>Current version</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($documents as $document)
                    @php($current = $document->latestVersion)
                    <tr>
                        <td>
                            <strong>{{ $document->title }}</strong> <span class="badge badge-info">{{ \App\Models\GovernanceDocument::TYPES[$document->type] ?? $document->type }}</span>
                            @if ($document->description)<div class="muted">{{ $document->description }}</div>@endif
                        </td>
                        <td>
                            @if ($current)
                                Version {{ $current->version_no }}
                                <div class="muted">{{ $current->created_at->format('M d, Y') }}{{ $current->effective_on ? ' · effective ' . $current->effective_on->format('M d, Y') : '' }}</div>
                                @if ($current->change_notes)<div class="muted">{{ $current->change_notes }}</div>@endif
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                @if ($current)<a class="btn btn-primary" href="{{ route('governance.download', $current) }}">Download</a>@endif
                                @if ($isAdviser)
                                    <details>
                                        <summary class="btn">New Version</summary>
                                        <form class="form-box" action="{{ route('adviser.governance.versions.store', $document) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <label class="field">What changed? <input type="text" name="change_notes" maxlength="500"></label>
                                            <label class="field">Effective on <input type="date" name="effective_on"></label>
                                            <label class="field">File <input type="file" name="file" accept=".pdf,.doc,.docx" required></label>
                                            <button type="submit" class="btn btn-primary">Upload Version</button>
                                        </form>
                                    </details>
                                    <details>
                                        <summary class="btn">History ({{ $document->versions_count }})</summary>
                                        <div class="form-box">
                                            @foreach ($document->versions as $v)
                                                <div><a href="{{ route('governance.download', $v) }}">v{{ $v->version_no }}</a> · {{ $v->created_at->format('M d, Y') }} · {{ $v->uploader->name ?? '—' }}<div class="muted">{{ $v->change_notes }}</div></div>
                                            @endforeach
                                        </div>
                                    </details>
                                    <form action="{{ route('adviser.governance.destroy', $document) }}" method="POST" onsubmit="return confirm('Delete this document and ALL its versions?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-state">No governance documents have been uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
