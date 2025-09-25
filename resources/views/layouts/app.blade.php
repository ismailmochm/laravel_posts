<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard with Sidebar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background: #f8f9fa;
            padding: 1rem;
            transition: margin-left 0.3s ease;
        }

        .sidebar.hide {
            margin-left: -250px;
            /* geser sidebar keluar layar */
        }

        .content {
            flex: 1;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }

        .content.full {
            margin-left: 0;
            /* kalau sidebar disembunyikan, konten full */
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <h4 class="mb-4">My CRUD</h4>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('posts*') ? 'active' : '' }}" href="{{ route('posts.index') }}">
                📄 Posts
            </a>
            <a class="nav-link" href="#">⚙️ Settings</a>
            <a class="nav-link" href="#">👤 Profile</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </div>

    <!-- Content -->
    <div id="content" class="content">
        <button id="toggleBtn" class="btn btn-outline-primary mb-3">☰</button>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    <script>
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('hide');
            content.classList.toggle('full');
        });
    </script>
</body>

</html>
