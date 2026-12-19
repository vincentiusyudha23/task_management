@extends('layout.master')

@section('title', 'Login')

@section('content')
<div class="w-100 vh-100 d-flex justify-content-center align-items-center">
    <div class="card bg-white" style="width: 400px;">
        <div class="card-header">
            <h2 class="card-title text-center fg-primary fw-bold">LOGIN</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn-solid theme-primary w-100 fw-semibold mt-3">Login</button>
            </form>
            <a href="{{ route('register') }}" class="d-block text-center mt-3">Don't have an account? Register</a>
        </div>
    </div>
</div>
@endsection