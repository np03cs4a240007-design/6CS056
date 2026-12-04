@extends('layouts.app')

@section('title', 'All Students')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Student Management</h2>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        + Add New Student
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($students as $student)

                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone ?? 'N/A' }}</td>

                    <td>

                        <a href="{{ route('students.show', $student->id) }}"
                           class="btn btn-info btn-sm">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this student?')">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No students found. Add your first student!
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

        {{ $students->links() }}

    </div>
</div>

@endsection