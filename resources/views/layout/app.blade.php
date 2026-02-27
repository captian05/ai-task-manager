<!DOCTYPE html>
<html>
<head>
    <title>AI Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow mb-6">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            
            <!-- Left -->
            <div class="flex space-x-6">
                <a href="{{ route('dashboard') }}" class="font-semibold text-gray-800">
                    AI Task Manager
                </a>
                <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:text-black">
                    Tasks
                </a>
            </div>

            <!-- Right -->
            <div class="flex items-center space-x-4">

                <span class="text-gray-600">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button 
                        type="submit"
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="max-w-7xl mx-auto px-6">
        @yield('content')
    </div>

</body>
</html>