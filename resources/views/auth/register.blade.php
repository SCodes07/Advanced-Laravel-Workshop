
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md">

        <!-- Register Heading -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Create an Account
            </h1>

            <p class="text-gray-500 mt-2">
                Fill in your details to get started.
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

        <!-- Register Form Card -->
        <form
            class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 space-y-5"
            action="{{ route('register') }}"
            method="POST"
        >

            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    class="w-full border border-gray-300 rounded-md px-4 py-2.5
                           text-gray-800 focus:outline-none focus:ring-2
                           focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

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
                    placeholder="Create a password"
                    class="w-full border border-gray-300 rounded-md px-4 py-2.5
                           text-gray-800 focus:outline-none focus:ring-2
                           focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    class="w-full border border-gray-300 rounded-md px-4 py-2.5
                           text-gray-800 focus:outline-none focus:ring-2
                           focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Register Button -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white font-medium py-2.5 cursor-pointer
                       rounded-md hover:bg-blue-700 focus:outline-none
                       focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                       transition duration-200"
            >
                Create Account
            </button>

        </form>

        <!-- Login Link -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?

            <a
                href="{{ route('login') }}"
                class="text-blue-600 font-semibold hover:text-blue-700 hover:underline"
            >
                Login
            </a>
        </p>

    </div>

</body>
</html>
