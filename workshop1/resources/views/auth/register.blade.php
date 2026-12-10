@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h2 class="text-center mb-2">Register</h2>

                <p class="text-muted text-center mb-4">
                    Create your Training Institute account
                </p>

                <form method="POST" action="{{ route('register') }}">

                    @csrf

                    <x-form-input
                        name="name"
                        label="Full name"
                        placeholder="Enter your full name"
                        :required="true"
                    />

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
                        placeholder="Minimum 8 characters"
                        autocomplete="new-password"
                        :required="true"
                    />

                    <x-form-input
                        name="password_confirmation"
                        label="Confirm password"
                        type="password"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                        :required="true"
                    />

                    <button type="submit"
                            class="btn btn-primary w-100 mt-2">
                        Create Account
                    </button>

                </form>

                <p class="text-center mt-4 mb-0">
                    Already have an account?
                    <a href="{{ route('login') }}">
                        Login here
                    </a>
                </p>

            </div>

        </div>

    </div>

</div>

@endsection