@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="smart-panel overflow-hidden">
            <div class="bg-primary text-white px-4 py-3 fw-bold d-flex justify-content-between align-items-center">
                <span>Smart SMS — Register</span>
                <a href="{{ route('landing') }}" class="btn btn-sm btn-light py-0 px-2">Home</a>
            </div>
            <div class="p-4">
                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               @class(['form-control form-control-sm', 'is-invalid' => $errors->has('name')])>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               @class(['form-control form-control-sm', 'is-invalid' => $errors->has('email')])>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password"
                               @class(['form-control form-control-sm', 'is-invalid' => $errors->has('password')])>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-sm">
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100 py-2">Create Account &amp; Go to Dashboard</button>
                </form>

                <hr>
                <div class="text-center small text-muted">
                    Already registered? <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login here</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection