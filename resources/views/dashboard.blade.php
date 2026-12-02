@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Dashboard</h5>
    <span class="text-muted small">Home &gt; Dashboard</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="smart-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold">Total Students</span>
                        <i class="bi bi-people-fill text-warning fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-2">{{ $totalStudents }}</h4>
                    <div class="progress mb-1" style="height: 4px;">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">Enrolled in system</div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="smart-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold">Active Students</span>
                        <i class="bi bi-person-check-fill text-success fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-2">{{ $activeStudents }}</h4>
                    <div class="progress mb-1" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: {{ $totalStudents > 0 ? ($activeStudents / $totalStudents) * 100 : 0 }}%"></div>
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">{{ $totalStudents > 0 ? round(($activeStudents / $totalStudents) * 100) : 0 }}% Active rate</div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="smart-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold">Inactive Students</span>
                        <i class="bi bi-person-x-fill text-primary fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-2">{{ $inactiveStudents }}</h4>
                    <div class="progress mb-1" style="height: 4px;">
                        <div class="progress-bar bg-primary" style="width: {{ $totalStudents > 0 ? ($inactiveStudents / $totalStudents) * 100 : 0 }}%"></div>
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">{{ $totalStudents > 0 ? round(($inactiveStudents / $totalStudents) * 100) : 0 }}% Inactive rate</div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="smart-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold">Trashed Records</span>
                        <i class="bi bi-trash3-fill text-danger fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-2">{{ $trashedStudents }}</h4>
                    <div class="progress mb-1" style="height: 4px;">
                        <div class="progress-bar bg-danger" style="width: {{ $trashedStudents > 0 ? 50 : 10 }}%"></div>
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">Soft-deleted items</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="smart-panel p-3 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold small">Student Analytics Chart</span>
                <span class="badge bg-light text-primary border" style="font-size: 0.7rem;">Live Database</span>
            </div>

            <div style="height: 165px;">
                <canvas id="smartChart"></canvas>
            </div>

            @can('is-admin')
                <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                    <span class="small text-muted">Full CRUD &amp; Trash Management</span>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-primary py-1">Manage Students</a>
                </div>
            @else
                <div class="pt-2 border-top mt-2 small text-warning">
                    Logged in as <strong>{{ auth()->user()->role->name ?? 'User' }}</strong> (Read-only dashboard).
                </div>
            @endcan
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="smart-panel p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-bold small">Recent Students &amp; Enrolled Courses</span>
                @can('is-admin')
                    <a href="{{ route('students.create') }}" class="btn btn-sm btn-primary py-1">+ Add Student</a>
                @endcan
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Phone</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentStudents as $st)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                            {{ strtoupper(substr($st->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-semibold">{{ $st->name }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ $st->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $st->course }}</span></td>
                                <td>{{ $st->phone }}</td>
                                <td>
                                    <span @class([
                                        'smart-badge',
                                        'bg-success text-white' => $st->status === 'active',
                                        'bg-danger text-white'  => $st->status === 'inactive',
                                    ])>
                                        @if ($st->status === 'active') Active @else Inactive @endif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="smart-panel p-3">
            <div class="fw-bold small mb-3">Student Course Directory</div>
            <div class="d-flex flex-column gap-2">
                @foreach ($recentStudents as $item)
                    <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.78rem;">
                                {{ strtoupper(substr($item->name, 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-semibold small">{{ $item->name }}</div>
                                <div class="text-primary" style="font-size: 0.72rem;">{{ $item->course }}</div>
                            </div>
                        </div>
                        <span @class([
                            'smart-badge',
                            'text-success bg-success bg-opacity-10' => $item->status === 'active',
                            'text-danger bg-danger bg-opacity-10'   => $item->status === 'inactive',
                        ])>
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('smartChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Total', 'Active', 'Inactive', 'Trashed'],
            datasets: [
                {
                    label: 'Student Metrics',
                    data: [{{ $totalStudents }}, {{ $activeStudents }}, {{ $inactiveStudents }}, {{ $trashedStudents }}],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Target Benchmark',
                    data: [{{ $totalStudents }}, {{ $totalStudents }}, 2, 0],
                    borderColor: '#f59e0b',
                    borderDash: [5, 5],
                    tension: 0.4,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true, labels: { boxWidth: 12, font: { size: 11 } } } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 2 } } }
        }
    });
</script>
@endsection