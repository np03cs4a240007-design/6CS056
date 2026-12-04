@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">Courses</h2>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Add Course
    </a>

</div>

<!-- Course Search -->
<div class="mb-3">
    <label for="course-search" class="form-label">Search Courses</label>

    <input
        type="search"
        id="course-search"
        class="form-control"
        placeholder="Search by course title..."
    >
</div>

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

            <tbody id="course-results">

                @forelse($courses as $course)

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

                @empty

                <tr>
                    <td colspan="5" class="text-center text-secondary">
                        No courses found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $courses->links() }}

</div>

<script>

const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;
let courseController = null;


// Search courses using Fetch API
async function searchCourses(search) {

    if (courseController) {
        courseController.abort();
    }

    courseController = new AbortController();

    try {

        const params = new URLSearchParams({
            search: search
        });

        const url = "{{ route('courses.search') }}?" + params.toString();

        const response = await fetch(url, {
            signal: courseController.signal,
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Unable to search courses.');
        }

        const courses = await response.json();

        courseResults.innerHTML = '';

        if (courses.length === 0) {

            courseResults.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-secondary">
                        No courses found.
                    </td>
                </tr>
            `;

            return;
        }

        courses.forEach(course => {
            courseResults.innerHTML += buildTableRow(course);
        });

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error('Course search error:', error);

        courseResults.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger">
                    Something went wrong. Please try again.
                </td>
            </tr>
        `;

    }

}


// Build course table row
function buildTableRow(course) {

    const csrfToken = document.querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    return `
        <tr>
            <td>${course.id}</td>
            <td>${escapeHTML(course.title)}</td>
            <td>${escapeHTML(course.code)}</td>
            <td>${course.duration_weeks} weeks</td>

            <td>
                <a href="/courses/${course.id}"
                   class="text-primary text-decoration-none">
                    View
                </a>

                <a href="/courses/${course.id}/edit"
                   class="text-success text-decoration-none ms-1">
                    Edit
                </a>

                <form action="/courses/${course.id}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Are you sure you want to delete this course?')">

                    <input type="hidden" name="_token" value="${csrfToken || ''}">
                    <input type="hidden" name="_method" value="DELETE">

                    <button type="submit"
                            class="text-danger border-0 bg-transparent ms-1">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    `;

}


// Escape HTML
function escapeHTML(value) {

    const div = document.createElement('div');
    div.textContent = value ?? '';

    return div.innerHTML;
}


// Debouncing
searchInput.addEventListener('input', function() {

    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value);
    }, 300);

});

</script>

@endsection