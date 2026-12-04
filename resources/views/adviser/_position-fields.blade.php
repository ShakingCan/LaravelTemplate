<label class="field">Title
    <input type="text" name="title" value="{{ $position->title ?? '' }}" maxlength="100" required>
</label>
<label class="field">Order in org chart (1 = top)
    <input type="number" name="sort_order" min="1" max="999" value="{{ $position->sort_order ?? 100 }}" required>
</label>
<label class="field">System role it grants
    <select name="system_role">
        @foreach (\App\Models\OfficerPosition::SYSTEM_ROLES as $role)
            <option value="{{ $role }}" @selected(($position->system_role ?? 'Officer') === $role)>{{ $role }}</option>
        @endforeach
    </select>
</label>
<label class="field">Seats (max holders per term)
    <input type="number" name="max_holders" min="1" max="50" value="{{ $position->max_holders ?? 1 }}" required>
</label>
<label class="field">Responsibilities
    <textarea name="responsibilities" rows="3">{{ $position->responsibilities ?? '' }}</textarea>
</label>
<label class="field">Eligibility / qualifications (from the bylaws)
    <textarea name="eligibility" rows="3">{{ $position->eligibility ?? '' }}</textarea>
</label>
<label><input type="checkbox" name="is_active" value="1" @checked($position->is_active ?? true)> Active</label>
