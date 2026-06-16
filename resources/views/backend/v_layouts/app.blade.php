<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoku X - Admin Dashboard</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('backend/images/icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #1a1a1a;
            color: #e5e7eb;
        }

        .bg-dark-red {
            background-color: #631919;
        }

        .bg-card {
            background-color: #2a2a2a;
        }
    </style>
    <style>
        body {
            background-color: #1a1a1a;
            color: #e5e7eb;
        }

        .bg-dark-red {
            background-color: #030c78;
        }

        .bg-card {
            background-color: #2a2a2a;
        }
    </style>
</head>

<body>
    <nav class="bg-dark-red p-4 shadow-lg">
        <div class="container mx-auto flex flex-wrap justify-between items-center">
            <div class="flex items-center space-x-6">
                <h1 class="text-4xl font-bold italic text-white mr-4">Shoku <span class="text-red-400">X</span></h1>
                <div class="hidden md:flex space-x-4 text-sm font-medium">
                    @if(auth()->user()->role != '0')
                        <a href="{{ route('backend.beranda') }}" class="hover:text-gray-300">Dashboard</a>
                        <a href="{{ route('backend.product.index') }}" class="hover:text-gray-300">Manajemen Menu</a>
                        <a href="{{ route('backend.user.index') }}" class="hover:text-gray-300">Users</a>
                    @endif
                    <a href="{{ url('/shop') }}" class="hover:text-gray-300">Frontend</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center hover:text-gray-300 text-yellow-400 font-bold transition duration-200">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex items-center mt-2 md:mt-0">
                <div class="relative">
                    <input type="text" placeholder="Search..." class="bg-black text-sm rounded-full py-1 px-4 w-64 focus:outline-none border border-gray-700">
                    <i class="fas fa-search absolute right-3 top-2 text-gray-500"></i>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto py-6 px-4">
        <div class="mb-6 flex flex-col gap-4 rounded-3xl border border-gray-800 bg-slate-900 p-5 text-sm text-slate-200 shadow-inner sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="block text-gray-300">Masuk sebagai <strong>{{ auth()->user()->nama ?? 'User' }}</strong></span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('profile.edit') }}" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-500">
                    <i class="fas fa-user-circle mr-2"></i>My Profile
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center rounded-2xl border border-gray-700 bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
        @yield('content')
    </main>

    <footer class="text-center py-6 text-gray-500 text-sm border-t border-gray-800 mt-10">
        &copy; 2026 Shoku X Restaurant System
    </footer>
</body>

</html>