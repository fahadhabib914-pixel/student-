@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="smart-panel overflow-hidden">
            <div class="bg-primary text-white px-4 py-3 fw-bold">Smart SMS — Login</div>
            <div class="p-4">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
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

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Remember Me</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100 py-2">Login</button>
                </form>

                <hr>
                <div class="small text-muted">
                 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection