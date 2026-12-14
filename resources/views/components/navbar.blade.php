
<nav class="bg-gray-900 text-white px-4 py-4 shadow-md">

    <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <!-- Application Brand -->
        <a href="{{ url('/') }}"
           class="text-2xl font-bold tracking-wide hover:text-gray-300 transition">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-4 w-full md:w-auto">

            @auth

                <a href="{{ route('students.index') }}"
                   class="w-full sm:w-auto text-center px-4 py-2 rounded-md hover:bg-gray-700 transition
                   {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="w-full sm:w-auto text-center px-4 py-2 rounded-md hover:bg-gray-700 transition
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Courses
                </a>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="w-full sm:w-auto">

                    @csrf

                    <button type="submit"
                            class="w-full px-4 py-2 rounded-md text-gray-200 hover:bg-gray-700 hover:text-white transition">
                        Logout
                    </button>
                </form>

            @endauth

            @guest

                <a href="{{ route('register') }}"
                   class="w-full sm:w-auto text-center px-4 py-2 rounded-md hover:bg-gray-700 transition
                   {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="w-full sm:w-auto text-center px-4 py-2 rounded-md hover:bg-gray-700 transition
                   {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Login
                </a>

            @endguest

        </div>

    </div>

</nav>
