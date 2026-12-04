<label class="field">Full name
    <input type="text" name="name" value="{{ $student->user->name ?? '' }}" maxlength="255" required>
</label>
<label class="field">Email
    <input type="email" name="email" value="{{ $student->user->email ?? '' }}" maxlength="255" required>
</label>
<label class="field">Student ID
    <input type="text" name="student_number" value="{{ $student->student_number ?? '' }}" maxlength="50" required>
</label>
<label class="field">Program &amp; year
    <input type="text" name="course_year" value="{{ $student->course_year ?? '' }}" maxlength="100" required>
</label>
<label class="field">Section
    <input type="text" name="section" value="{{ $student->section ?? '' }}" maxlength="50">
</label>
<label class="field">Contact number
    <input type="text" name="contact_number" value="{{ $student->contact_number ?? '' }}" maxlength="20">
</label>
<label class="field">Birthdate
    <input type="date" name="birthdate" value="{{ $student->birthdate ? \Illuminate\Support\Carbon::parse($student->birthdate)->format('Y-m-d') : '' }}">
</label>
<label class="field">Status
    <select name="student_status" required>
        @foreach ($statuses as $s)
            <option value="{{ $s }}" @selected(($student->student_status ?? 'Regular') === $s)>{{ $s }}</option>
        @endforeach
    </select>
</label>
