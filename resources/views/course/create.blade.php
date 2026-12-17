
<x-layouts.app title="Create Course">

    <div class="w-full max-w-2xl mx-auto">

        <!-- Page Heading -->
        <h1 class="text-2xl font-bold text-slate-900 mb-6">
            Create Course
        </h1>

        <!-- Form Card -->
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">

            <form action="{{ route('courses.store') }}"
                  method="POST"
                  class="space-y-4">

                @csrf

                @include('course._form')

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mt-6">

                    <!-- Create Course Button -->
                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-4 py-2.5 rounded-md cursor-pointer
                               hover:bg-blue-700 transition duration-200
                               focus:outline-none focus:ring-2
                               focus:ring-blue-500 focus:ring-offset-2
                               text-center"
                    >
                        Create Course
                    </button>

                    <!-- Cancel Button -->
                    <a href="{{ route('courses.index') }}"
                       class="inline-block bg-slate-100 text-slate-700
                              px-4 py-2.5 rounded-md
                              hover:bg-slate-200 transition duration-200
                              text-center">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>