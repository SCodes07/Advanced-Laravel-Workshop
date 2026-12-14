
<x-layouts.app title="Course Details">

    {{-- Page Heading --}}
    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-900">
            Course Details
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            View detailed information about this course.
        </p>

    </div>

    {{-- Course Details Card --}}
    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">

        {{-- Course Information --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- ID --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Course ID</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $course->id }}
                </p>
            </div>

            {{-- Name --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Course Name</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $course->name }}
                </p>
            </div>

            {{-- Duration --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Duration</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $course->duration }} weeks
                </p>
            </div>

            {{-- Fee --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Fee</p>
                <p class="text-base font-semibold text-slate-900">
                    Rs. {{ number_format($course->fee, 2) }}
                </p>
            </div>

            {{-- Difficulty --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Difficulty</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $course->difficulty }}
                </p>
            </div>

            {{-- Active Status --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Status</p>

                @if($course->is_active)
                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                        Active
                    </span>
                @else
                    <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                        Inactive
                    </span>
                @endif

            </div>

            {{-- Description --}}
            <div class="md:col-span-2">
                <p class="text-sm text-slate-500 mb-1">Description</p>
                <p class="text-base text-slate-900 leading-relaxed">
                    {{ $course->description ?: 'No description available.' }}
                </p>
            </div>

        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-200">

            <a href="{{ route('courses.index') }}"
               class="text-center bg-slate-100 text-slate-700 px-4 py-2 rounded-md hover:bg-slate-200 transition">
                Back to Courses
            </a>

            <a href="{{ route('courses.edit', $course) }}"
               class="text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Edit Course
            </a>

        </div>

    </div>

</x-layouts.app>