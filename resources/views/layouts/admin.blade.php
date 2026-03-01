<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen p-5">

        <h2 class="text-xl font-bold mb-6">Admin Panel</h2>


        <nav class="space-y-3">
            <a href="/admin/dashboard"
               class="block {{ request()->is('admin/dashboard') ? 'text-yellow-400' : 'hover:text-gray-300' }}">
               Dashboard
            </a>

            <a href="/admin/contacts"
               class="block {{ request()->is('admin/contacts') ? 'text-yellow-400' : 'hover:text-gray-300' }}">
               Contacts
            </a>

            <!-- LOGOUT -->
            <form method="POST" action="/logout">
                @csrf
                <button class="mt-5 text-red-400 hover:text-red-300">
                    Logout
                </button>
            </form>
            <div class="text-xs text-gray-400 mt-10">
            Logged in as: {{ auth()->user()->email }}
        </div>
        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>
@stack('scripts')
</body>
</html>