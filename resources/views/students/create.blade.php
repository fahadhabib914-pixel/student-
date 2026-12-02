@extends('layouts.app')
@section('title', 'Add Student')

@section('content')
<div class="smart-panel col-md-8 mx-auto overflow-hidden">
    <div class="bg-primary text-white px-4 py-3 fw-bold">Add New Student</div>
    <div class="p-4">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-semibold">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       @class(['form-control form-control-sm', 'is-invalid' => $errors->has('name')])>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       @class(['form-control form-control-sm', 'is-invalid' => $errors->has('email')])>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       @class(['form-control form-control-sm', 'is-invalid' => $errors->has('phone')])>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Enrolled Course</label>
                <input type="text" name="course" value="{{ old('course') }}"
                       placeholder="e.g. Full-Stack Laravel Development"
                       @class(['form-control form-control-sm', 'is-invalid' => $errors->has('course')])>
                @error('course') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Address</label>
                <textarea name="address" rows="3"
                          @class(['form-control form-control-sm', 'is-invalid' => $errors->has('address')])>{{ old('address') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" @class(['form-select form-select-sm', 'is-invalid' => $errors->has('status')])>
                    <option value="active" @selected(old('status') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-sm px-4">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </form>
    </div>
</div>
@endsection