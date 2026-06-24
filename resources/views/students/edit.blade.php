@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Update Record</p>
            <h1>Edit Student</h1>
            <p class="subtitle">Review and update {{ $student->first_name }} {{ $student->last_name }}'s student information.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('students.update', $student) }}">
                @method('PUT')
                @include('students._form', ['buttonText' => 'Update Student'])
            </form>
        </div>
    </section>
@endsection
