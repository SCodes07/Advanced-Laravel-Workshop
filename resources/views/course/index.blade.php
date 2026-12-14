<x-layouts.app title="Courses">

    <div class="w-full">

        {{-- Page Heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Courses
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Manage and view all available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Create Course
            </a>

        </div>

        {{-- Course Search --}}
        <div class="mb-6">

            <label for="course-search"
                   class="block text-sm font-medium text-slate-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full max-w-md border border-slate-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >

        </div>

        {{-- Courses Table --}}
        <div class="overflow-x-auto bg-white rounded-lg border border-slate-200 shadow-sm">

            <table class="w-full min-w-[700px] text-left border-collapse">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                                {{ $course->id }}
                            </td>

                            <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                                Rs. {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-3 border-b border-slate-200 text-sm whitespace-nowrap">

                                @if($course->is_active)
                                    <span class="inline-block bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">
                                        Yes
                                    </span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">
                                        No
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-3 border-b border-slate-200">

                                <div class="flex items-center gap-3 whitespace-nowrap">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                    />

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-slate-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Course Search JavaScript --}}
    <script>

        // Get search input and table body
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        // Debouncing variable
        let searchTimeout;

        // AbortController variable
        let controller = null;


        /**
         * Search courses using Fetch API
         */
        async function searchCourses(search) {

            // Cancel previous request if it exists
            if (controller) {
                controller.abort();
            }

            // Create a new AbortController
            controller = new AbortController();

            // Build URL parameters
            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send GET request to Laravel
                const response = await fetch(
                    `/courses/search?${params.toString()}`,
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                // Check response status
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                // Convert response into JSON
                const courses = await response.json();

                // Clear existing table rows
                courseResults.innerHTML = '';

                // Check whether courses exist
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-slate-500">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Display matching courses
                courses.forEach(function(course) {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Log other errors
                console.error('Search error:', error);

                // Display error message
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }


        /**
         * Build HTML table row
         */
        function buildTableRow(course) {

            // Get CSRF token
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content') ?? '';

            return `
                <tr class="hover:bg-slate-50 transition">

                    <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                        ${escapeHTML(course.id)}
                    </td>

                    <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700">
                        ${escapeHTML(course.name)}
                    </td>

                    <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                        ${escapeHTML(course.duration)} weeks
                    </td>

                    <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">
                        ${escapeHTML(course.difficulty)}
                    </td>

                    <td class="px-4 py-3 border-b border-slate-200 text-sm whitespace-nowrap">

                        ${course.is_active
                            ? '<span class="inline-block bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Yes</span>'
                            : '<span class="inline-block bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">No</span>'
                        }

                    </td>

                    <td class="px-4 py-3 border-b border-slate-200">

                        <div class="flex items-center gap-3 whitespace-nowrap">

                            <a href="/courses/${encodeURIComponent(course.id)}"
                               class="text-blue-600 hover:text-blue-800 hover:underline">
                                View
                            </a>

                            <a href="/courses/${encodeURIComponent(course.id)}/edit"
                               class="text-blue-600 hover:text-blue-800 hover:underline">
                                Edit
                            </a>

                            <form
                                action="/courses/${encodeURIComponent(course.id)}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${escapeHTML(csrfToken)}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button
                                    type="submit"
                                    class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            `;
        }


        /**
         * Escape HTML characters
         */
        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(character) {

                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                }[character];

            });
        }


        /**
         * Debounced search event
         */
        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 300 milliseconds before searching
            searchTimeout = setTimeout(function() {

                searchCourses(searchInput.value);

            }, 300);

        });

    </script>

</x-layouts.app>