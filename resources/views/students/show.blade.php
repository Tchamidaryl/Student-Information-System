@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Student Profile</p>
            <h1>{{ $student->first_name }} {{ $student->last_name }}</h1>
            <p class="subtitle">{{ $student->student_number }} &middot; {{ $student->course }} &middot; {{ $student->level }}</p>
        </div>
        <div class="actions">
            <a class="button secondary" href="{{ route('students.index') }}">Back</a>
            <a class="button" href="{{ route('students.edit', $student) }}">Edit</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <div class="profile-strip">
                <span class="profile-avatar">{{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}</span>
                <div>
                    <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                    <p class="subtitle">
                        <span class="status-chip status-{{ $student->status }}">{{ $student->status }}</span>
                        {{ $student->email ?: 'Email not provided' }} &middot; {{ $student->phone ?: 'Phone not provided' }}
                    </p>
                </div>
            </div>

            <div class="details">
                <div class="detail-item">
                    <span>Student Number</span>
                    <strong>{{ $student->student_number }}</strong>
                </div>
                <div class="detail-item">
                    <span>Department Shortcut</span>
                    <strong>{{ $student->department_code ?: 'Not provided' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Academic Year</span>
                    <strong>{{ $student->academic_year_start ? '20' . $student->academic_year_start : 'Not provided' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Level</span>
                    <strong>{{ $student->level }}</strong>
                </div>
                <div class="detail-item">
                    <span>Status</span>
                    <strong><span class="status-chip status-{{ $student->status }}">{{ $student->status }}</span></strong>
                </div>
                <div class="detail-item">
                    <span>First Name</span>
                    <strong>{{ $student->first_name }}</strong>
                </div>
                <div class="detail-item">
                    <span>Last Name</span>
                    <strong>{{ $student->last_name }}</strong>
                </div>
                <div class="detail-item">
                    <span>Email</span>
                    <strong>{{ $student->email ?: 'Not provided' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Phone</span>
                    <strong>{{ $student->phone ?: 'Not provided' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Course</span>
                    <strong>{{ $student->course }}</strong>
                </div>
                <div class="detail-item">
                    <span>Date of Birth</span>
                    <strong>{{ $student->date_of_birth ? $student->date_of_birth->format('M d, Y') : 'Not provided' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Gender</span>
                    <strong>{{ $student->gender ?: 'Not provided' }}</strong>
                </div>
                <div class="detail-item full">
                    <span>Address</span>
                    <strong>{{ $student->address ?: 'Not provided' }}</strong>
                </div>
            </div>

            <form class="form-actions" method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?');">
                @csrf
                @method('DELETE')
                <button class="button danger" type="submit">Delete Student</button>
            </form>
        </div>
    </section>
@endsection
