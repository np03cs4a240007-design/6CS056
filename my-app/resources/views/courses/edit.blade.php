@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Course</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('courses.update', $course->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Course Title</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $course->title) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Course Code</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $course->code) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Duration (Weeks)</label>

                <input type="number"
                       name="duration_weeks"
                       class="form-control"
                       value="{{ old('duration_weeks', $course->duration_weeks) }}"
                       min="1"
                       required>
            </div>

            <button type="submit" class="btn btn-success">
                Update Course
            </button>

            <a href="{{ route('courses.index') }}"
   class="btn btn-secondary">
    Cancel
</a>

        </form>

    </div>
</div>

@endsection