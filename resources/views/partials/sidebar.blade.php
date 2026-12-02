<div class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.68rem; letter-spacing: 0.7px;">
    Main Menu
</div>

<ul class="nav flex-column gap-1">
    <li class="nav-item">
        <a href="{{ route('dashboard') }}"
           @class(['nav-link', 'active-smart' => request()->routeIs('dashboard')])>
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>
    </li>

    @can('is-admin')
        <li class="nav-item">
            <a href="{{ route('students.index') }}"
               @class(['nav-link', 'active-smart' => request()->routeIs('students.index')])>
                <i class="bi bi-people-fill"></i>
                <span>Students List</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('students.create') }}"
               @class(['nav-link', 'active-smart' => request()->routeIs('students.create')])>
                <i class="bi bi-person-plus-fill"></i>
                <span>Add Student</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('students.trash') }}"
               @class(['nav-link', 'active-smart' => request()->routeIs('students.trash')])>
                <i class="bi bi-trash3-fill text-danger"></i>
                <span>Trash Bin</span>
            </a>
        </li>
    @endcan
</ul>