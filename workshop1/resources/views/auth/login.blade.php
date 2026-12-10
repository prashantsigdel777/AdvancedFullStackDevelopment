@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h2 class="text-center mb-2">Login</h2>

                <p class="text-muted text-center mb-4">
                    Welcome to the Training Institute
                </p>

                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    <x-form-input
                        name="email"
                        label="Email address"
                        type="email"
                        placeholder="Enter your email"
                        :required="true"
                    />

                    <x-form-input
                        name="password"
                        label="Password"
                        type="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        :required="true"
                    />

                    <button type="submit"
                            class="btn btn-primary w-100 mt-2">
                        Login
                    </button>

                </form>

                <p class="text-center mt-4 mb-0">
                    Don't have an account?
                    <a href="{{ route('register') }}">
                        Register here
                    </a>
                </p>

            </div>

        </div>

    </div>

</div>

@endsection