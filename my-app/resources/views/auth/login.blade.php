@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card auth-card border-0">

            <div class="card-body p-4">

                <h2 class="text-center fw-bold mb-4">Login</h2>

                <form action="{{ route('login.submit') }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Enter your email"
                               required>

                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>

                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Log In
                    </button>

                </form>

                <p class="text-center mt-3">
                    Don't have an account?
                    <a href="{{ route('register') }}">Register here</a>
                </p>

            </div>

        </div>

    </div>

</div>

@endsection