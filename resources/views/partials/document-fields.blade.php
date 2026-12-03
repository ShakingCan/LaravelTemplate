@php
    $isEdit = isset($document) && $document?->exists;
@endphp

<style>
    .doc-form-wrap {
        max-width: 960px;
        margin: 0 auto;
    }
    .doc-form-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .doc-form-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 26px 28px;
    }
    .form-section-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #2563eb;
        text-transform: uppercase;
        padding-bottom: 10px;
        margin: 0 0 18px;
        border-bottom: 1px solid #f1f5f9;
    }
    .form-section-title.spaced {
        margin-top: 28px;
    }
    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 20px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #1f2937;
    }
    .form-label .req {
        color: #dc2626;
    }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 13px;
        color: #111827;
        background: #ffffff;
        box-sizing: border-box;
    }
    .form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .file-drop-box {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 12px 14px;
        background: #f9fafb;
    }
    .current-file-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f8fafc;
        flex-wrap: wrap;
    }
    .form-hint {
        font-size: 11px;
        color: #6b7280;
    }
    .form-error {
        font-size: 12px;
        color: #dc2626;
    }
    .doc-form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }
    @media (max-width: 720px) {
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<h2 class="form-section-title">1. Document Metadata &amp; Access</h2>

<div class="form-group">
    <label class="form-label" for="title">Document Title <span class="req">*</span></label>
    <input
        type="text"
        id="title"
        name="title"
        class="form-control"
        placeholder="e.g., 1st Semester General Assembly Minutes"
        value="{{ old('title', $document?->title) }}"
        required
    >
    @error('title')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-grid-2">
    <div class="form-group">
        <label class="form-label" for="category">Category <span class="req">*</span></label>
        <select id="category" name="category" class="form-control">
            @foreach (\App\Models\Document::CATEGORIES as $c)
                <option value="{{ $c }}" @selected(old('category', $document?->category) === $c)>{{ $c }}</option>
            @endforeach
        </select>
        @error('category')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="visibility">Who Can See It <span class="req">*</span></label>
        <select id="visibility" name="visibility" class="form-control">
            <option value="members" @selected(old('visibility', $document?->visibility ?? 'members') === 'members')>All members</option>
            <option value="officers" @selected(old('visibility', $document?->visibility) === 'officers')>Officers only</option>
        </select>
        @error('visibility')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="description">Description &amp; Notes</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        class="form-control"
        placeholder="Summarize the document contents, signatories, or relevant term notes..."
    >{{ old('description', $document?->description) }}</textarea>
    @error('description')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<h2 class="form-section-title spaced">2. File Attachment</h2>

@if ($isEdit)
    <div class="current-file-banner">
        <div>
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #6b7280;">Attached File</div>
            <div style="font-size: 13px; font-weight: 600; color: #111827; margin-top: 2px;">
                {{ $document->original_name }} &middot; {{ number_format($document->file_size / 1024) }} KB
            </div>
        </div>
        <a href="{{ route('documents.download', $document) }}" class="btn">Download File</a>
    </div>
@else
    <div class="form-group">
        <label class="form-label" for="file">File (max 10 MB) <span class="req">*</span></label>
        <div class="file-drop-box">
            <input type="file" id="file" name="file" required>
        </div>
        <span class="form-hint">Supported organization files up to 10 MB (PDF, DOCX, XLSX, images, etc.).</span>
        @error('file')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
@endif