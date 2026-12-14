
<x-layouts.app title="Student Details">

    {{-- Page Heading --}}
    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-900">
            Student Details
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            View detailed information about this student.
        </p>

    </div>

    {{-- Student Details Card --}}
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">

        {{-- Student Information --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- ID --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Student ID</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->id }}
                </p>
            </div>

            {{-- Name --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Full Name</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->name }}
                </p>
            </div>

            {{-- Email --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Email Address</p>
                <p class="text-base font-semibold text-slate-900 break-all">
                    {{ $student->email }}
                </p>
            </div>

            {{-- Phone --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Phone Number</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->phone }}
                </p>
            </div>

            {{-- Address --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Address</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->address ?: 'Not available' }}
                </p>
            </div>

            {{-- Date of Birth --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Date of Birth</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                </p>
            </div>

            {{-- Age --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Age</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

            {{-- Created --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Created At</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->created_at?->format('d M Y H:i') ?? '—' }}
                </p>
            </div>

            {{-- Updated --}}
            <div>
                <p class="text-sm text-slate-500 mb-1">Last Updated</p>
                <p class="text-base font-semibold text-slate-900">
                    {{ $student->updated_at?->format('d M Y H:i') ?? '—' }}
                </p>
            </div>

        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-200">

            <a href="{{ route('students.index') }}"
               class="text-center bg-slate-100 text-slate-700 px-4 py-2 rounded-md hover:bg-slate-200 transition">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student) }}"
               class="text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Edit Student
            </a>

        </div>

    </div>

</x-layouts.app>