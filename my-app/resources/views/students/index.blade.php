@extends('layouts.app')

@section('title', 'All Students')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">Student Management</h2>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        + Add New Student
    </a>

</div>

<!-- Student Search -->
<div class="mb-3">

    <label for="student-search" class="form-label">
        Search Students
    </label>

    <input
        type="search"
        id="student-search"
        class="form-control"
        placeholder="Search by student name..."
    >

</div>


<!-- Student Table -->
<div class="content-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">

                <!-- Students will be loaded using Fetch API -->

            </tbody>

        </table>

    </div>


    <!-- Pagination Controls -->
    <div id="student-pagination"
         class="d-flex justify-content-between align-items-center mt-3">

        <button
            type="button"
            id="student-previous"
            class="btn btn-secondary"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="btn btn-primary"
        >
            Next
        </button>

    </div>

</div>


<script>

// Pagination state variables
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;

let studentSearchTimeout;


// Get HTML elements
const studentTableBody =
    document.querySelector('#student-table-body');

const studentSearch =
    document.querySelector('#student-search');


// Load students using Fetch API
async function loadStudents(page = 1) {

    // Abort previous request
    if (studentController) {
        studentController.abort();
    }

    // Create new AbortController
    studentController = new AbortController();

    try {

        // Get search value
        const search = studentSearch.value;

        // Build URL parameters
        const params = new URLSearchParams({
            search: search,
            page: page
        });

        const url = "{{ route('students.data') }}?" + params.toString();

        // Send Fetch request
        const response = await fetch(url, {
            signal: studentController.signal,
            headers: {
                'Accept': 'application/json'
            }
        });

        // Check response
        if (!response.ok) {
            throw new Error('Unable to load students.');
        }

        // Convert response to JSON
        const data = await response.json();

        // Handle invalid page
        if (page > data.last_page) {
            return loadStudents(data.last_page);
        }

        // Render students
        studentTableBody.innerHTML = renderStudents(data);

        // Update pagination state
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;

        // Update pagination controls
        updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        );

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error('Student loading error:', error);

        studentTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger">
                    Something went wrong. Please try again.
                </td>
            </tr>
        `;

    }

}


// Render student table rows
function renderStudents(data) {

    let studentTableRows = '';

    // No students found
    if (data.students.length === 0) {

        return `
            <tr>
                <td colspan="5" class="text-center text-secondary">
                    No students found.
                </td>
            </tr>
        `;

    }

    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content') || '';

    data.students.forEach(student => {

        studentTableRows += `

            <tr>

                <td>${student.id}</td>

                <td>${escapeHTML(student.name)}</td>

                <td>${escapeHTML(student.email)}</td>

                <td>${escapeHTML(student.phone || 'N/A')}</td>

                <td>

                    <a href="/students/${student.id}"
                       class="text-primary text-decoration-none">
                        View
                    </a>

                    <a href="/students/${student.id}/edit"
                       class="text-success text-decoration-none ms-1">
                        Edit
                    </a>

                    <form action="/students/${student.id}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Delete this student?')">

                        <input type="hidden" name="_token"
                               value="${csrfToken}">

                        <input type="hidden" name="_method"
                               value="DELETE">

                        <button type="submit"
                                class="text-danger border-0 bg-transparent ms-1">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        `;

    });

    return studentTableRows;

}


// Escape HTML
function escapeHTML(value) {

    const div = document.createElement('div');

    div.textContent = value ?? '';

    return div.innerHTML;

}


// Update pagination controls
function updateStudentPagination(currentStudentPage, lastStudentPage) {

    const previousButton =
        document.querySelector('#student-previous');

    const nextButton =
        document.querySelector('#student-next');

    const pageLabel =
        document.querySelector('#student-page');

    // Disable Previous on first page
    previousButton.disabled = currentStudentPage === 1;

    // Disable Next on last page
    nextButton.disabled = currentStudentPage === lastStudentPage;

    // Display current page
    pageLabel.textContent =
        `Page ${currentStudentPage} of ${lastStudentPage}`;

}


// Load first page when page opens
document.addEventListener('DOMContentLoaded', function() {

    loadStudents(1);

});


// Next button
document.querySelector('#student-next')
    .addEventListener('click', function() {

        if (currentStudentPage < lastStudentPage) {

            loadStudents(currentStudentPage + 1);

        }

    });


// Previous button
document.querySelector('#student-previous')
    .addEventListener('click', function() {

        if (currentStudentPage > 1) {

            loadStudents(currentStudentPage - 1);

        }

    });


// Debounced student search
studentSearch.addEventListener('input', function() {

    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {

        loadStudents(1);

    }, 300);

});

</script>

@endsection