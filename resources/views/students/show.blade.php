@extends('layouts.app')
@section('title', 'Student Profile')

@section('content')
<div class="smart-panel col-md-6 mx-auto overflow-hidden">
    <div class="bg-primary text-white px-4 py-3 fw-bold">Student Profile Card</div>
    <div class="p-4 text-center">
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 1.8rem;">
            {{ strtoupper(substr($student->name, 0, 1)) }}
        </div>

        <h5 class="fw-bold mb-1">{{ $student->name }}</h5>
        <span @class([
            'smart-badge mb-3',
            'bg-success text-white' => $student->status === 'active',
            'bg-danger text-white'  => $student->status === 'inactive',
        ])>
            {{ ucfirst($student->status) }}
        </span>

        <div class="text-start border-top pt-3 small">
            <p class="mb-2"><strong>Student ID:</strong> #{{ $student->id }}</p>
            <p class="mb-2"><strong>Course:</strong> <span class="text-primary fw-semibold">{{ $student->course }}</span></p>
            <p class="mb-2"><strong>Email:</strong> {{ $student->email }}</p>
            <p class="mb-2"><strong>Phone:</strong> {{ $student->phone }}</p>
            <p class="mb-2"><strong>Address:</strong> {{ $student->address }}</p>
            <p class="mb-0"><strong>Joined:</strong> {{ $student->created_at->format('d M, Y') }}</p>
        </div>

        <div class="mt-4 d-flex justify-content-center gap-2">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm">Edit</a>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
        </div>
    </div>
</div>
@endsection