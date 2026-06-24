@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
    <section class="error-page">
        <div class="error-hero">
            <div class="error-code">404 - Page Not Found</div>
            <p class="eyebrow">Missing Record Or Route</p>
            <h1>This page is not available.</h1>
            <p class="subtitle">
                The page may have been moved, deleted, or the address may be incorrect. You can return to the student register and continue managing records.
            </p>

            <div class="error-actions">
                <a class="button" href="{{ route('students.index') }}">Go to Students</a>
                <a class="button secondary" href="{{ route('students.create') }}">Add Student</a>
            </div>
        </div>

        <aside class="error-side" aria-label="Helpful links">
            <div class="assist-card">
                <h2>Quick Recovery</h2>
                <ul class="assist-list">
                    <li>Check that the student link or ID is correct.</li>
                    <li>Use the register search to find the student record.</li>
                    <li>Create a new record if the student has not been registered.</li>
                </ul>
            </div>

            <div class="assist-card">
                <h2>System Area</h2>
                <p class="subtitle">Student Information System</p>
                <p class="hint">Records, enrollment status, registration numbers, and student profiles.</p>
            </div>
        </aside>
    </section>
@endsection
