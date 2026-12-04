@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Student Details</h4>
    </div>

    <div class="card-body">

        <h3>{{ $student->name }}</h3>

        <hr>

        <p>
            <strong>Student ID:</strong>
            {{ $student->id }}
        </p>

        <p>
            <strong>Name:</strong>
            {{ $student->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $student->email }}
        </p>

        <p>
            <strong>Phone:</strong>
            {{ $student->phone ?? 'Not provided' }}
        </p>

        <p>
            <strong>Registered On:</strong>
            {{ $student->created_at->format('d M Y') }}
        </p>

        <a href="{{ route('students.edit', $student->id) }}"
           class="btn btn-warning">
            Edit Student
        </a>

        <a href="{{ route('students.index') }}"
           class="btn btn-secondary">
            Back to Students
        </a>

    </div>
</div>

@endsection