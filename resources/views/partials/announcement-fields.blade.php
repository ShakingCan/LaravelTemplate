<style>
    .ann-form-wrap {
        max-width: 960px;
        margin: 0 auto;
    }
    .ann-form-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .ann-form-card {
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
    .form-hint {
        font-size: 11px;
        color: #6b7280;
    }
    .form-error {
        font-size: 12px;
        color: #dc2626;
    }
    .pin-callout-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f8fafc;
        cursor: pointer;
        margin-top: 4px;
    }
    .pin-callout-box input[type="checkbox"] {
        margin-top: 3px;
        width: 16px;
        height: 16px;
        accent-color: #2563eb;
    }
    .ann-form-footer {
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

<h2 class="form-section-title">1. Notice Content &amp; Targeting</h2>

<div class="form-group">
    <label class="form-label" for="title">Announcement Title <span class="req">*</span></label>
    <input
        type="text"
        id="title"
        name="title"
        class="form-control"
        placeholder="e.g., General Assembly & Semestral Clearance Reminder"
        value="{{ old('title', $announcement?->title) }}"
        required
    >
    @error('title')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-grid-2">
    <div class="form-group">
        <label class="form-label" for="audience">Target Audience <span class="req">*</span></label>
        <select id="audience" name="audience" class="form-control">
            <option value="all" @selected(old('audience', $announcement?->audience ?? 'all') === 'all')>All members</option>
            <option value="officers" @selected(old('audience', $announcement?->audience) === 'officers')>Officers only</option>
        </select>
        @error('audience')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="status">Publication Status <span class="req">*</span></label>
        <select id="status" name="status" class="form-control">
            <option value="published" @selected(old('status', $announcement?->status ?? 'published') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $announcement?->status) === 'draft')>Draft</option>
        </select>
        @error('status')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="body">Message &amp; Details <span class="req">*</span></label>
    <textarea
        id="body"
        name="body"
        rows="5"
        class="form-control"
        placeholder="Write the full announcement message, instructions, or important reminders..."
        required
    >{{ old('body', $announcement?->body) }}</textarea>
    @error('body')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<label class="pin-callout-box" for="is_pinned">
    <input type="hidden" name="is_pinned" value="0">
    <input
        type="checkbox"
        id="is_pinned"
        name="is_pinned"
        value="1"
        @checked(old('is_pinned', $announcement?->is_pinned))
    >
    <div>
        <div style="font-size: 13px; font-weight: 700; color: #111827;">Pin as Featured Notice</div>
        <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">
            Highlights this announcement in the top banner on the Bulletin Board and keeps it pinned above regular posts.
        </div>
    </div>
</label>

<h2 class="form-section-title spaced">2. Publication Schedule &amp; Expiration</h2>

<div class="form-grid-2">
    <div class="form-group">
        <label class="form-label" for="publish_at">Publish Date &amp; Time</label>
        <input
            type="datetime-local"
            id="publish_at"
            name="publish_at"
            class="form-control"
            value="{{ old('publish_at', $announcement?->publish_at?->format('Y-m-d\TH:i')) }}"
        >
        <span class="form-hint">Leave blank to publish immediately upon saving.</span>
        @error('publish_at')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="expires_at">Expiration Date &amp; Time</label>
        <input
            type="datetime-local"
            id="expires_at"
            name="expires_at"
            class="form-control"
            value="{{ old('expires_at', $announcement?->expires_at?->format('Y-m-d\TH:i')) }}"
        >
        <span class="form-hint">Optional automatic end date for time-sensitive notices.</span>
        @error('expires_at')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

