<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <style>
        .sidebar-link.active { background-color: rgb(79 70 229); color: white; }
        .sidebar-link:hover:not(.active) { background-color: rgb(238 242 255); }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-white shadow-lg fixed h-full">
            <div class="p-4 border-b">
                <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
            </div>
            <nav class="p-4">
                <a href="/dashboard/home" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('dashboard/home') ? 'active' : 'text-gray-700' }}">
                    <i class="fas fa-chart-line w-5"></i> Dashboard
                </a>
                <a href="/dashboard/contents" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('dashboard/contents*') ? 'active' : 'text-gray-700' }}">
                    <i class="fas fa-file-alt w-5"></i> Contents
                </a>
                <a href="/dashboard/orders" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('dashboard/orders*') ? 'active' : 'text-gray-700' }}">
                    <i class="fas fa-shopping-cart w-5"></i> Orders
                </a>
                <a href="/dashboard/settings" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('dashboard/settings*') ? 'active' : 'text-gray-700' }}">
                    <i class="fas fa-cog w-5"></i> Settings
                </a>
                <hr class="my-4">
                <a href="/dashboard/profile" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('dashboard/profile*') ? 'active' : 'text-gray-700' }}">
                    <i class="fas fa-user w-5"></i> Profile
                </a>
                <a href="/" target="_blank" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-1 text-gray-700">
                    <i class="fas fa-external-link-alt w-5"></i> View Site
                </a>
                <form action="/dashboard/logout" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt w-5"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 ml-64 p-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    @stack('scripts')
</body>
</html>
