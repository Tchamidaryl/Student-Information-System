@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Student Records</p>
            <h1>Students</h1>
            <p class="subtitle">Monitor enrollment status, academic information, and contact records from a wider, more informative student register.</p>
        </div>
        <a class="button" href="{{ route('students.create') }}">Add Student</a>
    </div>

    <section class="stats-grid" aria-label="Student summary">
        <article class="stat-card">
            <span>Total Students</span>
            <strong>{{ $stats['total'] }}</strong>
            <p>All student records currently stored in the system.</p>
        </article>
        <article class="stat-card active">
            <span>Active</span>
            <strong>{{ $stats['active'] }}</strong>
            <p>Students currently enrolled and being managed.</p>
        </article>
        <article class="stat-card graduated">
            <span>Graduated</span>
            <strong>{{ $stats['graduated'] }}</strong>
            <p>Students who have completed their programme.</p>
        </article>
        <article class="stat-card inactive">
            <span>Inactive</span>
            <strong>{{ $stats['inactive'] }}</strong>
            <p>Students not currently active in the programme.</p>
        </article>
        <article class="stat-card suspended">
            <span>Suspended</span>
            <strong>{{ $stats['suspended'] }}</strong>
            <p>Students requiring administrative attention.</p>
        </article>
    </section>

    <section class="panel">
        <div class="panel-body">
            <div class="toolbar">
                <div>
                    <strong>{{ $students->total() }}</strong>
                    <span class="muted">{{ $students->total() === 1 ? 'record shown' : 'records shown' }}</span>
                </div>
                <div class="actions">
                    @if ($status !== '')
                        <span class="status-chip status-{{ $status }}">{{ $status }}</span>
                    @endif
                    @if ($search !== '')
                        <span class="chip">Search: {{ $search }}</span>
                    @endif
                </div>
            </div>

            <form class="search-card" method="GET" action="{{ route('students.index') }}">
                <input name="search" value="{{ $search }}" placeholder="Search name, student number, department, course, level, email, or phone">
                <select name="status" aria-label="Filter by student status">
                    <option value="">All statuses</option>
                    @foreach (['active' => 'Active', 'graduated' => 'Graduated', 'inactive' => 'Inactive', 'suspended' => 'Suspended'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="button" type="submit">Search</button>
                @if ($search !== '' || $status !== '')
                    <a class="button secondary" href="{{ route('students.index') }}">Clear</a>
                @endif
            </form>

            @if ($students->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Student No.</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td>{{ $student->student_number }}</td>
                                    <td>
                                        <div class="student-name">
                                            <span class="avatar">{{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}</span>
                                            <div>
                                                <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                                                <div class="muted">{{ $student->gender ?: 'Gender not provided' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $student->course }}</td>
                                    <td><span class="chip">{{ $student->level }}</span></td>
                                    <td><span class="status-chip status-{{ $student->status }}">{{ $student->status }}</span></td>
                                    <td>{{ $student->email ?: 'Not provided' }}</td>
                                    <td>{{ $student->phone ?: 'Not provided' }}</td>
                                    <td>
                                        <details class="action-menu">
                                            <summary aria-label="Open actions for {{ $student->first_name }} {{ $student->last_name }}">...</summary>
                                            <div class="action-menu-list">
                                                <a class="action-link" href="{{ route('students.show', $student) }}">View profile</a>
                                                <a class="action-link" href="{{ route('students.edit', $student) }}">Edit record</a>
                                                <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="link-button" type="submit">Delete record</button>
                                                </form>
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $students->links() }}
                </div>
            @else
                <div class="empty">
                    @if ($search !== '')
                        <strong>No matching students</strong>
                        Try another name, student number, course, level, email, or phone.
                    @else
                        <strong>No students yet</strong>
                        Add the first student record to start building the register.
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
