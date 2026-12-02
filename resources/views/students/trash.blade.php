@extends('layouts.app')
@section('title', 'Trash Bin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0 text-danger"><i class="bi bi-trash3"></i> Deleted Students (Soft Deletes)</h5>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">Back to Active List</a>
</div>

<div class="smart-panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Deleted At</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="ps-3">{{ $student->id }}</td>
                        <td class="fw-semibold">{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td class="text-muted">{{ $student->deleted_at->diffForHumans() }}</td>
                        <td class="text-end pe-3">
                            <form action="{{ route('students.restore', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success py-0 px-2">Restore</button>
                            </form>
                            <form action="{{ route('students.forceDelete', $student->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Permanently delete {{ $student->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger py-0 px-2">Delete Forever</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Trash bin is empty.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $students->links() }}
</div>
@endsection