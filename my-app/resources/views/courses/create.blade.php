@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Add New Course</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('courses.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Course Title</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Course Code</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Duration (Weeks)</label>

                <input type="number"
                       name="duration_weeks"
                       class="form-control"
                       value="{{ old('duration_weeks', 1) }}"
                       min="1"
                       required>
            </div>

            <button type="submit" class="btn btn-success">
                Save Course
            </button>

            <a href="{{ route('courses.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection