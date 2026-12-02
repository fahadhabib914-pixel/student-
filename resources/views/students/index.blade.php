@extends('layouts.app')
@section('title', 'Students List')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Students Management</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('students.trash') }}" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-trash3"></i> Trash ({{ $trashedCount }})
        </a>
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Add New
        </a>
    </div>
</div>

<div class="smart-panel p-3 mb-3">
    <form method="GET" action="{{ route('students.index') }}" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control form-control-sm" placeholder="Search by name, email, or course...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="smart-panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end pe-3" width="210">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="ps-3 text-muted">{{ $student->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.78rem;">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="fw-semibold">{{ $student->name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $student->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $student->course }}</span></td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <span @class([
                                'smart-badge',
                                'bg-success text-white' => $student->status === 'active',
                                'bg-danger text-white'  => $student->status === 'inactive',
                            ])>
                                @if ($student->status === 'active') Active @else Inactive @endif
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-info py-0 px-2">View</a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Move {{ $student->name }} to trash?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            No students found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $students->links() }}
</div>

<div class="mt-3 small text-muted">
    <strong>On This Page:</strong>
    @foreach ($students as $s)
        <span class="badge bg-white text-dark border me-1">{{ $s->name }} ({{ $s->course }})</span>
    @endforeach
</div>
@endsection