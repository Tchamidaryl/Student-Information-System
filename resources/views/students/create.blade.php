@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">New Record</p>
            <h1>Add Student</h1>
            <p class="subtitle">Capture academic, personal, and contact information. The student number will be generated automatically.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('students.store') }}">
                @include('students._form', ['buttonText' => 'Save Student'])
            </form>
        </div>
    </section>
@endsection
