@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">Courses</h2>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Add Course
    </a>

</div>

@if($courses->isEmpty())

    <div class="content-card">
        <p class="text-secondary mb-0">
            No courses available yet.
        </p>
    </div>

@else

    <div class="content-card">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Title</th>
                        <th>Course Code</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($courses as $course)

                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->duration_weeks }} weeks</td>

                        <td>
    <a href="{{ route('courses.show', $course->id) }}"
       class="text-primary text-decoration-none">
        View
    </a>

    <a href="{{ route('courses.edit', $course->id) }}"
       class="text-success text-decoration-none ms-1">
        Edit
    </a>

    <form action="{{ route('courses.destroy', $course->id) }}"
          method="POST"
          class="d-inline">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="text-danger border-0 bg-transparent ms-1"
                onclick="return confirm('Are you sure you want to delete this course?')">
            Delete
        </button>

    </form>
</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{ $courses->links() }}

    </div>

@endif

@endsection