<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart SMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --smart-blue: #2563eb;
            --smart-bg: #eef2f6;
            --smart-border: #e2e8f0;
        }
        body {
            background-color: var(--smart-bg);
            color: #1e293b;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }
        .smart-brand-corner {
            width: 220px;
            height: 56px;
            background: var(--smart-blue);
            color: #ffffff;
            display: flex;
            align-items: center;
            padding: 0 16px;
            font-weight: 700;
            font-size: 1.05rem;
            flex-shrink: 0;
        }
        .smart-sidebar {
            width: 220px;
            min-height: calc(100vh - 56px);
            background: #ffffff;
            border-right: 1px solid var(--smart-border);
            flex-shrink: 0;
        }
        .smart-sidebar .nav-link {
            color: #475569;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .smart-sidebar .nav-link:hover,
        .smart-sidebar .nav-link.active-smart {
            background: #eff6ff;
            color: var(--smart-blue);
            font-weight: 600;
        }
        .smart-topbar {
            height: 56px;
            background: #ffffff;
            border-bottom: 1px solid var(--smart-border);
            padding: 0 20px;
            flex-grow: 1;
        }
        .smart-panel {
            background: #ffffff;
            border: 1px solid var(--smart-border);
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .smart-badge {
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 0.72rem;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="d-flex align-items-center">
        @auth
            <div class="smart-brand-corner d-none d-md-flex">
                <i class="bi bi-mortarboard-fill me-2 fs-5"></i>
                <span>Smart</span>
            </div>
        @endauth

        @include('partials.navbar')
    </div>

    <div class="d-flex">
        @auth
            <aside class="smart-sidebar d-none d-md-block p-3">
                <div class="text-center pb-3 mb-3 border-bottom">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2"
                         style="width: 48px; height: 48px; font-weight: 700; font-size: 1.1rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    <div class="text-success" style="font-size: 0.72rem;">
                        ● {{ auth()->user()->role->name ?? 'User' }}
                    </div>
                </div>

                @include('partials.sidebar')
            </aside>
        @endauth

        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 small">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>