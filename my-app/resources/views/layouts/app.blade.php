<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f3f4f6;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: white;
            padding: 18px 25px;
            border-bottom: 1px solid #ddd;
        }

        .navbar a {
            color: #222;
            text-decoration: none;
            font-size: 17px;
        }

        .navbar a:hover {
            color: #2563eb;
        }

        .auth-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container-fluid d-flex justify-content-between">

            <div class="d-flex gap-4">

                <a href="{{ route('home') }}">Home</a>

                @guest
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}">Courses</a>
                    <a href="{{ route('students.index') }}">Students</a>
                @endauth

            </div>

            @auth
                <div class="d-flex gap-4 align-items-center">

                    <span>
                        {{ auth()->user()->name }}
                        ({{ auth()->user()->role ?? 'user' }})
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button class="btn btn-link text-dark text-decoration-none">
                            Log Out
                        </button>
                    </form>

                </div>
            @endauth

        </div>
    </nav>

    <main class="container py-5">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>