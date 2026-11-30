<label class="field">Title
    <input type="text" name="title" value="{{ $announcement->title ?? '' }}" maxlength="255" required>
</label>
<label class="field">Message
    <textarea name="body" rows="4" required>{{ $announcement->body ?? '' }}</textarea>
</label>
<label class="field">Audience
    <select name="audience">
        <option value="all" @selected(($announcement->audience ?? '') === 'all')>All members</option>
        <option value="officers" @selected(($announcement->audience ?? '') === 'officers')>Officers only</option>
    </select>
</label>
<label class="field">Status
    <select name="status">
        <option value="published" @selected(($announcement->status ?? '') === 'published')>Published</option>
        <option value="draft" @selected(($announcement->status ?? '') === 'draft')>Draft</option>
    </select>
</label>
<label class="field">Publish at (blank = now)
    <input type="datetime-local" name="publish_at" value="{{ $announcement?->publish_at?->format('Y-m-d\TH:i') }}">
</label>
<label class="field">Expires at (optional)
    <input type="datetime-local" name="expires_at" value="{{ $announcement?->expires_at?->format('Y-m-d\TH:i') }}">
</label>
<label><input type="checkbox" name="is_pinned" value="1" @checked($announcement->is_pinned ?? false)> Pin to top</label>
