<label class="field">Academic year (e.g. 2026-2027)
    <input type="text" name="academic_year" value="{{ $term->academic_year ?? '' }}" pattern="\d{4}-\d{4}" placeholder="2026-2027" required>
</label>
<label class="field">Term name
    <input type="text" name="name" value="{{ $term->name ?? '' }}" maxlength="60" placeholder="1st Semester" required>
</label>
<label class="field">Starts on
    <input type="date" name="starts_on" value="{{ $term?->starts_on?->format('Y-m-d') }}" required>
</label>
<label class="field">Ends on
    <input type="date" name="ends_on" value="{{ $term?->ends_on?->format('Y-m-d') }}" required>
</label>
