<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo or App Name -->
            <a href="{{ route('tasks.index') }}" class="text-xl font-semibold text-gray-800">
                📝 To-Do List
            </a>

            <!-- Right Side (User Info + Logout) -->
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-gray-700">Hi, {{ Auth::user()->name }}!</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="text-green-600 hover:text-green-800 font-medium">Register</a>
                @endguest
            </div>
        </div>
    </div>
</nav>
