
<x-layouts.app title="Create Course">

    <div class="w-full max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-slate-900 mb-6">
            Create Course
        </h1>

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">

            <form action="{{ route('courses.store') }}"
                  method="POST"
                  class="space-y-4">

                @csrf

                @include('course._form')

                <div class="flex flex-col sm:flex-row gap-3 mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700 transition text-center">
                        Create Course
                    </button>

                    <a href="{{ route('courses.index') }}"
                       class="inline-block bg-slate-100 text-slate-700 px-4 py-2 rounded-md hover:bg-slate-200 transition text-center">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>