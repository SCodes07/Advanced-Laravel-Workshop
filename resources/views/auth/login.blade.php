
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md">

        <!-- Login Heading -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Login to Your Account
            </h1>

            <p class="text-gray-500 mt-2">
                Welcome back! Please enter your details.
            </p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-md p-4 mb-5">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Login Form Card -->
        <form
            class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 space-y-5"
            action="{{ route('login') }}"
            method="POST"
        >

            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    class="w-full border border-gray-300 rounded-md px-4 py-2.5
                           text-gray-800 focus:outline-none focus:ring-2
                           focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    class="w-full border border-gray-300 rounded-md px-4 py-2.5
                           text-gray-800 focus:outline-none focus:ring-2
                           focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white font-medium py-2.5 cursor-pointer
                       rounded-md hover:bg-blue-700 focus:outline-none
                       focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                       transition duration-200"
            >
                Login
            </button>

        </form>

        <!-- Register Link -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?

            <a
                href="{{ route('register') }}"
                class="text-blue-600 font-semibold hover:text-blue-700 hover:underline"
            >
                Register
            </a>
        </p>

    </div>

</body>
</html>
