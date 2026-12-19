@extends('layout.master')

@section('content')
    <div class="w-100 vh-100 d-flex justify-content-center align-items-center">
        <div class="card bg-white" style="width: 400px;">
            <div class="card-header">
                <h2 class="card-title text-center fg-primary fw-bold">REGISTER</h2>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert theme-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                    <button type="submit" class="btn-solid theme-primary w-100 fw-semibold mt-3">Register</button>
                </form>
            </div>
        </div>
    </div>
@endsection
