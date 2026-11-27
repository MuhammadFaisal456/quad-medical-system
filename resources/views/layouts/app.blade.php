<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quad Solutions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #123a73;
            --navy-alt: #0e2d57;
            --soft: #f4f6fb;
            --card-radius: 18px;
        }

        body {
            background: linear-gradient(180deg, #edf3ff 0%, #f9fafc 100%);
            min-height: 100vh;
            color: #1b2430;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-alt) 100%);
            color: #fff;
            padding: 1.5rem 1rem;
            box-shadow: 0 10px 24px rgba(17, 32, 60, 0.16);
        }

        .sidebar .brand {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            margin-bottom: 2rem;
            display: block;
            color: #fff;
            text-decoration: none;
        }

        .sidebar a {
            display: block;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            padding: 0.8rem 0.9rem;
            border-radius: 10px;
            margin-bottom: 0.35rem;
            transition: all 0.2s ease;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .sidebar hr {
            border-color: rgba(255,255,255,0.2);
            margin: 1rem 0;
        }

        .content {
            margin-left: 250px;
            padding: 1.5rem 2rem 2rem;
        }

        .topbar {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(17, 24, 39, 0.06);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        .card {
            border-radius: var(--card-radius);
        }

        .table thead th {
            font-size: 0.78rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .btn-primary {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .btn-primary:hover {
            background-color: #1e40af;
            border-color: #1e40af;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">Quad Solutions</a>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('requests.index') }}" class="{{ request()->routeIs('requests.*') ? 'active' : '' }}">My Requests</a>
        <a href="{{ route('requests.create') }}" class="{{ request()->routeIs('requests.create') ? 'active' : '' }}">Submit Request</a>
        <a href="#">Manage Requests</a>

        <hr>
        <a href="#">Logout</a>
    </aside>

    <main class="content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <small class="text-uppercase text-muted fw-semibold" style="letter-spacing: 0.14em;">Medical Credentialing System</small>
            </div>
            <div class="fw-semibold">User: Admin</div>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>