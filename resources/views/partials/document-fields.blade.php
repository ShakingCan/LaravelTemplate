<label class="field">Title
    <input type="text" name="title" value="{{ $document->title ?? '' }}" maxlength="255" required>
</label>
<label class="field">Description
    <textarea name="description" rows="3">{{ $document->description ?? '' }}</textarea>
</label>
<label class="field">Category
    <select name="category">
        @foreach (\App\Models\Document::CATEGORIES as $c)
            <option value="{{ $c }}" @selected(($document->category ?? '') === $c)>{{ $c }}</option>
        @endforeach
    </select>
</label>
<label class="field">Who can see it
    <select name="visibility">
        <option value="members" @selected(($document->visibility ?? '') === 'members')>All members</option>
        <option value="officers" @selected(($document->visibility ?? '') === 'officers')>Officers only</option>
    </select>
</label>
