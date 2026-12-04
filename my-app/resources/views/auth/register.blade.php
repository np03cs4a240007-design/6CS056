@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card auth-card border-0">

            <div class="card-body p-4">

                <h2 class="text-center fw-bold mb-4">
                    Create Account
                </h2>

                <form action="{{ route('register.submit') }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Enter your name"
                               required>

                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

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
                               placeholder="Minimum 8 characters"
                               required>

                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Confirm your password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Register
                    </button>

                </form>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="{{ route('login') }}">Login here</a>
                </p>

            </div>

        </div>

    </div>

</div>

@endsection