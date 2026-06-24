@csrf

<div class="form-grid">
    <div class="form-section-title">Academic Information</div>

    @isset($student)
        <div class="field full">
            <label for="student_number">Student Number</label>
            <input id="student_number" value="{{ $student->student_number }}" readonly>
            <p class="hint">Student numbers are generated automatically during registration.</p>
        </div>
    @endisset

    <div class="field">
        <label for="department_code">Department Shortcut</label>
        <input id="department_code" name="department_code" value="{{ old('department_code', $student->department_code ?? '') }}" placeholder="SE" maxlength="10" required>
        <p class="hint">Example: SE for Software Engineering.</p>
        @error('department_code')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="academic_year_start">Starting Academic Year</label>
        <input id="academic_year_start" name="academic_year_start" value="{{ old('academic_year_start', $student->academic_year_start ?? '') }}" placeholder="25" maxlength="2" inputmode="numeric" required>
        <p class="hint">Use the two-digit year, for example 25.</p>
        @error('academic_year_start')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="level">Level</label>
        <input id="level" name="level" value="{{ old('level', $student->level ?? '') }}" placeholder="100 Level" required>
        @error('level')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="status">Student Status</label>
        <select id="status" name="status" required>
            @foreach (['active' => 'Active', 'graduated' => 'Graduated', 'inactive' => 'Inactive', 'suspended' => 'Suspended'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $student->status ?? 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="hint">Use this to track enrollment, graduation, and records needing attention.</p>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field full">
        <label for="course">Course</label>
        <input id="course" name="course" value="{{ old('course', $student->course ?? '') }}" placeholder="Computer Science" required>
        @error('course')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-section-title">Personal Details</div>

    <div class="field">
        <label for="first_name">First Name</label>
        <input id="first_name" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" required>
        @error('first_name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="last_name">Last Name</label>
        <input id="last_name" name="last_name" value="{{ old('last_name', $student->last_name ?? '') }}" required>
        @error('last_name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="date_of_birth">Date of Birth</label>
        <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
        @error('date_of_birth')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="gender">Gender</label>
        <select id="gender" name="gender">
            <option value="">Select gender</option>
            @foreach (['Female', 'Male', 'Other'] as $gender)
                <option value="{{ $gender }}" @selected(old('gender', $student->gender ?? '') === $gender)>{{ $gender }}</option>
            @endforeach
        </select>
        @error('gender')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-section-title">Contact Information</div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" placeholder="student@example.com">
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" value="{{ old('phone', $student->phone ?? '') }}" placeholder="+234...">
        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field full">
        <label for="address">Address</label>
        <textarea id="address" name="address">{{ old('address', $student->address ?? '') }}</textarea>
        @error('address')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button class="button" type="submit">{{ $buttonText }}</button>
    <a class="button secondary" href="{{ route('students.index') }}">Cancel</a>
</div>
